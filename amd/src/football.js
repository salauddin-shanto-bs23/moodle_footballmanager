define(['jquery', 'core/ajax', 'core/notification'],
function($, Ajax, Notification) {
    return {
        init: function() {

            $(document).on('click', '#submit-match', function(e) {
                e.preventDefault();
                var $form = $(this);
                var data = $form.serialize();
                $.ajax({
                    url: M.cfg.wwwroot + '/local/footballmanager/ajax/save_match.php',
                    type: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Notification.addNotification({message: response.message, type: 'success'});
                            $('#add-match-form input').val('');
                        } else {
                            Notification.addNotification({message: response.message, type: 'error'});
                        }
                    },
                    error: function() {
                        Notification.addNotification({message: 'An error occurred while adding the match.', type: 'error'});
                    }
                });
            });

            $(document).on('click', '.delete-match', function() {
                var $matchItem = $(this).closest('.match-item');
                var id = $matchItem.data('id');

                $.ajax({
                    url: M.cfg.wwwroot + '/local/footballmanager/ajax/delete_match.php',
                    type: 'POST',
                    data: {
                        id: id,
                        sesskey: M.cfg.sesskey
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $(`.match-item[data-id="${id}"]`).remove();

                            Notification.addNotification({message: response.message, type: 'success'});

                            if ($('.match-item').length === 0) {
                                $('.match-list').html('<div class="alert alert-info">No matches found.</div>');
                            }
                        } else {
                            Notification.addNotification({message: response.message, type: 'error'});
                        }
                    },

                    error: function() {
                        Notification.addNotification({
                            message: 'An error occurred while deleting the match.',
                            type: 'error'
                        });
                    }
                });
            });

        }
    };
});
