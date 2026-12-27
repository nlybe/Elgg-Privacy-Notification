import $ from 'jquery';

// enable the accept button once the user has scrolled through the privacy notification
$('#privacy_terms').on('scroll', function () {
	if ($(this).scrollTop() + $(this).innerHeight() + 2 >= this.scrollHeight / 1.5) {
		$('#privacy_terms_btn').prop('disabled', false);
	}
});
