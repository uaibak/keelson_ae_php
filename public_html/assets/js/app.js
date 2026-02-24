(function () {
    const topLoader = document.createElement('div');
    topLoader.className = 'top-loader';
    const pageLoader = document.createElement('div');
    pageLoader.className = 'page-loader';
    pageLoader.innerHTML = '<div class="page-loader__dot" aria-hidden="true"></div>';
    document.body.appendChild(topLoader);
    document.body.appendChild(pageLoader);

    let loadingTimer = null;
    let isLoading = false;

    const startLoading = function () {
        if (isLoading) {
            return;
        }
        isLoading = true;
        topLoader.classList.add('is-active');
        loadingTimer = window.setTimeout(() => {
            pageLoader.classList.add('is-active');
        }, 120);
    };

    const finishLoading = function () {
        if (!isLoading) {
            return;
        }
        isLoading = false;
        if (loadingTimer !== null) {
            clearTimeout(loadingTimer);
            loadingTimer = null;
        }

        topLoader.classList.remove('is-active');
        topLoader.classList.add('is-finishing');
        pageLoader.classList.remove('is-active');

        window.setTimeout(() => {
            topLoader.classList.remove('is-finishing');
        }, 220);
    };

    const isNavigableAnchor = function (anchor) {
        const href = anchor.getAttribute('href');
        if (!href || href.startsWith('#') || anchor.hasAttribute('download')) {
            return false;
        }
        if (anchor.target && anchor.target !== '_self') {
            return false;
        }
        const url = new URL(href, window.location.href);
        if (url.origin !== window.location.origin) {
            return false;
        }
        if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash !== '') {
            return false;
        }
        return true;
    };

    document.querySelectorAll('a[href]').forEach((anchor) => {
        anchor.addEventListener('click', function (event) {
            if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }
            if (!isNavigableAnchor(anchor)) {
                return;
            }
            startLoading();
        });
    });

    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', function () {
            const submitter = document.activeElement;
            let submitButton = null;

            if (submitter && form.contains(submitter) && (submitter.type === 'submit' || submitter.tagName === 'BUTTON')) {
                submitButton = submitter;
            } else {
                submitButton = form.querySelector('button[type="submit"], input[type="submit"]');
            }

            if (submitButton) {
                submitButton.classList.add('is-loading');
                submitButton.disabled = true;
            }
            startLoading();
        });
    });

    window.addEventListener('beforeunload', startLoading);
    window.addEventListener('pageshow', finishLoading);
    window.addEventListener('load', finishLoading);

    const navbar = document.querySelector('.navbar');
    const setMainOffset = function () {
        if (!navbar) {
            document.documentElement.style.setProperty('--main-offset', '0px');
            return;
        }
        if (window.innerWidth <= 760) {
            document.documentElement.style.setProperty('--main-offset', (navbar.offsetHeight + 8) + 'px');
        } else {
            document.documentElement.style.setProperty('--main-offset', '0px');
        }
    };

    if (navbar) {
        const toggleScrolled = function () {
            navbar.classList.toggle('scrolled', window.scrollY > 8);
        };
        toggleScrolled();
        window.addEventListener('scroll', toggleScrolled, { passive: true });
    }

    const navToggle = document.querySelector('[data-nav-toggle]');
    const siteNav = document.getElementById('site-nav');
    if (navToggle && siteNav) {
        const setNavOpen = function (open) {
            siteNav.classList.toggle('is-open', open);
            navToggle.classList.toggle('is-open', open);
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            setMainOffset();
        };

        navToggle.addEventListener('click', function () {
            const open = !siteNav.classList.contains('is-open');
            setNavOpen(open);
        });

        siteNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 760) {
                    setNavOpen(false);
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 760) {
                setNavOpen(false);
            }
            setMainOffset();
        });
    }

    const adminSidebar = document.getElementById('admin-sidebar');
    const adminNavToggle = document.querySelector('[data-admin-nav-toggle]');
    if (adminSidebar && adminNavToggle) {
        const setAdminNavOpen = function (open) {
            adminSidebar.classList.toggle('is-open', open);
            adminNavToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        adminNavToggle.addEventListener('click', function () {
            setAdminNavOpen(!adminSidebar.classList.contains('is-open'));
        });

        adminSidebar.querySelectorAll('.sidebar-links a').forEach((link) => {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 900) {
                    setAdminNavOpen(false);
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 900) {
                setAdminNavOpen(true);
            } else {
                setAdminNavOpen(false);
            }
        });

        if (window.innerWidth > 900) {
            setAdminNavOpen(true);
        } else {
            setAdminNavOpen(false);
        }
    }

    const currentPath = window.location.pathname.replace(/\/+$/, '') || '/';
    document.querySelectorAll('.nav-links a').forEach((link) => {
        const href = link.getAttribute('href');
        if (!href) {
            return;
        }
        try {
            const linkPath = new URL(href, window.location.origin).pathname.replace(/\/+$/, '') || '/';
            if (
                linkPath === currentPath ||
                (linkPath !== '/' && currentPath.startsWith(linkPath + '/'))
            ) {
                link.classList.add('is-active');
            }
        } catch (e) {
            // Ignore malformed href values.
        }
    });

    const scrollTopButton = document.createElement('button');
    scrollTopButton.className = 'scroll-top';
    scrollTopButton.type = 'button';
    scrollTopButton.setAttribute('aria-label', 'Back to top');
    scrollTopButton.textContent = 'Top';
    document.body.appendChild(scrollTopButton);

    const toggleScrollTop = function () {
        scrollTopButton.classList.toggle('is-visible', window.scrollY > 420);
    };
    toggleScrollTop();
    window.addEventListener('scroll', toggleScrollTop, { passive: true });

    scrollTopButton.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    document.querySelectorAll('img[data-media]').forEach((img) => {
        const markLoaded = function () {
            img.classList.add('is-loaded');
        };
        if (img.complete && img.naturalWidth > 0) {
            markLoaded();
        } else {
            img.addEventListener('load', markLoaded, { once: true });
            img.addEventListener('error', markLoaded, { once: true });
        }
    });

    document.querySelectorAll('[data-carousel]').forEach((carousel) => {
        const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
        const track = carousel.querySelector('.carousel-track');
        const mode = (carousel.getAttribute('data-carousel-mode') || 'fade').toLowerCase();
        const isSlideMode = mode === 'slide' && track instanceof HTMLElement;

        if (isSlideMode) {
            carousel.classList.add('is-slide');
        }

        if (slides.length <= 1) {
            if (slides.length === 1) {
                slides[0].classList.add('is-active');
                if (isSlideMode && track instanceof HTMLElement) {
                    track.style.transform = 'translateX(0)';
                }
            }
            return;
        }

        const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
        let index = slides.findIndex((slide) => slide.classList.contains('is-active'));
        if (index < 0) {
            index = 0;
        }

        const render = function () {
            if (isSlideMode && track instanceof HTMLElement) {
                track.style.transform = 'translateX(-' + (index * 100) + '%)';
                slides.forEach((slide, i) => {
                    slide.classList.toggle('is-active', i === index);
                });
            } else {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('is-active', i === index);
                });
            }
            dots.forEach((dot, i) => {
                dot.classList.toggle('is-active', i === index);
            });
        };

        const goTo = function (newIndex) {
            index = (newIndex + slides.length) % slides.length;
            render();
        };

        carousel.addEventListener('click', function (event) {
            const target = event.target;
            if (!(target instanceof Element)) {
                return;
            }

            if (target.closest('[data-carousel-prev]')) {
                goTo(index - 1);
                return;
            }
            if (target.closest('[data-carousel-next]')) {
                goTo(index + 1);
                return;
            }

            const dot = target.closest('[data-carousel-dot]');
            if (dot) {
                const dotIndex = Number(dot.getAttribute('data-carousel-dot'));
                if (!Number.isNaN(dotIndex)) {
                    goTo(dotIndex);
                }
            }
        });

        let autoTimer = window.setInterval(() => {
            goTo(index + 1);
        }, 4500);
        const pauseAuto = function () {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = 0;
            }
        };
        const resumeAuto = function () {
            pauseAuto();
            autoTimer = window.setInterval(() => {
                goTo(index + 1);
            }, 4500);
        };

        carousel.addEventListener('mouseenter', pauseAuto);
        carousel.addEventListener('mouseleave', resumeAuto);
        carousel.addEventListener('touchstart', pauseAuto, { passive: true });
        carousel.addEventListener('touchend', resumeAuto, { passive: true });

        render();
    });

    const revealTargets = document.querySelectorAll('.section, .card, .hero .btn, .hero h1, .hero p');
    if ('IntersectionObserver' in window && revealTargets.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -6% 0px',
        });

        revealTargets.forEach((el, index) => {
            el.classList.add('reveal');
            el.style.transitionDelay = Math.min(index % 6, 5) * 35 + 'ms';
            observer.observe(el);
        });
    }

    const alertCloseButtons = document.querySelectorAll('[data-dismiss]');
    alertCloseButtons.forEach((button) => {
        button.addEventListener('click', function () {
            const target = this.closest('[data-alert]');
            if (target) {
                target.style.opacity = '0';
                target.style.transform = 'translateY(-6px)';
                target.style.transition = 'opacity 180ms ease, transform 180ms ease';
                setTimeout(() => target.remove(), 180);
            }
        });
    });

    document.querySelectorAll('[data-table-filter]').forEach((input) => {
        const targetId = input.getAttribute('data-table-filter');
        if (!targetId) {
            return;
        }

        const table = document.getElementById(targetId);
        if (!table) {
            return;
        }

        const rows = Array.from(table.querySelectorAll('tbody tr'));
        input.addEventListener('input', function () {
            const query = input.value.trim().toLowerCase();
            rows.forEach((row) => {
                const text = (row.textContent || '').toLowerCase();
                row.style.display = query === '' || text.includes(query) ? '' : 'none';
            });
        });
    });

    setMainOffset();

    const initAdminResponsiveTables = function () {
        const tables = document.querySelectorAll('.admin-list-card .table');
        tables.forEach((table) => {
            const headers = Array.from(table.querySelectorAll('thead th')).map((th) => (th.textContent || '').trim());
            const rows = Array.from(table.querySelectorAll('tbody tr'));

            rows.forEach((row) => {
                const cells = Array.from(row.querySelectorAll('td'));
                if (cells.length === 0) {
                    return;
                }

                const isEmptyRow = cells.length === 1 && Number(cells[0].getAttribute('colspan') || '1') > 1;
                if (isEmptyRow) {
                    row.classList.add('is-static-row');
                    return;
                }

                cells.forEach((cell, index) => {
                    const label = headers[index] || ('Column ' + (index + 1));
                    cell.setAttribute('data-label', label);
                });

                row.classList.add('is-collapsible-row');
                row.tabIndex = 0;

                const toggleRow = function () {
                    if (window.innerWidth > 760) {
                        return;
                    }
                    row.classList.toggle('is-open');
                };

                row.addEventListener('click', function (event) {
                    const target = event.target;
                    if (!(target instanceof Element)) {
                        return;
                    }
                    if (target.closest('a,button,input,select,textarea,label,form')) {
                        return;
                    }
                    toggleRow();
                });

                row.addEventListener('keydown', function (event) {
                    if (event.key !== 'Enter' && event.key !== ' ') {
                        return;
                    }
                    event.preventDefault();
                    toggleRow();
                });
            });
        });
    };

    initAdminResponsiveTables();

    window.addEventListener('resize', function () {
        if (window.innerWidth > 760) {
            document.querySelectorAll('.admin-list-card .table tbody tr.is-open').forEach((row) => {
                row.classList.remove('is-open');
            });
        }
    });
})();
