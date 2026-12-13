/* ShopGlut Brands: carousels, brand links on shop cards, A–Z tabs. */
(function () {
	'use strict';

	var ease = {
		linear: function (t) { return t; },
		ease: function (t) { return t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2; },
		'ease-in': function (t) { return t * t * t; },
		'ease-out': function (t) { return 1 - Math.pow(1 - t, 3); },
		'ease-in-out': function (t) { return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; }
	};
	var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function button(text, label, click) {
		var b = document.createElement('button');
		b.type = 'button';
		b.textContent = text;
		b.setAttribute('aria-label', label);
		b.addEventListener('click', click);
		return b;
	}

	function carousel(box) {
		var o = JSON.parse(box.getAttribute('data-sg') || '{}');
		var row = box.querySelector('.sg-brands, ul.products');
		if (!row || !row.firstElementChild) {
			return;
		}
		row.classList.add('sg-brand-row');
		var dir = o.rtl ? -1 : 1;
		var frame = 0;
		var stop = false;

		// scrollLeft is negative in right-to-left rows; positions here count from the start.
		function at() { return Math.abs(row.scrollLeft); }
		function max() { return row.scrollWidth - row.clientWidth; }
		// One full row, with the gap to the next one.
		function page() { return row.clientWidth + 16; }
		function step() {
			var item = row.firstElementChild.getBoundingClientRect().width + 16;
			return o.scroll ? item * o.scroll : page();
		}
		function go(to) {
			to = Math.max(0, Math.min(max(), to));
			cancelAnimationFrame(frame);
			if (still || !o.speed) {
				row.scrollLeft = dir * to;
				return;
			}
			if (o.effect === 'fade') {
				row.style.transitionDuration = o.speed / 2 + 'ms';
				row.style.opacity = 0;
				setTimeout(function () {
					row.scrollLeft = dir * to;
					row.style.opacity = 1;
				}, o.speed / 2);
				return;
			}
			var from = at();
			var start = null;
			var curve = ease[o.easing] || ease.ease;
			row.style.scrollSnapType = 'none';
			frame = requestAnimationFrame(function run(now) {
				start = start === null ? now : start;
				var t = Math.min(1, (now - start) / o.speed);
				row.scrollLeft = dir * (from + (to - from) * curve(t));
				if (t < 1) {
					frame = requestAnimationFrame(run);
				} else {
					row.style.scrollSnapType = '';
				}
			});
		}
		function move(by) {
			if (by > 0 && at() >= max() - 4) {
				go(o.loop ? 0 : max());
			} else if (by < 0 && at() <= 4) {
				go(o.loop ? max() : 0);
			} else {
				go(at() + by * step());
			}
		}

		if (o.arrows) {
			var nav = document.createElement('div');
			nav.className = 'sg-brand-arrows';
			nav.appendChild(button(o.rtl ? '→' : '←', o.prev, function () { move(-1); }));
			nav.appendChild(button(o.rtl ? '←' : '→', o.next, function () { move(1); }));
			box.appendChild(nav);
		}
		var pages = Math.ceil((row.scrollWidth + 12) / page());
		if (o.dots && pages > 1) {
			var dots = document.createElement('div');
			dots.className = 'sg-brand-dots';
			var make = function (i) {
				dots.appendChild(button('', String(i + 1), function () { go(i * page()); }));
			};
			for (var i = 0; i < pages; i++) {
				make(i);
			}
			box.appendChild(dots);
			var mark = function () {
				var now = at() >= max() - 4 ? pages - 1 : Math.round(at() / page());
				Array.prototype.forEach.call(dots.children, function (d, n) {
					if (n === now) {
						d.setAttribute('aria-current', 'true');
					} else {
						d.removeAttribute('aria-current');
					}
				});
			};
			row.addEventListener('scroll', mark);
			mark();
		}
		if (o.autoplay && !still) {
			if (o.pause) {
				['mouseenter', 'focusin', 'touchstart'].forEach(function (n) { box.addEventListener(n, function () { stop = true; }, { passive: true }); });
				['mouseleave', 'focusout'].forEach(function (n) { box.addEventListener(n, function () { stop = false; }); });
			}
			setInterval(function () {
				if (!stop && !document.hidden && max() > 4 && !(!o.loop && at() >= max() - 4)) {
					move(1);
				}
			}, o.autoplay * 1000);
		}
	}

	function follow(event) {
		var el = event.target.closest && event.target.closest('.sg-brand-go');
		if (!el || (event.type === 'keydown' && event.key !== 'Enter')) {
			return;
		}
		event.preventDefault();
		event.stopPropagation();
		window.location.href = el.getAttribute('data-sg-href');
	}
	// Capture phase, before the card's own link or a theme's click handler.
	document.addEventListener('click', follow, true);
	document.addEventListener('keydown', follow, true);

	document.addEventListener('click', function (event) {
		var tab = event.target.closest && event.target.closest('.sg-brand-az.has-tabs nav a');
		if (!tab) {
			return;
		}
		event.preventDefault();
		var list = tab.closest('.sg-brand-az');
		var id = tab.getAttribute('data-sg-tab');
		list.querySelectorAll('.sg-brand-letter').forEach(function (group) { group.style.display = !id || group.id === id ? '' : 'none'; });
		list.querySelectorAll('nav a').forEach(function (a) { a.removeAttribute('aria-current'); });
		tab.setAttribute('aria-current', 'true');
	});

	document.querySelectorAll('.sg-brand-carousel').forEach(carousel);
}());
