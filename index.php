<?php
// ==============================================================================
// index.php : หน้าหลักแสดงเมนูเพื่อเรียก Lab คำสั่ง SQL ทั้ง 5 ข้อ
// ตามแม่แบบ AssigementSQL.zip และข้อกำหนด TOR project.cs.kmutnb.ac.th
// ==============================================================================

require_once 'db.php';
require_once 'common.php';

page_start('แบบฝึกปฏิบัติ SQL จำนวน 5 ข้อ');
?>

<section class="intro">
  <h2>คำแนะนำ</h2>
  <p>แก้ไขข้อมูลเชื่อมต่อฐานข้อมูลใน <code>db.php</code> จากนั้นเปิด Lab แต่ละข้อและแก้เฉพาะข้อความ SQL ในตัวแปร <code>$sql</code> แล้วบันทึกไฟล์และรีเฟรชหน้าเว็บ</p>
</section>

<!-- Connection Status Info Box (macOS Window + Reflex Glass) -->
<div class="macos-window reflex-glass liquid-glass" style="margin-bottom: 1.5rem;">
  <div class="macos-titlebar" style="padding: 0.5rem 0.9rem;">
    <div class="macos-traffic-lights" aria-label="macOS Window Controls">
      <span class="macos-dot macos-dot-close" title="Close"></span>
      <span class="macos-dot macos-dot-minimize" title="Minimize"></span>
      <span class="macos-dot macos-dot-maximize" title="Zoom"></span>
    </div>
    <div class="macos-title" style="font-size: 0.72rem;">
      <span>mariadb@project.cs.kmutnb.ac.th (port 3306)</span>
    </div>
    <div style="font-size: 0.7rem; font-family: var(--font-mono); color: var(--text-dim);">
      UTF8MB4
    </div>
  </div>
  <div style="padding: 1rem 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem; position: relative; z-index: 2;">
    <div>
      <div style="font-size: 0.725rem; color: var(--text-dim, #64748b); text-transform: uppercase; font-weight: 700; letter-spacing: 0.05em; font-family: var(--font-mono, monospace);">
        DATABASE CONNECTION PROFILE &bull; MARIADB
      </div>
      <div style="font-size: 0.925rem; font-weight: 600; color: var(--text-main, #0f172a); margin-top: 0.2rem;">
        Host: <code><?php echo htmlspecialchars($servername); ?></code> &bull; 
        Database: <code><?php echo htmlspecialchars($dbname); ?></code> &bull; 
        User: <code><?php echo htmlspecialchars($username); ?></code>
      </div>
    </div>
    <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
      <?php if ($db_connected): ?>
        <span class="summary" style="margin-bottom: 0;">● เชื่อมต่อ MariaDB สำเร็จ</span>
      <?php else: ?>
        <span class="summary" style="margin-bottom: 0; background: #fef3c7; color: #92400e;">○ โหมดจำลอง / รออัปโหลดขึ้นเซิร์ฟเวอร์จริง</span>
      <?php endif; ?>
      
      <a href="health_check.php" class="btn btn-secondary btn-sm" style="padding: 6px 12px; font-size: 0.825rem; text-decoration: none; border-radius: 8px;">
        🔍 ตรวจสอบความพร้อมระบบ (Health Check) →
      </a>
    </div>
  </div>
</div>

<div class="cards">
<?php
$items = [
  ['ExLab.php', 'ตัวอย่าง', 'SELECT ข้อมูลจากตาราง Faculty'],
  ['Lab1.php', 'Lab 1 · SELECT', 'แสดง StdID, Fname, Lname, FacID, DepID จาก Student'],
  ['Lab2.php', 'Lab 2 · SELECT + WHERE', 'แสดง StdID, Fname, Lname ของนักศึกษาที่ DepID = 406'],
  ['Lab3.php', 'Lab 3 · JOIN 2 ตาราง', 'แสดง StdID, Fname, Lname, FacName จาก Student + Faculty'],
  ['Lab4.php', 'Lab 4 · JOIN 3 ตาราง', 'แสดงผลการเรียนจาก Student + GradeStd + Course'],
  ['Lab5.php', 'Lab 5 · JOIN 2 ตาราง', 'แสดง CourseID, CourseName ของภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ']
];

foreach ($items as [$file, $name, $detail]) {
  echo '<a class="lab-card" href="' . htmlspecialchars($file, ENT_QUOTES, 'UTF-8') . '">';
  echo '<strong>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</strong>';
  echo '<span>' . htmlspecialchars($detail, ENT_QUOTES, 'UTF-8') . '</span>';
  echo '<b>เปิดแบบฝึก →</b>';
  echo '</a>';
}
?>
</div>

<!-- Database Schema & Data Dictionary (ตามข้อกำหนด TOR หน้า 5) -->
<section style="margin-top: 2.25rem;">
  <details open style="background: var(--bg-surface-elevated, #f8fafc); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 14px; padding: 1.25rem;">
    <summary style="font-size: 1.05rem; font-weight: 700; color: var(--text-main, #0f172a); cursor: pointer; user-select: none; display: flex; align-items: center; justify-content: space-between;">
      <span>📋 โครงสร้างพจนานุกรมข้อมูล (Database Schema &amp; Data Dictionary - TOR หน้า 5)</span>
      <span style="font-size: 0.8rem; font-weight: normal; color: var(--text-muted, #64748b);">คลิกเพื่อพับ/ขยาย</span>
    </summary>
    
    <p style="font-size: 0.875rem; color: var(--text-muted, #64748b); margin: 0.75rem 0 1.25rem 0; line-height: 1.6;">
      ตารางฐานข้อมูลเชิงสัมพันธ์ทั้ง 5 ตารางที่อาจารย์จัดเตรียมไว้ใน MariaDB สำหรับการทำแบบฝึกหัด Lab SQL:
    </p>

    <!-- Grid of 5 Schema Tables -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.25rem;">

      <!-- Table 1: Student -->
      <div style="background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 10px; padding: 1rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
          <strong style="color: var(--accent-primary, #2563eb); font-size: 0.95rem;">Table: Student (นักศึกษา)</strong>
          <span class="badge-pill" style="font-size: 0.7rem;">Lab 1, 2, 3, 4</span>
        </div>
        <div class="table-wrap" style="margin-top: 0.5rem;">
          <table style="font-size: 0.8rem;">
            <thead><tr><th>Field</th><th>Type</th><th>Key</th><th>คำอธิบาย</th></tr></thead>
            <tbody>
              <tr><td><code>StdID</code></td><td>varchar(20)</td><td><span style="color:#d97706; font-weight:700;">PK</span></td><td>เลขประจำตัวนักศึกษา</td></tr>
              <tr><td><code>Fname</code></td><td>varchar(100)</td><td>-</td><td>ชื่อนักศึกษา</td></tr>
              <tr><td><code>Lname</code></td><td>varchar(100)</td><td>-</td><td>นามสกุลนักศึกษา</td></tr>
              <tr><td><code>FacID</code></td><td>varchar(10)</td><td><span style="color:#2563eb;">Index</span></td><td>รหัสคณะ</td></tr>
              <tr><td><code>DepID</code></td><td>varchar(10)</td><td>-</td><td>รหัสภาควิชา</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Table 2: Faculty -->
      <div style="background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 10px; padding: 1rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
          <strong style="color: var(--accent-primary, #2563eb); font-size: 0.95rem;">Table: Faculty (คณะ)</strong>
          <span class="badge-pill" style="font-size: 0.7rem;">ExLab, Lab 3</span>
        </div>
        <div class="table-wrap" style="margin-top: 0.5rem;">
          <table style="font-size: 0.8rem;">
            <thead><tr><th>Field</th><th>Type</th><th>Key</th><th>คำอธิบาย</th></tr></thead>
            <tbody>
              <tr><td><code>FacID</code></td><td>varchar(10)</td><td><span style="color:#d97706; font-weight:700;">PK</span></td><td>รหัสคณะ</td></tr>
              <tr><td><code>FacName</code></td><td>varchar(150)</td><td>-</td><td>ชื่อคณะ</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Table 3: Department -->
      <div style="background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 10px; padding: 1rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
          <strong style="color: var(--accent-primary, #2563eb); font-size: 0.95rem;">Table: Department (ภาควิชา)</strong>
          <span class="badge-pill" style="font-size: 0.7rem;">Lab 5</span>
        </div>
        <div class="table-wrap" style="margin-top: 0.5rem;">
          <table style="font-size: 0.8rem;">
            <thead><tr><th>Field</th><th>Type</th><th>Key</th><th>คำอธิบาย</th></tr></thead>
            <tbody>
              <tr><td><code>FacID</code></td><td>varchar(10)</td><td><span style="color:#d97706; font-weight:700;">Composite PK</span></td><td>รหัสคณะ</td></tr>
              <tr><td><code>DepID</code></td><td>varchar(10)</td><td><span style="color:#d97706; font-weight:700;">Composite PK</span></td><td>รหัสภาควิชา</td></tr>
              <tr><td><code>DepName</code></td><td>varchar(150)</td><td>-</td><td>ชื่อภาควิชา</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Table 4: Course -->
      <div style="background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 10px; padding: 1rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
          <strong style="color: var(--accent-primary, #2563eb); font-size: 0.95rem;">Table: Course (รายวิชา)</strong>
          <span class="badge-pill" style="font-size: 0.7rem;">Lab 4, Lab 5</span>
        </div>
        <div class="table-wrap" style="margin-top: 0.5rem;">
          <table style="font-size: 0.8rem;">
            <thead><tr><th>Field</th><th>Type</th><th>Key</th><th>คำอธิบาย</th></tr></thead>
            <tbody>
              <tr><td><code>CourseID</code></td><td>varchar(20)</td><td><span style="color:#d97706; font-weight:700;">PK</span></td><td>รหัสวิชา</td></tr>
              <tr><td><code>CourseName</code></td><td>varchar(200)</td><td>-</td><td>ชื่อวิชา</td></tr>
              <tr><td><code>DepID</code></td><td>varchar(10)</td><td>-</td><td>รหัสภาควิชา</td></tr>
              <tr><td><code>FacID</code></td><td>varchar(10)</td><td><span style="color:#2563eb;">Index</span></td><td>รหัสคณะ</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Table 5: GradeStd -->
      <div style="background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 10px; padding: 1rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
          <strong style="color: var(--accent-primary, #2563eb); font-size: 0.95rem;">Table: GradeStd (เกรดผลการเรียน)</strong>
          <span class="badge-pill" style="font-size: 0.7rem;">Lab 4</span>
        </div>
        <div class="table-wrap" style="margin-top: 0.5rem;">
          <table style="font-size: 0.8rem;">
            <thead><tr><th>Field</th><th>Type</th><th>Key</th><th>คำอธิบาย</th></tr></thead>
            <tbody>
              <tr><td><code>StdID</code></td><td>varchar(20)</td><td><span style="color:#d97706; font-weight:700;">Composite PK</span></td><td>เลขประจำตัวนักศึกษา</td></tr>
              <tr><td><code>GYear</code></td><td>smallint(6)</td><td><span style="color:#d97706; font-weight:700;">Composite PK</span></td><td>ปีการศึกษา</td></tr>
              <tr><td><code>GSemester</code></td><td>tinyint(4)</td><td><span style="color:#d97706; font-weight:700;">Composite PK</span></td><td>ภาคการศึกษา</td></tr>
              <tr><td><code>CourseID</code></td><td>varchar(20)</td><td><span style="color:#d97706; font-weight:700;">Composite PK</span></td><td>รหัสวิชา</td></tr>
              <tr><td><code>Grade</code></td><td>varchar(5)</td><td>-</td><td>เกรดวิชา (Nullable)</td></tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </details>
</section>

<?php page_end(); ?>
