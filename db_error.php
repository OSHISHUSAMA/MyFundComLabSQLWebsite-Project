<?php
// ==============================================================================
// db_error.php : หน้าแจ้งเตือนและวินิจฉัยข้อผิดพลาดเมื่อไม่สามารถเชื่อมต่อฐานข้อมูลได้
// ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ มจพ. (project.cs.kmutnb.ac.th)
// จัดทำโดย: นายปฏิภาณ อินมูล / รหัสนักศึกษา: 6904062660068
// ==============================================================================

require_once 'db.php';
require_once 'common.php';

page_start('แจ้งเตือน: การเชื่อมต่อฐานข้อมูล (Database Connection Status)');
?>

<section class="intro" style="border-left-color: <?php echo $db_connected ? '#10b981' : '#ef4444'; ?>;">
  <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
    <div>
      <h2 style="color: <?php echo $db_connected ? 'var(--text-main)' : '#dc2626'; ?>;">
        <?php if ($db_connected): ?>
          ✅ ระบบเชื่อมต่อฐานข้อมูล MariaDB สำเร็จแล้ว
        <?php else: ?>
          🛑 ไม่สามารถเชื่อมต่อฐานข้อมูล MariaDB ได้ (Database Connection Error)
        <?php endif; ?>
      </h2>
      <p>
        <?php if ($db_connected): ?>
          ขณะนี้ฐานข้อมูลของนักศึกษา <code><?php echo htmlspecialchars($dbname); ?></code> บนเซิร์ฟเวอร์เปิดให้บริการปกติ สามารถประมวลผลคำสั่ง SQL ได้ทันที
        <?php else: ?>
          ระบบตรวจพบปัญหาในการเข้าถึงฐานข้อมูล MariaDB <code><?php echo htmlspecialchars($dbname); ?></code> สำหรับโจทย์ Lab SQL ข้อที่ 1–5
        <?php endif; ?>
      </p>
    </div>
    <div>
      <?php if ($db_connected): ?>
        <span class="summary" style="margin: 0; background: #dcfce7; color: #15803d; border: 1px solid #86efac;">
          ● สถานะ: ฐานข้อมูลออนไลน์ (Connected)
        </span>
      <?php else: ?>
        <span class="summary" style="margin: 0; background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5;">
          ✕ สถานะ: ขาดการเชื่อมต่อ (Disconnected)
        </span>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Error & Diagnostic macOS Window with Reflex Glass -->
<div class="macos-window reflex-glass liquid-glass" style="margin-bottom: 2rem;">
  <div class="macos-titlebar" style="padding: 0.55rem 0.95rem;">
    <div class="macos-traffic-lights" aria-label="macOS Window Controls">
      <span class="macos-dot macos-dot-close" title="Database Alert" style="<?php echo !$db_connected ? 'animation: pulse 1.5s infinite;' : ''; ?>"></span>
      <span class="macos-dot macos-dot-minimize" title="Minimize"></span>
      <span class="macos-dot macos-dot-maximize" title="Zoom"></span>
    </div>
    <div class="macos-title" style="font-size: 0.75rem;">
      <span>mariadb-connection-diagnostic@project.cs.kmutnb.ac.th</span>
    </div>
    <span class="summary" style="margin: 0; font-size: 0.72rem; padding: 2px 10px; background: <?php echo $db_connected ? '#dcfce7' : '#fee2e2'; ?>; color: <?php echo $db_connected ? '#15803d' : '#b91c1c'; ?>;">
      <?php echo $db_connected ? 'ONLINE' : 'ERROR 500 / DB DOWN'; ?>
    </span>
  </div>

  <div style="padding: 1.5rem; position: relative; z-index: 2;">

    <!-- Connection Metric Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
      <div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: 10px; padding: 1rem;">
        <div style="font-size: 0.725rem; color: var(--text-dim); font-weight: 700; text-transform: uppercase;">DATABASE HOST</div>
        <div style="font-size: 1.05rem; font-weight: 700; color: var(--text-main); margin-top: 0.25rem;">
          <code><?php echo htmlspecialchars($servername); ?>:3306</code>
        </div>
        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">เซิร์ฟเวอร์ภายใน (Local Socket)</div>
      </div>

      <div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: 10px; padding: 1rem;">
        <div style="font-size: 0.725rem; color: var(--text-dim); font-weight: 700; text-transform: uppercase;">DATABASE NAME</div>
        <div style="font-size: 1.05rem; font-weight: 700; color: var(--text-main); margin-top: 0.25rem;">
          <code><?php echo htmlspecialchars($dbname); ?></code>
        </div>
        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">ฐานข้อมูลตาม TOR หน้า 4-5</div>
      </div>

      <div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: 10px; padding: 1rem;">
        <div style="font-size: 0.725rem; color: var(--text-dim); font-weight: 700; text-transform: uppercase;">DB USER ACCOUNT</div>
        <div style="font-size: 1.05rem; font-weight: 700; color: var(--accent-primary); margin-top: 0.25rem;">
          <code><?php echo htmlspecialchars($username); ?></code>
        </div>
        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">นายปฏิภาณ อินมูล</div>
      </div>

      <div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: 10px; padding: 1rem;">
        <div style="font-size: 0.725rem; color: var(--text-dim); font-weight: 700; text-transform: uppercase;">CONNECTION DRIVERS</div>
        <div style="font-size: 1.05rem; font-weight: 700; color: var(--text-main); margin-top: 0.25rem;">
          PDO + MySQLi
        </div>
        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">Dual-driver Architecture</div>
      </div>
    </div>

    <!-- Troubleshooting Guide (4-Step Remediation) -->
    <div style="background: var(--bg-surface-elevated); border: 1px solid var(--border-subtle); border-radius: 12px; padding: 1.35rem; margin-bottom: 1.5rem;">
      <h3 style="margin: 0 0 0.85rem 0; font-size: 1.05rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
        <span>🛠️ แนวทางการตรวจสอบและแก้ไขปัญหา (Troubleshooting &amp; Resolution Checklist)</span>
      </h3>
      <ol style="margin: 0; padding-left: 1.35rem; font-size: 0.9rem; color: var(--text-muted); line-height: 1.8;">
        <li>
          <strong>ตรวจสอบรหัสผ่านในไฟล์ <code>db_config.php</code>:</strong><br>
          รหัสผ่านตามสูตรทางการของ TOR คือ <em>นามสกุล 3 ตัวแรก (INM) + ชื่อ 3 ตัวแรก (PAT) + เลขหลักที่ 9–12 (6006)</em> รวมเป็น <code>INMPAT6006</code> กรุณาตรวจสอบว่ามีไฟล์ <code>db_config.php</code> อยู่ในโฟลเดอร์ <code>public_html</code>
        </li>
        <li>
          <strong>ตรวจสอบบริการ MariaDB Server:</strong><br>
          หากรันบนเครื่อง Linux ให้ทดสอบคำสั่ง <code>systemctl status mariadb</code> หรือทดสอบล็อกอินผ่านเทอร์มินัลด้วยคำสั่ง:
          <code style="display: inline-block; padding: 2px 8px; margin-top: 3px;">mariadb -u 6904062660068 -pINMPAT6006</code>
        </li>
        <li>
          <strong>ตรวจสอบสิทธิ์ของไฟล์ (File Permissions):</strong><br>
          รันสคริปต์อัตโนมัติบน SSH:
          <code style="display: inline-block; padding: 2px 8px; margin-top: 3px;">cd ~/public_html &amp;&amp; bash setup_permissions.sh</code>
          เพื่อให้ Apache สามารถอ่านไฟล์สคริปต์ PHP และไฟล์คอนฟิกได้ (สิทธิ์ 644)
        </li>
        <li>
          <strong>ทดสอบวินิจฉัยผ่านหน้า Health Check:</strong><br>
          ใช้หน้าตรวจสอบความพร้อมระบบอัตโนมัติ เพื่อทดสอบทั้งสภาพแวดล้อม PHP 8.0 และตารางข้อมูลทั้ง 5 ตาราง
        </li>
      </ol>
    </div>

    <!-- Navigation & Action Buttons -->
    <div style="display: flex; gap: 0.85rem; flex-wrap: wrap;">
      <button type="button" onclick="window.location.reload();" class="btn btn-primary" style="padding: 10px 18px; font-size: 0.9rem; cursor: pointer; border-radius: 9px;">
        🔄 ลองเชื่อมต่อใหม่อีกครั้ง (Retry)
      </button>

      <a href="health_check.php" class="btn btn-secondary" style="padding: 10px 18px; font-size: 0.9rem; text-decoration: none; border-radius: 9px;">
        🔍 ไปยังหน้า Health Check →
      </a>

      <a href="index.php" class="btn btn-secondary" style="padding: 10px 18px; font-size: 0.9rem; text-decoration: none; border-radius: 9px;">
        🗄️ กลับไปหน้าแรก Lab SQL
      </a>

      <a href="index.html" class="btn btn-secondary" style="padding: 10px 18px; font-size: 0.9rem; text-decoration: none; border-radius: 9px;">
        🏠 กลับไปหน้าหลักของเว็บไซต์ (Home)
      </a>
    </div>

  </div>
</div>

<style>
@keyframes pulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.4; transform: scale(0.9); }
}
</style>

<?php page_end(); ?>
