<?php
include '../db.php';
//รับค่า id มา เก็บไว้ในตัวแปร $id
$id = $_GET['id'];

//เช็คค่าupdate จากปุ่ม ตกลง
if (isset($_POST['update'])) {
    mysqli_query($conn,
    /*UPDATEข้อมูลตาราง studies ตาม SET ที่กำหนด โดยรับค่ามาจาก form */"
        UPDATE studies SET
        nickname='$_POST[nickname]',
        subject='$_POST[subject]',
        level_id='$_POST[level_id]',
        study_time='$_POST[study_time]',
        study_type='$_POST[study_type]',
        platform_id='$_POST[platform_id]',
        note='$_POST[note]'
        WHERE id=$id
    ");
    header("Location:index.php");

}
//ดึงข้อมูลทั้งหมดของตาราง studies โดยเงื่อนไข id ต้องเท่ากับค่า id ที่รับมา
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM studies WHERE id=$id"));

?>
<!DOCTYPE html>
<link rel="stylesheet" href="../css/index.css">
<div class="form-page">
    <form method="post" class="form-card">
        <h2>แก้ไขข้อมูล</h2>

        <input name="nickname" placeholder="ชื่อเล่น" value="<?= $row['nickname'] ?>">
        <input name="subject" placeholder="ชื่อวิชา" value="<?= $row['subject'] ?>">

        <select name="level_id">
            <option value="">เลือกระดับการศึกษา</option>
            <?php $levels = mysqli_query($conn, "SELECT * FROM level");

            //loop แสดงข่อมูล
            while ($l = mysqli_fetch_assoc($levels)) {
                ?>
                <option value="<?= $l['id'] ?>" <?= $l['id'] == $row['level_id'] ? 'selected' : '' ?>>
                    <?= $l['name'] ?>
                </option>
            <?php } ?>
        </select>

        <input name="study_time" placeholder="เวลานัดหมาย" value="<?= $row['study_time'] ?>">
        <input name="study_type" placeholder="จำนวนสมาชิก" value="<?= $row['study_type'] ?>">

        <select name="platform_id">
            <option value="">เลือกแพลตฟอร์ม</option>
            <?php

            //loop แสดงข่อมูล
            $platforms = mysqli_query($conn, "SELECT * FROM platforms");
            while ($l = mysqli_fetch_assoc($platforms)) {
                ?>
                <option value="<?= $l['id'] ?>" <?= $l['id'] == $row['platform_id'] ? 'selected' : '' ?>>
                    <?= $l['name'] ?>
                </option>
            <?php } ?>
        </select>

        <textarea name="note" placeholder="รายละเอียด"><?= $row['note'] ?></textarea>

        <!--ส่งค่า update -->
        <button name="update">ตกลง</button>

    </form>
</div>