<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>โปรแกรมแยกส่วนของชื่อ สกุล</title>
    <style>
        body { font-family: Tahoma; }
        .container { width: 700px; margin: auto; }
        label { display: inline-block; width: 120px; }
        input[type=text] { width: 400px; padding: 5px; }
        .small { width: 250px; }
        button { padding: 6px 12px; }
    </style>
</head>
<body>

<div class="container">
    <h2 style="text-align:center;">โปรแกรมแยกส่วนของชื่อ สกุล</h2>

    <form method="post">
        <p>
            <label>ชื่อสกุลแบบเต็ม</label>
            <input type="text" name="fullname" required>
            <button type="submit">แยกชื่อ-สกุล</button>
        </p>
    </form>

<?php
function splitThaiName($fullname)
{
    $fullname = trim(preg_replace('/\s+/', ' ', $fullname));

    $prefixList = [
        'ร้อยตำรวจตรี', 'ร้อยตำรวจโท', 'ร้อยตำรวจเอก',
        'เด็กชาย', 'เด็กหญิง',
        'นาย', 'นาง', 'นางสาว',
        'ด.ช.', 'ด.ญ.', 'น.ส.',
        'ร.ต.ต.', 'ด.ต.',
        'มรว.', 'ม.ร.ว.',
        'ผศ.', 'ดร.'
    ];

    $prefix = '';
    foreach ($prefixList as $p) {
        if (mb_strpos($fullname, $p) === 0) {
            $prefix = $p;
            $fullname = trim(mb_substr($fullname, mb_strlen($p)));
            break;
        }
    }

    $parts = explode(' ', $fullname);
    $name = $parts[0] ?? '';
    $surname = count($parts) > 1 ? implode(' ', array_slice($parts, 1)) : '';

    return [$prefix, $name, $surname];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    [$prefix, $name, $surname] = splitThaiName($_POST['fullname']);
?>
    <p>
        <label>คำนำหน้า</label>
        <input type="text" class="small" value="<?= htmlspecialchars($prefix) ?>">
    </p>
    <p>
        <label>ชื่อ</label>
        <input type="text" class="small" value="<?= htmlspecialchars($name) ?>">
    </p>
    <p>
        <label>สกุล</label>
        <input type="text" class="small" value="<?= htmlspecialchars($surname) ?>">
    </p>
<?php } ?>

</div>
</body>
</html>