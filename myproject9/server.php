<?php
$conn = new mysqli("localhost", "root", "", "review");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $comment = $_POST['comment'];
  $review = $_POST['review'];

  if ($review >= 1 && $review <= 5) {
    $stmt = $conn->prepare("INSERT INTO reviews (name, email, comment, review) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $email, $comment, $review);

    if ($stmt->execute()) {
      header("Location: submit.html"); 
      exit();
    } else {
      echo "Error saving review.";
    }

    $stmt->close();
  } else {
    echo "Invalid rating!";
  }
}

$conn->close();
?>
