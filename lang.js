/**
 * lang.js - Language Switcher Logic (Thai / English)
 * ข้อกำหนด: ค่าเริ่มต้นต้องเป็นภาษาไทย ('th') เท่านั้น ผู้ใช้ต้องกดเปลี่ยนเอง
 */
(function() {
  // ค่าเริ่มต้นต้องเป็นภาษาไทยเสมอ หากยังไม่มีการเลือก
  var savedLang = localStorage.getItem('site_lang');
  if (!savedLang || (savedLang !== 'en' && savedLang !== 'th')) {
    savedLang = 'th';
    localStorage.setItem('site_lang', 'th');
  }

  function applyLanguage(lang) {
    document.documentElement.setAttribute('lang', lang);
    localStorage.setItem('site_lang', lang);

    var optTh = document.getElementById('opt-th');
    var optEn = document.getElementById('opt-en');
    if (optTh && optEn) {
      if (lang === 'th') {
        optTh.classList.add('active');
        optEn.classList.remove('active');
      } else {
        optEn.classList.add('active');
        optTh.classList.remove('active');
      }
    }

    if (typeof updateThemeBtnTooltip === 'function') {
      updateThemeBtnTooltip();
    }
  }

  window.toggleLanguage = function() {
    var current = document.documentElement.getAttribute('lang') || 'th';
    applyLanguage(current === 'th' ? 'en' : 'th');
  };

  window.setLanguage = function(lang) {
    applyLanguage(lang);
  };

  // Universal Theme Logic (Light / Dark / System Sync)
  // ข้อกำหนด: ซิงค์กับอุปกรณ์จริง (ตามอุปกรณ์) หากระบุตามอุปกรณ์ไม่ได้ ให้ใช้ธีมขาว
  function getSystemTheme() {
    try {
      if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        return 'dark';
      }
      if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
        return 'light';
      }
    } catch (e) {}
    // หากระบุตามอุปกรณ์ไม่ได้ ให้ใช้ธีมขาว (Light Theme)
    return 'light';
  }

  function resolveEffectiveTheme(mode) {
    if (mode === 'dark') return 'dark';
    if (mode === 'light') return 'light';
    return getSystemTheme(); // mode === 'system'
  }

  var savedThemeMode = localStorage.getItem('cs_theme_mode');
  if (!savedThemeMode || (savedThemeMode !== 'light' && savedThemeMode !== 'dark' && savedThemeMode !== 'system')) {
    savedThemeMode = 'system';
    localStorage.setItem('cs_theme_mode', 'system');
  }

  // ป้องกันการกระพริบของธีมและภาษา
  var initialEffectiveTheme = resolveEffectiveTheme(savedThemeMode);
  document.documentElement.setAttribute('lang', savedLang);
  document.documentElement.setAttribute('data-theme', initialEffectiveTheme);
  document.documentElement.setAttribute('data-theme-mode', savedThemeMode);
  localStorage.setItem('cs_theme', initialEffectiveTheme);

  // Reflex Glass Opacity State (Range 25% – 100%, Default 60%)
  var savedGlassOpacity = localStorage.getItem('cs_glass_opacity');
  if (!savedGlassOpacity || savedGlassOpacity === '0.68' || savedGlassOpacity === '0.50') {
    savedGlassOpacity = '0.60';
    localStorage.setItem('cs_glass_opacity', '0.60');
  }

  document.documentElement.style.setProperty('--glass-opacity', savedGlassOpacity);

  function applyGlassEffect(opacity) {
    var numVal = Math.round(parseFloat(opacity) * 100);
    if (isNaN(numVal)) numVal = 60;
    numVal = Math.max(25, Math.min(100, numVal));

    var cleanOpacity = (numVal / 100).toFixed(2);
    document.documentElement.style.setProperty('--glass-opacity', cleanOpacity);
    localStorage.setItem('cs_glass_opacity', cleanOpacity);

    var badge = document.getElementById('glassValBadge');
    if (badge) {
      badge.textContent = numVal + '%';
    }

    var opText = document.getElementById('glassOpacityVal');
    if (opText) {
      opText.textContent = numVal + '%';
    }

    var slider = document.getElementById('glassSlider');
    if (slider) {
      slider.value = numVal;
      var trackPercent = ((numVal - 25) / (100 - 25)) * 100;
      slider.style.setProperty('--slider-fill', trackPercent.toFixed(1) + '%');
    }
  }

  window.setGlassOpacity = function(val) {
    applyGlassEffect(val);
  };

  function applyThemeMode(mode) {
    if (mode !== 'light' && mode !== 'dark' && mode !== 'system') {
      mode = 'system';
    }
    savedThemeMode = mode;
    localStorage.setItem('cs_theme_mode', mode);

    var effectiveTheme = resolveEffectiveTheme(mode);
    localStorage.setItem('cs_theme', effectiveTheme);
    document.documentElement.setAttribute('data-theme', effectiveTheme);
    document.documentElement.setAttribute('data-theme-mode', mode);

    // อัปเดตป้ายสถานะใน Popover (รองรับทั้งภาษาไทยและอังกฤษ)
    var tag = document.getElementById('themeActiveTag');
    if (tag) {
      var thLabel = '';
      var enLabel = '';
      if (mode === 'system') {
        thLabel = effectiveTheme === 'dark' ? 'ระบบ (มืด)' : 'ระบบ (ขาว)';
        enLabel = effectiveTheme === 'dark' ? 'Auto (Dark)' : 'Auto (Light)';
      } else if (mode === 'light') {
        thLabel = 'ขาว (สว่าง)';
        enLabel = 'Light';
      } else {
        thLabel = 'ดำ (มืด)';
        enLabel = 'Dark';
      }
      tag.innerHTML = '<span class="lang-th">' + thLabel + '</span><span class="lang-en">' + enLabel + '</span>';
    }

    // อัปเดตปุ่มในตัวเลือก
    var optBtns = document.querySelectorAll('.theme-option-btn');
    optBtns.forEach(function(btn) {
      if (btn.getAttribute('data-theme-val') === mode) {
        btn.classList.add('active');
        btn.setAttribute('aria-selected', 'true');
      } else {
        btn.classList.remove('active');
        btn.setAttribute('aria-selected', 'false');
      }
    });

    // อัปเดตไอคอนของปุ่ม Theme (โหมด Auto ใช้จอภาพพร้อมตัวอักษร A)
    var themeIcon = document.getElementById('themeIcon');
    if (themeIcon) {
      if (mode === 'system') {
        // ไอคอนจอภาพพร้อมตัวอักษร A (Computer + Letter A) สำหรับ Auto System
        themeIcon.innerHTML = '<rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line><path d="M10 13.5l2-6 2 6M10.6 11.5h2.8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path>';
      } else if (effectiveTheme === 'light') {
        // ไอคอนพระอาทิตย์ (Sun)
        themeIcon.innerHTML = '<circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>';
      } else {
        // ไอคอนพระจันทร์ (Moon)
        themeIcon.innerHTML = '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>';
      }
    }

    updateThemeBtnTooltip();
  }

  function updateThemeBtnTooltip() {
    var themeBtn = document.getElementById('themeBtn');
    if (!themeBtn) return;
    var curLang = document.documentElement.getAttribute('lang') || 'th';
    var curMode = savedThemeMode;
    var eff = resolveEffectiveTheme(curMode);
    if (curLang === 'en') {
      var enDesc = (curMode === 'system') ? ('System Auto (' + (eff === 'dark' ? 'Dark' : 'Light') + ')') : (curMode === 'dark' ? 'Dark' : 'Light');
      themeBtn.setAttribute('title', 'Theme Settings: ' + enDesc + ' (Click to change Light / Dark / Auto)');
    } else {
      var thDesc = (curMode === 'system') ? ('ตามอุปกรณ์ (กำลังใช้: ' + (eff === 'dark' ? 'มืด' : 'ขาว') + ')') : (curMode === 'dark' ? 'ดำ' : 'ขาว');
      themeBtn.setAttribute('title', 'ตั้งค่าธีม: ' + thDesc + ' (คลิกเพื่อเปลี่ยน ขาว/ดำ/ตามอุปกรณ์)');
    }
  }
  window.setThemeMode = function(mode) {
    applyThemeMode(mode);
  };

  window.toggleMenu = function() {
    var menu = document.getElementById('navMenu');
    if (menu) menu.classList.toggle('show');
  };

  function initApp() {
    applyLanguage(savedLang);
    applyGlassEffect(savedGlassOpacity);

    // Initializing Reflex Glass Opacity Controller (Bug-free & Touch/Drag Safe)
    var glassBtn = document.getElementById('glassControlBtn');
    var glassPopover = document.getElementById('glassPopover');
    var glassSlider = document.getElementById('glassSlider');
    var resetBtn = document.getElementById('glassResetBtn');

    if (glassBtn && glassPopover) {
      var isDraggingSlider = false;

      glassBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        var themePopover = document.getElementById('themePopover');
        if (themePopover && themePopover.classList.contains('show')) {
          themePopover.classList.remove('show');
          var tb = document.getElementById('themeBtn');
          if (tb) tb.setAttribute('aria-expanded', 'false');
        }

        var isOpen = glassPopover.classList.toggle('show');
        glassBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        glassPopover.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
      });

      // Prevent clicks inside popover from bubbling up to document
      glassPopover.addEventListener('click', function(e) {
        e.stopPropagation();
      });

      if (glassSlider) {
        glassSlider.addEventListener('pointerdown', function() {
          isDraggingSlider = true;
        });

        window.addEventListener('pointerup', function() {
          setTimeout(function() {
            isDraggingSlider = false;
          }, 80);
        });

        glassSlider.addEventListener('input', function(e) {
          var val = parseInt(e.target.value, 10);
          applyGlassEffect((val / 100).toFixed(2));
        });
      }

      if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
          e.stopPropagation();
          applyGlassEffect('0.60');
        });
      }

      // Close popover when clicking outside (safe against dragging)
      document.addEventListener('click', function(e) {
        if (isDraggingSlider) return;
        if (glassPopover.classList.contains('show') && !glassPopover.contains(e.target) && !glassBtn.contains(e.target)) {
          glassPopover.classList.remove('show');
          glassBtn.setAttribute('aria-expanded', 'false');
          glassPopover.setAttribute('aria-hidden', 'true');
        }
      });

      // Close on Escape key
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && glassPopover.classList.contains('show')) {
          glassPopover.classList.remove('show');
          glassBtn.setAttribute('aria-expanded', 'false');
          glassPopover.setAttribute('aria-hidden', 'true');
        }
      });
    }

    // Initializing Universal Theme Selector (ขาว / ดำ / ตามอุปกรณ์)
    var themeBtn = document.getElementById('themeBtn');
    var themePopover = document.getElementById('themePopover');

    if (themeBtn && themePopover) {
      themeBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        if (glassPopover && glassPopover.classList.contains('show')) {
          glassPopover.classList.remove('show');
          if (glassBtn) glassBtn.setAttribute('aria-expanded', 'false');
        }

        var isOpen = themePopover.classList.toggle('show');
        themeBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        themePopover.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
      });

      themePopover.addEventListener('click', function(e) {
        e.stopPropagation();
      });

      var optionBtns = themePopover.querySelectorAll('.theme-option-btn');
      optionBtns.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
          e.stopPropagation();
          var val = btn.getAttribute('data-theme-val');
          applyThemeMode(val);
          themePopover.classList.remove('show');
          themeBtn.setAttribute('aria-expanded', 'false');
          themePopover.setAttribute('aria-hidden', 'true');
        });
      });

      document.addEventListener('click', function(e) {
        if (themePopover.classList.contains('show') && !themePopover.contains(e.target) && !themeBtn.contains(e.target)) {
          themePopover.classList.remove('show');
          themeBtn.setAttribute('aria-expanded', 'false');
          themePopover.setAttribute('aria-hidden', 'true');
        }
      });

      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && themePopover.classList.contains('show')) {
          themePopover.classList.remove('show');
          themeBtn.setAttribute('aria-expanded', 'false');
          themePopover.setAttribute('aria-hidden', 'true');
        }
      });
    }

    // ตรวจจับการเปลี่ยนธีมระดับ OS ของอุปกรณ์จริงแบบเรียลไทม์
    try {
      if (window.matchMedia) {
        var deviceMediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        var onDeviceThemeChange = function() {
          var curMode = localStorage.getItem('cs_theme_mode') || 'system';
          if (curMode === 'system') {
            applyThemeMode('system');
          }
        };
        if (deviceMediaQuery.addEventListener) {
          deviceMediaQuery.addEventListener('change', onDeviceThemeChange);
        } else if (deviceMediaQuery.addListener) {
          deviceMediaQuery.addListener(onDeviceThemeChange);
        }
      }
    } catch (e) {}

    // เรียกใช้อัปเดต UI ธีมทันที
    applyThemeMode(savedThemeMode);

    // Initializing Mobile Navigation Menu (Auto-close on outside tap or link click)
    var navMenu = document.getElementById('navMenu');
    var navToggle = document.querySelector('.mobile-nav-toggle');

    if (navMenu) {
      document.addEventListener('click', function(e) {
        if (navMenu.classList.contains('show')) {
          if (!navMenu.contains(e.target) && (!navToggle || !navToggle.contains(e.target))) {
            navMenu.classList.remove('show');
          }
        }
      });

      navMenu.addEventListener('click', function(e) {
        if (e.target.closest('a')) {
          navMenu.classList.remove('show');
        }
      });
    }

    // Initializing Back to Top Button
    var bttBtn = document.querySelector('.back-to-top');
    if (!bttBtn) {
      bttBtn = document.createElement('button');
      bttBtn.className = 'back-to-top';
      bttBtn.setAttribute('aria-label', 'Back to top');
      bttBtn.setAttribute('title', 'กลับขึ้นด้านบน (Back to top)');
      bttBtn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>';
      document.body.appendChild(bttBtn);
    }

    function updateBackToTop() {
      var scrollY = window.scrollY || window.pageYOffset;
      if (scrollY > 280) {
        bttBtn.classList.add('visible');
      } else {
        bttBtn.classList.remove('visible');
      }

      var footer = document.querySelector('.app-footer') || document.querySelector('footer');
      if (footer) {
        var footerRect = footer.getBoundingClientRect();
        var windowHeight = window.innerHeight;
        if (footerRect.top < windowHeight) {
          var overlap = windowHeight - footerRect.top;
          bttBtn.style.bottom = (overlap + 16) + 'px';
        } else {
          bttBtn.style.bottom = '';
        }
      }
    }

    window.addEventListener('scroll', updateBackToTop, { passive: true });
    window.addEventListener('resize', updateBackToTop, { passive: true });

    bttBtn.addEventListener('click', function() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // ==========================================================================
    // Smooth Scroll Reveal System (Native IntersectionObserver + a11y reduced-motion)
    // ==========================================================================
    function initScrollReveal() {
      var prefersReduced = false;
      try {
        prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      } catch (e) {}

      var targets = document.querySelectorAll('.topic-section, .subtopic-card, .section-card, .feature-card, .tool-card, .lab-card, .table-wrap');

      if (prefersReduced || !('IntersectionObserver' in window)) {
        for (var i = 0; i < targets.length; i++) {
          targets[i].classList.add('is-revealed');
        }
        return;
      }

      var observer = new IntersectionObserver(function(entries, obs) {
        for (var i = 0; i < entries.length; i++) {
          var entry = entries[i];
          if (entry.isIntersecting) {
            entry.target.classList.add('is-revealed');
            obs.unobserve(entry.target);
          }
        }
      }, {
        root: null,
        rootMargin: '0px 0px -40px 0px',
        threshold: 0.05
      });

      var vh = window.innerHeight || document.documentElement.clientHeight || 800;
      for (var j = 0; j < targets.length; j++) {
        var el = targets[j];
        var rect = el.getBoundingClientRect();
        // If element is already in the initial viewport, reveal immediately without delaying LCP
        if (rect.top < vh * 0.88) {
          el.classList.add('is-revealed');
        } else {
          el.classList.add('reveal-on-scroll');
          observer.observe(el);
        }
      }
    }

    initScrollReveal();

    // Dismiss Skeleton Screen smoothly
    function dismissSkeleton() {
      var sk = document.getElementById('skeleton-screen');
      if (sk && !sk.classList.contains('fade-out')) {
        sk.classList.add('fade-out');
        setTimeout(function() {
          if (sk && sk.parentNode) {
            sk.remove();
          }
        }, 380);
      }
    }

    if (document.readyState === 'complete') {
      setTimeout(dismissSkeleton, 280);
    } else {
      window.addEventListener('load', function() {
        setTimeout(dismissSkeleton, 280);
      });
    }
    // Safety fallback so screen never hangs
    setTimeout(dismissSkeleton, 1200);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
  } else {
    initApp();
  }
})();
