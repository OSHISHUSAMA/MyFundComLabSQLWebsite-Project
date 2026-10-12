<?php
// ==============================================================================
// health_check.php : หน้าตรวจสอบความพร้อมระบบและฐานข้อมูล (System Health Check)
// ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ มจพ. (project.cs.kmutnb.ac.th)
// ==============================================================================

require_once 'db.php';
require_once 'common.php';

page_start('ตรวจสอบความพร้อมระบบ (System Health Check)');
?>

<section class="intro">
  <h2>ศูนย์ตรวจสอบและวินิจฉัยความพร้อมระบบ (System Health Diagnostics)</h2>
  <p>หน้านี้จัดทำขึ้นเพื่อตรวจสอบสภาพแวดล้อม PHP 8.0, การเชื่อมต่อฐานข้อมูล MariaDB ตรวจเช็คความครบถ้วนของตารางทั้ง 5 และความสมบูรณ์ของไฟล์เว็บไซต์ก่อนส่งมอบงานตาม TOR</p>
</section>

<!-- 1. PHP & Server Environment (macOS Window + Reflex Glass) -->
<div class="macos-window reflex-glass liquid-glass" style="margin-bottom: 1.5rem;">
  <div class="macos-titlebar" style="padding: 0.5rem 0.9rem;">
    <div class="macos-traffic-lights" aria-label="macOS Window Controls">
      <span class="macos-dot macos-dot-close" title="Close"></span>
      <span class="macos-dot macos-dot-minimize" title="Minimize"></span>
      <span class="macos-dot macos-dot-maximize" title="Zoom"></span>
    </div>
    <div class="macos-title" style="font-size: 0.72rem;">
      <span>system-diagnostics@kmutnb (CentOS Stream 9 / PHP 8.0)</span>
    </div>
    <span class="summary" style="margin: 0; font-size: 0.72rem; padding: 2px 8px;">CentOS 9 &bull; Apache</span>
  </div>
  <div style="padding: 1.25rem; position: relative; z-index: 2;">
    <div style="margin-bottom: 0.85rem;">
      <h3 style="margin: 0; font-size: 1.05rem; color: var(--text-main, #0f172a);">
        🖥️ สภาพแวดล้อมเซิร์ฟเวอร์ (Server &amp; PHP Runtime)
      </h3>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
      <div style="background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 10px; padding: 1rem;">
        <div style="font-size: 0.75rem; color: var(--text-dim, #64748b); font-weight: 700;">PHP VERSION</div>
        <div style="font-size: 1.1rem; font-weight: 700; color: var(--text-main, #0f172a); margin-top: 0.25rem;">
          <?php echo htmlspecialchars(phpversion()); ?>
        </div>
        <div style="font-size: 0.75rem; color: var(--accent-emerald, #10b981); margin-top: 0.2rem;">
          ✓ รองรับ PHP 8.x ตาม TOR
        </div>
      </div>

      <div style="background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 10px; padding: 1rem;">
        <div style="font-size: 0.75rem; color: var(--text-dim, #64748b); font-weight: 700;">PDO MYSQL EXTENSION</div>
        <div style="font-size: 1.1rem; font-weight: 700; color: var(--text-main, #0f172a); margin-top: 0.25rem;">
          <?php echo extension_loaded('pdo_mysql') ? 'Enabled (พร้อมใช้งาน)' : 'Not Loaded'; ?>
        </div>
        <div style="font-size: 0.75rem; color: var(--accent-emerald, #10b981); margin-top: 0.2rem;">
          ✓ ไดรเวอร์หลักตาม AssigementSQL
        </div>
      </div>

      <div style="background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 10px; padding: 1rem;">
        <div style="font-size: 0.75rem; color: var(--text-dim, #64748b); font-weight: 700;">MYSQLI EXTENSION</div>
        <div style="font-size: 1.1rem; font-weight: 700; color: var(--text-main, #0f172a); margin-top: 0.25rem;">
          <?php echo extension_loaded('mysqli') ? 'Enabled (พร้อมใช้งาน)' : 'Not Loaded'; ?>
        </div>
        <div style="font-size: 0.75rem; color: var(--accent-emerald, #10b981); margin-top: 0.2rem;">
          ✓ ไดรเวอร์สำรอง (Dual-driver)
        </div>
      </div>

      <div style="background: var(--bg-surface, #ffffff); border: 1px solid var(--border-subtle, #e2e8f0); border-radius: 10px; padding: 1rem;">
        <div style="font-size: 0.75rem; color: var(--text-dim, #64748b); font-weight: 700;">STUDENT CREDENTIALS</div>
        <div style="font-size: 1.1rem; font-weight: 700; color: var(--accent-primary, #2563eb); margin-top: 0.25rem;">
          6904062660068
        </div>
        <div style="font-size: 0.75rem; color: var(--text-muted, #64748b); margin-top: 0.2rem;">
          นายปฏิภาณ อินมูล
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 2. MariaDB Database & Table Rows Check (macOS Window + Reflex Glass) -->
<div class="macos-window reflex-glass liquid-glass" style="margin-bottom: 1.5rem;">
  <div class="macos-titlebar" style="padding: 0.5rem 0.9rem;">
    <div class="macos-traffic-lights" aria-label="macOS Window Controls">
      <span class="macos-dot macos-dot-close" title="Close"></span>
      <span class="macos-dot macos-dot-minimize" title="Minimize"></span>
      <span class="macos-dot macos-dot-maximize" title="Zoom"></span>
    </div>
    <div class="macos-title" style="font-size: 0.72rem;">
      <span>schema-inspector@mariadb: 5 Tables (TOR Page 5)</span>
    </div>
    <?php if ($db_connected && $pdo !== null): ?>
      <span class="summary" style="margin: 0; font-size: 0.72rem; padding: 2px 8px;">● เชื่อมต่อสำเร็จ (Live Connected)</span>
    <?php else: ?>
      <span class="summary" style="margin: 0; background: #fef3c7; color: #92400e; font-size: 0.72rem; padding: 2px 8px;">○ ออฟไลน์ / โหมดจำลอง</span>
    <?php endif; ?>
  </div>
  <div style="padding: 1.25rem; position: relative; z-index: 2;">
    <div style="margin-bottom: 0.85rem;">
      <h3 style="margin: 0; font-size: 1.05rem; color: var(--text-main, #0f172a);">
        🗄️ สถานะฐานข้อมูล MariaDB และการตรวจสอบ 5 ตาราง (TOR หน้า 5)
      </h3>
    </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ชื่อตาราง (Table Name)</th>
          <th>คำอธิบาย (Description)</th>
          <th>Primary Key</th>
          <th>จำนวนแถวข้อมูลจริง (Row Count)</th>
          <th>สถานะความพร้อม (Status)</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $tables_spec = [
          'Faculty' => [
            'desc' => 'ตารางคณะ (Faculty Data)',
            'pk' => 'FacID',
            'expected' => 4
          ],
          'Department' => [
            'desc' => 'ตารางภาควิชา (Department Data)',
            'pk' => 'FacID, DepID (Composite)',
            'expected' => null
          ],
          'Course' => [
            'desc' => 'ตารางรายวิชา (Courses)',
            'pk' => 'CourseID',
            'expected' => null
          ],
          'Student' => [
            'desc' => 'ตารางนักศึกษา (Students)',
            'pk' => 'StdID',
            'expected' => 189
          ],
          'GradeStd' => [
            'desc' => 'ตารางผลการเรียน (Student Grades)',
            'pk' => 'StdID, GYear, GSemester, CourseID (Composite)',
            'expected' => null
          ]
        ];

        foreach ($tables_spec as $tbl => $meta) {
            $count_display = '-';
            $status_badge = '<span style="color:#d97706; font-weight:600;">รอเชื่อมต่อบนเซิร์ฟเวอร์</span>';

            if ($pdo !== null) {
                try {
                    $q = $pdo->query("SELECT COUNT(*) AS total FROM `$tbl`");
                    $res = $q->fetch();
                    $cnt = $res ? (int)$res['total'] : 0;
                    $count_display = number_format($cnt) . ' รายการ';
                    if ($meta['expected'] !== null && $cnt === $meta['expected']) {
                        $count_display .= ' <span style="color:#059669; font-size:0.8rem;">(ตรงตามเกณฑ์อาจารย์)</span>';
                    }
                    $status_badge = '<span style="color:#059669; font-weight:700;">✓ สมบูรณ์ (Ready)</span>';
                } catch (Exception $e) {
                    $count_display = 'ไม่สามารถอ่านได้';
                    $status_badge = '<span style="color:#dc2626; font-weight:700;">✗ ไม่พบตาราง</span>';
                }
            }

            echo '<tr>';
            echo '<td><strong>' . htmlspecialchars($tbl, ENT_QUOTES, 'UTF-8') . '</strong></td>';
            echo '<td>' . htmlspecialchars($meta['desc'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td><code>' . htmlspecialchars($meta['pk'], ENT_QUOTES, 'UTF-8') . '</code></td>';
            echo '<td>' . $count_display . '</td>';
            echo '<td>' . $status_badge . '</td>';
            echo '</tr>';
        }
        ?>
      </tbody>
    </table>
  </div>
  </div>
</div>

<!-- 3. Files & Assets Integrity Check (macOS Window + Reflex Glass) -->
<div class="macos-window reflex-glass liquid-glass" style="margin-bottom: 1.5rem;">
  <div class="macos-titlebar" style="padding: 0.5rem 0.9rem;">
    <div class="macos-traffic-lights" aria-label="macOS Window Controls">
      <span class="macos-dot macos-dot-close" title="Close"></span>
      <span class="macos-dot macos-dot-minimize" title="Minimize"></span>
      <span class="macos-dot macos-dot-maximize" title="Zoom"></span>
    </div>
    <div class="macos-title" style="font-size: 0.72rem;">
      <span>file-integrity-check@public_html: 16 Core Assets</span>
    </div>
    <span class="summary" style="margin: 0; font-size: 0.72rem; padding: 2px 8px;">fs-stat</span>
  </div>
  <div style="padding: 1.25rem; position: relative; z-index: 2;">
    <div style="margin-bottom: 0.85rem;">
      <h3 style="margin: 0; font-size: 1.05rem; color: var(--text-main, #0f172a);">
        📁 การตรวจสอบความสมบูรณ์ของไฟล์เว็บไซต์ (File Integrity Check)
      </h3>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 0.75rem;">
      <?php
      $files_to_check = [
        'index.html' => 'หน้าแรกพอร์ทัล (Portal Home)',
        'profile.html' => 'เมนู 1: ประวัติส่วนตัว (Profile 7 หัวข้อ)',
        'learning.html' => 'เมนู 2: สรุปบทเรียน (11 บทเรียน)',
        'tools.html' => 'เมนู 3: เครื่องมือพัฒนาเว็บไซต์',
        'index.php' => 'เมนู 4: หน้าหลักระบบ Lab SQL',
        'ExLab.php' => 'ตัวอย่าง SQL คณะ (Faculty)',
        'Lab1.php' => 'Lab 1: SELECT นักศึกษา',
        'Lab2.php' => 'Lab 2: WHERE ภาควิชา 406',
        'Lab3.php' => 'Lab 3: JOIN Student + Faculty',
        'Lab4.php' => 'Lab 4: JOIN Transcript (3 ตาราง)',
        'Lab5.php' => 'Lab 5: JOIN รายวิชา CS (Composite PK)',
        'style.css' => 'สไตล์ชีตหลักและคลาสอาจารย์',
        'lang.js' => 'สคริปต์สลับภาษาและ Skeleton Loader',
        'images/logo_cs.png' => 'ตราสัญลักษณ์ภาควิชา CS KMUTNB',
        'images/profile_formal.jpg' => 'รูปถ่ายทางการนักศึกษา (รูปที่ 1)',
        'images/profile_activity.jpg' => 'รูปถ่ายกิจกรรมนักศึกษา (รูปที่ 2)'
      ];

      foreach ($files_to_check as $path => $name) {
          $exists = file_exists($path);
          echo '<div style="display:flex; justify-content:space-between; align-items:center; background:var(--bg-surface, #ffffff); border:1px solid var(--border-subtle, #e2e8f0); border-radius:8px; padding:0.6rem 0.85rem; font-size:0.85rem;">';
          echo '<div><code>' . htmlspecialchars($path, ENT_QUOTES, 'UTF-8') . '</code><div style="font-size:0.75rem; color:var(--text-dim, #64748b);">' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</div></div>';
          if ($exists) {
              echo '<span style="color:#059669; font-weight:700;">✓ พบไฟล์ (' . number_format(filesize($path)) . ' B)</span>';
          } else {
              echo '<span style="color:#dc2626; font-weight:700;">✗ ไม่พบ</span>';
          }
          echo '</div>';
      }
      ?>
    </div>
  </div>
</div>

<div style="text-align: center; margin-top: 1.5rem;">
  <a href="index.php" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
    <span>← กลับสู่หน้าหลัก Lab SQL (index.php)</span>
  </a>
</div>

<?php page_end(); ?>
