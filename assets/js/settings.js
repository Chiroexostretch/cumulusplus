jQuery(window).on('load', function() {
    function refreshmasonry(){
        $('.grid').masonry({
            itemSelector : '.card',
            percentPosition: true,
            stagger: 30,
            columnWidth: '.card',
        });
    }
    refreshmasonry();
        
    $('a[data-toggle=tab]').each(function () {

        $(this).on('shown.bs.tab', function () {
            refreshmasonry();
        }); 
    }); 

    $(this).on('ajaxUpdateComplete', function() {
        refreshmasonry();
    });
});