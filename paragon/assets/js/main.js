/* Paragon Chemical Services theme scripts. No dependencies. */
(function () {
	'use strict';

	var $ = function (sel, root) { return (root || document).querySelector(sel); };
	var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Mobile menu */
	var menuBtn = $('.menu-btn');
	var mobile = $('#mobile-menu');
	if (menuBtn && mobile) {
		menuBtn.addEventListener('click', function () {
			var open = menuBtn.getAttribute('aria-expanded') === 'true';
			menuBtn.setAttribute('aria-expanded', open ? 'false' : 'true');
			menuBtn.setAttribute('aria-label', open ? 'Open menu' : 'Close menu');
			mobile.hidden = open;
			document.body.classList.toggle('menu-open', !open);
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && !mobile.hidden) {
				mobile.hidden = true;
				document.body.classList.remove('menu-open');
				menuBtn.setAttribute('aria-expanded', 'false');
				menuBtn.focus();
			}
		});
	}

	/* Back to top */
	var toTop = $('.to-top');
	if (toTop) {
		var onTop = function () { toTop.classList.toggle('is-on', window.scrollY > 600); };
		window.addEventListener('scroll', onTop, { passive: true });
		onTop();
		toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' }); });
	}

	/* Mega menu: close on Escape */
	$$('.mm').forEach(function (mm) {
		mm.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') {
				var a = $('.mmbtn', mm);
				if (a) { a.focus(); a.blur(); }
			}
		});
	});

	/* Home hero slider */
	$$('[data-slider]').forEach(function (root) {
		var slides = $$('.slide', root);
		var dots = $$('.dot', root);
		if (slides.length < 2) { return; }
		var i = 0;
		var timer = null;
		function go(n) {
			i = (n + slides.length) % slides.length;
			slides.forEach(function (s, k) {
				var on = k === i;
				s.classList.toggle('is-on', on);
				s.setAttribute('aria-hidden', on ? 'false' : 'true');
				$$('a, button', s).forEach(function (el) { el.tabIndex = on ? 0 : -1; });
			});
			dots.forEach(function (d, k) { d.classList.toggle('is-on', k === i); });
		}
		function play() {
			if (reduced) { return; }
			stop();
			timer = setInterval(function () { go(i + 1); }, 5000);
		}
		function stop() { if (timer) { clearInterval(timer); timer = null; } }
		dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.dataset.go); play(); }); });
		var prev = $('[data-prev]', root);
		var next = $('[data-next]', root);
		if (prev) { prev.addEventListener('click', function () { go(i - 1); play(); }); }
		if (next) { next.addEventListener('click', function () { go(i + 1); play(); }); }
		root.addEventListener('mouseenter', stop);
		root.addEventListener('mouseleave', play);
		root.addEventListener('focusin', stop);
		var x0 = null;
		root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		root.addEventListener('touchend', function (e) {
			if (x0 === null) { return; }
			var dx = e.changedTouches[0].clientX - x0;
			if (Math.abs(dx) > 40) { go(dx < 0 ? i + 1 : i - 1); play(); }
			x0 = null;
		});
		play();
	});

	/* Services carousel on the homepage */
	$$('[data-carousel]').forEach(function (root) {
		var slides = $$('[data-slide]', root);
		var section = root.closest('section') || root.parentNode;
		var strip = $$('.strip-item', section);
		var bar = $('.progress-bar', root);
		var i = 0;
		var timer = null;
		function go(n) {
			i = (n + slides.length) % slides.length;
			slides.forEach(function (s, k) { s.classList.toggle('is-on', k === i); });
			strip.forEach(function (b, k) {
				b.classList.toggle('is-on', k === i);
				if (k === i && b.parentNode.scrollWidth > b.parentNode.clientWidth) {
					b.parentNode.scrollTo({ left: b.offsetLeft - b.parentNode.clientWidth / 2 + b.clientWidth / 2, behavior: reduced ? 'auto' : 'smooth' });
				}
			});
			if (bar) { bar.style.width = ((i + 1) / slides.length * 100).toFixed(1) + '%'; }
		}
		function play() {
			if (reduced) { return; }
			stop();
			timer = setInterval(function () { go(i + 1); }, 4500);
		}
		function stop() { if (timer) { clearInterval(timer); timer = null; } }
		var prev = $('[data-prev]', root);
		var next = $('[data-next]', root);
		if (prev) { prev.addEventListener('click', function () { go(i - 1); play(); }); }
		if (next) { next.addEventListener('click', function () { go(i + 1); play(); }); }
		strip.forEach(function (b) { b.addEventListener('click', function () { go(+b.dataset.go); play(); }); });
		[root].concat(strip.length ? [strip[0].parentNode] : []).forEach(function (el) {
			el.addEventListener('mouseenter', stop);
			el.addEventListener('mouseleave', play);
			el.addEventListener('focusin', stop);
		});
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { play(); } else { stop(); } }); }).observe(root);
		} else {
			play();
		}
	});

	/* Before and after */
	$$('[data-ba]').forEach(function (root) {
		var input = $('input', root);
		var after = $('.ba-after', root);
		var line = $('.ba-line', root);
		if (!input) { return; }
		function set() {
			var v = input.value;
			after.style.clipPath = 'inset(0 0 0 ' + v + '%)';
			line.style.left = v + '%';
		}
		input.addEventListener('input', set);
		set();
	});

	/* Tabs: any [data-tabs] with role=tab buttons and role=tabpanel panels */
	$$('[data-tabs]').forEach(function (root) {
		var tabs = $$('[role="tab"]', root).filter(function (t) { return t.closest('[data-tabs]') === root; });
		function select(tab, focus) {
			tabs.forEach(function (t) {
				var on = t === tab;
				t.setAttribute('aria-selected', on ? 'true' : 'false');
				t.tabIndex = on ? 0 : -1;
				var p = document.getElementById(t.getAttribute('aria-controls'));
				if (p) {
					p.hidden = !on;
					if (on) { p.classList.remove('slidein'); void p.offsetWidth; p.classList.add('slidein'); }
				}
			});
			if (focus) { tab.focus(); }
		}
		tabs.forEach(function (t, k) {
			t.tabIndex = t.getAttribute('aria-selected') === 'true' ? 0 : -1;
			t.addEventListener('click', function () { select(t); });
			t.addEventListener('keydown', function (e) {
				var n = null;
				if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { n = k + 1; }
				if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { n = k - 1; }
				if (e.key === 'Home') { n = 0; }
				if (e.key === 'End') { n = tabs.length - 1; }
				if (n !== null) { e.preventDefault(); select(tabs[(n + tabs.length) % tabs.length], true); }
			});
		});
	});

	/* Filters (services hub, projects, FAQs) with optional search */
	$$('[data-filter]').forEach(function (root) {
		var chips = $$('[data-cat]', root);
		var items = $$('[data-item]', root);
		var input = root.hasAttribute('data-search') ? $('input[type="search"]', root) : null;
		var countEl = $('[data-count-text]', root);
		var none = $('.none-found', root);
		var cat = 'All';
		function apply() {
			var q = input ? input.value.trim().toLowerCase() : '';
			var shown = 0;
			items.forEach(function (it) {
				var okCat = cat === 'All' || (it.dataset.item || '').split('|').indexOf(cat) !== -1;
				var okQ = !q || it.textContent.toLowerCase().indexOf(q) !== -1;
				var on = okCat && okQ;
				it.hidden = !on;
				if (on) { shown++; }
				if (on && q && it.tagName === 'DETAILS') { it.open = true; }
			});
			if (countEl) { countEl.textContent = shown + (shown === 1 ? ' question' : ' questions'); }
			if (none) { none.hidden = shown !== 0; }
		}
		chips.forEach(function (c) {
			c.addEventListener('click', function () {
				cat = c.dataset.cat;
				chips.forEach(function (x) { x.setAttribute('aria-pressed', x === c ? 'true' : 'false'); });
				apply();
			});
		});
		if (input) { input.addEventListener('input', apply); }
	});

	/* Lightbox for the project gallery */
	var lb = $('.lightbox');
	$$('[data-lightbox]').forEach(function (root) {
		if (!lb) { return; }
		var img = $('img', lb);
		var cap = $('figcaption', lb);
		var i = 0;
		var opener = null;
		function visible() { return $$('[data-full]', root).filter(function (b) { return !b.hidden; }); }
		function show(n) {
			var list = visible();
			if (!list.length) { return; }
			i = (n + list.length) % list.length;
			var b = list[i];
			img.src = b.dataset.full;
			img.alt = b.dataset.caption || '';
			cap.textContent = b.dataset.caption || '';
		}
		function close() {
			lb.hidden = true;
			document.body.classList.remove('no-scroll');
			if (opener) { opener.focus(); }
		}
		root.addEventListener('click', function (e) {
			var b = e.target.closest('[data-full]');
			if (!b) { return; }
			opener = b;
			show(visible().indexOf(b));
			lb.hidden = false;
			document.body.classList.add('no-scroll');
			$('.lb-close', lb).focus();
		});
		$('.lb-close', lb).addEventListener('click', close);
		$('.lb-prev', lb).addEventListener('click', function () { show(i - 1); });
		$('.lb-next', lb).addEventListener('click', function () { show(i + 1); });
		lb.addEventListener('click', function (e) { if (e.target === lb) { close(); } });
		document.addEventListener('keydown', function (e) {
			if (lb.hidden) { return; }
			if (e.key === 'Escape') { close(); }
			if (e.key === 'ArrowLeft') { show(i - 1); }
			if (e.key === 'ArrowRight') { show(i + 1); }
		});
	});

	/* Product pack sizes update the WhatsApp order link */
	var waBase = (function () {
		var a = $('a[href*="wa.me/"]');
		return a ? a.href.split('?')[0] : '';
	})();
	$$('[data-pack]').forEach(function (root) {
		var name = root.dataset.name || '';
		var scope = root.closest('section') || root;
		var packs = $$('.pack', root);
		var link = $('[data-pack-link]', root);
		var text = $('[data-pack-text]', root);
		var labels = $$('[data-pack-label]', scope);
		packs.forEach(function (p) {
			p.addEventListener('click', function () {
				var size = p.dataset.size;
				packs.forEach(function (x) { x.setAttribute('aria-pressed', x === p ? 'true' : 'false'); });
				labels.forEach(function (l) { l.textContent = size; });
				if (text) { text.textContent = 'Order ' + size + ' on WhatsApp'; }
				if (link) {
					var base = link.href.split('?')[0] || waBase;
					link.href = base + '?text=' + encodeURIComponent('Hi Paragon, I would like to order ' + name + ' ' + size + '. Please share the price and delivery details.');
				}
			});
		});
	});

	/* Product gallery thumbnails */
	$$('[data-gallery]').forEach(function (root) {
		var main = $('.gallery-main', root);
		var thumbs = $$('.thumb', root);
		thumbs.forEach(function (t) {
			t.addEventListener('click', function () {
				if (!main) { return; }
				main.removeAttribute('srcset');
				main.src = t.dataset.src;
				main.alt = t.dataset.alt || '';
				thumbs.forEach(function (x) { x.setAttribute('aria-pressed', x === t ? 'true' : 'false'); });
			});
		});
	});

	/* Count-up numbers */
	$$('[data-count]').forEach(function (root) {
		var nums = $$('[data-to]', root);
		function run() {
			nums.forEach(function (el) {
				var to = parseFloat(el.dataset.to);
				if (isNaN(to)) { return; }
				if (reduced) { el.textContent = to.toLocaleString('en-US'); return; }
				var t0 = null;
				function step(t) {
					if (!t0) { t0 = t; }
					var p = Math.min(1, (t - t0) / 1400);
					el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))).toLocaleString('en-US');
					if (p < 1) { requestAnimationFrame(step); }
				}
				requestAnimationFrame(step);
			});
		}
		if ('IntersectionObserver' in window) {
			var io = new IntersectionObserver(function (es) {
				if (es[0].isIntersecting) { run(); io.disconnect(); }
			}, { threshold: 0.4 });
			io.observe(root);
		} else {
			run();
		}
	});

	/* Copy buttons on the contact page */
	$$('[data-copy]').forEach(function (b) {
		b.addEventListener('click', function () {
			var label = $('span', b);
			var done = function () {
				if (!label) { return; }
				label.textContent = 'Copied';
				setTimeout(function () { label.textContent = 'Copy'; }, 1800);
			};
			if (navigator.clipboard) {
				navigator.clipboard.writeText(b.dataset.copy).then(done, function () {});
			}
		});
	});

	/* Blog post: reading progress and table of contents */
	var progBar = $('.prog-bar');
	if (progBar && !CSS.supports('animation-timeline: scroll()')) {
		var onScroll = function () {
			var h = document.documentElement;
			var p = h.scrollTop / Math.max(1, h.scrollHeight - h.clientHeight);
			progBar.style.transform = 'scaleX(' + Math.min(1, Math.max(0, p)) + ')';
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	} else if (progBar) {
		progBar.style.animation = 'prog linear both';
		progBar.style.animationTimeline = 'scroll(root)';
		var st = document.createElement('style');
		st.textContent = '@keyframes prog{from{transform:scaleX(0)}to{transform:scaleX(1)}}';
		document.head.appendChild(st);
	}
	var tocSrc = $('[data-toc-source]');
	var toc = $('.toc');
	if (tocSrc && toc) {
		var heads = $$('h2', tocSrc);
		if (heads.length >= 2) {
			var links = heads.map(function (h, k) {
				if (!h.id) { h.id = 'section-' + (k + 1); }
				h.style.scrollMarginTop = '100px';
				var a = document.createElement('a');
				a.href = '#' + h.id;
				a.textContent = h.textContent;
				toc.appendChild(a);
				return a;
			});
			toc.hidden = false;
			if ('IntersectionObserver' in window) {
				var io2 = new IntersectionObserver(function (es) {
					es.forEach(function (e) {
						if (e.isIntersecting) {
							links.forEach(function (a) { a.classList.toggle('on', a.getAttribute('href') === '#' + e.target.id); });
						}
					});
				}, { rootMargin: '0px 0px -70% 0px' });
				heads.forEach(function (h) { io2.observe(h); });
			}
		}
	}

	/* Gentle tilt on product images (pointer devices only) */
	if (!reduced && window.matchMedia('(hover: hover)').matches) {
		$$('.tilt').forEach(function (el) {
			el.addEventListener('mousemove', function (e) {
				var r = el.getBoundingClientRect();
				var x = (e.clientX - r.left) / r.width - 0.5;
				var y = (e.clientY - r.top) / r.height - 0.5;
				el.style.transform = 'perspective(800px) rotateY(' + (x * 8).toFixed(2) + 'deg) rotateX(' + (-y * 8).toFixed(2) + 'deg)';
			});
			el.addEventListener('mouseleave', function () { el.style.transform = ''; });
		});
	}
})();
