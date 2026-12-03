/**
 * MusicDJ EPK — Scoped WP Dashboard Settings Controller.
 */
(function ($) {
	'use strict';

	$(function () {
		var config = window.musicdjEpkAdmin || {};
		var presets = config.presets || {};

		$('.mdj-color-picker').wpColorPicker();

		function bindRange(inputId, outId, suffix) {
			var $in = $('#' + inputId);
			var $out = $('#' + outId);
			$in.on('input change', function () {
				$out.text($(this).val() + suffix);
			});
		}

		bindRange('mdj-box-radius', 'mdj-box-radius-out', 'px');
		bindRange('mdj-glass-opacity', 'mdj-glass-opacity-out', '%');
		bindRange('mdj-glass-blur', 'mdj-glass-blur-out', 'px');

		$('.mdj-preset-radio').on('change', function () {
			var key = $(this).val();
			var preset = presets[key];
			$('.mdj-preset-tile').removeClass('is-selected');
			$(this).closest('.mdj-preset-tile').addClass('is-selected');

			if (!preset) {
				return;
			}

			$('#mdj-borderless').prop('checked', Number(preset.borderless) === 1);
			$('#mdj-ambient-glow').prop('checked', Number(preset.ambient_glow) === 1);
			$('#mdj-box-radius').val(preset.box_radius).trigger('input');
			$('#mdj-glass-opacity').val(preset.glass_opacity).trigger('input');
			$('#mdj-glass-blur').val(preset.glass_blur).trigger('input');

			[
				'bg_color',
				'surface_color',
				'accent_color',
				'accent_hover',
				'heading_color',
				'text_color',
				'muted_color'
			].forEach(function (field) {
				if (preset[field]) {
					$('#mdj-' + field).wpColorPicker('color', preset[field]);
				}
			});
		});

		$('.mdj-media-upload').on('click', function (event) {
			event.preventDefault();
			var targetId = $(this).data('target');
			var frame = wp.media({
				title: config.mediaTitle || 'Select Artwork',
				button: { text: config.mediaButton || 'Use Artwork' },
				multiple: false
			});

			frame.on('select', function () {
				var attachment = frame.state().get('selection').first().toJSON();
				if (attachment && attachment.url) {
					$('#' + targetId).val(attachment.url);
				}
			});

			frame.open();
		});
	});
})(jQuery);
