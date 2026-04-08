<?php include 'db.php'; ?>
<?php
if(isset($_POST['submit'])){

 $name = $_POST['name'];
 $position = $_POST['position'];
 $rate = $_POST['rate'];
 $days = $_POST['days'];
 $salary = $rate * $days;

 $conn->query("INSERT INTO employees (name, position, rate_per_day, salary)
     VALUES ('$name', '$position', '$rate', '$salary')");

 header("Location: index.php");
}

?>

<!DOCTYPE html>

<html>
<head>
 <title>Add Employee</title>
 <link rel="stylesheet" href="style.css">

</head>

<body>
<div class="container">
 <h2>Add Employee</h2>
 <form method="POST">

  <input type="text" name="name" placeholder="Name" required>
  <input type="text" name="position" placeholder="Position" required>
  <input type="number" name="rate" placeholder="Rate per Day" required>
  <input type="number" name="days" placeholder="Days Worked" required>
  <button type="submit" name="submit">Save</button>

 </form>

 <a href="index.php">← Back</a>
</div>
</body>
</html>

