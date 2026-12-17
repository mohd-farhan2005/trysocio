import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Mobile navigation drawer toggle
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!expanded));
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Interactive cursor spotlight & 3D pointer tilt
    if (!prefersReducedMotion) {
        document.querySelectorAll('.spotlight-card').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', `${e.clientX - rect.left}px`);
                card.style.setProperty('--my', `${e.clientY - rect.top}px`);
            });
        });

        document.querySelectorAll('[data-tilt-3d]').forEach((el) => {
            el.addEventListener('pointermove', (e) => {
                const rect = el.getBoundingClientRect();
                const nx = (e.clientX - rect.left) / rect.width - 0.5;
                const ny = (e.clientY - rect.top) / rect.height - 0.5;
                el.style.transform = `perspective(1200px) rotateX(${(-ny * 10).toFixed(2)}deg) rotateY(${(nx * 12).toFixed(2)}deg) translateZ(8px)`;
            });
            el.addEventListener('pointerleave', () => {
                el.style.transform = '';
            });
        });
    }

    // Auto-assign stagger delays to children inside [data-stagger] grids
    document.querySelectorAll('[data-stagger]').forEach((container) => {
        const stepMs = Number(container.getAttribute('data-stagger')) || 85;
        const items = container.querySelectorAll('[data-reveal]');
        items.forEach((item, index) => {
            if (!item.style.getPropertyValue('--reveal-delay')) {
                item.style.setProperty('--reveal-delay', `${Math.min(index, 7) * stepMs}ms`);
            }
        });
    });

    // Scroll reveal engine (directional + scale + safety viewport sweep)
    const revealEls = Array.from(document.querySelectorAll('[data-reveal]'));
    const revealVisibleInViewport = () => {
        const triggerY = window.innerHeight * 0.98;
        revealEls.forEach((el) => {
            if (el.classList.contains('is-visible')) return;
            const rect = el.getBoundingClientRect();
            if (rect.top <= triggerY) {
                el.classList.add('is-visible');
            }
        });
    };

    if (!prefersReducedMotion && 'IntersectionObserver' in window && revealEls.length) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.01, rootMargin: '0px 0px -10px 0px' }
        );
        revealEls.forEach((el) => observer.observe(el));
        requestAnimationFrame(revealVisibleInViewport);
        window.addEventListener('scroll', revealVisibleInViewport, { passive: true });
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // Scroll progress bar, header glass state, parallax orbs/images, 3D scroll tilt, sticky 3D card stack, and workflow tracker
    const progressFill = document.getElementById('scroll-progress-fill');
    const siteHeader = document.getElementById('site-header');
    const parallaxEls = prefersReducedMotion ? [] : Array.from(document.querySelectorAll('[data-parallax]'));
    const parallaxImgs = prefersReducedMotion ? [] : Array.from(document.querySelectorAll('[data-parallax-img]'));
    const scroll3dEls = prefersReducedMotion ? [] : Array.from(document.querySelectorAll('[data-scroll-3d]'));
    const scrollFillEls = prefersReducedMotion ? [] : Array.from(document.querySelectorAll('[data-scroll-fill]'));
    const stackCards = prefersReducedMotion ? [] : Array.from(document.querySelectorAll('[data-stack-card]'));
    const stackCounter = document.querySelector('[data-stack-counter]');
    const stackPills = Array.from(document.querySelectorAll('[data-stack-pill]'));

    let ticking = false;
    const updateOnScroll = () => {
        ticking = false;
        const scrollY = window.scrollY || window.pageYOffset;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = docHeight > 0 ? Math.min(Math.max(scrollY / docHeight, 0), 1) : 0;

        if (progressFill) {
            progressFill.style.transform = `scaleX(${progress})`;
        }

        if (siteHeader) {
            siteHeader.classList.toggle('is-scrolled', scrollY > 24);
        }

        parallaxEls.forEach((el) => {
            const speed = parseFloat(el.getAttribute('data-parallax')) || 0.12;
            const rect = el.getBoundingClientRect();
            const centerOffset = rect.top + rect.height / 2 - window.innerHeight / 2;
            el.style.transform = `translate3d(0, ${(centerOffset * speed).toFixed(1)}px, 0)`;
        });

        parallaxImgs.forEach((img) => {
            const frame = img.parentElement;
            if (!frame) return;
            const rect = frame.getBoundingClientRect();
            const norm = (rect.top + rect.height / 2 - window.innerHeight / 2) / window.innerHeight;
            const shift = Math.max(Math.min(norm * -26, 24), -24);
            img.style.transform = `scale(1.1) translate3d(0, ${shift.toFixed(1)}px, 0)`;
        });

        // True 3D Scroll-Driven Perspective Pitch & Yaw
        scroll3dEls.forEach((el) => {
            const mode = el.getAttribute('data-scroll-3d') || 'tilt';
            const rect = el.getBoundingClientRect();
            const viewCenter = window.innerHeight * 0.5;
            const norm = Math.max(Math.min((rect.top + rect.height * 0.5 - viewCenter) / window.innerHeight, 1.2), -1.2);

            if (mode === 'hero') {
                const heroProgress = Math.min(scrollY / Math.max(window.innerHeight * 0.8, 1), 1);
                const rx = 5 - heroProgress * 12;
                const ry = -11 + heroProgress * 16;
                const tz = -heroProgress * 30;
                const scale = 1 - heroProgress * 0.05;
                el.style.setProperty('--s3d-rx', `${rx.toFixed(2)}deg`);
                el.style.setProperty('--s3d-ry', `${ry.toFixed(2)}deg`);
                el.style.setProperty('--s3d-tz', `${tz.toFixed(1)}px`);
                el.style.setProperty('--s3d-scale', scale.toFixed(3));
            } else {
                const dir = mode === 'right' ? -1 : (mode === 'tilt' ? 0 : 1);
                const rx = norm * 14;
                const ry = norm * 9 * dir;
                const ty = norm * -14;
                const scale = 1 - Math.min(Math.abs(norm) * 0.07, 0.08);
                el.style.setProperty('--s3d-rx', `${rx.toFixed(2)}deg`);
                el.style.setProperty('--s3d-ry', `${ry.toFixed(2)}deg`);
                el.style.setProperty('--s3d-ty', `${ty.toFixed(1)}px`);
                el.style.setProperty('--s3d-scale', scale.toFixed(3));
            }
        });

        // Sticky 3D Card Stack depth & active card tracking
        if (stackCards.length) {
            let activeIndex = 0;

            stackCards.forEach((card, idx) => {
                const stickyTop = 88 + idx * 16;
                const rect = card.getBoundingClientRect();

                if (rect.top <= stickyTop + 40) {
                    activeIndex = idx;
                }

                const nextCard = stackCards[idx + 1];
                let scale = 1;
                let brightness = 1;
                let shiftY = 0;
                let rx = 0;
                let tz = 0;

                if (nextCard) {
                    const nextRect = nextCard.getBoundingClientRect();
                    const nextStickyTop = 88 + (idx + 1) * 16;
                    const travel = Math.max(window.innerHeight * 0.45, 220);
                    const overlap = Math.min(Math.max((nextStickyTop + travel - nextRect.top) / travel, 0), 1);

                    if (rect.top <= stickyTop + 30) {
                        scale = 1 - overlap * 0.065;
                        brightness = 1 - overlap * 0.28;
                        shiftY = -(overlap * 10);
                        rx = -(overlap * 7);
                        tz = -(overlap * 36);
                    }
                }

                card.style.setProperty('--stack-scale', scale.toFixed(3));
                card.style.setProperty('--stack-bright', brightness.toFixed(3));
                card.style.setProperty('--stack-y', `${shiftY.toFixed(1)}px`);
                card.style.setProperty('--stack-rx', `${rx.toFixed(2)}deg`);
                card.style.setProperty('--stack-z', `${tz.toFixed(1)}px`);
                card.classList.toggle('is-stack-active', idx === activeIndex);
            });

            if (stackCounter) {
                const num = String(activeIndex + 1).padStart(2, '0');
                const tot = String(stackCards.length).padStart(2, '0');
                stackCounter.textContent = `${num} / ${tot}`;
            }

            stackPills.forEach((pill, idx) => {
                const isCurrent = idx === activeIndex;
                pill.classList.toggle('border-brand-red/60', isCurrent);
                pill.classList.toggle('bg-brand-blue/25', isCurrent);
                pill.classList.toggle('text-white', isCurrent);
                pill.classList.toggle('border-white/10', !isCurrent);
                pill.classList.toggle('text-slate-400', !isCurrent);
            });
        }

        scrollFillEls.forEach((el) => {
            const section = el.closest('[data-workflow-track]') || el.closest('section');
            if (!section) return;
            const rect = section.getBoundingClientRect();
            const startY = window.innerHeight * 0.88;
            const endY = window.innerHeight * 0.32;
            const visibleProgress = Math.min(
                Math.max((startY - rect.top) / Math.max(startY - endY, 1), 0),
                1
            );
            el.style.transform = `scaleX(${visibleProgress.toFixed(3)})`;

            const nodes = section.querySelectorAll('[data-workflow-node]');
            const cards = section.querySelectorAll('[data-workflow-card]');
            nodes.forEach((node, idx) => {
                const threshold = nodes.length > 1 ? idx / (nodes.length - 1) : 0;
                const active = visibleProgress >= threshold * 0.88 && visibleProgress > 0.05;
                node.classList.toggle('is-active', active);
                if (cards[idx]) {
                    cards[idx].classList.toggle('is-step-active', active);
                }
            });
        });
    };

    const requestScrollUpdate = () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(updateOnScroll);
        }
    };

    window.addEventListener('scroll', requestScrollUpdate, { passive: true });
    window.addEventListener('resize', requestScrollUpdate, { passive: true });
    updateOnScroll();

    // AJAX submission for proposal/consultation forms
    document.querySelectorAll('[data-inquiry-form]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = form.querySelector('[type="submit"]');
            const feedback = form.querySelector('[data-form-feedback]');
            const originalText = submitBtn ? submitBtn.innerHTML : '';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Sending Request...';
            }
            if (feedback) {
                feedback.className = 'hidden';
                feedback.textContent = '';
            }

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                const data = await response.json();

                if (response.ok && data.ok) {
                    form.reset();
                    if (feedback) {
                        feedback.className = 'mt-4 rounded-xl border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200';
                        feedback.textContent = data.message;
                    }
                } else {
                    const errors = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : (data.message || 'Please check the required fields and try again.');
                    if (feedback) {
                        feedback.className = 'mt-4 rounded-xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200';
                        feedback.textContent = errors;
                    }
                }
            } catch {
                if (feedback) {
                    feedback.className = 'mt-4 rounded-xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200';
                    feedback.textContent = 'Network error. Please try again or reach us directly on WhatsApp.';
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            }
        });
    });
});
