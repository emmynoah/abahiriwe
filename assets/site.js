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
	// Story film: YouTube plays inside our own frame. YouTube's own controls are off (controls=0) and a clear
	// layer sits over the player, so clicks never open YouTube's title, channel or "More videos" links.
	// Our bar gives play/pause, seek, sound and full screen. When paused or finished, our own panel
	// (continue / watch again + more Abahiriwe stories) covers the player instead of YouTube's suggestions.
	var L = window.abSite || {};
	var SVG = {
		play: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M8 5l11 7-11 7z" fill="currentColor"/></svg>',
		pause: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M7 5h4v14H7zM13 5h4v14h-4z" fill="currentColor"/></svg>',
		sound: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M4 9h4l5-4v14l-5-4H4z" fill="currentColor"/><path d="M16 8.5a5 5 0 010 7M18.5 6a8.5 8.5 0 010 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
		muted: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M4 9h4l5-4v14l-5-4H4z" fill="currentColor"/><path d="M16 9l5 6M21 9l-5 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>',
		full: '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" fill="none" stroke="currentColor" stroke-width="2"/></svg>'
	};
	function fmt(t) {
		t = Math.max(0, Math.floor(t || 0));
		var h = Math.floor(t / 3600), m = Math.floor((t % 3600) / 60), sec = t % 60;
		return (h ? h + ':' + (m < 10 ? '0' : '') : '') + m + ':' + (sec < 10 ? '0' : '') + sec;
	}
	document.querySelectorAll('[data-ab-yt]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var id = btn.getAttribute('data-ab-yt');
			if (!/^[A-Za-z0-9_-]{11}$/.test(id)) { return; }
			// Optional start time (seconds) from the film link, so the film opens on the hero, not on intros.
			var start = parseInt(btn.getAttribute('data-ab-start') || '0', 10) || 0;
			var box = btn.parentNode;
			var panel = box.querySelector('.ab-video__end');
			var f = document.createElement('iframe');
			// controls=0: our own controls; rel=0: no other channels' suggestions; iv_load_policy=3: no annotations; fs=0: our full screen keeps our layers.
			f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&controls=0&rel=0&playsinline=1&modestbranding=1&iv_load_policy=3&fs=0&disablekb=1&enablejsapi=1&origin=' + encodeURIComponent(location.origin) + (start ? '&start=' + start : '');
			f.title = btn.getAttribute('aria-label') || 'Video';
			f.allow = 'autoplay; encrypted-media; picture-in-picture';
			box.replaceChild(f, btn);
			box.classList.add('is-on');

			var shield = document.createElement('div');
			shield.className = 'ab-video__shield';
			var bar = document.createElement('div');
			bar.className = 'ab-video__bar';
			bar.innerHTML = '<button type="button" class="ab-video__ctl" data-v="play" aria-label="' + (L.vPause || 'Pause') + '">' + SVG.pause + '</button>' +
				'<span class="ab-video__time">0:00</span>' +
				'<input type="range" class="ab-video__seek" min="0" max="1000" value="0" step="1" aria-label="' + (L.vSeek || 'Video position') + '">' +
				'<span class="ab-video__time ab-video__dur">0:00</span>' +
				'<button type="button" class="ab-video__ctl" data-v="mute" aria-label="' + (L.vMute || 'Mute') + '">' + SVG.sound + '</button>' +
				((box.requestFullscreen || box.webkitRequestFullscreen) ? '<button type="button" class="ab-video__ctl" data-v="full" aria-label="' + (L.vFull || 'Full screen') + '">' + SVG.full + '</button>' : '');
			box.insertBefore(shield, panel || null);
			box.insertBefore(bar, panel || null);
			var playBtn = bar.querySelector('[data-v="play"]');
			var muteBtn = bar.querySelector('[data-v="mute"]');
			var fullBtn = bar.querySelector('[data-v="full"]');
			var seek = bar.querySelector('.ab-video__seek');
			var now = bar.querySelector('.ab-video__time');
			var dur = bar.querySelector('.ab-video__dur');
			var replay = panel && panel.querySelector('[data-ab-replay]');
			var replayHtml = replay ? replay.innerHTML : '';
			var mode = '';
			var seeking = false;
			var player = null;

			function showPanel(m) {
				mode = m;
				if (!panel) { return; }
				if (replay) {
					replay.innerHTML = m === 'ended' ? replayHtml : SVG.play + '<span>' + (L.vContinue || 'Continue watching') + '</span>';
				}
				panel.hidden = !m;
				box.classList.toggle('is-ended', !!m);
				box.classList.toggle('is-paused', m === 'paused');
				box.classList.toggle('is-finished', m === 'ended');
			}
			function setPlaying(on) {
				playBtn.innerHTML = on ? SVG.pause : SVG.play;
				playBtn.setAttribute('aria-label', on ? (L.vPause || 'Pause') : (L.vPlay || 'Play'));
				box.classList.toggle('is-playing', on);
			}
			function toggle() {
				if (!player || !player.getPlayerState) { return; }
				if (player.getPlayerState() === 1) { player.pauseVideo(); } else { showPanel(''); player.playVideo(); }
			}
			shield.addEventListener('click', toggle);
			playBtn.addEventListener('click', toggle);
			muteBtn.addEventListener('click', function () {
				if (!player) { return; }
				if (player.isMuted()) { player.unMute(); } else { player.mute(); }
				var m = !player.isMuted();
				muteBtn.innerHTML = m ? SVG.muted : SVG.sound;
				muteBtn.setAttribute('aria-label', m ? (L.vUnmute || 'Sound on') : (L.vMute || 'Mute'));
			});
			if (fullBtn) {
				fullBtn.addEventListener('click', function () {
					var fs = document.fullscreenElement || document.webkitFullscreenElement;
					if (fs) { (document.exitFullscreen || document.webkitExitFullscreen).call(document); return; }
					(box.requestFullscreen || box.webkitRequestFullscreen).call(box);
				});
			}
			seek.addEventListener('input', function () { seeking = true; if (player && player.getDuration) { now.textContent = fmt(player.getDuration() * seek.value / 1000); } });
			seek.addEventListener('change', function () {
				seeking = false;
				if (player && player.getDuration) { player.seekTo(player.getDuration() * seek.value / 1000, true); }
			});
			// Keyboard: space/k play-pause, arrows skip 5 s, while focus is inside the film.
			box.addEventListener('keydown', function (e) {
				if (!player || e.target === seek) { return; }
				if (e.key === ' ' || e.key === 'k') { if (e.target.tagName === 'BUTTON' || e.target.tagName === 'A') { return; } e.preventDefault(); toggle(); }
				if (e.key === 'ArrowRight') { player.seekTo(player.getCurrentTime() + 5, true); }
				if (e.key === 'ArrowLeft') { player.seekTo(Math.max(0, player.getCurrentTime() - 5), true); }
			});
			if (replay) {
				replay.addEventListener('click', function () {
					if (!player) { return; }
					if (mode === 'ended') { player.seekTo(start, true); }
					showPanel('');
					player.playVideo();
				});
			}
			setInterval(function () {
				if (!player || !player.getDuration || seeking) { return; }
				var d = player.getDuration() || 0, t = player.getCurrentTime() || 0;
				now.textContent = fmt(t);
				dur.textContent = fmt(d);
				seek.value = d ? Math.round(t / d * 1000) : 0;
			}, 500);

			withYT(function () {
				player = new YT.Player(f, {
					events: {
						onStateChange: function (e) {
							if (e.data === 1) { setPlaying(true); showPanel(''); }
							else if (e.data === 2) { setPlaying(false); showPanel('paused'); }
							else if (e.data === 0) {
								setPlaying(false);
								if (document.fullscreenElement && document.exitFullscreen) { document.exitFullscreen(); }
								showPanel('ended');
							}
						}
					}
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
