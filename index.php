<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<h2>Add Student</h2>

<form action="add_student.php" method="POST">
    <input type="text" name="student_name" placeholder="Name" required>
    <input type="text" name="usn" placeholder="USN">
    <input type="text" name="branch" placeholder="Branch">
    <input type="number" name="year" placeholder="Year">
    <input type="text" name="section" placeholder="Section">
    <input type="text" name="phone" placeholder="Phone">
    <input type="text" name="address" placeholder="Address">
    <button type="submit">Add</button>
</form>

<hr>

<h2>Student List</h2>

<table border="1" cellpadding="10">
<tr>
    <!-- <th>ID</th> -->
    <th>Name</th>
    <th>USN</th>
    <th>Branch</th>
    <th>Year</th>
    <th>Section</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM students");

while($row = $result->fetch_assoc()) {
?>
<tr>
    <!-- <td><?= $row['id'] ?></td> -->
    <td><?= $row['student_name'] ?></td>
    <td><?= $row['usn'] ?></td>
    <td><?= $row['branch'] ?></td>
    <td><?= $row['year'] ?></td>
    <td><?= $row['section'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['address'] ?></td>

    <td>
        <button onclick="speakName('<?= $row['student_name'] ?>')">Say Name🔊</button>
        <button onclick='openEditModal(<?= json_encode($row) ?>)'>Edit</button>
        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

<!-- EDIT MODAL -->
<div id="modal" style="display:none; border:1px solid black; padding:20px;">
    <form action="update.php" method="POST">
        <input type="hidden" name="id" id="edit_id">

        <input type="text" name="student_name" id="edit_name" placeholder="Name">
        <input type="text" name="usn" id="edit_usn" placeholder="USN">
        <input type="text" name="branch" id="edit_branch" placeholder="Branch">
        <input type="number" name="year" id="edit_year" placeholder="Year">
        <input type="text" name="section" id="edit_section" placeholder="Section">
        <input type="text" name="phone" id="edit_phone" placeholder="Phone">
        <input type="text" name="address" id="edit_address" placeholder="Address">

        <button type="submit">Update</button>
        <button type="button" onclick="closeModal()">Cancel</button>
    </form>
</div>

<script src="assets/script.js"></script>

</body>
</html>