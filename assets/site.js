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
	document.querySelectorAll('[data-ab-yt]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var id = btn.getAttribute('data-ab-yt');
			if (!/^[A-Za-z0-9_-]{11}$/.test(id)) { return; }
			var f = document.createElement('iframe');
			f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0&playsinline=1';
			f.title = btn.getAttribute('aria-label') || 'Video';
			f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
			f.allowFullscreen = true;
			btn.parentNode.replaceChild(f, btn);
		});
	});
})();
