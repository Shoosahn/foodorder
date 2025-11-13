<?php
// index.php
session_start();
$logged_in = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Food Order - Home</title>
  <link rel="stylesheet" href="css/style.css" />
</head>

<body>
  <!-- Header -->
  <header>
    <div class="header-container">
      <h1>FoodOrder</h1>
      <nav>
        <a href="menu.php">Menu</a>
        <?php if ($logged_in): ?>
          <span class="username">Halo, <?= htmlspecialchars($username) ?></span>
          <a href="../backend/auth/logout.php" id="logout-link">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
          <a href="register.php">Daftar</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h2>Selamat Datang di Shoosahn's FoodOrder!</h2>
      <p>"Pesan makanan favoritmu dengan mudah dan cepat."</p>
      <a href="menu.php" class="btn">Lihat Menu</a>
    </div>
  </section>

  <!-- Marquee -->
  <section class="food-marquee">
    <div class="marquee-row" id="marquee">
      <?php
      $images = [
        "burger.png", "coffee.png", "pizza.png", "salad.png", "tea.png",
        "ramen.png", "lemon-tea.png", "sushi.png", "soda.png", "steak.png"
      ];
      foreach (array_merge($images, $images) as $img) {
        echo "<img src='img/$img' alt='$img'>";
      }
      ?>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    © <?= date("Y"); ?> Shoosahn's FoodOrder
  </footer>

  <script src="js/logout.js"></script>
  <script src="js/menu.js"></script>
  <script src="js/welcome.js"></script>
</body>
</html>
