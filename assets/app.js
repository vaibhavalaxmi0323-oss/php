$(function () {
  const $form = $('#registrationForm');

  function showError($input, message) {
    const $field = $input.closest('.field');
    $field.toggleClass('invalid', Boolean(message));
    $field.find('.error').text(message || '');
  }

  function validate($input) {
    const id = $input.attr('id');
    const value = ($input.val() || '').trim();
    let message = '';
    if ($input.prop('required') && !value) message = 'This field is required.';
    else if (id === 'email' && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) message = 'Enter a valid email address.';
    else if (id === 'phone' && value && !/^[0-9+\-\s]{10,15}$/.test(value)) message = 'Enter a valid mobile number.';
    else if (id === 'pincode' && value && !/^[0-9]{5,6}$/.test(value)) message = 'Enter a valid 5 or 6 digit postal code.';
    showError($input, message);
    return !message;
  }

  $form.find('input,select,textarea').on('blur change', function () {
    if (this.name !== 'declaration' && this.name !== 'message') validate($(this));
  });

  $form.on('submit', function (event) {
    let valid = true;
    $form.find('input[required],select[required],textarea[required]').each(function () {
      if (!validate($(this))) valid = false;
    });
    if (!$('input[name="declaration"]').is(':checked')) {
      valid = false;
      if (!$('.declaration-error').length) $('<div class="declaration-error" style="color:#d94b52;font-size:11px;margin-top:7px">Please accept the declaration to continue.</div>').insertAfter('.declaration');
    } else {
      $('.declaration-error').remove();
    }
    if (!valid) {
      event.preventDefault();
      const $first = $('.field.invalid').first();
      if ($first.length) $('html,body').animate({scrollTop:$first.offset().top - 100},250);
    } else {
      $('.submit').prop('disabled', true).html('Submitting…');
    }
  });

  $('#copyRef').on('click', async function () {
    const value = $('#refId').text();
    try {
      await navigator.clipboard.writeText(value);
      $(this).text('Copied!');
    } catch (e) {
      $(this).text('Select ID to copy');
    }
  });
});
