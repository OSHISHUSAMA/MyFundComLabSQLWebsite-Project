<?php
require_once 'db.php';
require_once 'common.php';

page_start('Lab 1 — SELECT');
echo '<section class="intro"><h2>โจทย์</h2><p>แสดง StdID, Fname, Lname, FacID และ DepID ของนักศึกษาทุกคน จากตาราง Student</p></section>';

$sql = "SELECT StdID, Fname, Lname, FacID, DepID FROM Student;";

show_table($pdo, $sql);
page_end();
?>
