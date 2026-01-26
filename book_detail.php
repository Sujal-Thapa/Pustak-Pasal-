<?php
session_start();

$servername = "localhost";
$username   = "root";
$password   = ""; 
$dbname     = "pustak_pasal";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$currentPage = basename($_SERVER['PHP_SELF']);
$booksPages  = ['bookspage.php', 'book_detail.php', 'Genre.php'];

$bookId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($bookId <= 0) {
    http_response_code(400);
    echo "Invalid book id.";
    exit;
}

$stmt = $conn->prepare("SELECT id, author_name, book_name, book_price, book_detail, category, image_url FROM books WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $bookId);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    http_response_code(404);
    echo "Book not found.";
    exit;
}

$book = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($book['book_name']); ?> - Pustak Pasal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="/images/icon.ico">
    <link rel="stylesheet" href="css/bookrvw.css" />
  <link rel="stylesheet" href="css/body.css">
  <link rel="stylesheet" href="css/header.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/cass.css">
  <link rel="stylesheet" href="css/footer.css">

    <style>
         

        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        
        .actions { margin-top: 18px; display: flex; gap: 12px; }
        .btn { padding: 10px 16px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-primary { background: #0064b2; color: #fff; }
        .btn-secondary { background: #e0e0e0; color: #333; }
        
    </style>
</head>
<body>
<header>
        
        <div class="logo-container">
            <image src="/images/final.png" alt="Pustak pasal logo">  
                <div class="logo-text">   Pustak <br> Pasal </div>
                
        </div>
        <div class="search-container">
        <form  class="search-form" method="get" action="index.php">
            <input
              type="text"
              name="q"
              class="search-bar"
              
              placeholder="     Search Book Name"
              value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
            >
      
            <button type="submit"><i class="fa fa-search"></i></button>
          </form>
          <button class="cart-btn"><i class="fas fa-shopping-cart"></i></button>
       </div>
       <div class="user-action"> 
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
            <button onclick="window.location.href='Dashboard.php'"> Dashboard </button>
        <?php else: ?>
            <button onclick="window.location.href='login.php'"> Login </button>
        <?php endif; ?>
       </div>
        </header>
        <hr color="black">


        <div class="topnav">
             <a href="index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">
                 <i class="fa-solid fa-house-user"></i> HOME
             </a>
             <a href="New.php" class="<?php echo $currentPage === 'New.php' ? 'active' : ''; ?>">
                 NEW RELEASES
             </a>
             <a href="bookspage.php" class="<?php echo in_array($currentPage, $booksPages, true) ? 'active' : ''; ?>">
                 BOOKS
             </a>
             <a href="aboutus.html">
                 ABOUT US
             </a>
             <a href="https://wa.me/9779866296422?text=Hello, I'm interested in this book">CONTACT US</a>
        </div>


        <hr color="black">

        <?php
        
        $searchTerm = isset($_GET['q']) ? trim($_GET['q']) : '';
        $resultSearch = null;

        if ($searchTerm !== '') {
            $sqlSearch = "SELECT id, author_name, book_name, book_price, image_url, category 
                          FROM books
                          WHERE book_name LIKE ?
                             OR author_name LIKE ?
                             OR category LIKE ?";
            $stmtSearch = $conn->prepare($sqlSearch);
            $like = '%' . $searchTerm . '%';
            $stmtSearch->bind_param('sss', $like, $like, $like);
            $stmtSearch->execute();
            $resultSearch = $stmtSearch->get_result();
        }
        ?>
        
    <div class="book-detail-container">
        <div class="book-image">
            <img src="<?php echo htmlspecialchars($book['image_url']); ?>" alt="<?php echo htmlspecialchars($book['book_name']); ?>">
        </div>
        <div class="book-info">
            <h2 class="book-title"><?php echo htmlspecialchars($book['book_name']); ?></h2>
            <div style="padding-top: 10px;">
            <p class="book-author">Author: <?php echo htmlspecialchars($book['author_name']); ?></p>
            
            <p class="book-price"> Price : Rs <?php echo htmlspecialchars($book['book_price']); ?></p>

            <p><strong>Category:</strong> <?php echo htmlspecialchars($book['category']); ?></p>
            <div style="padding-top: 20px;">
            <p class="book-description"><?php echo nl2br(htmlspecialchars($book['book_detail'])); ?></p>
            </div>
            <div class="actions">
            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
    <form method="post" action="Cart.php" style="display:inline;">
        <input type="hidden" name="book_id" value="<?php echo (int)$book['id']; ?>">
        <input type="hidden" name="quantity" value="1">
        <button type="submit" name="add_to_cart" class="btn btn-primary">
            Add to cart
        </button>
    </form>
<?php else: ?>
    <button class="btn btn-primary" onclick="window.location.href='Login.php'">Login to buy</button>
<?php endif; ?>

    <button class="btn btn-secondary" onclick="window.history.back()">Back</button>
</div>
        </div>
    </div>
    </div>
    <div style="padding: 50px"></div>
    <footer>
        <div class="footer-container">
            <div class="footer-info">
                <h3>Pustak Pasal</h3>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                    Nullam in dui mauris. Vivamus hendrerit arcu sed erat molestie 
                    vehicula. Sed auctor neque eu tellus rhoncus ut eleifend nibh porttitor.
                </p>
            </div>

            <div class="footer-links">
                <h3>Connect With Us</h3>
                <div class="social-links">
                    <a href="https://www.youtube.com/" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="https://www.facebook.com/" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="https://www.instagram.com/" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="mailto:contact@pustakpasal.com" aria-label="Email"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
        </div>

        <div class="copyright">
            &copy; 2023 Pustak Pasal. All rights reserved.
    
</body>
</html>

