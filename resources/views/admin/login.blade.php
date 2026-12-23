<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WARAFOOT - ADMIN</title>
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/fontawesome-free/css/all.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('admin/dist/css/adminlte.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/dist/css/styles.css') }}">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">

    <link rel="shortcut icon" href="{{ asset('assets/logos/JWSC LOGO 2-1.png') }}">
	<link rel="apple-touch-icon" href="{{ asset('assets/images/apple-touch-icon.png') }}">
	<link rel="apple-touch-icon" sizes="72x72" href="{{ asset('assets/images/apple-touch-icon-72x72.png') }}">
	<link rel="apple-touch-icon" sizes="114x114" href="{{ asset('assets/images/apple-touch-icon-114x114.png') }}">
</head>
<body style="background-color: black;">

    <div class="container-fluid">
            @if ($message = Session::get('error'))
                <div class="row justify-content-center my-3">
                    <div class="col-12 col-md-8">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $message }}
                            <button type="button" class="close" aria-label="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        <div class="row justify-content-center mt-5">
            <div class="col-12 col-md-8 mt-5">
                <div class="border border-transparent z-depth-1 p-5 rounded mt-5" style="background-color: rgb(240, 232, 125);">
                    <h4 class="text-center mb-3 text-danger"><span class="fa fa-lock text-danger"></span> WARAFOOT - ADMIN</h4>
                    <form action="{{ route('admin.login') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <input type="email" name="wara_email" id="wara_email" class="form-control" placeholder="Adresse électronique" value="{{ old('wara_email') }}">
                        </div>
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">
                                        <span class="fa fa-eye btnEye" style="cursor: pointer;"></span>
                                        <span class="fa fa-eye-slash btnEyeBlocked" style="cursor: pointer; display: none;"></span>
                                    </div>
                                </div>
                                <input type="password" name="wara_password" id="passwordEye" class="form-control" placeholder="Mot de passe" value="{{ old('wara_password') }}"> 
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-success">SE CONNECTER</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('admin/plugins/jquery/jquery.js') }}"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{ asset('admin/plugins/jquery-ui/jquery-ui.js') }}"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
    $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('admin/plugins/bootstrap/js/bootstrap.bundle.js') }}"></script>
    <!-- Select2 -->
    <script src="{{ asset('admin/plugins/select2/js/select2.full.min.js') }}"></script>
    <!-- overlayScrollbars -->
    <script src="{{ asset('admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('admin/dist/js/adminlte.js') }}"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="{{ asset('admin/dist/js/demo.js') }}"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="{{ asset('admin/dist/js/pages/dashboard.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('.btnEye').click(function() {
                $('#passwordEye').attr('type','text');
                $(this).css('display', 'none');
                $('.btnEyeBlocked').css('display', 'block')
            });

            $('.btnEyeBlocked').click(function() {
                $('#passwordEye').attr('type','password');
                $(this).css('display', 'none');
                $('.btnEye').css('display', 'block')
            });
        });
    </script>
    @yield('admin-js')
</body>
</html>