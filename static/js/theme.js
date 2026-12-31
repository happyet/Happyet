/**
 * Happyet 主题交互脚本（无第三方依赖）
 * - 移动端导航展开/收起
 * - 顶部搜索面板展开/收起
 * - 明暗主题自动跟随系统
 * - 宽屏导航吸顶、移动端页头吸顶收起副标题与返回顶部按钮
 */
(function () {
    'use strict';

    var header = document.getElementById('header');
    var navBar = document.querySelector('.header-nav-bar');
    var navToggle = document.getElementById('nav-toggle');
    var siteNav = document.getElementById('site-nav');
    var searchToggle = document.getElementById('search-toggle');
    var searchPanel = document.getElementById('header-search');
    var searchClose = document.getElementById('search-close');
    var searchInput = document.getElementById('header-s');
    var root = document.documentElement;

    function applyColorScheme(isDark) {
        var theme = isDark ? 'dark' : 'light';
        root.setAttribute('data-theme', theme);
        var themeColor = document.querySelector('meta[name="theme-color"]');
        if (themeColor) {
            themeColor.setAttribute('content', isDark ? '#1c1a1d' : '#ffffff');
        }
    }

    var colorSchemeMedia = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
    if (colorSchemeMedia) {
        applyColorScheme(colorSchemeMedia.matches);
        var onColorSchemeChange = function (event) {
            applyColorScheme(event.matches);
        };
        if (colorSchemeMedia.addEventListener) {
            colorSchemeMedia.addEventListener('change', onColorSchemeChange);
        } else if (colorSchemeMedia.addListener) {
            colorSchemeMedia.addListener(onColorSchemeChange);
        }
    } else {
        applyColorScheme(false);
    }

    function setNav(open) {
        if (!siteNav || !navToggle) {
            return;
        }
        siteNav.classList.toggle('is-open', open);
        navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        navToggle.setAttribute('aria-label', open ? '关闭导航' : '打开导航');
    }

    function setSearch(open) {
        if (!searchPanel || !searchToggle) {
            return;
        }
        var wasInside = searchPanel.contains(document.activeElement);
        searchPanel.hidden = !open;
        document.body.classList.toggle('search-open', open);
        searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        searchToggle.setAttribute('aria-label', open ? '关闭搜索' : '打开搜索');
        if (open) {
            setNav(false);
            if (searchInput) {
                searchInput.focus();
            }
        } else if (wasInside) {
            searchToggle.focus();
        }
    }

    if (navToggle) {
        navToggle.addEventListener('click', function () {
            setNav(!siteNav.classList.contains('is-open'));
        });
    }

    if (searchToggle) {
        searchToggle.addEventListener('click', function () {
            setSearch(searchPanel.hidden);
        });
    }

    if (searchClose) {
        searchClose.addEventListener('click', function () {
            setSearch(false);
        });
    }

    if (searchPanel) {
        searchPanel.addEventListener('click', function (event) {
            if (event.target === searchPanel) {
                setSearch(false);
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }
        if (searchPanel && !searchPanel.hidden) {
            setSearch(false);
        }
        if (siteNav && siteNav.classList.contains('is-open')) {
            setNav(false);
            if (navToggle) {
                navToggle.focus();
            }
        }
    });

    document.addEventListener('click', function (event) {
        var insideHeader = header && header.contains(event.target);
        var insideNav = navBar && navBar.contains(event.target);
        if (!insideHeader && !insideNav) {
            setNav(false);
        }
    });

    if (navBar) {
        var updateStickyNav = function () {
            var desktop = window.matchMedia ? window.matchMedia('(min-width: 992px)').matches : window.innerWidth > 991;
            var stuck = desktop && window.scrollY > 0 && navBar.getBoundingClientRect().top <= 0.5;
            navBar.classList.toggle('is-stuck', stuck);
        };
        window.addEventListener('scroll', updateStickyNav, { passive: true });
        window.addEventListener('resize', updateStickyNav);
        updateStickyNav();
    }

    var mobileHeaderQuery = window.matchMedia ? window.matchMedia('(max-width: 767.98px)') : null;
    var isMobileHeader = function () {
        return mobileHeaderQuery ? mobileHeaderQuery.matches : window.innerWidth <= 767;
    };
    var updateMobileHeader = function () {
        if (!header) {
            return;
        }
        if (!isMobileHeader()) {
            header.classList.remove('is-compact');
            return;
        }
        var compact = window.scrollY > (header.classList.contains('is-compact') ? 12 : 48);
        header.classList.toggle('is-compact', compact);
    };
    var syncMobileHeaderHeight = function () {
        if (header) {
            root.style.setProperty('--happyet-mobile-header-h', header.offsetHeight + 'px');
        }
    };
    if (header) {
        if (window.ResizeObserver) {
            new window.ResizeObserver(syncMobileHeaderHeight).observe(header);
        }
        updateMobileHeader();
        syncMobileHeaderHeight();
        window.addEventListener('scroll', updateMobileHeader, { passive: true });
        window.addEventListener('resize', function () {
            updateMobileHeader();
            syncMobileHeaderHeight();
        });
    }

    var backToTop = document.getElementById('back-to-top');
    if (backToTop) {
        var toggleBackToTop = function () {
            backToTop.classList.toggle('is-visible', window.scrollY > 400);
        };
        window.addEventListener('scroll', toggleBackToTop, { passive: true });
        toggleBackToTop();
        backToTop.addEventListener('click', function () {
            var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    }

    var recordFilterButtons = document.querySelectorAll('.records-filter-btn');
    if (recordFilterButtons.length) {
        Array.prototype.forEach.call(recordFilterButtons, function (button) {
            button.addEventListener('click', function () {
                var filter = button.getAttribute('data-record-filter') || 'all';
                Array.prototype.forEach.call(recordFilterButtons, function (item) {
                    var active = item === button;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                Array.prototype.forEach.call(document.querySelectorAll('.records-month'), function (month) {
                    var visible = 0;
                    Array.prototype.forEach.call(month.querySelectorAll('.record-card'), function (card) {
                        var match = filter === 'all' || card.getAttribute('data-record-type') === filter;
                        card.classList.toggle('is-hidden', !match);
                        if (match) {
                            visible += 1;
                        }
                    });
                    month.classList.toggle('is-hidden', visible === 0);
                    var count = month.querySelector('.records-month-count');
                    if (count) {
                        count.textContent = visible + ' 条';
                    }
                });
            });
        });
    }

    var worksNavLinks = document.querySelectorAll('.works-nav a');
    if (worksNavLinks.length) {
        var setWorksNavActive = function (activeLink) {
            Array.prototype.forEach.call(worksNavLinks, function (link) {
                link.classList.toggle('is-active', link === activeLink);
            });
        };
        Array.prototype.forEach.call(worksNavLinks, function (link) {
            link.addEventListener('click', function () {
                setWorksNavActive(link);
            });
        });

        var worksSections = document.querySelectorAll('.works-section');
        if (worksSections.length) {
            var updateWorksNavOnScroll = function () {
                var activeLink = worksNavLinks[0];
                if (window.scrollY > 160) {
                    Array.prototype.forEach.call(worksSections, function (section) {
                        if (section.getBoundingClientRect().top <= 170) {
                            Array.prototype.forEach.call(worksNavLinks, function (link) {
                                if (link.getAttribute('href') === '#' + section.id) {
                                    activeLink = link;
                                }
                            });
                        }
                    });
                }
                setWorksNavActive(activeLink);
            };
            var worksScrollTicking = false;
            window.addEventListener('scroll', function () {
                if (!worksScrollTicking) {
                    window.requestAnimationFrame(function () {
                        updateWorksNavOnScroll();
                        worksScrollTicking = false;
                    });
                    worksScrollTicking = true;
                }
            }, { passive: true });
        }
    }

    var lightbox = document.getElementById('work-lightbox');
    if (lightbox) {
        var lightboxImage = lightbox.querySelector('.work-lightbox-image');
        var lightboxTitle = lightbox.querySelector('.work-lightbox-title');
        var lightboxSub = lightbox.querySelector('.work-lightbox-sub');
        var lightboxClose = lightbox.querySelector('.work-lightbox-close');
        var lightboxTrigger = null;

        var closeLightbox = function () {
            if (lightbox.hidden) {
                return;
            }
            lightbox.hidden = true;
            document.body.classList.remove('lightbox-open');
            if (lightboxTrigger) {
                lightboxTrigger.focus();
            }
        };

        Array.prototype.forEach.call(document.querySelectorAll('[data-lightbox-src]'), function (trigger) {
            trigger.addEventListener('click', function () {
                lightboxTrigger = trigger;
                if (lightboxImage) {
                    lightboxImage.src = trigger.getAttribute('data-lightbox-src') || '';
                    lightboxImage.alt = trigger.getAttribute('data-lightbox-title') || '';
                }
                if (lightboxTitle) {
                    lightboxTitle.textContent = trigger.getAttribute('data-lightbox-title') || '';
                }
                if (lightboxSub) {
                    lightboxSub.textContent = trigger.getAttribute('data-lightbox-sub') || '';
                }
                lightbox.hidden = false;
                document.body.classList.add('lightbox-open');
                if (lightboxClose) {
                    lightboxClose.focus();
                }
            });
        });

        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !lightbox.hidden) {
                closeLightbox();
            }
        });
    }
}());