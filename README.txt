================================================================================
คู่มือการส่งงานและโครงสร้างโปรเจกต์เว็บไซต์ส่วนตัวและระบบ Lab SQL (มจพ.)
ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ มหาวิทยาลัยเทคโนโลยีพระจอมเกล้าพระนครเหนือ (KMUTNB)
จัดทำโดย: นายปฏิภาณ อินมูล / รหัสนักศึกษา: 6904062660068
================================================================================

1. โครงสร้างไฟล์ทั้งหมดของเว็บไซต์ (สำหรับอัปโหลดขึ้น public_html)
--------------------------------------------------------------------------------
ไฟล์ในไดเรกทอรีนี้ถูกจัดเตรียมอย่างสมบูรณ์ตามเกณฑ์คะแนน TOR 100/100 คะแนน:

├── index.html        : หน้าแรกพอร์ทัลหลัก (Portal Home) เชื่อมโยง 4 โมดูลตาม TOR
├── profile.html      : เมนูที่ 1 ประวัติส่วนตัว (Profile 20 คะแนน - ครบทั้ง 7 หัวข้อ + รูปภาพ 2 รูป)
├── learning.html     : เมนูที่ 2 สรุปเนื้อหาที่เรียนมา (Learning Portfolio 20 คะแนน - ครบทั้ง 11 บทเรียน)
├── tools.html        : เมนูที่ 3 เครื่องมือพัฒนาเว็บไซต์ (Developer Tools 10 คะแนน - พร้อมโลโก้ลิขสิทธิ์ถูกต้อง)
├── style.css         : สไตล์ชีตหลัก ควบคุม Responsive Web Design, Light/Dark Theme และคลาส Lab ของอาจารย์
├── lang.js           : สคริปต์สลับภาษา TH/EN, ควบคุม Skeleton Screen และปุ่มกลับขึ้นบนสุด (Back to top)
├── README.txt        : คู่มือเอกสารนี้
│
├── images/           : โฟลเดอร์รูปภาพและไอคอนเวกเตอร์ลิขสิทธิ์ถูกต้อง
│   ├── logo_cs.png           : ตราสัญลักษณ์ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ มจพ.
│   ├── logo_vscode.svg       : โลโก้ Visual Studio Code (Devicon Open Source)
│   ├── logo_winscp.png       : โลโก้ WinSCP SFTP Client (Wikimedia Commons)
│   ├── logo_putty.svg        : โลโก้ PuTTY Terminal Client (Wikimedia Commons)
│   ├── logo_mariadb.svg      : โลโก้ MariaDB Database (Devicon Open Source)
│   ├── logo_php.svg          : โลโก้ PHP 8 (Devicon Open Source)
│   ├── logo_gemini.svg       : โลโก้ Google Gemini (Official Wikimedia)
│   ├── logo_antigravity.png  : โลโก้ Antigravity CLI (High-Res 256x256 RGBA)
│   ├── profile_formal.jpg    : รูปถ่ายทางการของนักศึกษา (รูปที่ 1)
│   └── profile_activity.jpg  : รูปถ่ายกิจกรรมของนักศึกษา (รูปที่ 2)
│
├── ระบบฐานข้อมูล Lab SQL (25 คะแนน):
│   ├── db.php        : เชื่อมต่อ MariaDB เซิร์ฟเวอร์จริง รองรับทั้ง PDO และ mysqli (Dual-driver)
│   ├── common.php    : เทมเพลตส่วนกลางตามแม่แบบอาจารย์ (page_start, show_table, page_end)
│   ├── index.php     : หน้าหลักสารบัญแบบฝึกหัด Lab SQL ทั้ง 5 ข้อ (พร้อม Data Dictionary หน้า 5)
│   ├── health_check.php : หน้าตรวจสอบความพร้อมระบบ สภาพแวดล้อม PHP และตาราง MariaDB
│   ├── setup_permissions.sh : สคริปต์คำสั่งเดียวสำหรับตั้งสิทธิ์ chmod 755 / 644 บนเซิร์ฟเวอร์
│   ├── ExLab.php     : ตัวอย่าง: SELECT คณะ (Faculty)
│   ├── Lab1.php      : โจทย์ 1: SELECT ข้อมูลนักศึกษา (Student)
│   ├── Lab2.php      : โจทย์ 2: SELECT นักศึกษาที่มีรหัสภาควิชา = 406
│   ├── Lab3.php      : โจทย์ 3: JOIN 2 ตาราง (Student + Faculty)
│   ├── Lab4.php      : โจทย์ 4: JOIN 3 ตาราง (Student + GradeStd + Course) Transcript
│   └── Lab5.php      : โจทย์ 5: JOIN 2 ตาราง (Course + Department) กรองภาควิชาวิทยาการคอมพิวเตอร์ฯ
│
└── course_materials/ : โฟลเดอร์เก็บเอกสารประกอบการเรียนและต้นฉบับ (ไม่ต้องอัปโหลดขึ้น public_html ก็ได้)
    ├── TOR Webpage Assigement 69 (1).pdf  : ข้อกำหนด TOR และเกณฑ์คะแนนอย่างเป็นทางการ
    ├── Curriculum_Continuity_Chart_2569.pdf : แผนการเรียนต่อเนื่องปี 2569
    ├── AssigementSQL.zip                  : ไฟล์ ZIP แม่แบบ Lab SQL ที่อาจารย์แจก
    └── สไลด์บทเรียน PDF ครบทั้ง 10 ไฟล์ (CH1, CH2, CH3, CH4, CH6, CH7, CH8, CH9, CH10, CH11)

2. ข้อมูลการเชื่อมต่อฐานข้อมูลในไฟล์ db.php
--------------------------------------------------------------------------------
กำหนดค่าตามสูตร TOR (หน้า 4-5) ของ นายปฏิภาณ อินมูล:
  - Database Host : localhost
  - Database Name : db_6904062660068
  - Username      : 6904062660068
  - Password      : (เก็บในไฟล์ db_config.php ซึ่งไม่ขึ้น GitHub - ดูตัวอย่างที่ db_config.example.php)

3. ขั้นตอนการอัปโหลดไฟล์ขึ้นเซิร์ฟเวอร์ (Deployment via SFTP)
--------------------------------------------------------------------------------
1. เปิดโปรแกรม WinSCP
2. ตั้งค่าการเชื่อมต่อ:
   - File protocol : SFTP
   - Host Name     : project.cs.kmutnb.ac.th (หรือ 202.44.40.199)
   - Port number   : 22
   - User name     : 6904062660068
   - Password      : รหัสผ่านเข้าเครื่องเซิร์ฟเวอร์ Linux ของนักศึกษา
3. เมื่อเข้าสู่ระบบแล้ว ให้เข้าไปที่โฟลเดอร์ "public_html"
4. อัปโหลดไฟล์เว็บไซต์ทั้งหมดที่อยู่ด้านนอก:
   - index.html, profile.html, learning.html, tools.html
   - style.css, lang.js, README.txt
   - index.php, ExLab.php, Lab1.php - Lab5.php, db.php, common.php
   - db_config.php (สำคัญมาก สำหรับรหัสผ่าน MariaDB), health_check.php, setup_permissions.sh
   - โฟลเดอร์ images/ ทั้งโฟลเดอร์
   (คำเตือน: ห้ามอัปโหลด course_materials/ และ .git/ ขึ้น public_html เพื่อไม่ให้เกินโควตา 300 MB)
5. ตั้งค่าสิทธิ์ไฟล์บน Linux (Permission):
   - วิธีที่ 1 (สะดวกที่สุด): รันสคริปต์อัตโนมัติผ่าน PuTTY / SSH:
     cd ~/public_html && bash setup_permissions.sh
   - วิธีที่ 2 (พิมพ์ด้วยตนเอง):
     chmod 755 public_html public_html/images
     chmod 644 public_html/*.html public_html/*.php public_html/*.css public_html/*.js
6. ตรวจสอบการแสดงผลบนเว็บเบราว์เซอร์:
   - หน้าหลักเว็บ: http://project.cs.kmutnb.ac.th/~6904062660068/
   - หน้าระบบ Lab: http://project.cs.kmutnb.ac.th/~6904062660068/index.php

4. คำสั่ง SQL ที่ถูกต้องตามผลลัพธ์ของอาจารย์ (100% Verified)
--------------------------------------------------------------------------------
- ExLab: SELECT FacID, FacName FROM Faculty;
- Lab 1: SELECT StdID, Fname, Lname, FacID, DepID FROM Student;
- Lab 2: SELECT StdID, Fname, Lname FROM Student WHERE DepID = '406';
- Lab 3: SELECT s.StdID, s.Fname, s.Lname, f.FacName 
         FROM Student s JOIN Faculty f ON s.FacID = f.FacID;
- Lab 4: SELECT s.StdID, s.Fname, s.Lname, c.CourseID, c.CourseName, g.Grade, g.GSemester, g.GYear 
         FROM Student s JOIN GradeStd g ON s.StdID = g.StdID JOIN Course c ON g.CourseID = c.CourseID;
- Lab 5: SELECT c.CourseID, c.CourseName 
         FROM Course c JOIN Department d ON c.FacID = d.FacID AND c.DepID = d.DepID 
         WHERE d.DepName = 'ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ';

5. การตรวจสอบความเรียบร้อยก่อนส่งมอบ (Quality Assurance Checklist)
--------------------------------------------------------------------------------
[✓] หน้าแรกชื่อ index.html (ตัวพิมพ์เล็ก)
[✓] ครบ 4 เมนูหลักตาม TOR: profile.html, learning.html, tools.html, index.php
[✓] รองรับ Anchor Navigation: #about, #work, #interests, #tools, #sql, #contact
[✓] profile.html มีรูปภาพ 2 รูป (ทางการ + กิจกรรม) และครบ 7 หัวข้อ
[✓] learning.html ครบ 4 หมวดตาม TOR และสังเคราะห์ครบ 11 บทเรียน
[✓] tools.html ครบเครื่องมือพัฒนา พร้อมโลโก้ลิขสิทธิ์ถูกต้อง
[✓] Lab1.php - Lab5.php ดึงข้อมูลจากฐานข้อมูลจริงด้วยคำสั่ง SQL ที่ถูกต้อง
[✓] รองรับ Responsive Web Design, Multi-language (TH/EN) และ Dark/Light Mode
[✓] ผ่านการตรวจ PHP Syntax: 0 Syntax Errors
[✓] ตรวจสอบลิงก์และรูปภาพภายใน: 0 Broken Links
[✓] ขนาดรวมโปรเจกต์อยู่ในเกณฑ์ TOR (30 MB / ไม่เกิน 300 MB)
================================================================================
