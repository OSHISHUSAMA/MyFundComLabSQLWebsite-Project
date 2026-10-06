<?php
require_once 'db.php';
require_once 'common.php';

page_start('ตัวอย่าง: แสดงข้อมูลคณะ');
echo '<section class="intro"><h2>ตัวอย่าง SQL</h2><p>แสดงข้อมูลทั้งหมดจากตาราง Faculty</p></section>';

$sql = "SELECT FacID, FacName FROM Faculty;";

show_table($pdo, $sql);
page_end();
?>
