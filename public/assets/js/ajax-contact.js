$(function () {

	// Send Laravel's CSRF token with every AJAX request.
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
			'Accept': 'application/json'
		}
	});

	// Turn a failed AJAX response into a readable message.
	function errorText(xhr) {
		var res = xhr.responseJSON;
		if (xhr.status === 422 && res && res.errors) {
			var first = Object.keys(res.errors)[0];
			return res.errors[first][0];
		}
		if (xhr.status === 429) {
			return 'Too many attempts. Please wait a minute and try again.';
		}
		if (xhr.status === 419) {
			return 'Your session expired. Please refresh the page and try again.';
		}
		return (res && res.message) ? res.message : 'Oops! Something went wrong. Please try again.';
	}

	function showMessage($el, text, ok) {
		$el.removeClass(ok ? 'error' : 'success').addClass(ok ? 'success' : 'error').text(text);
	}

	function submitAjax($form, $messages, onSuccess) {
		var $btn = $form.find('[type="submit"]');
		$btn.prop('disabled', true);

		$.ajax({
			type: 'POST',
			url: $form.attr('action'),
			data: $form.serialize(),
			dataType: 'json'
		})
		.done(function (res) {
			showMessage($messages, res.message, true);
			if (onSuccess) onSuccess();
		})
		.fail(function (xhr) {
			showMessage($messages, errorText(xhr), false);
		})
		.always(function () {
			$btn.prop('disabled', false);
		});
	}

	// ---- Contact form (validated client-side by validator.js) ----
	var $contactForm = $('#contact-form');
	var $contactMessages = $contactForm.find('.form-message');

	$contactForm.on('submit', function (e) {
		// validator.js marks the event as default-prevented when fields are invalid.
		if (e.isDefaultPrevented()) return;
		e.preventDefault();

		submitAjax($contactForm, $contactMessages, function () {
			$contactForm.find('input:not([name="_token"]), textarea').val('');
		});
	});

	// ---- Newsletter subscribe forms ----
	$('.js-subscribe-form').each(function () {
		var $form = $(this);
		var $messages = $form.siblings('.subscribe-message').first();

		$form.on('submit', function (e) {
			e.preventDefault();
			var $email = $form.find('input[name="email"]');
			var value = $.trim($email.val());

			if (!value || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
				showMessage($messages, 'Please enter a valid email address.', false);
				return;
			}

			submitAjax($form, $messages, function () {
				$email.val('');
			});
		});
	});

});
