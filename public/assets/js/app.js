import { initLenis } from './modules/lenis.js';
import { init3DTilt } from './modules/gsap-init.js';
import { initHeroAnimation } from './modules/hero-anim.js';
import { initMagneticButtons } from './modules/magnetic.js';
import { initPageTransitions } from './modules/page-transition.js';
import { initCounters } from './modules/counters.js';
import { initThreeHero } from './modules/three-scene.js';

document.addEventListener('DOMContentLoaded', () => {
  // 0. Global Mobile Navigation Toggle (all pages)
  const topbar = document.getElementById('topbar');
  const navToggle = document.querySelector('.nav-toggle');
  if (topbar && navToggle) {
    const closeNav = () => {
      topbar.classList.remove('is-open');
      navToggle.setAttribute('aria-expanded', 'false');
    };

    navToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = topbar.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', String(isOpen));
    });

    document.addEventListener('click', (e) => {
      if (topbar.classList.contains('is-open') && !e.target.closest('#topbar')) {
        closeNav();
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && topbar.classList.contains('is-open')) {
        closeNav();
      }
    });

    topbar.querySelectorAll('.mainnav a').forEach((link) => {
      link.addEventListener('click', closeNav);
    });
  }

  // 1. Lenis smooth scroll & GSAP synchronization
  initLenis();

  // 2. 3D card tilt & hover micro-interactions
  init3DTilt();

  // 3. Magnetic CTA buttons
  initMagneticButtons();

  // 4. Smooth page transitions
  initPageTransitions();

  // 5. Stat number counters
  initCounters();

  // 6. Three.js WebGL Particle background in hero
  initThreeHero();

  // 7. Hero SplitText entrance animation
  const vid = document.getElementById('vid');
  if (vid) {
    if (vid.readyState >= 2) {
      initHeroAnimation();
    } else {
      vid.addEventListener('loadeddata', initHeroAnimation, { once: true });
    }
  } else {
    initHeroAnimation();
  }
});
