/* Abahiriwe: mobile menu, copy link, print-to-PDF, language memory. */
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
			var box = btn.parentNode;
			var end = box.querySelector('.ab-video__end');
			var f = document.createElement('iframe');
			// rel=0: suggestions only from the same channel; iv_load_policy=3: no annotations.
			f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0&playsinline=1&modestbranding=1&iv_load_policy=3' + (end ? '&enablejsapi=1&origin=' + encodeURIComponent(location.origin) : '');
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
					player.seekTo(0, true);
					player.playVideo();
				});
			});
		});
	});
})();
