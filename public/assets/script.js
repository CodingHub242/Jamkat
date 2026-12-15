

/* ==========================================
   JAMKAT INTERACTIVE VISUAL EFFECTS
   ========================================== */

document.addEventListener('DOMContentLoaded', () => {

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    const isTouchDevice = window.matchMedia(
        '(hover: none), (pointer: coarse)'
    ).matches;


    /* ======================================
       1. SCROLL REVEAL
    ====================================== */

    const revealElements = document.querySelectorAll('[data-reveal]');

    if ('IntersectionObserver' in window && !reducedMotion) {

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {

                entries.forEach(entry => {

                    if (!entry.isIntersecting) return;

                    entry.target.classList.add('effect-visible');

                    observer.unobserve(entry.target);

                });

            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -35px 0px'
            }
        );

        revealElements.forEach(element => {
            revealObserver.observe(element);
        });

    } else {

        revealElements.forEach(element => {
            element.classList.add('effect-visible');
        });

    }


    /* ======================================
       2. PARALLAX SCROLLING
    ====================================== */

    if (!reducedMotion) {

        const parallaxImages = document.querySelectorAll(
            '[data-image-parallax]'
        );

        let parallaxScheduled = false;

        function updateParallax() {

            const viewportHeight = window.innerHeight;

            parallaxImages.forEach(image => {

                const rect = image.getBoundingClientRect();

                if (
                    rect.bottom < -100 ||
                    rect.top > viewportHeight + 100
                ) return;

                const progress =
                    (viewportHeight - rect.top) /
                    (viewportHeight + rect.height);

                const movement = (progress - 0.5) * 35;

                image.style.transform =
                    `translate3d(0, ${movement}px, 0)`;
            });

            parallaxScheduled = false;
        }

        window.addEventListener('scroll', () => {

            if (parallaxScheduled) return;

            requestAnimationFrame(updateParallax);

            parallaxScheduled = true;

        }, { passive: true });

        updateParallax();
    }

    const parallaxBands = document.querySelectorAll('[data-parallax-band]');

    if (!reducedMotion && parallaxBands.length) {
        let bandParallaxScheduled = false;

        function updateBandParallax() {
            const viewportHeight = window.innerHeight;

            parallaxBands.forEach(band => {
                const rect = band.getBoundingClientRect();

                if (rect.bottom < -120 || rect.top > viewportHeight + 120) return;

                const progress =
                    (viewportHeight - rect.top) /
                    (viewportHeight + rect.height);
                const movement = (progress - 0.5) * 48;

                band.style.setProperty('--trust-parallax-y', `${movement}px`);
            });

            bandParallaxScheduled = false;
        }

        function scheduleBandParallax() {
            if (bandParallaxScheduled) return;

            requestAnimationFrame(updateBandParallax);
            bandParallaxScheduled = true;
        }

        window.addEventListener('scroll', scheduleBandParallax, { passive: true });
        window.addEventListener('resize', scheduleBandParallax);
        updateBandParallax();
    }


    /* ======================================
       3. MOUSE TILT + POINTER GLOW
    ====================================== */

    if (!reducedMotion && !isTouchDevice) {

        const tiltElements = document.querySelectorAll('[data-tilt]');

        tiltElements.forEach(element => {

            let animationFrame = null;

            element.addEventListener('pointermove', event => {

                if (animationFrame) {
                    cancelAnimationFrame(animationFrame);
                }

                animationFrame = requestAnimationFrame(() => {

                    const rect = element.getBoundingClientRect();

                    const x = event.clientX - rect.left;
                    const y = event.clientY - rect.top;

                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;

                    const rotateX =
                        ((y - centerY) / centerY) * -5;

                    const rotateY =
                        ((x - centerX) / centerX) * 5;

                    if (element.classList.contains('card')) {

                        element.style.setProperty(
                            '--tilt-x',
                            `${rotateX}deg`
                        );

                        element.style.setProperty(
                            '--tilt-y',
                            `${rotateY}deg`
                        );
                    }

                    element.style.setProperty(
                        '--pointer-x',
                        `${(x / rect.width) * 100}%`
                    );

                    element.style.setProperty(
                        '--pointer-y',
                        `${(y / rect.height) * 100}%`
                    );

                });

            });

            element.addEventListener('pointerleave', () => {

                if (animationFrame) {
                    cancelAnimationFrame(animationFrame);
                }

                element.style.setProperty('--tilt-x', '0deg');
                element.style.setProperty('--tilt-y', '0deg');

                element.style.setProperty('--pointer-x', '50%');
                element.style.setProperty('--pointer-y', '50%');

            });

        });

    }


    /* ======================================
       4. HERO MOUSE DEPTH
    ====================================== */

    if (!reducedMotion && !isTouchDevice) {

        const heroPhoto = document.querySelector('.hero-photo');

        if (heroPhoto) {

            heroPhoto.addEventListener('pointermove', event => {

                const rect = heroPhoto.getBoundingClientRect();

                const x = (event.clientX - rect.left) / rect.width;
                const y = (event.clientY - rect.top) / rect.height;

                const moveX = (x - 0.5) * 12;
                const moveY = (y - 0.5) * 12;

                heroPhoto.style.transform =
                    `perspective(1000px)
                     rotateY(${moveX}deg)
                     rotateX(${-moveY}deg)`;

            });

            heroPhoto.addEventListener('pointerleave', () => {
                heroPhoto.style.transform = '';
            });

        }

    }


    /* ======================================
       5. FLOATING TECH PARTICLES
    ====================================== */

    if (!reducedMotion) {

        document.querySelectorAll('[data-particles]').forEach(canvas => {

            const context = canvas.getContext('2d');

            if (!context) return;

            let width = 0;
            let height = 0;
            let particles = [];
            let animationId = null;
            let isVisible = false;

            const mobile = window.matchMedia(
                '(max-width: 768px)'
            ).matches;

            const particleCount = mobile ? 20 : 145;

            const mouse = {
                x: -1000,
                y: -1000,
                active: false
            };

            function createParticle() {

                return {
                    x: Math.random() * width,
                    y: Math.random() * height,

                    radius: Math.random() * 2 + 0.6,

                    vx: (Math.random() - 0.5) * 0.35,
                    vy: (Math.random() - 0.5) * 0.35,

                    alpha: Math.random() * 0.45 + 0.15
                };

            }

            function resize() {

                const rect = canvas.getBoundingClientRect();

                const dpr = Math.min(
                    window.devicePixelRatio || 1,
                    2
                );

                width = rect.width;
                height = rect.height;

                canvas.width = Math.round(width * dpr);
                canvas.height = Math.round(height * dpr);

                context.setTransform(dpr, 0, 0, dpr, 0, 0);

                particles = Array.from(
                    { length: particleCount },
                    createParticle
                );

            }

            function render() {

                if (!isVisible) {
                    animationId = null;
                    return;
                }

                context.clearRect(0, 0, width, height);

                particles.forEach(particle => {

                    particle.x += particle.vx;
                    particle.y += particle.vy;

                    if (particle.x < 0 || particle.x > width) {
                        particle.vx *= -1;
                    }

                    if (particle.y < 0 || particle.y > height) {
                        particle.vy *= -1;
                    }

                    // Gentle mouse repulsion

                    if (mouse.active) {

                        const dx = particle.x - mouse.x;
                        const dy = particle.y - mouse.y;

                        const distance = Math.sqrt(
                            dx * dx + dy * dy
                        );

                        if (distance < 110 && distance > 0) {

                            const force = (110 - distance) / 110;

                            particle.x +=
                                (dx / distance) * force * 1.3;

                            particle.y +=
                                (dy / distance) * force * 1.3;

                        }
                    }

                    // Draw particle

                    context.beginPath();

                    context.arc(
                        particle.x,
                        particle.y,
                        particle.radius,
                        0,
                        Math.PI * 2
                    );

                    context.fillStyle =
                        `rgba(255, 158, 55, ${particle.alpha})`;

                    context.fill();

                });

                // Connect nearby particles

                for (let i = 0; i < particles.length; i++) {

                    for (let j = i + 1; j < particles.length; j++) {

                        const a = particles[i];
                        const b = particles[j];

                        const dx = a.x - b.x;
                        const dy = a.y - b.y;

                        const distance = Math.sqrt(
                            dx * dx + dy * dy
                        );

                        if (distance < 105) {

                            const opacity =
                                (1 - distance / 105) * 0.18;

                            context.beginPath();

                            context.moveTo(a.x, a.y);
                            context.lineTo(b.x, b.y);

                            context.strokeStyle =
                                `rgba(255, 158, 55, ${opacity})`;

                            context.lineWidth = 0.7;

                            context.stroke();

                        }
                    }
                }

                animationId = requestAnimationFrame(render);

            }

            function startAnimation() {

                if (isVisible && !animationId) {
                    animationId = requestAnimationFrame(render);
                }

            }

            function stopAnimation() {

                if (animationId) {
                    cancelAnimationFrame(animationId);
                    animationId = null;
                }

            }

            canvas.addEventListener('pointermove', event => {

                const rect = canvas.getBoundingClientRect();

                mouse.x = event.clientX - rect.left;
                mouse.y = event.clientY - rect.top;

                mouse.active = true;

            }, { passive: true });

            canvas.addEventListener('pointerleave', () => {
                mouse.active = false;
            });

            // Only animate particles while their section is visible.

            if ('IntersectionObserver' in window) {

                const observer = new IntersectionObserver(entries => {

                    entries.forEach(entry => {

                        isVisible = entry.isIntersecting;

                        if (isVisible) {
                            startAnimation();
                        } else {
                            stopAnimation();
                        }

                    });

                });

                observer.observe(canvas);

            } else {

                isVisible = true;
                startAnimation();

            }

            const resizeObserver = new ResizeObserver(resize);

            resizeObserver.observe(canvas);

            resize();

        });

    }

});


/* ==========================================
   HERO BACKGROUND PARALLAX (scroll)
   ========================================== */
(function () {

    const heroBackground = document.querySelector('.hero-background');

    if (!heroBackground) return;

    const hero =
        heroBackground.closest('[data-parallax-section]') ||
        heroBackground.closest('.hero');

    if (!hero) return;

    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    if (reduceMotion) return;

    let ticking = false;

    function updateHeroParallax() {

        const rect = hero.getBoundingClientRect();
        const viewport = window.innerHeight;

        // Only animate while the hero is on screen.
        if (rect.bottom > 0 && rect.top < viewport) {

            // How far the top of the hero has scrolled past the viewport top.
            const scrolled = Math.min(
                Math.max(-rect.top, 0),
                rect.height
            );

            // Background lags behind the scroll for a depth effect.
            const movement = scrolled * 0.55;

            heroBackground.style.transform =
                `translate3d(0, ${movement}px, 0)`;
        }

        ticking = false;
    }

    function onScroll() {
        if (ticking) return;
        requestAnimationFrame(updateHeroParallax);
        ticking = true;
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });

    updateHeroParallax();

})();

//     <script>
//         document.getElementById('year').textContent =
//             new Date().getFullYear();
//     </script>

document.addEventListener('DOMContentLoaded', () => {

    const toggle = document.querySelector('.mobile-toggle');
    const menu = document.querySelector('.mobile-menu');

    if (!toggle || !menu) return;

    toggle.addEventListener('click', () => {

        const isOpen = menu.classList.toggle('open');

        toggle.setAttribute('aria-expanded', String(isOpen));

        toggle.textContent = isOpen ? '✕' : '☰';

    });

});

// Update these details before publishing the website.
const JAMKAT = {
  phoneDisplay: '+233 XX XXX XXXX',
  whatsappNumber: '233XXXXXXXXX', // digits only, include Ghana country code 233
  email: 'hello@jamkat.com',
  location: 'Add shop address / area, Ghana'
};
function whatsapp(message='Hello Jamkat Technology Home. I would like to make an enquiry.') {
  const url = `https://wa.me/${JAMKAT.whatsappNumber}?text=${encodeURIComponent(message)}`;
  window.open(url, '_blank', 'noopener');
}
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-whatsapp]').forEach(el => el.addEventListener('click', e => { e.preventDefault(); whatsapp(el.dataset.message || undefined); }));
  document.querySelectorAll('[data-phone]').forEach(el => el.textContent = JAMKAT.phoneDisplay);
  document.querySelectorAll('[data-email]').forEach(el => el.textContent = JAMKAT.email);
  document.querySelectorAll('[data-location]').forEach(el => el.textContent = JAMKAT.location);
  const toggle=document.querySelector('.mobile-toggle'), menu=document.querySelector('.mobile-menu');
  if(toggle&&menu) toggle.addEventListener('click',()=>{menu.classList.toggle('open');toggle.setAttribute('aria-expanded',menu.classList.contains('open'));});
  const form=document.querySelector('#enquiry-form');
  if(form) form.addEventListener('submit',e=>{
    e.preventDefault(); const d=new FormData(form);
    const msg=`Hello Jamkat Technology Home.\nName: ${d.get('name')}\nPhone: ${d.get('phone')}\nEnquiry: ${d.get('type')}\nDetails: ${d.get('details')}`;
    whatsapp(msg);
  });
});
