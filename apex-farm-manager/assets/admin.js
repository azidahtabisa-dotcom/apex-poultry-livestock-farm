jQuery(function ($) {
  var frame;
  $('#apex_pick_image').on('click', function (e) {
    e.preventDefault();
    if (!frame) {
      frame = wp.media({ title: 'Choose a photo', multiple: false, library: { type: 'image' } });
      frame.on('select', function () {
        $('#apex_image_url').val(frame.state().get('selection').first().toJSON().url);
      });
    }
    frame.open();
  });
});
