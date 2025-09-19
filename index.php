<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Liceria Coffee Shop</title>
  <link rel="stylesheet" href="Style.css">
</head>
<body>

<?php include 'header.php'; ?>


<section class="hero-banner">
  <div class="hero-content">
    <h1>Coffee</h1>
    <p>A warm cup of coffee to fuel your day. ☕</p>
  </div>
</section>


<section id="about" class="about-section">
  <div class="about-container">
    <div class="about-image">
      <img src="images/coffee-latte.jpg" alt="Latte Art">
    </div>
    <div class="about-content">
      <h2>About Us</h2>
      <hr class="underline">
      <p>
        At Café Cravings, coffee is more than just a drink — it's an experience. Founded with a passion for quality brews and cozy spaces, we’ve created a place where people can unwind, connect, and enjoy the perfect cup. Whether you're here for your morning espresso, a mid-day mocha, or an evening catch-up with friends, our carefully sourced beans and handcrafted drinks promise something special in every sip.
      </p>
      <h4>Description About Us</h4>
      <p>
        Our menu features a delightful range of hot and cold beverages, artisanal snacks, and sweet treats — all served with warmth and a smile. We believe in creating a welcoming atmosphere, where every guest feels at home. From the aroma of fresh brews to the charm of latte art, every detail at Café Cravings is crafted to brighten your day.
      </p>
    </div>
  </div>
</section>

<section  id="menu" class="menu-section">
  <h2 class="menu-title">Coffee Menu</h2>
  <hr class="underline">

  <div class="menu-container">

    <div class="menu-card">
      <img src="images/menu1.jpg" alt="Coffee 01">
      <h4>Coffee 01 | $15</h4>
      <p>Cold Coffee is a refreshing blend of chilled milk, brewed coffee, and sugar, served over ice for a smooth, energizing drink. Perfect for hot days, it's creamy, bold, and deliciously cool.</p>
    </div>

    <div class="menu-card">
      <img src="images/menu2.jpg" alt="Coffee 02">
      <h4>Coffee 02 | $20</h4>
      <p>Latte Art is the beautiful design created on top of coffee using steamed milk, adding an artistic touch to every cup.
It's a perfect blend of taste and visual delight!</p>
    </div>

    <div class="menu-card">
      <img src="images/menu3.jpg" alt="Coffee 03">
      <h4>Coffee 03 | $35</h4>
      <p>Hot Coffee is a classic brew served warm to awaken your senses with every sip.
Rich, aromatic, and comforting — it’s the perfect start to any day.</p>
    </div>

    <div class="menu-card">
      <img src="images/coffee-latte.jpg" alt="Coffee 04">
      <h4>Coffee 04 | $50</h4>
      <p>A creamy green tea latte made with premium matcha powder and steamed milk — earthy and energizing.</p>
    </div>

  </div>
</section>

<section id="snack"  class="snack-section">
  <div class="snack-title">
    <h2>Snack</h2>
  </div>
  <div class="snack-container">
    <div class="snack-card">
      <img src="images/snack3.jpg"alt="French Fries">
      <h4>FRENCH FRIES</h4>
    </div>
    <div class="snack-card">
      <img src="images/snack2.jpg" alt="Mix Platter">
      <h4>MIX PLATTER</h4>
    </div>
    <div class="snack-card">
      <img src="images/snack1.jpg" alt="Burger">
      <h4>BURGER</h4>
    </div>
   <div class="snack-card">
      <img src="images/snack4.jpg" alt="Dessert">
      <h4>DESSERT</h4>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>
