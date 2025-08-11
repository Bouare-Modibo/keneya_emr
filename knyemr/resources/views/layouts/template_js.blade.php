
    <script src="{{ asset('tmp/assets/js/vendor/jquery-3.3.1.min.js')}}"></script>
    <script src="{{ asset('tmp/assets/js/vendor/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('tmp/assets/js/vendor/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('tmp/assets/js/vendor/perfect-scrollbar.min.js')}}"></script>
    <script src="{{ asset('tmp/assets/js/vendor/echarts.min.js')}}"></script>

    <script src="{{ asset('tmp/assets/js/es5/echart.options.min.js')}}"></script>
    <script src="{{ asset('tmp/assets/js/es5/dashboard.v1.script.min.js')}}"></script>

    <script src="{{ asset('tmp/assets/js/es5/script.min.js')}}"></script>
    <script src="{{ asset('tmp/assets/js/es5/sidebar.large.script.min.js')}}"></script>



<!--=============== boot ================-->
    <script src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js" type="text/javascript"></script>
<!--=============== boot ================-->

    <script src="{{ asset('tmp/assets/js/select2.min.js')}}"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->

    <script>
        $(document).ready(function() {
            $('.myselect').select2();
        });
    </script>


    <script type="text/javascript">
        $(document).ready(function () {
        
        window.setTimeout(function() {
            $(".alert").fadeTo(1500, 0).slideUp(1500, function(){
                $(this).remove(); 
            });
        }, 5000);
        
        });
    </script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

