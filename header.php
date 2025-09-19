<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Café Cravings</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Quicksand&display=swap" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="Style.css">
</head>
<body>

<header class="hero-header">
  <div class="navbar">
    <div class="logo">☕ Café Cravings</div>

    <!-- Responsive Menu Button -->
    <span class="menu-btn" onclick="showMenu()">☰</span>

    <!-- Navigation Links -->
    <nav class="nav-links" id="navLinks">
      <span class="close-btn" onclick="hideMenu()">×</span>
      <a href="index.php">Home</a>
      <a href="About.php">About Us</a>
      <a href="Menu.php">Menu</a>
      <a href="Snacks.php">Snacks</a>
      <a href="Contact.php">Contact</a>
    </nav>
  </div>
</header>

<!-- JavaScript to Toggle Menu -->
<script>
  function showMenu() {
    document.getElementById("navLinks").classList.add("active");
  }

  function hideMenu() {
    document.getElementById("navLinks").classList.remove("active");
  }
</script>
