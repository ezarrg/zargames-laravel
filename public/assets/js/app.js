(function () {
  'use strict';

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(pointer: fine)').matches;

  /* ---------- Smooth scroll (Lenis) ---------- */
  let lenis = null;
  if (!prefersReduced && window.Lenis) {
    lenis = new Lenis({
      lerp: 0.1,
      duration: 1.2,
      smoothWheel: true,
      wheelMultiplier: 1,
      autoRaf: false,
    });
    function raf(time) {
      lenis.raf(time);
      requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    if (window.ScrollTrigger) {
      lenis.on('scroll', ScrollTrigger.update);
    }

    // anchor links go through lenis
    document.querySelectorAll('a[href^="#"]').forEach((a) => {
      a.addEventListener('click', (e) => {
        const id = a.getAttribute('href');
        if (id.length > 1) {
          const target = document.querySelector(id);
          if (target) {
            e.preventDefault();
            lenis.scrollTo(target, { offset: -90, duration: 1.4 });
          }
        }
      });
    });
  }

  /* ---------- Custom cursor ---------- */
  if (finePointer) {
    const cursor = document.querySelector('.cursor');
    if (cursor) {
      let cx = window.innerWidth / 2, cy = window.innerHeight / 2;
      let tx = cx, ty = cy;

      window.addEventListener('mousemove', (e) => {
        tx = e.clientX; ty = e.clientY;
      }, { passive: true });

      (function loop() {
        cx += (tx - cx) * 0.18;
        cy += (ty - cy) * 0.18;
        cursor.style.transform = `translate(${cx}px, ${cy}px) translate(-50%, -50%)`;
        requestAnimationFrame(loop);
      })();

      const hoverables = 'a, button, [data-magnetic], input, select, textarea, .card-hover';
      document.body.addEventListener('mouseover', (e) => {
        if (e.target.closest(hoverables)) cursor.classList.add('is-hover');
      });
      document.body.addEventListener('mouseout', (e) => {
        if (e.target.closest(hoverables)) cursor.classList.remove('is-hover');
      });
    }
  }

  /* ---------- Magnetic buttons ---------- */
  if (finePointer && window.gsap && !prefersReduced) {
    document.querySelectorAll('[data-magnetic]').forEach((el) => {
      const strength = 0.35;
      el.addEventListener('mousemove', (e) => {
        const r = el.getBoundingClientRect();
        const x = e.clientX - r.left - r.width / 2;
        const y = e.clientY - r.top - r.height / 2;
        gsap.to(el, { x: x * strength, y: y * strength, duration: 0.5, ease: 'power3.out' });
      });
      el.addEventListener('mouseleave', () => {
        gsap.to(el, { x: 0, y: 0, duration: 0.7, ease: 'elastic.out(1, 0.4)' });
      });
    });
  }

  /* ---------- Nav background on scroll ---------- */
  const nav = document.querySelector('[data-nav]');
  if (nav) {
    const onScroll = () => {
      if (window.scrollY > 24) nav.classList.add('is-scrolled');
      else nav.classList.remove('is-scrolled');
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ---------- Dropdown ---------- */
  document.querySelectorAll('[data-dropdown]').forEach((dd) => {
    const toggle = dd.querySelector('[data-dropdown-toggle]');
    const menu = dd.querySelector('[data-dropdown-menu]');
    if (!toggle || !menu) return;
    toggle.addEventListener('click', (e) => {
      e.stopPropagation();
      menu.classList.toggle('hidden');
    });
    document.addEventListener('click', () => menu.classList.add('hidden'));
  });

  /* ---------- Reveal on scroll ---------- */
  if (window.gsap && window.ScrollTrigger && !prefersReduced) {
    gsap.registerPlugin(ScrollTrigger);

    document.querySelectorAll('.reveal').forEach((el) => {
      gsap.to(el, {
        opacity: 1, y: 0, duration: 1.1, ease: 'power3.out',
        scrollTrigger: { trigger: el, start: 'top 88%', once: true },
      });
    });
    document.querySelectorAll('.reveal-x').forEach((el) => {
      gsap.to(el, {
        opacity: 1, x: 0, duration: 1.1, ease: 'power3.out',
        scrollTrigger: { trigger: el, start: 'top 88%', once: true },
      });
    });

    // stagger children within [data-stagger]
    document.querySelectorAll('[data-stagger]').forEach((group) => {
      const items = group.children;
      gsap.fromTo(items, { opacity: 0, y: 26 }, {
        opacity: 1, y: 0, duration: 0.9, ease: 'power3.out', stagger: 0.08,
        scrollTrigger: { trigger: group, start: 'top 85%', once: true },
      });
    });

    // parallax
    document.querySelectorAll('[data-parallax]').forEach((el) => {
      const speed = parseFloat(el.dataset.parallax) || 0.2;
      gsap.to(el, {
        yPercent: speed * -100,
        ease: 'none',
        scrollTrigger: { trigger: el, start: 'top bottom', end: 'bottom top', scrub: true },
      });
    });

    // counters
    document.querySelectorAll('[data-count]').forEach((el) => {
      const target = parseFloat(el.dataset.count) || 0;
      const obj = { v: 0 };
      ScrollTrigger.create({
        trigger: el, start: 'top 90%', once: true,
        onEnter: () => {
          gsap.to(obj, {
            v: target, duration: 1.8, ease: 'power2.out',
            onUpdate: () => {
              el.textContent = target % 1 === 0 ? Math.round(obj.v).toLocaleString('id-ID') : obj.v.toFixed(1);
            },
          });
        },
      });
    });
  } else {
    document.querySelectorAll('.reveal, .reveal-x').forEach((el) => {
      el.style.opacity = 1; el.style.transform = 'none';
    });
  }

  /* ---------- Hero card gentle float + hover ---------- */
  if (window.gsap) {
    const baseRot = { 'card-1': -7, 'card-2': 2, 'card-3': 9 };

    document.querySelectorAll('.hero-card').forEach((card, i) => {
      const key = ['card-1', 'card-2', 'card-3'][i];
      const rot = baseRot[key] ?? 0;
      const lift = i % 2 === 0 ? -7 : 7;

      gsap.set(card, { rotation: rot, transformOrigin: '50% 60%' });

      let floatTween = null;

      if (!prefersReduced) {
        floatTween = gsap.to(card, {
          y: lift,
          duration: 3.6 + i * 0.7,
          ease: 'sine.inOut',
          yoyo: true,
          repeat: -1,
          delay: i * 0.35,
        });
      }

      card.addEventListener('mouseenter', () => {
        if (floatTween) floatTween.pause();
        gsap.to(card, { y: -16, scale: 1.05, rotation: rot * 0.4, duration: 0.6, ease: 'power3.out', overwrite: 'auto' });
      });

      card.addEventListener('mouseleave', () => {
        gsap.to(card, { y: 0, scale: 1, rotation: rot, duration: 0.7, ease: 'power3.out', overwrite: 'auto', onComplete: () => { if (floatTween) floatTween.resume(); } });
      });
    });
  }

  /* ---------- Hero title split ---------- */
  if (window.gsap && !prefersReduced) {
    document.querySelectorAll('[data-split]').forEach((el) => {
      const text = el.textContent;
      el.textContent = '';
      [...text].forEach((ch, i) => {
        const span = document.createElement('span');
        span.style.display = 'inline-block';
        span.textContent = ch === ' ' ? '\u00a0' : ch;
        el.appendChild(span);
      });
      gsap.from(el.children, {
        yPercent: 110, opacity: 0, duration: 1, ease: 'power3.out', stagger: 0.02, delay: 0.2,
      });
    });
  }

  /* ---------- Flash auto-dismiss ---------- */
  document.querySelectorAll('[data-flash]').forEach((el) => {
    setTimeout(() => {
      el.style.transition = 'opacity .4s, transform .4s';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-8px)';
      setTimeout(() => el.remove(), 450);
    }, 4000);
  });
})();
