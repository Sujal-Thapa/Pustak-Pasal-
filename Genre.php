<?php
session_start();
// 1. Connect to MySQL
$servername = "localhost";
$username   = "root";
$password   = ""; // change if you set a password
$dbname     = "pustak_pasal";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// For nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
$booksPages  = ['bookspage.php', 'book_detail.php', 'Genre.php'];
?>

<html>
<head>
    <title>
 Pustak pasal
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="/images/icon.ico">
    <link rel="stylesheet" href="css/header.css"> 
    <link rel="stylesheet" href="css/body.css">
    <link rel="stylesheet" href="css/carousel.css">
    <link rel="stylesheet" href="css/Bookcards.css">
    <link rel="stylesheet" href="css/bookhighlights.css">
    <link rel="stylesheet" href="css/footer.css">
    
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
              
              placeholder="     Search Book Name or Category"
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
        // Get category from URL parameter
        $selectedCategory = isset($_GET['category']) ? trim($_GET['category']) : '';
        
        // If category is provided, filter by it; otherwise show all books
        if ($selectedCategory !== '') {
            $sqlBooks = "SELECT id, author_name, book_name, book_price, image_url 
                         FROM books 
                         WHERE category = ?
                         ORDER BY book_name ASC";
            $stmtBooks = $conn->prepare($sqlBooks);
            $stmtBooks->bind_param('s', $selectedCategory);
            $stmtBooks->execute();
            $resultBooks = $stmtBooks->get_result();
        } else {
            // Show all books if no category specified
            $sqlBooks = "SELECT id, author_name, book_name, book_price, image_url 
                         FROM books 
                         ORDER BY book_name ASC";
            $resultBooks = $conn->query($sqlBooks);
        }
        ?>

        <div class="body-container">
        <h1> 
            <p style="color:#001f3f;text-align: center;">
                <?php if ($selectedCategory !== ''): ?>
                    <?php echo htmlspecialchars($selectedCategory); ?> Books
                <?php else: ?>
                    ALL BOOKS
                <?php endif; ?>
            </p>
        </h1>
        <div class="cards-grid">
            <?php if ($resultBooks && $resultBooks->num_rows > 0): ?>
                <?php while ($book = $resultBooks->fetch_assoc()): ?>
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($book['image_url']); ?>" alt="Book">
                        <br>
                        <h2><?php echo htmlspecialchars($book['book_name']); ?></h2>
                        <p><?php echo htmlspecialchars($book['author_name']); ?></p>
                        <span class="price">$<?php echo htmlspecialchars($book['book_price']); ?></span>
                        <button onclick="window.location.href='book_detail.php?id=<?php echo $book['id']; ?>'">Buy</button>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center;">No books found<?php echo $selectedCategory !== '' ? ' in this category' : ''; ?>.</p>
            <?php endif; ?>
        </div>
    </div>
    <hr color="black">
   
    

      <footer>
        <div class="footer-container>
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
    
<script src="scripts.js"></script>
</body>
</html>
<?php
$conn->close();
?>