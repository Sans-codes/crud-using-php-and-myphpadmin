<?php
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

<h2>Student List</h2>

<a href="add.php">Add New Student</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

<?php
$sql = "SELECT * FROM students";
$stmt = $conn->prepare($sql);
$stmt->execute();
$students = $stmt->fetchAll();

foreach ($students as $student) {
    echo "<tr>";
    echo "<td>" . $student['id'] . "</td>";
    echo "<td>" . $student['name'] . "</td>";
    echo "<td>" . $student['email'] . "</td>";
    echo "<td>" . $student['course'] . "</td>";
    echo "<td>
            <a href='edit.php?id=".$student['id']."'>Edit</a> | 
            <a href='delete.php?id=".$student['id']."'>Delete</a>
          </td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>
