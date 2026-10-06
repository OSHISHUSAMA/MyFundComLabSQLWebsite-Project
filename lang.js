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

  document.addEventListener('DOMContentLoaded', function() {
    applyLanguage(savedLang);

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
