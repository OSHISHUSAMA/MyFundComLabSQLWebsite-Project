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
  <title><?php echo $safe; ?> | KMUTNB CS</title>
  <link rel="stylesheet" href="style.css">
  <script>
    (function() {
      var t = localStorage.getItem('cs_theme') || 'dark';
      document.documentElement.setAttribute('data-theme', t);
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
          <button class="icon-btn" id="glassControlBtn" title="ปรับความโปร่งแสง Reflex Glass / Reflex Glass Control" aria-label="Reflex Glass Controller" aria-expanded="false">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
            </svg>
          </button>
          <div class="glass-popover" id="glassPopover" aria-hidden="true">
            <div class="glass-popover-header">
              <div class="glass-popover-brand">
                <div class="glass-popover-icon">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path></svg>
                </div>
                <div>
                  <div class="glass-popover-title">Reflex Glass</div>
                  <div class="glass-popover-subtitle">
                    <span class="lang-th">ปรับแต่งความโปร่งแสง</span>
                    <span class="lang-en">Fluid Refraction Control</span>
                  </div>
                </div>
              </div>
              <span class="glass-val-badge" id="glassValBadge">50%</span>
            </div>
            <div class="glass-popover-body">
              <div class="glass-control-group">
                <div class="glass-control-row">
                  <label for="glassSlider" class="glass-slider-label">
                    <span class="glass-slider-icon">🪞</span>
                    <span class="lang-th">ความโปร่งแสง (Opacity)</span>
                    <span class="lang-en">Glass Opacity</span>
                  </label>
                  <span id="glassOpacityVal" class="glass-indicator-val">50%</span>
                </div>
                <input type="range" id="glassSlider" min="25" max="95" value="50" step="1" class="glass-range-slider">
                <div class="glass-slider-hints">
                  <span>25% Reflex</span>
                  <span class="glass-hint-default">50% Default</span>
                  <span>95% Solid</span>
                </div>
              </div>

              <div class="glass-control-group">
                <div class="glass-control-row">
                  <label for="glassBlurSlider" class="glass-slider-label">
                    <span class="glass-slider-icon">💨</span>
                    <span class="lang-th">ความเบลอ (Blur)</span>
                    <span class="lang-en">Backdrop Blur</span>
                  </label>
                  <span id="glassBlurVal" class="glass-indicator-val">20px</span>
                </div>
                <input type="range" id="glassBlurSlider" min="8" max="32" value="20" step="1" class="glass-range-slider">
                <div class="glass-slider-hints">
                  <span>8px Sharp</span>
                  <span>20px Balanced</span>
                  <span>32px Heavy</span>
                </div>
              </div>

              <div class="glass-presets-section">
                <div class="glass-presets-label">
                  <span class="lang-th">โหมดสำเร็จรูป (Presets)</span>
                  <span class="lang-en">Quick Presets</span>
                </div>
                <div class="glass-presets">
                  <button type="button" class="glass-preset-btn" data-opacity="0.35" data-blur="24px">
                    <span class="preset-icon">💧</span>
                    <span class="preset-title">35%</span>
                    <span class="preset-tag">
                      <span class="lang-th">ใสพิเศษ</span>
                      <span class="lang-en">Crystal</span>
                    </span>
                  </button>
                  <button type="button" class="glass-preset-btn active" data-opacity="0.50" data-blur="20px">
                    <span class="preset-icon">🪞</span>
                    <span class="preset-title">50%</span>
                    <span class="preset-tag">
                      <span class="lang-th">อ่านง่าย</span>
                      <span class="lang-en">Default</span>
                    </span>
                  </button>
                  <button type="button" class="glass-preset-btn" data-opacity="0.90" data-blur="12px">
                    <span class="preset-icon">🛡️</span>
                    <span class="preset-title">90%</span>
                    <span class="preset-tag">
                      <span class="lang-th">ทึบชัดเจน</span>
                      <span class="lang-en">Solid</span>
                    </span>
                  </button>
                </div>
              </div>

              <div class="glass-aurora-row">
                <div class="glass-aurora-info">
                  <span class="glass-aurora-icon">🌈</span>
                  <div>
                    <div class="glass-aurora-title">
                      <span class="lang-th">แสงเรือง Aurora</span>
                      <span class="lang-en">Aurora Glow</span>
                    </div>
                    <div class="glass-aurora-desc">
                      <span class="lang-th">เอฟเฟกต์สะท้อน</span>
                      <span class="lang-en">Ambient background</span>
                    </div>
                  </div>
                </div>
                <button type="button" id="toggleAuroraBtn" class="aurora-toggle-btn active" aria-label="Toggle Aurora Glow">
                  <span class="aurora-dot"></span>
                  <span id="auroraStatusText">เปิด (ON)</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Toggle Theme -->
        <button class="icon-btn" id="themeBtn" title="สลับธีม สว่าง/มืด (Toggle Theme)" aria-label="Toggle Theme">
          <svg id="themeIcon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
          </svg>
        </button>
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
        // โหมดจำลองผลลัพธ์เมื่อเปิดดูไฟล์ในเครื่องออฟไลน์นอกเซิร์ฟเวอร์
        echo '<div class="summary" style="background:#fef3c7; color:#92400e;">⚠️ จำลองการทำงานออฟไลน์ (พร้อมเชื่อมต่อ MariaDB เมื่ออัปโหลดขึ้นเซิร์ฟเวอร์จริง)</div>';
        echo '<div class="intro" style="border-left-color: #f59e0b; background: rgba(245, 158, 11, 0.08);">';
        echo '<h3>สถานะฐานข้อมูล: Offline Mock Mode</h3>';
        echo '<p>ไฟล์นี้ได้รับการกำหนดค่าบัญชีนักศึกษา <code>6902060068</code> เรียบร้อยแล้ว เมื่อนำขึ้นเซิร์ฟเวอร์ <strong>project.cs.kmutnb.ac.th</strong> คำสั่ง SQL ด้านบนจะดึงข้อมูลจริงจากตาราง MariaDB มาแสดงในตารางทันที</p>';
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
 * ฟังก์ชันปิดท้ายหน้าเว็บ (ตามแม่แบบ AssigementSQL.zip ของอาจารย์)
 */
function page_end(): void {
?>
    </main>
    <footer>จัดทำโดย: นายปฏิภาณ อินมูล / 6902060068 (69-020600-68) &bull; ภาควิชาวิทยาการคอมพิวเตอร์และสารสนเทศ มจพ.</footer>
  </div>

  <!-- ปุ่มกลับขึ้นบนสุด (Floating Back to Top Button) -->
  <button id="backToTop" class="back-to-top" title="กลับขึ้นบนสุด (Back to top)" aria-label="Back to top">
    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"></path>
    </svg>
  </button>

  <script src="lang.js"></script>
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
