<?php include 'header.php'; ?>
<?php require_once 'Connection.php'; ?>

<section id="contact" class="contact-section">
  <div class="contact-container">
    <div class="contact-info">
      <h2>Contact Us</h2>
      <p>Send us a message and we’ll get back to you soon!</p>
      <ul>
        <li><strong>Phone:</strong> +91 98765 43210</li>
        <li><strong>Email:</strong> hello@liceria.com</li>
        <li><strong>Address:</strong> 123 Coffee Street, Pune</li>
      </ul>
    </div>

    <form action="" method="POST" class="contact-form">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
      <button type="submit" name="submit">Send Message</button>
    </form>
  </div>
</section>

<?php
if (isset($_POST['submit'])) {
    $db = new Connection();
    $conn = $db->conn;

    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, message) 
            VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Thank you! Your message has been sent.');</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }

    $db->closeConnection();
}
?>

<?php include 'footer.php'; ?>
