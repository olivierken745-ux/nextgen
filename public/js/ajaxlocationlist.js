"use strict";

function refreshSelect2($el) {
  if ($el.hasClass('select2-hidden-accessible') || $el.data('select2')) {
    $el.trigger('change.select2');
  }
}

/** Admin store forms need UAE; public checkout is India-only via /choose_state */
function locationApiPath(kind) {
  var root = (typeof baseUrl !== 'undefined' ? baseUrl : '');
  var onAdmin = window.location.pathname.indexOf('/admin') !== -1;
  if (kind === 'state') {
    return root + (onAdmin ? '/admin/choose_state' : '/choose_state');
  }
  return root + (onAdmin ? '/admin/choose_city' : '/choose_city');
}

$('#country_id').on('change', function () {
  var up = $('#upload_id');
  var up1 = $('#city_id');
  var cat_id = String($(this).val() || '').trim();

  up.empty().append('<option value="">Please Choose</option>');
  up1.empty().append('<option value="">Please Choose</option>');
  refreshSelect2(up);
  refreshSelect2(up1);

  if (!cat_id || cat_id === '0') {
    return;
  }

  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "GET",
    url: locationApiPath('state'),
    data: {
      catId: cat_id
    },
    success: function (data) {
      up.empty().append('<option value="">Please Choose</option>');
      up1.empty().append('<option value="">Please Choose</option>');
      $.each(data, function (id, title) {
        up.append($('<option>', {
          value: id,
          text: title
        }));
      });
      refreshSelect2(up);
      refreshSelect2(up1);
    },
    error: function (XMLHttpRequest) {
      console.log(XMLHttpRequest);
    }
  });
});

$('#upload_id').on('change', function () {
  var up = $('#city_id');
  var cat_id = String($(this).val() || '').trim();

  up.empty().append('<option value="">Please Choose</option>');
  refreshSelect2(up);

  if (!cat_id || cat_id === '0') {
    return;
  }

  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "GET",
    url: locationApiPath('city'),
    data: {
      catId: cat_id
    },
    success: function (data) {
      up.empty().append('<option value="">Please Choose</option>');
      $.each(data, function (id, title) {
        up.append($('<option>', {
          value: id,
          text: title
        }));
      });
      refreshSelect2(up);
    },
    error: function (XMLHttpRequest) {
      console.log(XMLHttpRequest);
    }
  });
});
