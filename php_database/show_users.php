<?php include 'db_connect_pdo.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>รายชื่อผู้ใช้</h3>
<a href="add_user.php" class="btn btn-primary mb-2">เพิ่มข้อมูล</a>

<table class="table table-bordered">
<tr>
  <th>ID</th>
  <th>ชื่อ</th>
  <th>เพศ</th>
  <th>โทร</th>
  <th>Email</th>
  <th>วันเกิด</th>
  <th>จัดการ</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM users");
while($row = $result->fetch_assoc()){
?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['name'] ?></td>
  <td><?= $row['sex'] ?></td>
  <td><?= $row['phone'] ?></td>
  <td><?= $row['email'] ?></td>
  <td><?= $row['birthday'] ?></td>
  <td>
    <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
    <a href="delete_user.php?id=<?= $row['id'] ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('ลบข้อมูล?')">ลบ</a>
  </td>
</tr>
<?php } ?>

</table>
</body>
</html>

