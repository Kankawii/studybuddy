<?php
include '../db.php';
//รับคำสั่ง sql เลือกข้อมูลทั้งหมดจากตาราง level มา เก็บไว้ในตัวแปร $levels
$levels = mysqli_query($conn, "SELECT * FROM level");

//รับคำสั่ง sql เลือกข้อมูลทั้งหมดจากตาราง platforms มา เก็บไว้ในตัวแปร $platforms
$platforms = mysqli_query($conn, "SELECT * FROM platforms");

//เช็คค่า SAVE 
if (isset($_POST['save'])) {
    mysqli_query($conn,
        /*เพิ่มข้อมูลใหม่ลงในตาราง studies */"
        INSERT INTO studies(nickname,subject,level_id,study_time,study_type,platform_id,note)
        VALUES(
        '$_POST[nickname]','$_POST[subject]','$_POST[level_id]',
        '$_POST[study_time]','$_POST[study_type]','$_POST[platform_id]',
        '$_POST[note]'
        )
    ");
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<link rel="stylesheet" href="../css/index.css">
<div class="form-page">
    <form method="post" class="form-card">
        <h2>เพิ่มข้อมูล</h2>

        <input name="nickname" placeholder="ชื่อเล่น" required>
        <input name="subject" placeholder="ชื่อวิชา" required>
        <select name="level_id" required>
            <option value="">เลือกระดับการศึกษา</option>

            <!-- loop แสดงข้อมูล-->
            <?php while ($row = mysqli_fetch_assoc($levels)) { ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['name']; ?>
                </option>
            <?php } ?>

        </select>
        <input name="study_time" placeholder="เวลานัดหมาย" required>
        <input name="study_type" type="number" placeholder="จำนวนสมาชิก" required>

        <select name="platform_id" required>
            <option value="">เลือกแพลตฟอร์ม</option>

            <!-- loop แสดงข้อมูล-->
            <?php while ($p = mysqli_fetch_assoc($platforms)) { ?>
                <option value="<?php echo $p['id']; ?>">
                    <?php echo $p['name']; ?>
                </option>
            <?php } ?>
        </select>
        
        <textarea name="note" placeholder="รายละเอียด"></textarea>

        <!--ส่งค่า save -->
        <button name="save">ตกลง</button>
    </form>
</div>