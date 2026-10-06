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
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
  } else {
    initApp();
  }
})();
