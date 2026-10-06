<?php
require_once 'db.php';
require_once 'common.php';

page_start('Lab 4 — JOIN Student + GradeStd + Course');
echo '<section class="intro"><h2>โจทย์</h2><p>แสดง StdID, Fname, Lname, CourseID, CourseName, Grade, GSemester และ GYear โดยเชื่อม Student, GradeStd และ Course</p><p class="hint">หมายเหตุ: JOIN ปกติแสดงเฉพาะนักศึกษาที่มีผลการเรียนและรายวิชาตรงกัน หากต้องการรวมผู้ที่ยังไม่มีผลการเรียน ให้พิจารณา LEFT JOIN</p></section>';

$sql = "SELECT s.StdID, s.Fname, s.Lname, c.CourseID, c.CourseName, g.Grade, g.GSemester, g.GYear FROM Student s JOIN GradeStd g ON s.StdID = g.StdID JOIN Course c ON g.CourseID = c.CourseID;";

show_table($pdo, $sql);
page_end();
?>
