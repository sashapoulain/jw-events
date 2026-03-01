jQuery(document).ready(function($){
   $('.jw-event-rsvp-btn').on('click', function(e){
       e.preventDefault();

       var $btn = $(this);
       var post_id = $btn.data('postid');
       var nonce = $('input[name="jw_event_rsvp_nonce_field"]').val();

       $.ajax({
           url: jw_events.ajax_url,
           type: 'POST',
           data: {
               action: 'jw_event_rsvp',
               post_id: post_id,
               nonce: nonce
           },
           success: function(response){
               if(response.success){
                   $btn.next('.jw-event-rsvp-count').text(response.data.new_count);
               } else {
                   alert('RSVP failed: ' + response.data);
               }
           }
       });
   });
});
console.log('deenem')