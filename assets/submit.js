/* Abahiriwe story form: one step at a time, photo preview and resize, saved answers. */
(function () {
	'use strict';
	var form = document.querySelector('.ab-form__form');
	var KEY = 'abStoryForm';
	if (!form) {
		// Thank-you screen: the saved answers are no longer needed.
		try { localStorage.removeItem(KEY); } catch (e) {}
		return;
	}
	var cfg = window.abForm || {};
	var steps = [].slice.call(form.querySelectorAll('.ab-step'));
	var bar = document.querySelector('.ab-form__progress span');
	var current = 0;
	form.classList.add('is-steps');
	if (bar) { bar.parentNode.classList.add('is-on'); }

	function show(i) {
		current = Math.max(0, Math.min(steps.length - 1, i));
		steps.forEach(function (s, n) { s.hidden = n !== current; });
		if (bar) { bar.style.width = ((current + 1) / steps.length * 100) + '%'; }
		var top = document.querySelector('.ab-form__intro');
		if (top && window.scrollY > top.offsetTop + top.offsetHeight) {
			window.scrollTo({ top: top.offsetTop + top.offsetHeight - 90, behavior: 'smooth' });
		}
	}

	/* ---------- Checking answers ---------- */
	function mark(q, bad, msg) {
		if (!q) { return; }
		q.classList.toggle('is-bad', bad);
		var m = q.querySelector('.ab-q__err');
		if (bad) {
			if (!m) { m = document.createElement('p'); m.className = 'ab-q__err'; m.setAttribute('role', 'alert'); q.appendChild(m); }
			m.textContent = msg;
		} else if (m) { m.remove(); }
	}
	function checkStep(step) {
		var first = null;
		var seen = {};
		[].slice.call(step.querySelectorAll('[required]')).forEach(function (el) {
			if (el.type === 'radio') {
				if (seen[el.name]) { return; }
				seen[el.name] = true;
			}
			var q = el.closest('.ab-q');
			var ok = el.type === 'radio' ? !!step.querySelector('input[name="' + el.name + '"]:checked')
				: el.type === 'checkbox' ? el.checked
				: el.type === 'file' ? el.files && el.files.length > 0
				: el.value.trim() !== '';
			if (el.type === 'checkbox') {
				el.closest('.ab-check').classList.toggle('is-bad', !ok);
				if (!ok && !first) { first = el; }
				return;
			}
			mark(q, !ok, el.type === 'file' ? cfg.photoErr : (cfg.required || 'Required'));
			if (!ok && !first) { first = el; }
		});
		if (first) { first.focus({ preventScroll: false }); }
		return !first;
	}

	form.addEventListener('click', function (e) {
		var b = e.target.closest('[data-go]');
		if (!b) { return; }
		var go = b.getAttribute('data-go');
		if (go === 'back') { show(current - 1); return; }
		if (go === 'skip' || checkStep(steps[current])) { show(current + 1); }
	});
	form.addEventListener('input', function (e) {
		var q = e.target.closest('.ab-q');
		if (q && q.classList.contains('is-bad')) { mark(q, false); }
		var c = e.target.closest('.ab-check');
		if (c) { c.classList.remove('is-bad'); }
		save();
	});
	form.addEventListener('change', function (e) {
		if (e.target.type === 'radio') { mark(e.target.closest('.ab-q'), false); save(); }
	});
	// Enter in a one-line answer moves on instead of sending half a story.
	form.addEventListener('keydown', function (e) {
		if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'submit') {
			e.preventDefault();
			var next = steps[current].querySelector('[data-go="next"]');
			if (next) { next.click(); }
		}
	});
	form.addEventListener('submit', function (e) {
		for (var i = 0; i < steps.length; i++) {
			if (!checkStep(steps[i])) { e.preventDefault(); show(i); checkStep(steps[i]); return; }
		}
		var btn = form.querySelector('.ab-form__send');
		btn.disabled = true;
		btn.textContent = cfg.sending || '…';
		form.classList.add('is-sending');
	});

	/* ---------- Keep answers if the connection or the phone drops ---------- */
	function save() {
		var data = {};
		[].slice.call(form.elements).forEach(function (el) {
			if (!el.name || el.type === 'file' || el.type === 'hidden' || el.name === 'ab_hpf') { return; }
			if (el.type === 'radio' || el.type === 'checkbox') { if (el.checked) { data[el.name] = el.value; } return; }
			if (el.value) { data[el.name] = el.value; }
		});
		try { localStorage.setItem(KEY, JSON.stringify(data)); } catch (e) {}
	}
	(function restore() {
		var data;
		try { data = JSON.parse(localStorage.getItem(KEY) || 'null'); } catch (e) {}
		if (!data) { return; }
		[].slice.call(form.elements).forEach(function (el) {
			if (!el.name || !(el.name in data) || el.type === 'file' || el.type === 'hidden') { return; }
			if (el.type === 'radio' || el.type === 'checkbox') { if (!el.checked) { el.checked = data[el.name] === el.value; } }
			else if (!el.value) { el.value = data[el.name]; }
		});
	})();

	/* ---------- Photos: preview, and make big phone photos smaller before sending ---------- */
	var MAX = 1600;
	function shrink(file) {
		return new Promise(function (resolve) {
			if (!/^image\/(jpeg|png|webp)$/.test(file.type) || !window.DataTransfer) { resolve(file); return; }
			var img = new Image();
			var url = URL.createObjectURL(file);
			img.onload = function () {
				var w = img.naturalWidth, h = img.naturalHeight;
				var scale = Math.min(1, MAX / Math.max(w, h));
				if (scale === 1 && file.size < 1.5 * 1024 * 1024) { URL.revokeObjectURL(url); resolve(file); return; }
				var c = document.createElement('canvas');
				c.width = Math.round(w * scale); c.height = Math.round(h * scale);
				var ctx = c.getContext('2d');
				ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, c.width, c.height);
				ctx.drawImage(img, 0, 0, c.width, c.height);
				URL.revokeObjectURL(url);
				c.toBlob(function (blob) {
					if (!blob || blob.size >= file.size) { resolve(file); return; }
					resolve(new File([blob], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg', lastModified: Date.now() }));
				}, 'image/jpeg', 0.85);
			};
			img.onerror = function () { URL.revokeObjectURL(url); resolve(file); };
			img.src = url;
		});
	}
	function setFiles(input, files) {
		try {
			var dt = new DataTransfer();
			files.forEach(function (f) { dt.items.add(f); });
			input.files = dt.files;
		} catch (e) {}
	}
	var tooBig = function (f) { return f.size > (cfg.maxMb || 10) * 1024 * 1024; };

	var photo = document.getElementById('ab-f-photo');
	if (photo) {
		var drop = photo.closest('.ab-drop');
		photo.addEventListener('change', function () {
			var f = photo.files && photo.files[0];
			if (!f) { return; }
			mark(photo.closest('.ab-q'), false);
			var pic = drop.querySelector('.ab-drop__img');
			pic.src = URL.createObjectURL(f);
			pic.hidden = false;
			drop.querySelector('.ab-drop__change').hidden = false;
			drop.classList.add('has-photo');
			shrink(f).then(function (small) {
				if (small !== f) { setFiles(photo, [small]); }
				if (tooBig(small)) { setFiles(photo, []); pic.hidden = true; drop.classList.remove('has-photo'); mark(photo.closest('.ab-q'), true, cfg.photoErr); }
			});
		});
	}

	var more = document.getElementById('ab-f-more');
	if (more) {
		var thumbs = document.querySelector('.ab-more__thumbs');
		more.addEventListener('change', function () {
			var list = [].slice.call(more.files || []).filter(function (f) { return /^image\//.test(f.type); }).slice(0, cfg.maxMore || 4);
			thumbs.innerHTML = '';
			list.forEach(function (f) {
				var i = document.createElement('img');
				i.src = URL.createObjectURL(f); i.alt = '';
				thumbs.appendChild(i);
			});
			Promise.all(list.map(shrink)).then(function (small) {
				setFiles(more, small.filter(function (f) { return !tooBig(f); }));
			});
		});
	}

	show(0);
})();
