<?php
require_once 'db.php';
require_once 'common.php';

page_start('Lab 3 — JOIN Student + Faculty');
echo '<section class="intro"><h2>โจทย์</h2><p>แสดง StdID, Fname, Lname และ FacName ของนักศึกษา โดยเชื่อมตาราง Student กับ Faculty ด้วย FacID</p></section>';

$sql = "SELECT s.StdID, s.Fname, s.Lname, f.FacName FROM Student s JOIN Faculty f ON s.FacID = f.FacID;";

show_table($pdo, $sql);
page_end();
?>
