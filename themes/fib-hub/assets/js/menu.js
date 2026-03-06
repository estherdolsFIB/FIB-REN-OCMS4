/**
 * Mobile menu — HUB static pages
 * - Hamburger toggle for main nav
 * - Accordion sub-menus for nav items with dropdowns
 * - Auto-close when resizing to desktop
 * - Scroll detection for sticky header (transparent → white)
 */

const MOBILE_BP = 899;
const SCROLL_THRESHOLD = 50; // pixels scrolled before header changes

function initMobileMenu() {
  const toggle = document.querySelector('.hub-header__toggle');
  const nav = document.getElementById('header-nav');
  if (!toggle || !nav) return;

  // --- Hamburger toggle ---------------------------------------------------
  toggle.addEventListener('click', () => {
    const isOpen = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(isOpen));

    // Close all open sub-menus when closing the nav
    if (!isOpen) closeAllDropdowns(nav);
  });

  // --- Accordion sub-menus (mobile only) ----------------------------------
  const navItems = nav.querySelectorAll('.hub-header__nav-item');

  navItems.forEach((item) => {
    const link = item.querySelector('.hub-header__link--has-sub');
    const dropdown = item.querySelector('.hub-dropdown');
    if (!link || !dropdown) return;

    link.addEventListener('click', (e) => {
      // Only intercept in mobile viewport
      if (window.innerWidth > MOBILE_BP) return;

      e.preventDefault();

      const wasOpen = item.classList.contains('is-expanded');

      // Close siblings first
      navItems.forEach((sibling) => {
        if (sibling !== item) {
          sibling.classList.remove('is-expanded');
          const sibDrop = sibling.querySelector('.hub-dropdown');
          if (sibDrop) sibDrop.classList.remove('is-open');
        }
      });

      // Toggle current
      item.classList.toggle('is-expanded', !wasOpen);
      dropdown.classList.toggle('is-open', !wasOpen);
    });
  });

  // --- Close on resize to desktop -----------------------------------------
  window.addEventListener('resize', () => {
    if (window.innerWidth > MOBILE_BP) {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
      closeAllDropdowns(nav);
    }
  });

  // --- Close on click outside header or nav --------------------------------
  document.addEventListener('click', (e) => {
    if (window.innerWidth > MOBILE_BP) return;
    const header = document.querySelector('.hub-header');
    if (!header.contains(e.target) && !nav.contains(e.target)) {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
      closeAllDropdowns(nav);
    }
  });

  // --- Lock body scroll when mobile nav is open ----------------------------
  const observer = new MutationObserver(() => {
    document.body.style.overflow = nav.classList.contains('is-open') ? 'hidden' : '';
  });
  observer.observe(nav, { attributes: true, attributeFilter: ['class'] });
}

function closeAllDropdowns(nav) {
  nav.querySelectorAll('.hub-header__nav-item').forEach((item) => {
    item.classList.remove('is-expanded');
    const drop = item.querySelector('.hub-dropdown');
    if (drop) drop.classList.remove('is-open');
  });
}

/**
 * Sticky header scroll behavior
 * When scrolling down, adds .is-scrolled to change transparent header to white
 * Also swaps logo from negative (white) to positive (color) version
 */
function initStickyHeader() {
  const header = document.querySelector('.hub-header');
  if (!header) return;

  const isNegativeHeader = header.classList.contains('hub-header--negative');
  const logoImg = header.querySelector('.hub-header__logo-img');

  // Store original logo src if it's a negative header
  const logoNegSrc = isNegativeHeader && logoImg ? logoImg.src : null;
  const logoPosSrc = logoNegSrc ? logoNegSrc.replace('logo_neg.svg', 'logo_pos.svg') : null;

  let lastScroll = 0;

  function handleScroll() {
    const currentScroll = window.pageYOffset || document.documentElement.scrollTop;

    if (currentScroll > SCROLL_THRESHOLD) {
      header.classList.add('is-scrolled');
      // Change logo to positive version when scrolled (only for negative header)
      if (isNegativeHeader && logoImg && logoPosSrc) {
        logoImg.src = logoPosSrc;
      }
    } else {
      header.classList.remove('is-scrolled');
      // Restore negative logo when at top
      if (isNegativeHeader && logoImg && logoNegSrc) {
        logoImg.src = logoNegSrc;
      }
    }

    lastScroll = currentScroll;
  }

  window.addEventListener('scroll', handleScroll, { passive: true });

  // Check initial state
  handleScroll();
}

/**
 * Hero Slider
 * - Auto-play with configurable interval
 * - Navigation dots
 * - Arrow controls
 * - Touch/swipe support
 */
function initHeroSlider() {
  const slider = document.querySelector('.hub-hero__slider');
  if (!slider) return;

  const slides = slider.querySelectorAll('.hub-hero__slide');
  const dots = slider.querySelectorAll('.hub-hero__nav-dot');
  const prevBtn = slider.querySelector('.hub-hero__arrow--prev');
  const nextBtn = slider.querySelector('.hub-hero__arrow--next');

  if (slides.length === 0) return;

  let currentSlide = 0;
  const autoplayInterval = 6000; // 6 seconds
  let autoplayTimer = null;

  // Update active slide and dot
  function goToSlide(index) {
    // Remove active class from all
    slides.forEach((slide) => slide.classList.remove('hub-hero__slide--active'));
    dots.forEach((dot) => dot.classList.remove('hub-hero__nav-dot--active'));

    // Add active class to current
    currentSlide = (index + slides.length) % slides.length;
    slides[currentSlide].classList.add('hub-hero__slide--active');
    dots[currentSlide].classList.add('hub-hero__nav-dot--active');
  }

  // Next slide
  function nextSlide() {
    goToSlide(currentSlide + 1);
    resetAutoplay();
  }

  // Previous slide
  function prevSlide() {
    goToSlide(currentSlide - 1);
    resetAutoplay();
  }

  // Autoplay
  function startAutoplay() {
    autoplayTimer = setInterval(nextSlide, autoplayInterval);
  }

  function stopAutoplay() {
    if (autoplayTimer) {
      clearInterval(autoplayTimer);
      autoplayTimer = null;
    }
  }

  function resetAutoplay() {
    stopAutoplay();
    startAutoplay();
  }

  // Event listeners
  if (nextBtn) nextBtn.addEventListener('click', nextSlide);
  if (prevBtn) prevBtn.addEventListener('click', prevSlide);

  dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
      goToSlide(index);
      resetAutoplay();
    });
  });

  // Keyboard navigation
  document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') prevSlide();
    if (e.key === 'ArrowRight') nextSlide();
  });

  // Touch swipe support
  let touchStartX = 0;
  let touchEndX = 0;

  slider.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
  }, { passive: true });

  slider.addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
  }, { passive: true });

  function handleSwipe() {
    const swipeThreshold = 50;
    const diff = touchStartX - touchEndX;

    if (Math.abs(diff) > swipeThreshold) {
      if (diff > 0) {
        // Swipe left → next
        nextSlide();
      } else {
        // Swipe right → prev
        prevSlide();
      }
    }
  }

  // Pause autoplay on hover (desktop only)
  slider.addEventListener('mouseenter', () => {
    if (window.innerWidth > MOBILE_BP) stopAutoplay();
  });

  slider.addEventListener('mouseleave', () => {
    if (window.innerWidth > MOBILE_BP) startAutoplay();
  });

  // Start autoplay
  startAutoplay();
}

/**
 * Q&A Accordion
 * - Toggle open/close states
 * - Smooth expand/collapse animation
 */
function initQAAccordion() {
  const qaItems = document.querySelectorAll('.hub-qa-item');
  if (qaItems.length === 0) return;

  qaItems.forEach((item) => {
    const questionWrapper = item.querySelector('.hub-qa-item__question-wrapper');
    if (!questionWrapper) return;

    questionWrapper.addEventListener('click', () => {
      const isOpen = item.classList.contains('hub-qa-item--open');

      // Close all other items (optional: comment out for multi-open behavior)
      qaItems.forEach((otherItem) => {
        if (otherItem !== item) {
          otherItem.classList.remove('hub-qa-item--open');
        }
      });

      // Toggle current item
      item.classList.toggle('hub-qa-item--open', !isOpen);
    });
  });
}

// Init on DOM ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initStickyHeader();
    initHeroSlider();
    initQAAccordion();
  });
} else {
  initMobileMenu();
  initStickyHeader();
  initHeroSlider();
  initQAAccordion();
}
