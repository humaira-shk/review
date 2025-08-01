<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Review Showcase</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f5f7fa;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    .review-container {
      max-width: 800px;
      margin: auto;
    }

    .review-card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      padding: 20px;
      margin-bottom: 20px;
      transition: 0.3s;
    }

    .review-card:hover {
      transform: scale(1.01);
    }

    .review-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }

    .review-name {
      font-weight: bold;
      font-size: 18px;
      color: #2c3e50;
    }

    .review-email {
      font-size: 14px;
      color: #7f8c8d;
    }

    .review-comment {
      margin-top: 10px;
      font-size: 16px;
      color: #34495e;
      line-height: 1.5;
    }

    .review-stars {
      margin-top: 12px;
      color: #f1c40f;
      font-size: 18px;
    }
  </style>
</head>
<body>

  <h1>User Reviews</h1>
  <div class="review-container">

    <!-- Review 1 -->
    







<?php

$conn = mysqli_connect("localhost","root","","review");
$sql = "Select * from reviews";
$result = $conn->query(query: $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Reviews</title>
</head>
<body>
    <?php

    if($result->num_rows > 0){
        
        while($row = $result->fetch_assoc()){
            ?>

<div class="review-card">
      <div class="review-header">
        <div class="review-name"><?php echo $row["name"]?></div>
        <div class="review-email"><?php echo $row["email"]?></div>
      </div>
      <div class="review-comment">
        <?php echo $row["comment"]?>
      </div>
      <div class="review-stars">
        <?php 
        for ($i=0; $i < (int) $row["review"]; $i++) { 
            echo "⭐";
        }

        ?>
      </div>
    </div>

<?php
        }
    }
    else{
        echo "<center><h1>No registrations yet!</h1></center>";
    }



?>
  </div>
</body>
</html>