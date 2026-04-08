<?php include 'db.php'; ?>


<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM employees WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){

 $name = $_POST['name'];
 $position = $_POST['position'];
 $rate = $_POST['rate'];
 $days = $_POST['days'];
 $salary = $rate * $days;

 $conn->query("UPDATE employees SET 
  name='$name',
  position='$position',
  rate_per_day='$rate',
  salary='$salary'
  WHERE id=$id");

 header("Location: index.php");

}
?>

<!DOCTYPE html>

<html>

<head>

 <title>Edit Employee</title>
 <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

 <h2>Edit Employee</h2>

 <form method="POST">
  <input type="text" name="name" value="<?= $row['name'] ?>" required>
  <input type="text" name="position" value="<?= $row['position'] ?>" required>
  <input type="number" name="rate" value="<?= $row['rate_per_day'] ?>" required>
  <input type="number" name="days" placeholder="Days Worked" required>
  <button type="submit" name="update">Update</button>
 </form>

 <a href="index.php">← Back</a>

</div>

</body>

</html>

