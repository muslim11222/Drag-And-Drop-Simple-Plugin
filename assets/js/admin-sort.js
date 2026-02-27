jQuery(document).ready(function($){
    $('#the-list').sortable({
        items: 'tr',
        cursor: 'move',
        axis: 'y',
        update: function() {
            var order = [];
            $('#the-list tr').each(function(){
                order.push($(this).attr('id').replace('post-',''));
            });
            $.post(dds_ajax.ajax_url, {
                action: 'dds_save_order',
                order: order
            });
        }
    });
});