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
