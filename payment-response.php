<?php
session_start();

// Get the pidx from the URL
$pidx = $_GET['pidx'] ?? null;

if ($pidx) {
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/lookup/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(['pidx' => $pidx]),
        CURLOPT_HTTPHEADER => array(
            'Authorization: key ce0b9c17973c49f5b6b45c63e73fe5fd',
            'Content-Type: application/json',
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    if ($response) {
        $responseArray = json_decode($response, true);
        switch ($responseArray['status']) {
            case 'Completed':
                // If payment succeeded, create order from current cart then redirect
                if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                    $user_id = (int)($_SESSION['user_id'] ?? 0);

                    if ($user_id > 0) {
                        $servername = "localhost";
                        $username   = "root";
                        $password   = "";
                        $dbname     = "pustak_pasal";

                        $conn = new mysqli($servername, $username, $password, $dbname);
                        if (!$conn->connect_error) {
                            // Recalculate total from cart
                            $stmt = $conn->prepare("
                                SELECT c.quantity, b.book_price 
                                FROM cart c 
                                JOIN books b ON c.book_id = b.id 
                                WHERE c.user_id = ?
                            ");
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            $total = 0;
                            while ($row = $result->fetch_assoc()) {
                                $total += $row['book_price'] * $row['quantity'];
                            }
                            $stmt->close();

                            if ($total > 0) {
                                $conn->begin_transaction();
                                try {
                                    // Insert into orders (schema: id, user_id, total_amount, order_date, status)
                                    $stmt = $conn->prepare("
                                        INSERT INTO orders (user_id, total_amount, order_date, status)
                                        VALUES (?, ?, NOW(), 'PAID')
                                    ");
                                    $stmt->bind_param("id", $user_id, $total);
                                    $stmt->execute();
                                    $order_id = $conn->insert_id;
                                    $stmt->close();

                                    // Insert order_items from cart
                                    $stmt = $conn->prepare("
                                        INSERT INTO order_items (order_id, book_id, quantity, price)
                                        SELECT ?, book_id, quantity, (SELECT book_price FROM books WHERE id = book_id)
                                        FROM cart WHERE user_id = ?
                                    ");
                                    $stmt->bind_param("ii", $order_id, $user_id);
                                    $stmt->execute();
                                    $stmt->close();

                                    // Clear cart
                                    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
                                    $stmt->bind_param("i", $user_id);
                                    $stmt->execute();
                                    $stmt->close();

                                    $conn->commit();
                                } catch (Exception $e) {
                                    $conn->rollback();
                                }
                            }

                            $conn->close();
                        }
                    }
                }

                header("Location: index.php?payment=success");
                exit();
            case 'Expired':
            case 'User canceled':
                $_SESSION['transaction_msg'] = '<script>
                        Swal.fire({
                            icon: "error",
                            title: "Transaction failed.",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    </script>';
                header("Location: cart.php");
                exit();
            default:
                $_SESSION['transaction_msg'] = '<script>
                        Swal.fire({
                            icon: "error",
                            title: "Transaction failed.",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    </script>';
                header("Location: cart.php");
                exit();
        }
    }
}