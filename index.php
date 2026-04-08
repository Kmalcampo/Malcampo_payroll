<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>

<head>
 <title>Payroll System</title>
 <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
 <h2>Payroll System</h2>
 <a href="add.php" class="btn">+ Add Employee</a>

 <table>
  <tr>

   <th>ID</th>
   <th>Name</th>
   <th>Position</th>
   <th>Rate/Day</th>
   <th>Salary</th>
   <th>Actions</th>

  </tr>
  <?php

  $result = $conn->query("SELECT * FROM employees");

  while($row = $result->fetch_assoc()):

  ?>
  <tr>
   <td><?= $row['id'] ?></td>
   <td><?= $row['name'] ?></td>
   <td><?= $row['position'] ?></td>
   <td><?= $row['rate_per_day'] ?></td>
   <td><?= $row['salary'] ?></td>
   <td>
    <a href="edit.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
    <a href="delete.php?id=<?= $row['id'] ?>" class="delete" xx="return confirm('Delete this record?')">Delete</a>
   </td>
  </tr>
  <?php endwhile; ?>
 </table>

</div>

</body>

</html>