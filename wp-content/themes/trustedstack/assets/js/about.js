(function () {
    'use strict';

    function initTeam() {
        var section = document.querySelector('.about-team');
        if (!section) {
            return;
        }

        var tabs = section.querySelectorAll('.about-team__tab');
        var panels = section.querySelectorAll('.about-team__panel');
        var toggle = section.querySelector('[data-team-toggle]');
        var label = toggle ? toggle.querySelector('.about-team__cta-label') : null;

        var initialVisible = parseInt(section.getAttribute('data-initial-visible'), 10) || 3;
        var loadStep = parseInt(section.getAttribute('data-load-step'), 10) || initialVisible;
        var moreText = section.getAttribute('data-more-text') || 'More';
        var lessText = section.getAttribute('data-less-text') || 'Less';

        function activePanel() {
            return section.querySelector('.about-team__panel.is-active');
        }

        // Show/hide members of a single panel based on its "data-shown" count.
        function applyVisibility(panel) {
            if (!panel) {
                return;
            }

            var members = panel.querySelectorAll('.about-member');
            var total = members.length;
            var shown = parseInt(panel.getAttribute('data-shown'), 10);
            if (isNaN(shown)) {
                shown = Math.min(initialVisible, total);
            }
            shown = Math.min(shown, total);
            panel.setAttribute('data-shown', shown);

            members.forEach(function (member, index) {
                member.classList.toggle('is-hidden', index >= shown);
            });
        }

        // Sync the shared toggle button to reflect ONLY the given (active) panel.
        function syncToggle(panel) {
            if (!toggle || !panel) {
                return;
            }

            var total = panel.querySelectorAll('.about-member').length;
            var shown = parseInt(panel.getAttribute('data-shown'), 10) || initialVisible;

            // Hide the button entirely when everything fits in the initial view.
            if (total <= initialVisible) {
                toggle.style.display = 'none';
                return;
            }

            toggle.style.display = '';
            var expanded = shown >= total;
            toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            if (label) {
                label.textContent = expanded ? lessText : moreText;
            }
        }

        function render(panel) {
            applyVisibility(panel);
            syncToggle(panel);
        }

        if (toggle) {
            toggle.addEventListener('click', function () {
                var panel = activePanel();
                if (!panel) {
                    return;
                }

                var total = panel.querySelectorAll('.about-member').length;
                var shown = parseInt(panel.getAttribute('data-shown'), 10) || initialVisible;

                if (shown >= total) {
                    // Fully expanded -> collapse back to the initial view.
                    panel.setAttribute('data-shown', Math.min(initialVisible, total));
                    render(panel);
                    section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                } else {
                    // Reveal the next batch of members.
                    panel.setAttribute('data-shown', Math.min(shown + loadStep, total));
                    render(panel);
                }
            });
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var target = tab.getAttribute('data-tab');

                tabs.forEach(function (t) {
                    var active = t === tab;
                    t.classList.toggle('is-active', active);
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                });

                panels.forEach(function (panel) {
                    var active = panel.getAttribute('data-panel') === target;
                    panel.classList.toggle('is-active', active);
                    if (active) {
                        // Reset the newly opened tab to its initial view.
                        panel.setAttribute('data-shown', initialVisible);
                        render(panel);
                    }
                });
            });
        });

        // Apply member visibility to every panel, but sync the shared button to
        // the active panel only (otherwise the last panel processed would win).
        panels.forEach(function (panel) {
            panel.setAttribute('data-shown', initialVisible);
            applyVisibility(panel);
        });
        syncToggle(activePanel());
    }

    function initSmoothScroll() {
        var links = document.querySelectorAll('.about-toc__link, .about-card__link[href^="#"]');
        links.forEach(function (link) {
            link.addEventListener('click', function (e) {
                var hash = link.getAttribute('href') || ('#' + link.getAttribute('data-target'));
                var target = hash && hash.length > 1 ? document.querySelector(hash) : null;
                if (!target) {
                    return;
                }
                e.preventDefault();
                window.scrollTo({
                    top: window.scrollY + target.getBoundingClientRect().top - 100,
                    behavior: 'smooth'
                });
            });
        });
    }

    function initTableOfContents() {
        var page = document.querySelector('.about-page');
        var links = document.querySelectorAll('.about-toc__link');
        var sections = [];
        var framePending = false;
        var activeLink = document.querySelector('.about-toc__link.is-active');

        links.forEach(function (link) {
            var target = document.getElementById(link.getAttribute('data-target'));
            if (target) {
                sections.push({ link: link, target: target });
            }
        });

        if (!page || !sections.length) {
            return;
        }

        if (activeLink) {
            activeLink.setAttribute('aria-current', 'location');
        }

        function updateActiveSection() {
            framePending = false;
            var active = sections[0].link;

            // Match the 100px offset used when clicking a contents link.
            sections.forEach(function (section) {
                if (section.target.getBoundingClientRect().top <= 101) {
                    active = section.link;
                }
            });

            // Short final sections may never reach the top of the viewport.
            if (window.scrollY > 0 && window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 2) {
                active = sections[sections.length - 1].link;
            }

            if (active === activeLink) {
                return;
            }

            if (activeLink) {
                activeLink.classList.remove('is-active');
                activeLink.removeAttribute('aria-current');
            }
            active.classList.add('is-active');
            active.setAttribute('aria-current', 'location');
            activeLink = active;
        }

        function scheduleUpdate() {
            if (!framePending) {
                framePending = true;
                window.requestAnimationFrame(updateActiveSection);
            }
        }

        window.addEventListener('scroll', scheduleUpdate, { passive: true });
        window.addEventListener('resize', scheduleUpdate);
        window.addEventListener('load', scheduleUpdate);
        window.addEventListener('pageshow', scheduleUpdate);

        // Team tabs, More/Less and loaded images can change section positions.
        if ('ResizeObserver' in window) {
            var observer = new ResizeObserver(scheduleUpdate);
            observer.observe(page);
        }

        updateActiveSection();
    }

    function init() {
        initTeam();
        initSmoothScroll();
        initTableOfContents();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
