<div align="center">

# 🎓 KMUTNB Student Portfolio & SQL Lab

**เว็บไซต์ส่วนตัวและระบบ Lab SQL — ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ มจพ.**

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-003545?logo=mariadb&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/Vanilla_JS-F7DF1E?logo=javascript&logoColor=black)

*จัดทำโดย* **นายปฏิภาณ อินมูล** · *รหัสนักศึกษา* `6904062660068`

</div>

---

## ✨ ภาพรวมโปรเจกต์

พอร์ตโฟลิโอนักศึกษาที่ประกอบด้วย 4 โมดูลตามข้อกำหนด TOR พร้อมระบบแสดงผลแบบฝึกหัด SQL ที่เชื่อมต่อฐานข้อมูล MariaDB จริง

| โมดูล | ไฟล์ | คำอธิบาย |
| :--- | :--- | :--- |
| 🏠 หน้าแรก | [`index.html`](index.html) | พอร์ทัลหลัก เชื่อมโยงทุกโมดูล |
| 👤 ประวัติส่วนตัว | [`profile.html`](profile.html) | ข้อมูลนักศึกษาและรูปภาพ |
| 📚 สรุปบทเรียน | [`learning.html`](learning.html) | สรุปเนื้อหาที่เรียนครบทั้ง 11 บท |
| 🛠️ เครื่องมือพัฒนา | [`tools.html`](tools.html) | เครื่องมือที่ใช้พัฒนาและติดตั้งเว็บไซต์ |
| 🗄️ Lab SQL | [`index.php`](index.php) | แบบฝึกหัด SQL 5 ข้อ + ตรวจสอบระบบ |

## 🎨 จุดเด่น

- 🌗 **ธีม Light / Dark / System** ซิงค์ตามอุปกรณ์อัตโนมัติ
- 🪟 **Reflex Glass** ดีไซน์กระจกโปร่งแสง ปรับความโปร่งได้ 25–100%
- 🌐 **สองภาษา TH / EN** สลับได้ทันที
- 📱 **Responsive** รองรับมือถือ แท็บเล็ต และจอแนวตั้ง
- ♿ **Accessibility** มี focus ring สำหรับคีย์บอร์ดและรองรับ `prefers-reduced-motion`
- ⚡ **Skeleton Loading** ให้ประสบการณ์โหลดหน้าที่ลื่นไหล

## 🧰 เทคโนโลยีที่ใช้

- **Frontend:** HTML5, CSS3, Vanilla JavaScript (ไม่ใช้ Framework)
- **Backend:** PHP 8 (mysqli / PDO)
- **Database:** MariaDB
- **Server:** CentOS Stream 9 (`project.cs.kmutnb.ac.th`)

## 📁 โครงสร้างโปรเจกต์

```text
.
├── index.html            # หน้าแรก (Portal)
├── profile.html          # ประวัติส่วนตัว
├── learning.html         # สรุปบทเรียน 11 บท
├── tools.html            # เครื่องมือพัฒนา
├── style.css             # สไตล์ชีตหลัก (Theme, Responsive, Lab)
├── lang.js               # สลับภาษา, ธีม, Reflex Glass, Back to top
│
├── index.php             # สารบัญ Lab SQL + Data Dictionary
├── ExLab.php, Lab1-5.php # แบบฝึกหัด SQL
├── common.php            # เทมเพลตส่วนกลางของหน้า Lab
├── db.php                # การเชื่อมต่อฐานข้อมูล
├── health_check.php      # ตรวจสอบความพร้อมระบบ
├── setup_permissions.sh  # ตั้งสิทธิ์ไฟล์บนเซิร์ฟเวอร์
│
├── images/               # โลโก้และรูปภาพ
└── course_materials/     # เอกสารประกอบการเรียน
```

## 🧪 แบบฝึกหัด SQL

| ข้อ | ไฟล์ | โจทย์ |
| :---: | :--- | :--- |
| Ex | `ExLab.php` | `SELECT` ข้อมูลคณะ (Faculty) |
| 1 | `Lab1.php` | `SELECT` ข้อมูลนักศึกษา (Student) |
| 2 | `Lab2.php` | นักศึกษาที่มีรหัสภาควิชา = `406` |
| 3 | `Lab3.php` | `JOIN` Student + Faculty |
| 4 | `Lab4.php` | `JOIN` 3 ตาราง Student + GradeStd + Course (Transcript) |
| 5 | `Lab5.php` | `JOIN` Course + Department กรองภาควิชาวิทยาการคอมพิวเตอร์ฯ |

<details>
<summary>ดูตัวอย่างคำสั่ง SQL (Lab 3)</summary>

```sql
SELECT s.StdID, s.Fname, s.Lname, f.FacName
FROM Student s
JOIN Faculty f ON s.FacID = f.FacID;
```

</details>

## 🚀 การรันและติดตั้ง

### รันในเครื่อง

```bash
php -S localhost:8000
```

จากนั้นเปิด <http://localhost:8000> (หน้า Lab SQL ต้องมีฐานข้อมูล MariaDB ตามที่ตั้งค่าใน `db.php`)

### อัปโหลดขึ้นเซิร์ฟเวอร์

1. เชื่อมต่อ SFTP ด้วย WinSCP ไปที่ `project.cs.kmutnb.ac.th` พอร์ต `22`
2. อัปโหลดไฟล์เว็บทั้งหมดไปที่โฟลเดอร์ `public_html` (รวมถึง `db_config.php` แต่ไม่ต้องอัปโหลด `course_materials/` และ `.git/` เพื่อรักษาโควตา 300 MB)
3. ตั้งสิทธิ์ไฟล์ผ่าน SSH:

   ```bash
   cd ~/public_html && bash setup_permissions.sh
   ```

> [!NOTE]
> รายละเอียดเต็ม รวมถึงขั้นตอนการส่งงานตาม TOR อยู่ในไฟล์ [`README.txt`](README.txt)

## 🔒 หมายเหตุด้านความปลอดภัย

รหัสผ่านฐานข้อมูลถูกแยกไว้ในไฟล์ `db_config.php` ซึ่งอยู่ใน `.gitignore` จึงไม่ถูกอัปโหลดขึ้น GitHub

1. คัดลอก [`db_config.example.php`](db_config.example.php) เป็น `db_config.php`
2. ใส่รหัสผ่านฐานข้อมูลจริง
3. อัปโหลด `db_config.php` ขึ้นเซิร์ฟเวอร์เองผ่าน WinSCP ควบคู่กับ `db.php`

---

<div align="center">

นายปฏิภาณ อินมูล at **KMUTNB** · ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ

</div>
