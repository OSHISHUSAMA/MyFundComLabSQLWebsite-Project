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
  }

  window.toggleLanguage = function() {
    var current = document.documentElement.getAttribute('lang') || 'th';
    applyLanguage(current === 'th' ? 'en' : 'th');
  };

  window.setLanguage = function(lang) {
    applyLanguage(lang);
  };

  // ตั้งค่าทันทีเพื่อป้องกันการกระพริบของเนื้อหา
  document.documentElement.setAttribute('lang', savedLang);

  // Reflex Glass Opacity, Blur & Aurora Glow State (Default 50% for optimal readability)
  var savedGlassOpacity = localStorage.getItem('cs_glass_opacity');
  if (!savedGlassOpacity || savedGlassOpacity === '0.68') {
    savedGlassOpacity = '0.50';
    localStorage.setItem('cs_glass_opacity', '0.50');
  }
  var savedGlassBlur = localStorage.getItem('cs_glass_blur') || '20px';
  var savedAuroraGlow = localStorage.getItem('cs_aurora_glow') !== '0' ? '1' : '0';

  document.documentElement.style.setProperty('--glass-opacity', savedGlassOpacity);
  document.documentElement.style.setProperty('--glass-blur', savedGlassBlur);
  document.documentElement.style.setProperty('--ambient-aurora-opacity', savedAuroraGlow === '1' ? '0.85' : '0');

  function applyGlassEffect(opacity, blur) {
    document.documentElement.style.setProperty('--glass-opacity', opacity);
    if (blur) {
      document.documentElement.style.setProperty('--glass-blur', blur);
    }
    localStorage.setItem('cs_glass_opacity', opacity);
    if (blur) {
      localStorage.setItem('cs_glass_blur', blur);
    }

    var badge = document.getElementById('glassValBadge');
    if (badge) {
      badge.textContent = Math.round(parseFloat(opacity) * 100) + '%';
    }

    var opText = document.getElementById('glassOpacityVal');
    if (opText) {
      opText.textContent = Math.round(parseFloat(opacity) * 100) + '%';
    }

    var slider = document.getElementById('glassSlider');
    if (slider) {
      slider.value = Math.round(parseFloat(opacity) * 100);
    }

    var blurSlider = document.getElementById('glassBlurSlider');
    var blurText = document.getElementById('glassBlurVal');
    if (blur) {
      var numBlur = parseInt(blur, 10);
      if (blurSlider) blurSlider.value = numBlur;
      if (blurText) blurText.textContent = numBlur + 'px';
    }

    var presetBtns = document.querySelectorAll('.glass-preset-btn');
    presetBtns.forEach(function(btn) {
      var btnOp = btn.getAttribute('data-opacity');
      if (Math.abs(parseFloat(btnOp) - parseFloat(opacity)) < 0.05) {
        btn.classList.add('active');
      } else {
        btn.classList.remove('active');
      }
    });
  }

  window.setGlassOpacity = function(val, blur) {
    applyGlassEffect(val, blur);
  };

  document.addEventListener('DOMContentLoaded', function() {
    applyLanguage(savedLang);
    applyGlassEffect(savedGlassOpacity, savedGlassBlur);

    // Initializing Glass Opacity Controller
    var glassBtn = document.getElementById('glassControlBtn');
    var glassPopover = document.getElementById('glassPopover');
    var glassSlider = document.getElementById('glassSlider');
    var blurSlider = document.getElementById('glassBlurSlider');
    var blurText = document.getElementById('glassBlurVal');
    var presetBtns = document.querySelectorAll('.glass-preset-btn');
    var auroraBtn = document.getElementById('toggleAuroraBtn');
    var auroraText = document.getElementById('auroraStatusText');

    if (glassBtn && glassPopover) {
      glassBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        var isOpen = glassPopover.classList.toggle('show');
        glassBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });

      document.addEventListener('click', function(e) {
        if (!glassPopover.contains(e.target) && e.target !== glassBtn && !glassBtn.contains(e.target)) {
          glassPopover.classList.remove('show');
          glassBtn.setAttribute('aria-expanded', 'false');
        }
      });

      if (glassSlider) {
        glassSlider.addEventListener('input', function(e) {
          var val = (e.target.value / 100).toFixed(2);
          applyGlassEffect(val);
        });
      }

      if (blurSlider) {
        blurSlider.addEventListener('input', function(e) {
          var bVal = e.target.value + 'px';
          document.documentElement.style.setProperty('--glass-blur', bVal);
          localStorage.setItem('cs_glass_blur', bVal);
          if (blurText) blurText.textContent = bVal;
        });
      }

      presetBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
          var op = btn.getAttribute('data-opacity');
          var blur = btn.getAttribute('data-blur');
          applyGlassEffect(op, blur);
        });
      });

      function updateAuroraUI(enabled) {
        document.documentElement.style.setProperty('--ambient-aurora-opacity', enabled ? '0.85' : '0');
        localStorage.setItem('cs_aurora_glow', enabled ? '1' : '0');
        if (auroraText) {
          auroraText.textContent = enabled ? 'เปิด (ON)' : 'ปิด (OFF)';
        }
        if (auroraBtn) {
          if (enabled) {
            auroraBtn.classList.add('active');
          } else {
            auroraBtn.classList.remove('active');
          }
        }
      }

      if (auroraBtn) {
        auroraBtn.addEventListener('click', function() {
          var isNowOn = (localStorage.getItem('cs_aurora_glow') !== '1');
          updateAuroraUI(isNowOn);
        });
        updateAuroraUI(savedAuroraGlow === '1');
      }
    }

    // Universal Theme Toggle Support for all pages (including PHP labs)
    var themeBtn = document.getElementById('themeBtn');
    var themeIcon = document.getElementById('themeIcon');
    if (themeBtn && !themeBtn.getAttribute('data-bound')) {
      themeBtn.setAttribute('data-bound', 'true');
      var currentTheme = localStorage.getItem('cs_theme') || 'dark';

      function updateThemeUI(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('cs_theme', theme);
        if (themeIcon) {
          if (theme === 'light') {
            themeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>';
          } else {
            themeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>';
          }
        }
      }
      updateThemeUI(currentTheme);

      themeBtn.addEventListener('click', function() {
        currentTheme = (document.documentElement.getAttribute('data-theme') === 'dark') ? 'light' : 'dark';
        updateThemeUI(currentTheme);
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
  });
})();
