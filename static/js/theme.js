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
    var searchToggles = document.querySelectorAll('.js-search-toggle');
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
    var colorModes = ['system', 'light', 'dark'];
    var colorModeLabels = {
        system: '跟随系统',
        light: '亮色',
        dark: '暗色'
    };
    var colorMode = 'system';
    try {
        var savedColorMode = localStorage.getItem('happyet-color-mode');
        if (savedColorMode === 'light' || savedColorMode === 'dark' || savedColorMode === 'system') {
            colorMode = savedColorMode;
        }
    } catch (e) {}
    var colorModeToggles = document.querySelectorAll('[data-color-mode-toggle]');

    function updateColorModeButtons() {
        var currentLabel = colorModeLabels[colorMode];
        var nextIndex = (colorModes.indexOf(colorMode) + 1) % colorModes.length;
        var nextLabel = colorModeLabels[colorModes[nextIndex]];
        Array.prototype.forEach.call(colorModeToggles, function (button) {
            button.setAttribute('aria-label', '颜色模式：' + currentLabel + '，点击切换为' + nextLabel);
            button.setAttribute('title', '颜色模式：' + currentLabel + '（点击切换）');
        });
    }

    function applyColorMode(mode, persist) {
        colorMode = colorModes.indexOf(mode) !== -1 ? mode : 'system';
        root.setAttribute('data-theme-mode', colorMode);
        var isDark = colorMode === 'dark' || (colorMode === 'system' && colorSchemeMedia && colorSchemeMedia.matches);
        applyColorScheme(isDark);
        updateColorModeButtons();
        if (persist) {
            try {
                localStorage.setItem('happyet-color-mode', colorMode);
            } catch (e) {}
        }
    }

    applyColorMode(colorMode, false);

    if (colorModeToggles.length) {
        Array.prototype.forEach.call(colorModeToggles, function (button) {
            button.addEventListener('click', function () {
                var nextIndex = (colorModes.indexOf(colorMode) + 1) % colorModes.length;
                applyColorMode(colorModes[nextIndex], true);
            });
        });
    }

    if (colorSchemeMedia) {
        var onColorSchemeChange = function (event) {
            if (colorMode === 'system') {
                applyColorScheme(event.matches);
            }
        };
        if (colorSchemeMedia.addEventListener) {
            colorSchemeMedia.addEventListener('change', onColorSchemeChange);
        } else if (colorSchemeMedia.addListener) {
            colorSchemeMedia.addListener(onColorSchemeChange);
        }
    }

    function setNav(open) {
        if (!siteNav || !navToggle) {
            return;
        }
        siteNav.classList.toggle('is-open', open);
        navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        navToggle.setAttribute('aria-label', open ? '关闭导航' : '打开导航');
    }

    var lastSearchTrigger = null;
    function setSearch(open, trigger) {
        if (!searchPanel || !searchToggles.length) {
            return;
        }
        var wasInside = searchPanel.contains(document.activeElement);
        searchPanel.hidden = !open;
        document.body.classList.toggle('search-open', open);
        Array.prototype.forEach.call(searchToggles, function (toggle) {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? '关闭搜索' : '打开搜索');
        });
        if (open) {
            setNav(false);
            lastSearchTrigger = trigger || searchToggles[0];
            if (searchInput) {
                searchInput.focus();
            }
        } else if (wasInside && lastSearchTrigger) {
            lastSearchTrigger.focus();
            lastSearchTrigger = null;
        }
    }

    if (navToggle) {
        navToggle.addEventListener('click', function () {
            setNav(!siteNav.classList.contains('is-open'));
        });
    }

    Array.prototype.forEach.call(searchToggles, function (toggle) {
        toggle.addEventListener('click', function () {
            setSearch(searchPanel.hidden, toggle);
        });
    });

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

    var siteRail = document.getElementById('site-rail');
    var wrapperEl = document.querySelector('.wrapper');
    var updateRailPosition = function () {
        if (!siteRail || !wrapperEl) {
            return;
        }
        if (window.innerWidth < 992) {
            root.style.removeProperty('--rail-right');
            root.classList.remove('rail-inside');
            return;
        }
        var viewportWidth = document.documentElement.clientWidth;
        var wrapperRect = wrapperEl.getBoundingClientRect();
        var outsideSpace = viewportWidth - wrapperRect.right;
        var railWidth = 44;
        var edgeMin = 8;
        var railRight;
        if (outsideSpace >= railWidth + edgeMin + 4) {
            railRight = Math.max(edgeMin, outsideSpace - railWidth - 14);
            root.classList.remove('rail-inside');
        } else {
            railRight = outsideSpace + 12;
            root.classList.add('rail-inside');
        }
        root.style.setProperty('--rail-right', Math.round(railRight) + 'px');
    };
    updateRailPosition();
    window.addEventListener('resize', updateRailPosition);
    window.addEventListener('load', updateRailPosition);

    if (navBar) {
        var lastStuckNav = null;
        var updateStickyNav = function (recomputeShift) {
            var desktop = window.matchMedia ? window.matchMedia('(min-width: 992px)').matches : window.innerWidth > 991;
            var stuck = desktop && window.scrollY > 0 && navBar.getBoundingClientRect().top <= 0.5;
            if (stuck) {
                if (recomputeShift || lastStuckNav !== true) {
                    var siteNavEl = navBar.querySelector('.site-nav');
                    var navMenuEl = navBar.querySelector('.nav-menu');
                    if (siteNavEl && navMenuEl) {
                        var siteRect = siteNavEl.getBoundingClientRect();
                        var menuWidth = navMenuEl.offsetWidth;
                        var naturalLeft = siteRect.left + (siteRect.width - menuWidth) / 2;
                        var railEl = document.getElementById('site-rail');
                        var railRect = railEl ? railEl.getBoundingClientRect() : null;
                        var wrapperRect = wrapperEl ? wrapperEl.getBoundingClientRect() : null;
                        var targetRight = siteRect.right;
                        if (railRect && wrapperRect) {
                            if (railRect.left >= wrapperRect.right - 0.5) {
                                targetRight = wrapperRect.right - 32;
                            } else {
                                targetRight = railRect.left - 14;
                            }
                        }
                        var targetLeft = targetRight - menuWidth;
                        var navShift = Math.max(0, Math.round(targetLeft - naturalLeft));
                        navBar.style.setProperty('--nav-menu-shift', navShift + 'px');
                    }
                }
            } else {
                navBar.style.setProperty('--nav-menu-shift', '0px');
            }
            if (stuck !== lastStuckNav) {
                navBar.classList.toggle('is-stuck', stuck);
                lastStuckNav = stuck;
            }
        };
        window.addEventListener('scroll', function () {
            updateStickyNav(false);
        }, { passive: true });
        window.addEventListener('resize', function () {
            updateStickyNav(true);
        });
        window.addEventListener('load', function () {
            updateStickyNav(true);
        });
        updateStickyNav(true);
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

    document.querySelectorAll('.year-card-media img').forEach(function (img) {
        var media = img.closest('.year-card-media');
        var markBroken = function () {
            if (media) {
                media.classList.add('is-placeholder');
                media.classList.remove('no-size');
            }
        };
        var clearFallback = function () {
            if (media) {
                media.classList.remove('no-size');
            }
        };
        if (img.complete) {
            if (img.naturalWidth === 0) {
                markBroken();
            } else {
                clearFallback();
            }
        }
        img.addEventListener('load', clearFallback);
        img.addEventListener('error', markBroken);
    });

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