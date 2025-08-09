jQuery(document).ready(function($) {
    var frame;
    
    $('#aone-add-images').on('click', function(e) {
        e.preventDefault();

        // If the media frame already exists, reopen it.
        if (frame) {
            frame.open();
            return;
        }

        // Create a new media frame
        frame = wp.media({
            title: 'Select or Upload Images',
            button: {
                text: 'Use these images'
            },
            multiple: true  // Set to true to allow multiple files to be selected
        });

        // When images are selected in the media frame...
        frame.on('select', function() {
            var selection = frame.state().get('selection');
            var container = $('#aone-images-container');

            selection.map(function(attachment) {
                attachment = attachment.toJSON();
                
                // Avoid duplicates
                if (container.find('input[value="' + attachment.id + '"]').length === 0) {
                    var html = '<div class="aone-image" style="display:inline-block; margin-right:10px; position:relative;">' +
                        '<img src="' + attachment.url + '" style="max-width:100px; max-height:100px; display:block; margin-bottom:5px;">' +
                        '<input type="hidden" name="aone_images[]" value="' + attachment.id + '">' +
                        '<button type="button" class="button aone-remove-image" style="position:absolute; top:0; right:0;">&times;</button>' +
                        '</div>';
                    container.append(html);
                }
            });
        });

        // Finally, open the modal
        frame.open();
    });

    // Remove image button
    $('#aone-images-container').on('click', '.aone-remove-image', function() {
        $(this).closest('.aone-image').remove();
    });
});
