<?php
/* ===============================
   CONNECT DATABASE (PDO)
   =============================== */
$host = "localhost";
$dbname = "db_it67";
$user = "root";
$pass = "";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ : " . $e->getMessage());
}

$self = $_SERVER['PHP_SELF'];

/* ===============================
   DELETE
   =============================== */
if (isset($_GET['delete_id'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute([':id' => $_GET['delete_id']]);
    header("Location: $self");
    exit;
}

/* ===============================
   EDIT DATA
   =============================== */
$editData = null;
if (isset($_GET['edit_id'])) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([':id' => $_GET['edit_id']]);
    $editData = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ===============================
   INSERT / UPDATE
   =============================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = [
        ':name'     => $_POST['name'],
        ':sex'      => $_POST['sex'],
        ':phone'    => $_POST['phone'],
        ':email'    => $_POST['email'],
        ':birthday' => $_POST['birthday']
    ];

    if (!empty($_POST['id'])) {
        // UPDATE
        $data[':id'] = $_POST['id'];
        $sql = "UPDATE users SET
                name=:name,
                sex=:sex,
                phone=:phone,
                email=:email,
                birthday=:birthday
                WHERE id=:id";
    } else {
        // INSERT
        $sql = "INSERT INTO users (name, sex, phone, email, birthday)
                VALUES (:name,:sex,:phone,:email,:birthday)";
    }

    $stmt = $conn->prepare($sql);
    $stmt->execute($data);

    header("Location: $self");
    exit;
}

/* ===============================
   SELECT ALL
   =============================== */
$stmt = $conn->prepare("SELECT * FROM users ORDER BY id DESC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>users_pdo.php</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h2 class="text-center mb-4">ระบบจัดการผู้ใช้ (PDO | ไฟล์เดียว)</h2>

<!-- ===============================
     TABLE
     =============================== -->
<div class="card shadow mb-4">
  <div class="card-header bg-primary text-white">รายชื่อผู้ใช้</div>
  <div class="card-body table-responsive">
    <table class="table table-bordered align-middle text-center">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>ชื่อ</th>
          <th>เพศ</th>
          <th>โทร</th>
          <th>Email</th>
          <th>วันเกิด</th>
          <th>จัดการ</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($users as $row) { ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['name'] ?></td>
          <td><?= $row['sex'] ?></td>
          <td><?= $row['phone'] ?></td>
          <td><?= $row['email'] ?></td>
          <td><?= $row['birthday'] ?></td>
          <td>
            <a href="<?= $self ?>?edit_id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
            <a href="<?= $self ?>?delete_id=<?= $row['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('ยืนยันการลบข้อมูล?')">
               ลบ
            </a>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ===============================
     FORM
     =============================== -->
<div class="card shadow">
  <div class="card-header <?= $editData ? 'bg-warning' : 'bg-success' ?> text-white">
    <?= $editData ? 'แก้ไขข้อมูลผู้ใช้' : 'เพิ่มผู้ใช้ใหม่' ?>
  </div>

  <div class="card-body">
    <form method="post">
      <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>ชื่อ</label>
          <input type="text" name="name" class="form-control"
                 value="<?= $editData['name'] ?? '' ?>" required>
        </div>

        <div class="col-md-6 mb-3">
          <label>เพศ</label><br>
          <input type="radio" name="sex" value="ชาย"
            <?= (isset($editData) && $editData['sex']=='ชาย')?'checked':'' ?> required> ชาย
          <input type="radio" name="sex" value="หญิง"
            <?= (isset($editData) && $editData['sex']=='หญิง')?'checked':'' ?>> หญิง
        </div>

        <div class="col-md-6 mb-3">
          <label>เบอร์โทร</label>
          <input type="text" name="phone" class="form-control"
                 value="<?= $editData['phone'] ?? '' ?>" required>
        </div>

        <div class="col-md-6 mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control"
                 value="<?= $editData['email'] ?? '' ?>" required>
        </div>

        <div class="col-md-6 mb-3">
          <label>วันเกิด</label>
          <input type="date" name="birthday" class="form-control"
                 value="<?= $editData['birthday'] ?? '' ?>" required>
        </div>
      </div>

      <button class="btn <?= $editData ? 'btn-warning' : 'btn-success' ?>">
        <?= $editData ? 'อัปเดตข้อมูล' : 'บันทึกข้อมูล' ?>
      </button>

      <?php if ($editData) { ?>
        <a href="<?= $self ?>" class="btn btn-secondary">ยกเลิก</a>
      <?php } ?>
    </form>
  </div>
</div>

</div>
</body>
</html>
