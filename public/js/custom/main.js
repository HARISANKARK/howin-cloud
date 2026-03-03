$(function () {

    $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

    $('#example2').DataTable({
        "paging": true,
        "pageLength": 50,
        "lengthChange": true,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
    });

    $('#example3').DataTable({
        "paging": false,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": false,
        "autoWidth": false,
        "responsive": true,
    });


    //Initialize Select2 Elements
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    //Initialize Select2 Elements
    $('.select2bs4').select2({
        theme: 'bootstrap4'
    });

    let forceFocusFn = function () {
        // Gets the search input of the opened select2
        var searchInput = document.querySelector('.select2-container--open .select2-search__field');
        // If exists
        if (searchInput)
            searchInput.focus(); // focus
    };

    // Every time a select2 is opened
    $(document).on('select2:open', () => {
        // We use a timeout because when a select2 is already opened and you open a new one, it has to wait to find the appropiate
        setTimeout(() => forceFocusFn(), 200);
    });



});


