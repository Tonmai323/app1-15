<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>โปรแกรมคำนวณส่วนลดร้านค้า</title>
</head>
<body>

<h2>โปรแกรมคำนวณส่วนลดร้านค้า</h2>

<form method="post">
    ยอดซื้อสินค้า (บาท): <br>
    <input type="number" name="amount" step="0.01" required>
    <br><br>

    สถานะลูกค้า: <br>
    <input type="radio" name="member" value="yes" required> สมาชิก
    <input type="radio" name="member" value="no"> ลูกค้าทั่วไป
    <br><br>

    <button type="submit">คำนวณ</button>
</form>

<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $amount = floatval($_POST["amount"]);
    $isMember = ($_POST["member"] === "yes");

    // ตรวจสอบยอดซื้อ
    if ($amount < 0) {
        echo "<p style='color:red;'>ยอดซื้อไม่สามารถติดลบได้</p>";
        exit;
    }

    $discountRate = 0;
    $level = "ไม่ได้รับส่วนลด";
    $nextLevelAmount = null;
    $nextLevelRate = null;

    // กำหนดระดับส่วนลด
    if ($amount >= 5000) {
        $discountRate = 20;
        $level = "Platinum";
    } elseif ($amount >= 3000) {
        $discountRate = 15;
        $level = "Gold";
        $nextLevelAmount = 5000;
        $nextLevelRate = 20;
    } elseif ($amount >= 1000) {
        $discountRate = 10;
        $level = "Silver";
        $nextLevelAmount = 3000;
        $nextLevelRate = 15;
    } elseif ($amount >= 500) {
        $discountRate = 5;
        $level = "Bronze";
        $nextLevelAmount = 1000;
        $nextLevelRate = 10;
    } else {
        $nextLevelAmount = 500;
        $nextLevelRate = 5;
    }

    // ส่วนลดสมาชิก
    $memberBonus = 0;
    if ($isMember && $amount >= 500) {
        $memberBonus = 5;
    }

    $totalDiscountRate = $discountRate + $memberBonus;
    $discountMoney = $amount * ($totalDiscountRate / 100);
    $netPrice = $amount - $discountMoney;

    // แสดงผล
    echo "<p>ยอดซื้อ: " . number_format($amount, 2) . " บาท</p>";

    if ($discountRate > 0) {
        echo "<p>ได้รับส่วนลดระดับ <b>$level</b> {$discountRate}%</p>";
    } else {
        echo "<p><b>ไม่ได้รับส่วนลด</b></p>";
    }

    if ($memberBonus > 0) {
        echo "<p>ได้รับส่วนลดพิเศษสมาชิก +{$memberBonus}%</p>";
    }

    if ($totalDiscountRate > 0) {
        echo "<p>ส่วนลดรวม {$totalDiscountRate}%</p>";
        echo "<p>ส่วนลดที่ได้รับ: " . number_format($discountMoney, 2) . " บาท</p>";
    }

    echo "<p><b>ราคาที่ต้องจ่าย: " . number_format($netPrice, 2) . " บาท</b></p>";

    // คำแนะนำ
    if ($nextLevelAmount !== null && $amount < $nextLevelAmount) {
        $needMore = $nextLevelAmount - $amount;
        echo "<p style='color:blue;'>แนะนำ: ซื้อเพิ่มอีก "
            . number_format($needMore, 2)
            . " บาท รับส่วนลด {$nextLevelRate}%</p>";
    }
}
?>

</body>
</html>