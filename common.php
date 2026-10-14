<?php
// ==============================================================================
// common.php : ส่วนแสดงผลกลางของระบบ SQL Lab ตามแม่แบบอาจารย์ (AssigementSQL.zip)
// และโครงสร้างข้อกำหนด TOR ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ มจพ.
// ==============================================================================

/**
 * ฟังก์ชันเริ่มหน้าเว็บของ SQL Lab (ตามต้นฉบับ AssigementSQL.zip ของอาจารย์)
 * พร้อมผสานแถบนำทางหลัก, สลับภาษา TH/EN, สลับธีม Dark/Light และ Skeleton Loading Screen
 */
function page_start(string $title): void {
    $safe = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <meta http-equiv="Pragma" content="no-cache">
  <meta http-equiv="Expires" content="0">
  <title><?php echo $safe; ?> | KMUTNB CS</title>
  <link rel="stylesheet" href="style.css?v=2.3">
  <link rel="icon" type="image/png" href="images/logo_cs.png">
  <script>
    (function() {
      var mode = localStorage.getItem('cs_theme_mode') || 'system';
      var theme = 'light';
      if (mode === 'dark') {
        theme = 'dark';
      } else if (mode === 'light') {
        theme = 'light';
      } else {
        try {
          if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            theme = 'dark';
          } else {
            theme = 'light';
          }
        } catch (e) {
          theme = 'light';
        }
      }
      document.documentElement.setAttribute('data-theme', theme);
      document.documentElement.setAttribute('data-theme-mode', mode);
    })();
  </script>
</head>
<body>

  <!-- Skeleton Loading Screen -->
  <div id="skeleton-screen" class="skeleton-screen" aria-hidden="true">
    <div class="sk-container">
      <div class="sk-navbar">
        <div class="sk-brand">
          <div class="sk-bone sk-circle"></div>
          <div class="sk-col">
            <div class="sk-bone sk-bar" style="width: 180px; height: 16px;"></div>
            <div class="sk-bone sk-bar" style="width: 130px; height: 12px; margin-top: 6px;"></div>
          </div>
        </div>
        <div class="sk-nav-links">
          <div class="sk-bone sk-pill"></div>
          <div class="sk-bone sk-pill"></div>
          <div class="sk-bone sk-pill"></div>
          <div class="sk-bone sk-pill"></div>
          <div class="sk-bone sk-pill"></div>
        </div>
      </div>
      <div class="sk-hero">
        <div class="sk-bone sk-bar" style="width: 200px; height: 18px; border-radius: 999px; margin-bottom: 1rem;"></div>
        <div class="sk-bone sk-bar" style="width: 55%; height: 34px; margin-bottom: 0.75rem;"></div>
        <div class="sk-bone sk-bar" style="width: 75%; height: 18px; margin-bottom: 0.5rem;"></div>
      </div>
    </div>
  </div>
  <noscript><style>#skeleton-screen { display: none !important; }</style></noscript>

  <!-- Top Sticky Navigation (เชื่อมโยงทั้งเว็บไซต์ 4 เมนูตาม TOR) -->
  <header class="navbar">
    <div class="navbar-container">
      <a href="index.html" class="brand-wrap">
        <div class="brand-logo" title="คลิกเพื่อรีเฟรชหน้าเว็บ / Click to reload page" onclick="event.preventDefault(); event.stopPropagation(); window.location.reload();" role="button" tabindex="0" aria-label="Refresh page">
          <img src="images/logo_cs.png" alt="KMUTNB CS Logo">
        </div>
        <div class="brand-info">
          <h1>KMUTNB Student Portfolio</h1>
          <span class="lang-th">ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ</span>
          <span class="lang-en">Dept. of Computer &amp; Information Science</span>
        </div>
      </a>

      <button class="mobile-nav-toggle" onclick="toggleMenu()" aria-label="Toggle navigation">☰</button>

      <nav>
        <ul class="nav-menu" id="navMenu">
          <li class="nav-item">
            <a href="index.html">
              <span class="lang-th">หน้าแรก</span>
              <span class="lang-en">Home</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="profile.html">
              <span class="lang-th">ประวัติส่วนตัว</span>
              <span class="lang-en">Profile</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="learning.html">
              <span class="lang-th">บทเรียน</span>
              <span class="lang-en">Learning</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="tools.html">
              <span class="lang-th">เครื่องมือพัฒนา</span>
              <span class="lang-en">Tools</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="index.php" class="active">
              <span class="lang-th">Lab SQL</span>
              <span class="lang-en">Lab SQL</span>
            </a>
          </li>
        </ul>
      </nav>

      <div class="nav-actions">
        <!-- Switch Language: Default TH -->
        <div class="lang-btn-group" onclick="toggleLanguage()" title="เปลี่ยนภาษา / Switch Language (TH / EN)">
          <span class="lang-option active" id="opt-th">TH</span>
          <span class="lang-option" id="opt-en">EN</span>
        </div>

        <!-- Reflex Glass Opacity Controller -->
        <div class="glass-control-wrapper">
          <button class="icon-btn" id="glassControlBtn" type="button" title="ปรับความโปร่งแสง Reflex Glass (Reflex Glass Control)" aria-label="Reflex Glass Controller" aria-expanded="false">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
            </svg>
          </button>
          <div class="glass-popover" id="glassPopover" aria-hidden="true">
            <div class="glass-popover-header">
              <div class="glass-popover-brand">
                <div class="glass-popover-icon">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path></svg>
                </div>
                <div>
                  <div class="glass-popover-title">Reflex Glass</div>
                  <div class="glass-popover-subtitle">
                    <span class="lang-th">ความโปร่งแสง</span>
                    <span class="lang-en">Glass Opacity</span>
                  </div>
                </div>
              </div>
              <div class="glass-val-badge" id="glassValBadge">60%</div>
            </div>
            <div class="glass-popover-body">
              <div class="glass-slider-header">
                <label for="glassSlider" class="glass-slider-label">
                  <span class="lang-th">ระดับความโปร่งใส (25% – 100%)</span>
                  <span class="lang-en">Opacity Level (25% – 100%)</span>
                </label>
                <span id="glassOpacityVal" class="glass-indicator-val">60%</span>
              </div>
              <div class="glass-range-wrapper">
                <input type="range" id="glassSlider" min="25" max="100" value="60" step="1" class="glass-range-slider" aria-label="Reflex Glass Opacity Level">
              </div>
              <div class="glass-slider-hints">
                <span class="hint-min">25% <span class="lang-th">โปร่งใส</span><span class="lang-en">Clear</span></span>
                <button type="button" id="glassResetBtn" class="glass-reset-link" title="รีเซ็ตเป็นค่าเริ่มต้น 60%">
                  <span class="lang-th">ค่าเริ่มต้น 60%</span>
                  <span class="lang-en">Reset 60%</span>
                </button>
                <span class="hint-max">100% <span class="lang-th">ทึบ</span><span class="lang-en">Solid</span></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Universal Theme Selector: ขาว / ดำ / ตามอุปกรณ์ -->
        <div class="theme-control-wrapper">
          <button class="icon-btn" id="themeBtn" type="button" title="ตั้งค่าธีม: ขาว / ดำ / ตามอุปกรณ์ (Theme Settings)" aria-label="Theme Settings" aria-expanded="false">
            <svg id="themeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="5"></circle>
              <line x1="12" y1="1" x2="12" y2="3"></line>
              <line x1="12" y1="21" x2="12" y2="23"></line>
              <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
              <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
              <line x1="1" y1="12" x2="3" y2="12"></line>
              <line x1="21" y1="12" x2="23" y2="12"></line>
              <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
              <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
            </svg>
          </button>
          <div class="theme-popover" id="themePopover" aria-hidden="true">
            <div class="theme-popover-header">
              <div class="theme-popover-title">
                <span class="lang-th">ธีมการแสดงผล</span>
                <span class="lang-en">Theme Mode</span>
              </div>
              <span class="theme-active-tag" id="themeActiveTag"><span class="lang-th">ระบบ</span><span class="lang-en">Auto</span></span>
            </div>
            <div class="theme-options">
              <button type="button" class="theme-option-btn" data-theme-val="light">
                <span class="theme-opt-icon">☀️</span>
                <span class="theme-opt-text">
                  <span class="theme-opt-title">
                    <span class="lang-th">ขาว (สว่าง)</span>
                    <span class="lang-en">Light</span>
                  </span>
                  <span class="theme-opt-desc">
                    <span class="lang-th">พื้นหลังสีขาว สบายตา</span>
                    <span class="lang-en">Clean light appearance</span>
                  </span>
                </span>
                <span class="theme-check-mark">✓</span>
              </button>
              <button type="button" class="theme-option-btn" data-theme-val="dark">
                <span class="theme-opt-icon">🌙</span>
                <span class="theme-opt-text">
                  <span class="theme-opt-title">
                    <span class="lang-th">ดำ (มืด)</span>
                    <span class="lang-en">Dark</span>
                  </span>
                  <span class="theme-opt-desc">
                    <span class="lang-th">พื้นหลังสีเข้ม ถนอมสายตา</span>
                    <span class="lang-en">Deep dark appearance</span>
                  </span>
                </span>
                <span class="theme-check-mark">✓</span>
              </button>
              <button type="button" class="theme-option-btn" data-theme-val="system">
                <span class="theme-opt-icon">💻🅰️</span>
                <span class="theme-opt-text">
                  <span class="theme-opt-title">
                    <span class="lang-th">ตามอุปกรณ์</span>
                    <span class="lang-en">System (Auto)</span>
                  </span>
                  <span class="theme-opt-desc">
                    <span class="lang-th">ซิงค์อัตโนมัติตาม OS</span>
                    <span class="lang-en">Sync with device OS</span>
                  </span>
                </span>
                <span class="theme-check-mark">✓</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Container แม่แบบอาจารย์ (AssigementSQL.zip) -->
  <div class="container">
    <header class="lab-official-header">
      <span class="eyebrow">FUNDAMENTAL SQL LAB</span>
      <h1><?php echo $safe; ?></h1>
      <p>ฝึกเขียนคำสั่ง SQL และแสดงผลด้วย PHP + MariaDB</p>
    </header>

    <!-- เมนูนำทางสองปุ่มตามแม่แบบอาจารย์ -->
    <nav class="lab-nav" aria-label="นำทาง">
      <a class="btn-lab" href="index.php">&#8592; กลับไปหน้าแรกของ Lab SQL</a>
      <a class="btn-website" href="index.html">&#8962; กลับไปหน้าหลักของเว็บไซต์</a>
    </nav>

    <main>
<?php
}

/**
 * ฟังก์ชันประมวลผลคำสั่ง SQL และสร้างตารางแสดงผลลัพธ์ (ตามแม่แบบ AssigementSQL.zip ของอาจารย์)
 */
function show_table(?PDO $pdo, string $sql): void {
    // แสดงคำสั่ง SQL แบบพรีเมียมให้อาจารย์เห็นอย่างชัดเจน
    echo '<div style="margin-bottom: 1.25rem;">';
    echo '<div style="font-size: 0.825rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.35rem;">คำสั่ง SQL ที่ใช้ประมวลผล (SQL Statement):</div>';
    echo '<div class="code-block" style="margin: 0;"><span class="code-badge">SQL Query</span><pre>' . htmlspecialchars($sql, ENT_QUOTES, 'UTF-8') . '</pre></div>';
    echo '</div>';

    if ($pdo === null) {
        echo '<div class="error" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem;">';
        echo '<div>';
        echo '<strong>⚠️ ไม่สามารถเชื่อมต่อฐานข้อมูล MariaDB ได้ (Database Connection Failed)</strong><br>';
        echo '<span style="font-size: 0.85rem;">ไม่สามารถประมวลผลคำสั่ง SQL ได้ เนื่องจากขาดการเชื่อมต่อกับ MariaDB</span>';
        echo '</div>';
        echo '<a href="db_error.php" class="btn btn-secondary btn-sm" style="padding: 7px 14px; text-decoration: none; border-radius: 8px;">ดูรายละเอียดหน้า Error (DB Error Page) &rarr;</a>';
        echo '</div>';
        echo '<div class="intro" style="border-left-color: #f59e0b; background: rgba(245, 158, 11, 0.08);">';
        echo '<h3>สถานะฐานข้อมูล: Offline Mock Mode</h3>';
        echo '<p>ไฟล์นี้ได้รับการกำหนดค่าบัญชีนักศึกษา <code>6904062660068</code> เรียบร้อยแล้ว หากกำลังทดสอบในเครื่องออฟไลน์ ระบบจะจำลองผลลัพธ์ไว้ แต่หากอยู่บนเซิร์ฟเวอร์จริง <strong>project.cs.kmutnb.ac.th</strong> กรุณาตรวจสอบไฟล์ <code>db_config.php</code> และการเปิดบริการ MariaDB</p>';
        echo '</div>';
        return;
    }

    try {
        $stmt = $pdo->query($sql);
        $columns = [];
        for ($i = 0; $i < $stmt->columnCount(); $i++) {
            $meta = $stmt->getColumnMeta($i);
            $columns[] = $meta['name'] ?? ('Column ' . ($i + 1));
        }
        $rows = $stmt->fetchAll();
        echo '<div class="summary">พบข้อมูล ' . count($rows) . ' รายการ</div>';
        if (!$columns) {
            echo '<p>ไม่มีคอลัมน์สำหรับแสดงผล</p>';
            return;
        }
        echo '<div class="table-wrap"><table><thead><tr>';
        foreach ($columns as $column) {
            echo '<th>' . htmlspecialchars((string)$column, ENT_QUOTES, 'UTF-8') . '</th>';
        }
        echo '</tr></thead><tbody>';
        foreach ($rows as $row) {
            echo '<tr>';
            foreach ($columns as $column) {
                $value = $row[$column] ?? null;
                echo '<td>' . ($value === null ? '<span class="muted">NULL</span>' : htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8')) . '</td>';
            }
            echo '</tr>';
        }
        if (!$rows) {
            echo '<tr><td colspan="' . count($columns) . '" class="empty">ไม่พบข้อมูลตามเงื่อนไข</td></tr>';
        }
        echo '</tbody></table></div>';
    } catch (PDOException $e) {
        echo '<div class="error"><strong>SQL Error:</strong> ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</div>';
    }
}

/**
 * ฟังก์ชันแสดงผลแถบปุ่มนำทางด้านล่าง (ก่อนหน้า / ถัดไป)
 * วางไว้ด้านล่างก่อน Footer พร้อมเว้นระยะเผื่อปุ่มขึ้นบน (Back to Top)
 */
function render_page_bottom_nav(): void {
    $script = basename($_SERVER['PHP_SELF'] ?? '');
    
    $nav_map = [
        'index.php' => [
            'prev' => ['url' => 'tools.html', 'th' => 'เครื่องมือพัฒนา', 'en' => 'Tools'],
            'next' => ['url' => 'index.html', 'th' => 'หน้าแรก', 'en' => 'Home']
        ],
        'Lab1.php' => [
            'prev' => ['url' => 'index.php', 'th' => 'หน้าหลัก Lab SQL', 'en' => 'Lab SQL Menu'],
            'next' => ['url' => 'Lab2.php', 'th' => 'Lab 2: Predicate Filtering', 'en' => 'Lab 2: Filtering']
        ],
        'Lab2.php' => [
            'prev' => ['url' => 'Lab1.php', 'th' => 'Lab 1: Projection', 'en' => 'Lab 1: Projection'],
            'next' => ['url' => 'Lab3.php', 'th' => 'Lab 3: 2-Table JOIN', 'en' => 'Lab 3: 2-Table JOIN']
        ],
        'Lab3.php' => [
            'prev' => ['url' => 'Lab2.php', 'th' => 'Lab 2: Predicate Filtering', 'en' => 'Lab 2: Filtering'],
            'next' => ['url' => 'Lab4.php', 'th' => 'Lab 4: 3-Table Transcript', 'en' => 'Lab 4: Transcript']
        ],
        'Lab4.php' => [
            'prev' => ['url' => 'Lab3.php', 'th' => 'Lab 3: 2-Table JOIN', 'en' => 'Lab 3: 2-Table JOIN'],
            'next' => ['url' => 'Lab5.php', 'th' => 'Lab 5: Compound JOIN', 'en' => 'Lab 5: Compound JOIN']
        ],
        'Lab5.php' => [
            'prev' => ['url' => 'Lab4.php', 'th' => 'Lab 4: 3-Table Transcript', 'en' => 'Lab 4: Transcript'],
            'next' => ['url' => 'index.php', 'th' => 'หน้าหลัก Lab SQL', 'en' => 'Lab SQL Menu']
        ],
        'ExLab.php' => [
            'prev' => ['url' => 'index.php', 'th' => 'หน้าหลัก Lab SQL', 'en' => 'Lab SQL Menu'],
            'next' => ['url' => 'Lab1.php', 'th' => 'Lab 1: Projection', 'en' => 'Lab 1: Projection']
        ],
        'health_check.php' => [
            'prev' => ['url' => 'index.php', 'th' => 'หน้าหลัก Lab SQL', 'en' => 'Lab SQL Menu'],
            'next' => ['url' => 'index.html', 'th' => 'หน้าแรก', 'en' => 'Home']
        ],
        'db_error.php' => [
            'prev' => ['url' => 'index.php', 'th' => 'หน้าหลัก Lab SQL', 'en' => 'Lab SQL Menu'],
            'next' => ['url' => 'health_check.php', 'th' => 'Health Check', 'en' => 'Health Check']
        ],
    ];

    if (!isset($nav_map[$script])) {
        return;
    }

    $prev = $nav_map[$script]['prev'];
    $next = $nav_map[$script]['next'];
?>
    <!-- Bottom Navigation Bar (ก่อนหน้า / ถัดไป) -->
    <nav class="page-bottom-nav" aria-label="Page navigation">
      <a href="<?php echo htmlspecialchars($prev['url']); ?>" class="page-nav-btn page-nav-prev" title="ก่อนหน้า: <?php echo htmlspecialchars($prev['th']); ?>">
        <span class="page-nav-arrow">&larr;</span>
        <div class="page-nav-text-group">
          <span class="page-nav-label"><span class="lang-th">ก่อนหน้า</span><span class="lang-en">Previous</span></span>
          <span class="page-nav-title"><span class="lang-th"><?php echo htmlspecialchars($prev['th']); ?></span><span class="lang-en"><?php echo htmlspecialchars($prev['en']); ?></span></span>
        </div>
      </a>

      <a href="<?php echo htmlspecialchars($next['url']); ?>" class="page-nav-btn page-nav-next" title="ถัดไป: <?php echo htmlspecialchars($next['th']); ?>">
        <div class="page-nav-text-group" style="text-align: right;">
          <span class="page-nav-label"><span class="lang-th">ถัดไป</span><span class="lang-en">Next</span></span>
          <span class="page-nav-title"><span class="lang-th"><?php echo htmlspecialchars($next['th']); ?></span><span class="lang-en"><?php echo htmlspecialchars($next['en']); ?></span></span>
        </div>
        <span class="page-nav-arrow">&rarr;</span>
      </a>
    </nav>
<?php
}

/**
 * ฟังก์ชันปิดท้ายหน้าเว็บ (ตามแม่แบบ AssigementSQL.zip ของอาจารย์)
 */
function page_end(): void {
    render_page_bottom_nav();
?>
    </main>
  </div>

  <!-- Global Footer -->
  <footer class="app-footer" id="contact">
    <div class="app-footer-container">
      <div>
        <span class="lang-th"><strong>นายปฏิภาณ อินมูล</strong> • รหัสนักศึกษา 6904062660068 • ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ คณะวิทยาศาสตร์ประยุกต์ มหาวิทยาลัยเทคโนโลยีพระจอมเกล้าพระนครเหนือ</span>
        <span class="lang-en"><strong>Patipan Inmool</strong> • Student ID: 6904062660068 • Dept. of Computer and Information Science, Faculty of Applied Science, King Mongkut's University of Technology North Bangkok</span>
      </div>
      <div>
        Server: <code>project.cs.kmutnb.ac.th</code> | <span class="lang-th">ไดเรกทอรี:</span><span class="lang-en">Directory:</span> <code>public_html</code>
      </div>
    </div>
  </footer>

  <!-- ปุ่มกลับขึ้นบนสุด (Floating Back to Top Button) -->
  <button id="backToTop" class="back-to-top" title="กลับขึ้นบนสุด (Back to top)" aria-label="Back to top">
    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"></path>
    </svg>
  </button>

  <script src="lang.js?v=2.3"></script>
</body>
</html>
<?php
}

/**
 * ฟังก์ชันสำรองสำหรับเข้ากันได้แบบย้อนหลัง (Backward compatibility)
 */
function renderHeader($pageTitle = "ระบบแสดงผล Lab SQL") {
    page_start($pageTitle);
}

function renderLabMenu($activeLab = "") {
    // ปล่อยว่างไว้เพื่อความเข้ากันได้ย้อนหลัง
}

function executeAndRenderLab($conn, $sql, $labTitle, $labDesc, $activeKey) {
    global $pdo;
    page_start($labTitle);
    echo '<section class="intro"><h2>โจทย์</h2><p>' . htmlspecialchars($labDesc, ENT_QUOTES, 'UTF-8') . '</p></section>';
    show_table($pdo, $sql);
    page_end();
}
?>
