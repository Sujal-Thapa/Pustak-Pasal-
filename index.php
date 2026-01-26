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
              
              placeholder="     Search Book Name"
              value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
            >
      
            <button type="submit"><i class="fa fa-search"></i></button>
          </form>
          <button class="cart-btn" onclick="window.location.href='Cart.php'">
    <i class="fas fa-shopping-cart"></i>
</button>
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
            // Check if search term matches a category exactly (case-insensitive)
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
            
            // Otherwise, search by book name and author (not category)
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
                                <span class="price">Rs<?php echo htmlspecialchars($book['book_price']); ?></span>
                            <button onclick="window.location.href='book_detail.php?id=<?php echo $book['id']; ?>'">Buy</button>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p style="text-align:center;">No books found.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <section class="carousel-section">
    <p style="font-size: 36px; text-align: center; padding: 23px; margin-top: 0px; color:#e6c229;">
        Recommended for New Readers
    </p>
    <?php

$sqlCarousel = "SELECT id, author_name, book_name, book_price, stock, book_detail, category, image_url 
        FROM books
        ORDER BY id ASC
        LIMIT 3";
$resultCarousel = $conn->query($sqlCarousel);
?>
    <div class="carousel-container">
        <div class="carousel-track">
            <?php if ($resultCarousel && $resultCarousel->num_rows > 0): ?>
                <?php while ($row = $resultCarousel->fetch_assoc()): ?>
                    <div class="carousel-slide">
                        <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['book_name']); ?>">
                        <div class="slide-content">
                            <h3><?php echo htmlspecialchars($row['book_name']); ?></h3>
                            <p><?php echo htmlspecialchars($row['author_name']); ?></p>
                            <button onclick="window.location.href='book_detail.php?id=<?php echo $row['id']; ?>'">
                                Learn more
                            </button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color: white; text-align:center;">No books found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>


    <div class="body-container">
        <h1> <p style="color:#001f3f  ;text-align: center;"> POPULAR BOOKS</p> </h1>
        <?php
        // Get 8 random books for the Popular Books section
        $sqlPopular = "SELECT id, author_name, book_name, book_price, image_url 
                       FROM books 
                       ORDER BY RAND() 
                       LIMIT 8";
        $resultPopular = $conn->query($sqlPopular);
        ?>
        <div class="cards-grid">
            <?php if ($resultPopular && $resultPopular->num_rows > 0): ?>
                <?php while ($popular = $resultPopular->fetch_assoc()): ?>
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($popular['image_url']); ?>" alt="Popular Book">
                        <br>
                        <h2><?php echo htmlspecialchars($popular['book_name']); ?></h2>
                        <p><?php echo htmlspecialchars($popular['author_name']); ?></p>
                        <span class="price">Rs <?php echo htmlspecialchars($popular['book_price']); ?></span>
                        <button onclick="window.location.href='book_detail.php?id=<?php echo $popular['id']; ?>'">Buy</button>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align:center;">No popular books found.</p>
            <?php endif; ?>
        </div>
    </div>

    

<div class="book-highlight-section">
<?php
    
    $sqlHighlighted= "SELECT id, author_name, book_name, book_price, image_url 
                       FROM books 
                       WHERE category = 'Historical'
                       LIMIT 3";
                       
    $resultHighlighted = $conn->query($sqlHighlighted);
    ?>

  <div class="highlight-block">
    <div class="highlight-header">
      <h2 >For Historical Fiction fans</h2>
      
    </div>
   
        <?php if ($resultHighlighted && $resultHighlighted->num_rows > 0): ?>
        <?php while ($highlighted = $resultHighlighted->fetch_assoc()): ?>
          <div class="book-list-item">
            <img src="<?php echo htmlspecialchars($highlighted['image_url']); ?>" alt="Book Cover">
            <div class="book-info">
              <h4><?php echo htmlspecialchars($highlighted['book_name']); ?></h4>
              <p><?php echo htmlspecialchars($highlighted['author_name']); ?></p>
            </div>
            <div class="book-actions">
              <span class="price">Rs <?php echo htmlspecialchars($highlighted['book_price']); ?></span>
              <button onclick="window.location.href='book_detail.php?id=<?php echo $highlighted['id']; ?>'">Buy</button>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="color: white;">No bestsellers found.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="highlight-block">
  <?php
    $sqlBestsellers = "SELECT id, author_name, book_name, book_price, image_url 
                       FROM books 
                       ORDER BY rank asc 
                       LIMIT 5";
    $resultBestsellers = $conn->query($sqlBestsellers);
    ?>
    <div class="highlight-header">
      <h2>Bestsellers</h2>
    
    </div>
    
    <div class="book-list bestsellers">
      <?php if ($resultBestsellers && $resultBestsellers->num_rows > 0): ?>
        <?php while ($bestseller = $resultBestsellers->fetch_assoc()): ?>
          <div class="book-list-item">
            <img src="<?php echo htmlspecialchars($bestseller['image_url']); ?>" alt="Book Cover">
            <div class="book-info">
              <h4><?php echo htmlspecialchars($bestseller['book_name']); ?></h4>
              <p><?php echo htmlspecialchars($bestseller['author_name']); ?></p>
            </div>
            <div class="book-actions">
              <span class="price">Rs <?php echo htmlspecialchars($bestseller['book_price']); ?></span>
              <button onclick="window.location.href='book_detail.php?id=<?php echo $bestseller['id']; ?>'">Buy</button>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p style="color: white;">No bestsellers found.</p>
      <?php endif; ?>
     
  </div>
  </div>


</div>
    
    <hr color="black">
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
                    <a href="https://www.youtube.com/"  target="blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="https://www.facebook.com/" target="blank" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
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