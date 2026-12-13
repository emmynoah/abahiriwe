/* Abahiriwe: mobile menu, copy link, print-to-PDF, language memory, house-ad video. */
(function () {
	// Remember EN/RW in the browser too: a cached page cannot set the cookie from the server.
	var m = /[?&]lang=(en|rw)\b/.exec(location.search);
	if (m) {
		document.cookie = 'ab_lang=' + m[1] + ';path=/;max-age=31536000;samesite=lax' + (location.protocol === 'https:' ? ';secure' : '');
	}
	var header = document.getElementById('ab-header');
	var toggle = document.querySelector('.ab-menu-toggle');
	if (header && toggle) {
		toggle.addEventListener('click', function () {
			var open = header.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}
	// Search icon in the header opens the search field.
	var sBtn = document.querySelector('.ab-search-toggle');
	if (header && sBtn) {
		sBtn.addEventListener('click', function () {
			var open = header.classList.toggle('is-search');
			sBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) { var q = document.getElementById('ab-q'); if (q) { q.focus(); } }
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && header.classList.contains('is-search')) {
				header.classList.remove('is-search');
				sBtn.setAttribute('aria-expanded', 'false');
				sBtn.focus();
			}
		});
	}
	document.querySelectorAll('[data-ab-copy]').forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			var url = btn.getAttribute('data-ab-copy');
			var done = function () {
				var old = btn.textContent;
				btn.textContent = (window.abSite && abSite.copied) || 'Copied';
				setTimeout(function () { btn.textContent = old; }, 1800);
			};
			if (navigator.clipboard) { navigator.clipboard.writeText(url).then(done); } else { window.prompt('', url); }
		});
	});
	document.querySelectorAll('[data-ab-print]').forEach(function (btn) {
		btn.addEventListener('click', function (e) { e.preventDefault(); window.print(); });
	});
	// Featured video: swap the poster for the YouTube player only when the reader presses play.
	// When the film ends we cover YouTube's end screen with our own: replay + more Abahiriwe stories.
	var ytQueue = [];
	function withYT(cb) {
		if (window.YT && YT.Player) { cb(); return; }
		ytQueue.push(cb);
		if (ytQueue.length > 1) { return; }
		var prev = window.onYouTubeIframeAPIReady;
		window.onYouTubeIframeAPIReady = function () {
			if (prev) { prev(); }
			ytQueue.splice(0).forEach(function (fn) { fn(); });
		};
		var s = document.createElement('script');
		s.src = 'https://www.youtube.com/iframe_api';
		s.async = true;
		document.head.appendChild(s);
	}
	document.querySelectorAll('[data-ab-yt]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var id = btn.getAttribute('data-ab-yt');
			if (!/^[A-Za-z0-9_-]{11}$/.test(id)) { return; }
			// Optional start time (seconds) from the film link, so the film opens on the hero, not on intros.
			var start = parseInt(btn.getAttribute('data-ab-start') || '0', 10) || 0;
			var box = btn.parentNode;
			var end = box.querySelector('.ab-video__end');
			var f = document.createElement('iframe');
			// rel=0: suggestions only from the same channel; iv_load_policy=3: no annotations.
			f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0&playsinline=1&modestbranding=1&iv_load_policy=3' + (start ? '&start=' + start : '') + (end ? '&enablejsapi=1&origin=' + encodeURIComponent(location.origin) : '');
			f.title = btn.getAttribute('aria-label') || 'Video';
			f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
			f.allowFullscreen = true;
			box.replaceChild(f, btn);
			if (!end) { return; }
			withYT(function () {
				var player = new YT.Player(f, {
					events: {
						onStateChange: function (e) {
							if (e.data === 0) { // ended
								if (document.fullscreenElement && document.exitFullscreen) { document.exitFullscreen(); }
								end.hidden = false;
								box.classList.add('is-ended');
							} else if (e.data === 1) { // playing
								end.hidden = true;
								box.classList.remove('is-ended');
							}
						}
					}
				});
				end.querySelector('[data-ab-replay]').addEventListener('click', function () {
					end.hidden = true;
					box.classList.remove('is-ended');
					player.seekTo(start, true);
					player.playVideo();
				});
			});
		});
	});

	// House-ad videos: muted, nothing downloaded until the ad is on screen, paused when it leaves.
	// Visitors who ask for less motion or less data only see the still picture.
	(function () {
		var vids = document.querySelectorAll('video[data-ab-hvideo]');
		if (!vids.length || !('IntersectionObserver' in window)) { return; }
		var conn = navigator.connection || {};
		var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		if (calm || conn.saveData || /(^|-)2g$/.test(conn.effectiveType || '')) { return; }
		var labels = window.abSite || {};
		var start = function () {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					var v = e.target;
					if (v.abStopped) { return; }
					if (e.isIntersecting) {
						if (!v.src) { v.src = v.getAttribute('data-src'); }
						var p = v.play();
						if (p && p.catch) { p.catch(function () {}); }
					} else if (!v.paused) {
						v.pause();
					}
				});
			}, { threshold: 0.5 });
			vids.forEach(function (v) {
				v.muted = true;
				io.observe(v);
				var btn = v.closest('.ab-banner').querySelector('[data-ab-hpause]');
				if (!btn) { return; }
				btn.hidden = false;
				btn.addEventListener('click', function () {
					v.abStopped = !v.abStopped;
					if (v.abStopped) { v.pause(); } else { if (!v.src) { v.src = v.getAttribute('data-src'); } v.play(); }
					btn.classList.toggle('is-paused', v.abStopped);
					btn.setAttribute('aria-label', v.abStopped ? (labels.playAd || 'Play') : (labels.pauseAd || 'Pause'));
				});
			});
		};
		// Start only after the page itself has loaded, so the ad never slows down the story.
		if (document.readyState === 'complete') { start(); } else { window.addEventListener('load', start); }
	})();
})();

/* Homepage top stories slider: changes every 7 s; stops on hover, keyboard focus, the pause button,
   or when the reader prefers reduced motion. Swipe on phones, arrow keys on the tabs. */
(function () {
	var root = document.querySelector('[data-ab-slider]');
	if (!root) { return; }
	var slides = root.querySelectorAll('.ab-slide');
	var tabs = root.querySelectorAll('.ab-slider__tab');
	var dots = root.querySelectorAll('.ab-hero__dot');
	var n = slides.length;
	if (n < 2) { return; }
	var pauseBtn = root.querySelector('[data-ab-pause]');
	var i = 0, timer = null, hover = false, focus = false;
	var paused = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function show(k, fromUser) {
		i = (k + n) % n;
		slides.forEach(function (s, j) {
			var on = j === i;
			s.classList.toggle('is-on', on);
			if (on) { s.removeAttribute('aria-hidden'); } else { s.setAttribute('aria-hidden', 'true'); }
			s.querySelectorAll('.ab-slide__body a').forEach(function (a) {
				if (on) { a.removeAttribute('tabindex'); } else { a.setAttribute('tabindex', '-1'); }
			});
			if (on) {
				var img = s.querySelector('img[loading="lazy"]');
				if (img) { img.loading = 'eager'; }
			}
		});
		tabs.forEach(function (t, j) {
			t.setAttribute('aria-selected', j === i ? 'true' : 'false');
			t.tabIndex = j === i ? 0 : -1;
		});
		dots.forEach(function (d, j) {
			if (j === i) { d.setAttribute('aria-current', 'true'); } else { d.removeAttribute('aria-current'); }
		});
		// Warm up the next photo so it is ready before it slides in.
		var next = slides[(i + 1) % n].querySelector('img[loading="lazy"]');
		if (next) { next.loading = 'eager'; }
		if (fromUser) { restart(); }
	}
	function tick() { if (!paused && !hover && !focus && !document.hidden) { show(i + 1); } }
	function restart() { clearInterval(timer); timer = setInterval(tick, 7000); }
	function setPaused(p) {
		paused = p;
		root.classList.toggle('is-paused', p);
		if (pauseBtn) { pauseBtn.setAttribute('aria-label', pauseBtn.getAttribute(p ? 'data-label-play' : 'data-label-pause')); }
	}

	root.querySelector('[data-ab-prev]').addEventListener('click', function () { show(i - 1, true); });
	root.querySelector('[data-ab-next]').addEventListener('click', function () { show(i + 1, true); });
	if (pauseBtn) { pauseBtn.addEventListener('click', function () { setPaused(!paused); }); }
	dots.forEach(function (d, j) { d.addEventListener('click', function () { show(j, true); }); });
	tabs.forEach(function (t, j) {
		t.addEventListener('click', function () { show(j, true); });
		t.addEventListener('keydown', function (e) {
			var k = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
			if (!k) { return; }
			e.preventDefault();
			show(i + k, true);
			tabs[i].focus();
		});
	});
	root.addEventListener('mouseenter', function () { hover = true; });
	root.addEventListener('mouseleave', function () { hover = false; });
	root.addEventListener('focusin', function () { focus = true; });
	root.addEventListener('focusout', function (e) { if (!root.contains(e.relatedTarget)) { focus = false; } });

	// Swipe left or right on the photo.
	var stage = root.querySelector('.ab-slider__stage');
	var x0 = null, y0 = null;
	stage.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; }, { passive: true });
	stage.addEventListener('touchend', function (e) {
		if (x0 === null) { return; }
		var dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
		x0 = null;
		if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) { show(i + (dx < 0 ? 1 : -1), true); }
	}, { passive: true });

	setPaused(paused);
	restart();
})();
