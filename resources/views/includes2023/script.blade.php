<script src="{{ asset('2023/js/jquery-3.5.1.min.js') }}"></script>
<script src="{{ asset('2023/js/bootstrap.min.js') }}"></script>
<script>
$(window).on('scroll', function () {
    var scroll = $(window).scrollTop(),
    mainHeader = $('#navbar');
    // menubar switch/changes with scroll action
    if (scroll > 150) {
        mainHeader.addClass("fixed-top");
    } else {
        mainHeader.removeClass("fixed-top");
    }
});
</script>