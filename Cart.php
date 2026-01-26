<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: Login.php");
    exit;
}

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "pustak_pasal";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = (int)$_SESSION['user_id'];

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_to_cart'])) {
        $book_id = (int)$_POST['book_id'];
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        $check_stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND book_id = ?");
        $check_stmt->bind_param("ii", $user_id, $book_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            // Update existing quantity
            $row = $result->fetch_assoc();
            $new_qty = $row['quantity'] + $quantity;
            $update_stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $update_stmt->bind_param("ii", $new_qty, $row['id']);
            $update_stmt->execute();
            $update_stmt->close();
        } else {
            // Insert new item
            $insert_stmt = $conn->prepare("INSERT INTO cart (user_id, book_id, quantity) VALUES (?, ?, ?)");
            $insert_stmt->bind_param("iii", $user_id, $book_id, $quantity);
            $insert_stmt->execute();
            $insert_stmt->close();
        }
        $check_stmt->close();
        
        // Redirect to the same page to prevent form resubmission
        header("Location: Cart.php");
        exit;
    }
    if (isset($_POST['update_quantity'])) {
        $cart_id = (int)$_POST['cart_id'];
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity > 0) {
            $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
            $stmt->execute();
            $stmt->close();
        }
    }
    
    if (isset($_POST['remove_item'])) {
        $cart_id = (int)$_POST['cart_id'];
        $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $cart_id, $user_id);
        $stmt->execute();
        $stmt->close();
    }
    
    if (isset($_POST['clear_cart'])) {
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        
        header("Location: Cart.php");
        exit;
    }
}

// Load cart items
$sql = "
    SELECT c.id AS cart_id, c.quantity, 
           b.id AS book_id, b.book_name, b.author_name, b.book_price, b.image_url
    FROM cart c
    JOIN books b ON c.book_id = b.id
    WHERE c.user_id = ?
    ORDER BY c.id DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cartItems = $stmt->get_result();

$total = 0;
$currentPage = 'Cart.php';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your Cart - Pustak Pasal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="/images/icon.ico">
    <link rel="stylesheet" href="css/header.css"> 
    <link rel="stylesheet" href="css/body.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/cart.css">
    <script src="https://khalti.com/static/khalti-checkout.js"></script>
</head>

<body>

<header>
    <div class="logo-container">
        <img src="/images/final.png" alt="Pustak pasal logo">  
        <div class="logo-text">Pustak <br> Pasal</div>
    </div>
    <div class="search-container">
        <form class="search-form" method="get" action="index.php">
            <input type="text" name="q" class="search-bar" placeholder="Search Book Name">
            <button type="submit"><i class="fa fa-search"></i></button>
        </form>
        <button class="cart-btn" onclick="window.location.href='Cart.php'">
            <i class="fas fa-shopping-cart"></i>
        </button>
    </div>
    <div class="user-action"> 
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
            <button onclick="window.location.href='Dashboard.php'">Dashboard</button>
        <?php else: ?>
            <button onclick="window.location.href='login.php'">Login</button>
        <?php endif; ?>
    </div>
</header>

<hr color="black">

<div class="topnav">
    <a href="index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-house-user"></i> HOME
    </a>
    <a href="New.php">NEW RELEASES</a>
    <a href="bookspage.php">BOOKS</a>
    <a href="aboutus.html">ABOUT US</a>
    <a href="https://wa.me/9779866296422?text=Hello, I'm interested in this book">CONTACT US</a>
</div>

<hr color="black">

<div class="cart-container">
    <h2> Your Shopping Cart</h2>
    
    <?php if (isset($_SESSION['checkout_message'])): ?>
        <div class="message success">
            <?php echo htmlspecialchars($_SESSION['checkout_message']); unset($_SESSION['checkout_message']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['checkout_error'])): ?>
        <div class="message error">
            <?php echo htmlspecialchars($_SESSION['checkout_error']); unset($_SESSION['checkout_error']); ?>
        </div>
    <?php endif; ?>

    <?php if ($cartItems->num_rows === 0): ?>
        <div class="empty-cart">
            <h3>Your cart is empty</h3>
            <p>Add some books to get started!</p>
            <br>
            <button class="btn btn-continue" onclick="window.location.href='index.php'">
                Continue Shopping
            </button>
        </div>
    <?php else: ?>
        <?php while ($item = $cartItems->fetch_assoc()): ?>
            <?php 
                $lineTotal = $item['book_price'] * $item['quantity']; 
                $total += $lineTotal; 
            ?>
            <div class="cart-item">
                <div>
                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['book_name']); ?>">
                </div>
                <div class="cart-info">
                    <strong><?php echo htmlspecialchars($item['book_name']); ?></strong>
                    <small>by <?php echo htmlspecialchars($item['author_name']); ?></small>
                </div>
                <div class="cart-qty">
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                        <input type="hidden" name="quantity" value="<?php echo $item['quantity'] - 1; ?>">
                        <button type="submit" name="update_quantity" class="qty-btn">-</button>
                    </form>
                    <span class="qty-display"><?php echo (int)$item['quantity']; ?></span>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                        <input type="hidden" name="quantity" value="<?php echo $item['quantity'] + 1; ?>">
                        <button type="submit" name="update_quantity" class="qty-btn">+</button>
                    </form>
                </div>
                <div class="cart-price">
                    Rs. <?php echo number_format($lineTotal, 2); ?>
                </div>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                    <button type="submit" name="remove_item" class="remove-btn" onclick="return confirm('Remove this item?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        <?php endwhile; ?>

        <div class="cart-summary">
            <div class="cart-total">
                Total: Rs. <?php echo number_format($total, 2); ?>  
            </div>
            
            <div class="cart-actions">
                <button class="btn btn-continue" onclick="window.location.href='index.php'">
                    Continue Shopping
                </button>
                <form method="post" style="display:inline;">
                    <button type="submit" name="clear_cart" class="btn btn-clear" onclick="return confirm('Clear entire cart?')">
                        Clear Cart
                    </button>
                </form>
                <!-- Post cart total to payment-request.php which handles Khalti epayment -->
                <form method="post" action="payment-request.php" style="display:inline;">
                    <input type="hidden" name="from_cart" value="1">
                    <input type="hidden" name="inputAmount4" value="<?php echo (int)$total; ?>">
                    <input type="hidden" name="inputPurchasedOrderId4" value="<?php echo time() . '-' . (int)$user_id; ?>">
                    <input type="hidden" name="inputPurchasedOrderName" value="Cart Order #<?php echo (int)$user_id; ?>">
                    <button type="submit" name="submit" class="btn btn-checkout">
                        Pay with Khalti
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
$stmt->close();
$conn->close();
?>

</body>
</html>

