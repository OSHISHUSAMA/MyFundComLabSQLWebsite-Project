<?php
require_once 'db.php';
require_once 'common.php';

page_start('Lab 2 — SELECT + WHERE');
echo '<section class="intro"><h2>โจทย์</h2><p>แสดง StdID, Fname และ Lname ของนักศึกษาที่มีรหัสภาควิชา DepID = 406</p></section>';

$sql = "SELECT StdID, Fname, Lname FROM Student WHERE DepID = '406';";

show_table($pdo, $sql);
page_end();
?>
