/**
 * Dolcezza Africa Accelerator — Theme Settings admin screen JS
 * Initializes the WordPress color picker and the media-library image uploader.
 */
(function ($) {
	'use strict';

	$(function () {
		// Color pickers.
		$('.matalent-color-field').wpColorPicker();

		// Image uploader fields.
		$('.matalent-image-field').each(function () {
			var $field = $(this);
			var $hiddenInput = $field.find('input[type="hidden"]');
			var $preview = $field.find('.matalent-image-preview');
			var $previewImg = $preview.find('img');
			var $selectBtn = $field.find('.matalent-upload-button');
			var $removeBtn = $field.find('.matalent-remove-button');
			var frame;

			$selectBtn.on('click', function (e) {
				e.preventDefault();

				if (frame) {
					frame.open();
					return;
				}

				frame = wp.media({
					title: 'Select Image',
					button: { text: 'Use this image' },
					multiple: false,
				});

				frame.on('select', function () {
					var attachment = frame.state().get('selection').first().toJSON();
					var url = attachment.url;
					$hiddenInput.val(url);
					$previewImg.attr('src', url);
					$preview.show();
					$removeBtn.show();
				});

				frame.open();
			});

			$removeBtn.on('click', function (e) {
				e.preventDefault();
				$hiddenInput.val('');
				$preview.hide();
				$removeBtn.hide();
			});
		});
	});
})(jQuery);
