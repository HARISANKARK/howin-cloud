<!-- Core JS -->
<script src="{{ asset('plugins/jquery/jquery.min.js')}}"></script>
<script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
<script>
    $.widget.bridge('uibutton', $.ui.button);
</script>
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
{{-- <script src="{{ asset('plugins/chart.js/Chart.min.js')}}"></script> --}}
{{-- <script src="{{ asset('plugins/jqvmap/jquery.vmap.min.js')}}"></script> --}}
{{-- <script src="{{ asset('plugins/jqvmap/maps/jquery.vmap.usa.js')}}"></script> --}}
{{-- <script src="{{ asset('plugins/jquery-knob/jquery.knob.min.js')}}"></script> --}}
{{-- <script src="{{ asset('plugins/moment/moment.min.js')}}"></script> --}}
<script src="{{ asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
{{-- <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script> --}}
{{-- <script src="{{ asset('plugins/summernote/summernote-bs4.min.js')}}"></script> --}}
<script src="{{ asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<script src="{{ asset('dist/js/adminlte.js')}}"></script>
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js')}}"></script>
<script src="{{ asset('plugins/toastr/toastr.min.js')}}"></script>
<script src="{{ asset('plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{ asset('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{ asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{ asset('plugins/jszip/jszip.min.js')}}"></script>
<script src="{{ asset('plugins/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{ asset('plugins/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{ asset('plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{ asset('plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{ asset('plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>
<script src="{{ asset('plugins/select2/js/select2.full.min.js')}}"></script>
{{-- <script src="{{ asset('plugins/ion-rangeslider/js/ion.rangeSlider.min.js')}}"></script> --}}
<script src="{{ asset('js/custom/main.js')}}"></script>

@stack('scripts')

<script>
$(function () {
    // Disable submit button temporarily to avoid double submission
    $("form").on("submit", function () {
        var $btn = $(this).find(':submit');
        $btn.prop("disabled", true);
        setTimeout(() => $btn.prop("disabled", false), 4000);
    });

    // Toast Alerts
    var Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 6000
    });

    @foreach(['success', 'info', 'danger', 'warning', 'question'] as $type)
        @if(session($type))
            Toast.fire({
                icon: "{{ $type == 'danger' ? 'error' : $type }}",
                title: "{{ session($type) }}"
            });
        @endif
    @endforeach
});
</script>
