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

// Check if user is logged in, redirect to login if not
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Get user info from session
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
$userEmail = isset($_SESSION['email']) ? $_SESSION['email'] : 'No email';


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
    <link rel="stylesheet" href="css/dashboard.css">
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
            <button class="logout-btn" onclick="window.location.href='logout.php'"> Log out</button>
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
            $sqlCheckCategory = "SELECT DISTINCT category FROM books WHERE LOWER(category) = LOWER(?) LIMIT 1";
            $stmtCheck = $conn->prepare($sqlCheckCategory);
            $stmtCheck->bind_param('s', $searchTerm);
            $stmtCheck->execute();
            $categoryResult = $stmtCheck->get_result();
            
            if ($categoryResult && $categoryResult->num_rows > 0) {
                // It's a category search - redirect to Genre.php
                $categoryRow = $categoryResult->fetch_assoc();
                header("Location: Genre.php?category=" . urlencode($categoryRow['category']));
                exit();
            }
            
            $sqlSearch = "SELECT id, author_name, book_name, book_price, image_url, category 
                          FROM books
                          WHERE book_name LIKE ?
                             OR author_name LIKE ?";
            $stmtSearch = $conn->prepare($sqlSearch);
            $like = '%' . $searchTerm . '%';
            $stmtSearch->bind_param('ss', $like, $like);
            $stmtSearch->execute();
            $resultSearch = $stmtSearch->get_result();
        }
        ?>

        <?php if ($searchTerm !== ''): ?>
            <div class="body-container">
                <h1>
                    <p style="color:#001f3f;text-align: center;">
                        Search results for "<?php echo htmlspecialchars($searchTerm); ?>"
                    </p>
                </h1>

                <div class="cards-grid">
                    <?php if ($resultSearch && $resultSearch->num_rows > 0): ?>
                        <?php while ($book = $resultSearch->fetch_assoc()): ?>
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
                        <p style="text-align:center;">No books found.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    <div class="dashboard-container">
        <div class="user-info">
            <img src="images/final.png" alt="Profile Picture">
            <div class="user-details">
                <h2><?php echo htmlspecialchars($username); ?></h2>
                <p>Email: <?php echo htmlspecialchars($userEmail); ?></p>
                <p>📚 Favorite Genre: <strong>N/A</strong></p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Books Read</h3>
                <p>0</p>
            </div>
            <div class="stat-card">
                <h3>Pages Read</h3>
                <p>0</p>
            </div>
            <div class="stat-card">
                <h3>Favorite Book</h3>
                <p><em>None</em></p>
            </div>
        </div>

   <div class="section-title">📖 Reading List</div>
<div class="stats-grid">
    <div class="stat-card" style="text-align: left;">
        <img src="/images/final.png" alt="Book Cover" style="width:100%; border-radius:8px; margin-bottom:10px;">
        <h3 style="text-align: center;">empty</h3>
        <p></p>
        
    </div>
    <div class="stat-card" style="text-align: left;">
        <img src="/images/final.png" alt="Book Cover" style="width:100%; border-radius:8px; margin-bottom:10px;">
        <h3 style="text-align: center;">empty</h3>
        <p></p>
        
    </div>
</div>

        <div class="section-title">⚙️ Account Settings</div>
        <div class="stat-card">
            <p>Settings coming soon...</p>
        </div>
    </div>
     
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
<?php
$conn->close();
?>