/* C45 Digital Card — card page behaviour */
(function () {
	'use strict';

	var card = document.querySelector('.c45-card');
	if (!card) return;
	var cardUrl = card.getAttribute('data-url') || location.href.split(/[?#]/)[0];
	var cardName = card.getAttribute('data-name') || document.title;

	function track(name, params) {
		if (typeof window.gtag === 'function') {
			window.gtag('event', name, params || {});
		}
	}

	// Click tracking for buttons and links.
	document.addEventListener('click', function (e) {
		var el = e.target.closest('[data-event]');
		if (!el) return;
		var params = {};
		if (el.getAttribute('data-network')) params.network = el.getAttribute('data-network');
		track(el.getAttribute('data-event'), params);
	});

	// QR code dialog.
	var dialog = document.querySelector('.c45-qr-dialog');
	var qrBox = document.querySelector('.c45-qr-code');
	function openQr() {
		if (!dialog || typeof window.qrcode !== 'function') return;
		if (!qrBox.firstChild) {
			var qr = window.qrcode(0, 'M');
			qr.addData(cardUrl);
			qr.make();
			qrBox.innerHTML = qr.createSvgTag({ cellSize: 8, margin: 2, scalable: true });
		}
		if (typeof dialog.showModal === 'function') {
			dialog.showModal();
		} else {
			dialog.setAttribute('open', '');
		}
		track('show_qr');
	}
	if (dialog) {
		dialog.querySelector('.c45-qr-close').addEventListener('click', function () { dialog.close ? dialog.close() : dialog.removeAttribute('open'); });
		dialog.addEventListener('click', function (e) { if (e.target === dialog && dialog.close) dialog.close(); });
	}

	// Share button: native share sheet, falling back to copying the link.
	function share() {
		if (navigator.share) {
			navigator.share({ title: cardName, text: cardName, url: cardUrl }).then(function () { track('share_card'); }).catch(function () {});
			return;
		}
		var btn = document.querySelector('[data-action="share"] span');
		var done = function () {
			if (!btn) return;
			var old = btn.textContent;
			btn.textContent = 'Link copied';
			setTimeout(function () { btn.textContent = old; }, 2000);
		};
		if (navigator.clipboard) {
			navigator.clipboard.writeText(cardUrl).then(done);
		} else {
			window.prompt('Copy this link:', cardUrl);
		}
		track('share_card');
	}

	document.querySelectorAll('[data-action]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			if (btn.getAttribute('data-action') === 'qr') openQr();
			if (btn.getAttribute('data-action') === 'share') share();
		});
	});

	// Lead form: result message and a simple "email or phone" check.
	var form = document.querySelector('.c45-form');
	var notice = document.querySelector('.c45-notice');
	function showNotice(text, ok) {
		if (!notice) return;
		notice.textContent = text;
		notice.className = 'c45-notice ' + (ok ? 'is-ok' : 'is-error');
		notice.hidden = false;
	}

	var shared = new URLSearchParams(location.search).get('shared');
	if (shared && notice) {
		if (shared === '1') {
			showNotice('Thanks! Your info is on its way to me.', true);
			if (form) form.hidden = true;
			track('lead_submit');
		} else if (shared === 'missing') {
			showNotice('Please add your name and an email or phone number.', false);
		} else if (shared === 'limit') {
			showNotice('Too many tries. Please wait a bit and try again.', false);
		}
		if (history.replaceState) history.replaceState(null, '', cardUrl + '#share');
	}

	if (form) {
		form.addEventListener('submit', function (e) {
			var email = form.querySelector('[name="lead_email"]').value.trim();
			var phone = form.querySelector('[name="lead_phone"]').value.trim();
			if (!email && !phone) {
				e.preventDefault();
				showNotice('Please add an email or a phone number.', false);
				form.querySelector('[name="lead_email"]').focus();
			}
		});
	}
})();
