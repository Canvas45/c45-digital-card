/* C45 Digital Card — edit screen */
jQuery(function ($) {
	'use strict';

	$('.c45dc-color').wpColorPicker();

	// Image pickers.
	$('.c45dc-image').each(function () {
		var $wrap = $(this);
		var $id = $wrap.find('.c45dc-image-id');
		var $preview = $wrap.find('.c45dc-image-preview');
		var $remove = $wrap.find('.c45dc-image-remove');
		var frame;

		$wrap.find('.c45dc-image-select').on('click', function (e) {
			e.preventDefault();
			if (!frame) {
				frame = wp.media({ title: 'Choose image', button: { text: 'Use this image' }, library: { type: 'image' }, multiple: false });
				frame.on('select', function () {
					var att = frame.state().get('selection').first().toJSON();
					var url = att.sizes && att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url;
					$id.val(att.id);
					$preview.html($('<img alt="">').attr('src', url));
					$remove.prop('hidden', false);
				});
			}
			frame.open();
		});

		$remove.on('click', function (e) {
			e.preventDefault();
			$id.val('');
			$preview.empty();
			$remove.prop('hidden', true);
		});
	});

	// QR code preview and downloads.
	var $qr = $('.c45dc-qr');
	if (!$qr.length || typeof window.qrcode !== 'function') return;

	var url = $qr.data('url');
	var name = $qr.data('name') || 'card';
	var qr = window.qrcode(0, 'M');
	qr.addData(url);
	qr.make();

	$qr.find('.c45dc-qr-image').html(qr.createSvgTag({ cellSize: 6, margin: 2, scalable: true }));

	function download(href, filename) {
		var a = document.createElement('a');
		a.href = href;
		a.download = filename;
		document.body.appendChild(a);
		a.click();
		a.remove();
	}

	$qr.find('.c45dc-qr-svg').on('click', function () {
		var svg = qr.createSvgTag({ cellSize: 10, margin: 4 });
		if (svg.indexOf('xmlns=') === -1) svg = svg.replace('<svg', '<svg xmlns="http://www.w3.org/2000/svg"');
		var blob = new Blob(['<?xml version="1.0" encoding="UTF-8"?>\n' + svg], { type: 'image/svg+xml' });
		var href = URL.createObjectURL(blob);
		download(href, name + '-qr.svg');
		setTimeout(function () { URL.revokeObjectURL(href); }, 1000);
	});

	$qr.find('.c45dc-qr-png').on('click', function () {
		var count = qr.getModuleCount();
		var margin = 4;
		var size = 1200;
		var cell = Math.floor(size / (count + margin * 2));
		var px = cell * (count + margin * 2);
		var canvas = document.createElement('canvas');
		canvas.width = px;
		canvas.height = px;
		var ctx = canvas.getContext('2d');
		ctx.fillStyle = '#ffffff';
		ctx.fillRect(0, 0, px, px);
		ctx.fillStyle = '#000000';
		for (var r = 0; r < count; r++) {
			for (var c = 0; c < count; c++) {
				if (qr.isDark(r, c)) ctx.fillRect((c + margin) * cell, (r + margin) * cell, cell, cell);
			}
		}
		download(canvas.toDataURL('image/png'), name + '-qr.png');
	});
});
