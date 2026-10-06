<?php
require_once 'db.php';
require_once 'common.php';

page_start('Lab 5 — JOIN Course + Department');
echo '<section class="intro"><h2>โจทย์</h2><p>แสดง CourseID และ CourseName ของภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ โดยเชื่อม Course กับ Department ด้วย FacID และ DepID แล้วกรองด้วย DepName</p><p class="hint">ชื่อภาควิชาใน WHERE ต้องตรงกับข้อมูลจริงในฐานข้อมูล</p></section>';

$sql = "SELECT c.CourseID, c.CourseName FROM Course c JOIN Department d ON c.FacID = d.FacID AND c.DepID = d.DepID WHERE d.DepName = 'ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ';";

show_table($pdo, $sql);
page_end();
?>
