<?php
include '../db.php';
//เช็คค่าdelete และลบตาม ID 
if (isset($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM studies WHERE id=" . $_GET['delete']);
    header("Location:index.php");
}

//ดึงข้อมูลมาใช้งาน
$result = mysqli_query($conn, "SELECT studies.*,

/*ดึง name จากตาราง level จากนั้นเปลี่ยนชื่อเป็น level_name */
level.name AS level_name,

/*ดึง name จากตาราง flatforms จากนั้นเปลี่ยนชื่อเป็น platform_name */
platforms.name AS platform_name

/*จากตาราง studies*/
FROM studies

/*JOIN ตาราง level โดย level_id ของตาราง studies จะเท่ากับ id ของตาราง level */
JOIN level ON studies.level_id = level.id

/*JOIN platforms โดย platform_id ของตาราง studies จะเท่ากับ id ของตาราง platforms */
JOIN platforms ON studies.platform_id = platforms.id

/*เรียงข้อมูล created_at ในตาราง studies จากเก่า-ใหม่ */
ORDER BY studies.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../css/index.css">
</head>

<body>
    <div class="admin-container">

        <!-- HEADER -->
        <div class="admin-header">
            <div>
                <h2>ผู้ดูแลระบบ</h2>
                <p>จัดการข้อมูลผูใช้งาน</p>
            </div>
            <a href="add.php">เพิ่มข้อมูล</a>
        </div>

        <!-- TABLE CARD -->
        <div class="card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ชื่อเล่น</th>
                        <th>ชื่อวิชา</th>
                        <th>ระดับการศึกษา</th>
                        <th>เวลานัดหมาย</th>
                        <th>จำนวนสมาชิก</th>
                        <th>แพลตฟอร์ม</th>
                        <th>รายละเอียด</th>
                        <th style="width:180px;"></th>
                    </tr>
                </thead>

                <tbody>
                    <!--loop แสดงข้อมูล-->
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($row['nickname']) ?></strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['subject']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['level_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['study_time']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['study_type']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['platform_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['note']) ?>
                            </td>
                            <td>
                                <!--ส่งค่า edit,id ไปแก้ไขตาม id-->
                                <a href="edit.php?id=<?= $row['id'] ?>">
                                    แก้ไข
                                </a>
                                <!--ส่งค่า delete,id ไปลบตาม id-->
                                <a href="?delete=<?= $row['id'] ?>"
                                    onclick="return confirm('ต้องการลบข้อมูลนี้หรือไม่?')">
                                    ลบข้อมูล
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
    <!--footer-->
    <footer class="site-footer">
        <div class="footer-inner">
            © <?= date('Y') ?> StudyBuddy. All rights reserved.
        </div>
    </footer>
</body>

</html>