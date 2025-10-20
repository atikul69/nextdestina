jQuery(document).ready(function($) {
    var frame;

    // Media uploader for gallery
    $('#nextdestina-add-gallery').on('click', function(e) {
        e.preventDefault();

        if (frame) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: nextdestinaL10n.selectTitle,
            button: { text: nextdestinaL10n.useImages },
            multiple: true
        });

        frame.on('select', function() {
            var selection = frame.state().get('selection');
            var ids = [];
            var container = $('#nextdestina-gallery-container');
            container.empty();

            selection.each(function(attachment) {
                attachment = attachment.toJSON();
                ids.push(attachment.id);

                // Append image with remove button instantly
                container.append(
                    '<div class="gallery-thumb" data-id="' + attachment.id + '">' +
                        '<img src="' + attachment.sizes.thumbnail.url + '"/>' +
                        '<span class="remove-image">&times;</span>' +
                    '</div>'
                );
            });

            $('#nextdestina_gallery_images').val(ids.join(','));
        });

        frame.open();
    });

    // Remove image from gallery (instant)
    $(document).on('click', '.gallery-thumb .remove-image', function(e) {
        e.preventDefault();

        var thumb = $(this).closest('.gallery-thumb');
        thumb.remove();

        // Update hidden input
        var ids = [];
        $('#nextdestina-gallery-container .gallery-thumb').each(function() {
            ids.push($(this).data('id'));
        });
        $('#nextdestina_gallery_images').val(ids.join(','));
    });

    // Toggle fields based on selected post format
    function toggleFormatFields(format) {
        var box = $('#nextdestina_post_format_fields'); // metabox wrapper
        $('.nextdestina-field').hide();

        if (format === 'gallery') {
            $('.nextdestina-field-gallery').show();
            box.show();
        } else if (format === 'video') {
            $('.nextdestina-field-video').show();
            box.show();
        } else if (format === 'audio') {
            $('.nextdestina-field-audio').show();
            box.show();
        } else {
            // Standard or unsupported format → hide whole box
            box.hide();
        }
    }

    // ----------------------
    // Classic Editor Support
    // ----------------------
    if ($('input[name="post_format"]').length) {
        function updateClassic() {
            var selectedFormat = $('input[name="post_format"]:checked').val();
            toggleFormatFields(selectedFormat);
        }
        updateClassic();
        $(document).on('change', 'input[name="post_format"]', updateClassic);
    }

    // ----------------------
    // Gutenberg Support
    // ----------------------
    if (typeof wp !== 'undefined' && wp.data && wp.data.subscribe) {
        var lastFormat = null;

        wp.data.subscribe(function() {
            var format = wp.data.select('core/editor').getEditedPostAttribute('format');
            if (format !== lastFormat) {
                lastFormat = format || 'standard';
                toggleFormatFields(lastFormat);
            }
        });

        // Initial load in Gutenberg
        var initialFormat = wp.data.select('core/editor').getEditedPostAttribute('format') || 'standard';
        toggleFormatFields(initialFormat);
    }
});
