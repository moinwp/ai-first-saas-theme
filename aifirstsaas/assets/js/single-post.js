/**
 * Single-post enhancements.
 *
 * TOC generation from H2/H3, scroll-spy via IntersectionObserver,
 * reading progress bar, share buttons, back-to-top toggle.
 *
 * @package AIFirstSaaS
 * @since   1.1.0
 */
(function () {
	'use strict';

	/* ── selectors ─────────────────────────────────────────────── */
	var content      = document.querySelector('.aifirst-entry-content');
	var progressFill = document.querySelector('.aifirst-sp__progress-fill');
	var tocDesktop   = document.querySelector('.aifirst-sp__toc-list');
	var tocMobile    = document.querySelector('.aifirst-sp__toc-list--mobile');
	var btt          = document.querySelector('.aifirst-sp__btt');

	if (!content) return;

	/* ── TOC generation ────────────────────────────────────────── */
	var headings = content.querySelectorAll('h2, h3');
	var tocItems = [];

	headings.forEach(function (h, i) {
		if (!h.id) {
			h.id = 'sp-heading-' + i;
		}

		var tag   = h.tagName.toLowerCase();
		var text  = h.textContent.trim();
		var id    = h.id;

		tocItems.push({ id: id, text: text, tag: tag });
	});

	function buildToc(container) {
		if (!container || tocItems.length === 0) return;
		tocItems.forEach(function (item) {
			var li = document.createElement('li');
			li.className = 'aifirst-sp__toc-item';
			if (item.tag === 'h3') {
				li.className += ' aifirst-sp__toc-item--sub';
			}
			var a = document.createElement('a');
			a.href = '#' + item.id;
			a.textContent = item.text;
			a.className = 'aifirst-sp__toc-link';
			a.setAttribute('data-target', item.id);
			li.appendChild(a);
			container.appendChild(li);
		});
	}

	buildToc(tocDesktop);
	buildToc(tocMobile);

	/* ── scroll spy ────────────────────────────────────────────── */
	if (tocItems.length > 0 && 'IntersectionObserver' in window) {
		var activeId = null;

		function setActive(id) {
			if (id === activeId) return;
			activeId = id;
			var allLinks = document.querySelectorAll('.aifirst-sp__toc-link');
			allLinks.forEach(function (link) {
				if (link.getAttribute('data-target') === id) {
					link.classList.add('is-active');
				} else {
					link.classList.remove('is-active');
				}
			});
		}

		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					setActive(entry.target.id);
				}
			});
		}, {
			rootMargin: '-80px 0px -60% 0px',
			threshold: 0
		});

		headings.forEach(function (h) { observer.observe(h); });
	}

	/* ── smooth scroll for TOC links ───────────────────────────── */
	document.addEventListener('click', function (e) {
		var link = e.target.closest('.aifirst-sp__toc-link');
		if (!link) return;
		var target = document.getElementById(link.getAttribute('data-target'));
		if (!target) return;
		e.preventDefault();
		var offset = 80;
		var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
		window.scrollTo({ top: top, behavior: 'smooth' });

		var details = link.closest('details');
		if (details) {
			setTimeout(function () { details.open = false; }, 400);
		}
	});

	/* ── rAF throttle helper ───────────────────────────────────── */
	var rafPending = false;
	var rafCallbacks = [];
	function onScrollThrottled(fn) {
		rafCallbacks.push(fn);
	}
	window.addEventListener('scroll', function () {
		if (rafPending) return;
		rafPending = true;
		requestAnimationFrame(function () {
			rafCallbacks.forEach(function (fn) { fn(); });
			rafPending = false;
		});
	}, { passive: true });

	/* ── reading progress bar ──────────────────────────────────── */
	if (progressFill) {
		var article = document.querySelector('.aifirst-sp');
		function updateProgress() {
			if (!article) return;
			var rect  = article.getBoundingClientRect();
			var total = article.offsetHeight - window.innerHeight;
			if (total <= 0) { progressFill.style.width = '100%'; return; }
			var scrolled = -rect.top;
			var pct = Math.min(100, Math.max(0, (scrolled / total) * 100));
			progressFill.style.width = pct + '%';
		}
		onScrollThrottled(updateProgress);
		updateProgress();
	}

	/* ── share buttons ─────────────────────────────────────────── */
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('[data-share]');
		if (!btn) return;
		var type  = btn.getAttribute('data-share');
		var url   = encodeURIComponent(window.location.href);
		var title = encodeURIComponent(document.title);

		if (type === 'twitter') {
			window.open('https://x.com/intent/tweet?url=' + url + '&text=' + title, '_blank', 'noopener,width=550,height=420');
		} else if (type === 'linkedin') {
			window.open('https://www.linkedin.com/sharing/share-offsite/?url=' + url, '_blank', 'noopener,width=550,height=420');
		} else if (type === 'copy') {
			if (navigator.clipboard) {
				navigator.clipboard.writeText(window.location.href).then(function () {
					var orig = btn.getAttribute('aria-label');
					btn.setAttribute('aria-label', 'Copied!');
					btn.classList.add('is-copied');
					setTimeout(function () {
						btn.setAttribute('aria-label', orig);
						btn.classList.remove('is-copied');
					}, 2000);
				});
			}
		}
	});

	/* ── back to top ───────────────────────────────────────────── */
	if (btt) {
		function toggleBtt() {
			if (window.pageYOffset > 500) {
				btt.classList.add('is-visible');
			} else {
				btt.classList.remove('is-visible');
			}
		}
		onScrollThrottled(toggleBtt);
		toggleBtt();

		btt.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}

})();
