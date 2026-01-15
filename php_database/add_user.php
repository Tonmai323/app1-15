<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มผู้ใช้</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>เพิ่มผู้ใช้</h3>

<form action="insert_user.php" method="post">
  <div class="mb-3">
    <label>ชื่อ</label>
    <input type="text" name="name" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>เพศ</label>
    <select name="sex" class="form-control">
      <option value="ชาย">ชาย</option>
      <option value="หญิง">หญิง</option>
    </select>
  </div>

  <div class="mb-3">
    <label>เบอร์โทร</label>
    <input type="text" name="phone" class="form-control">
  </div>

  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control">
  </div>

  <div class="mb-3">
    <label>วันเกิด</label>
    <input type="date" name="birthday" class="form-control">
  </div>

  <button type="submit" class="btn btn-success">บันทึก</button>
</form>

</body>
</html>
