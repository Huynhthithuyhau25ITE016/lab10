
<!--A Design by W3layouts
Author: W3layout
-->
<!DOCTYPE html>
<html lang="vi">
<head>
    <title>Đăng nhập quản trị</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    <script type="application/x-javascript">
        addEventListener("load", function() {
            setTimeout(hideURLbar, 0);
        }, false);

        function hideURLbar() {
            window.scrollTo(0,1);
        }
    </script>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('backend/css/bootstrap.min.css') }}">

    <!-- Custom CSS -->
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style-responsive.css') }}" rel="stylesheet">

    <!-- Font CSS -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,400italic,500,700,900" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('backend/css/font.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/css/font-awesome.css') }}">

    <!-- jQuery -->
    <script src="{{ asset('backend/js/jquery2.0.3.min.js') }}"></script>
</head>

<body>

<div class="log-w3">
    <div class="w3layouts-main">

        <h2>Đăng nhập quản trị</h2>
        @if(session('message'))
    <span class="text-alert">
        {{ session('message') }}
    </span>
@endif

        <form action="{{ URL::to('/admin-dashboard') }}" method="post">
    @csrf

    <input type="email" class="ggg" name="admin_email"
           placeholder="NHẬP EMAIL" required>

    <input type="password" class="ggg" name="admin_password"
           placeholder="NHẬP MẬT KHẨU" required>
            <span>
                <input type="checkbox">
                Ghi nhớ đăng nhập
            </span>

            <h6>
                <a href="#">Quên mật khẩu?</a>
            </h6>

            <div class="clearfix"></div>

            <input type="submit" value="Đăng nhập" name="login">
        </form>

        <p>Trang quản trị hệ thống cửa hàng</p>

    </div>
</div>

<!-- JavaScript -->
<script src="{{ asset('backend/js/bootstrap.js') }}"></script>
<script src="{{ asset('backend/js/jquery.dcjqaccordion.2.7.js') }}"></script>
<script src="{{ asset('backend/js/scripts.js') }}"></script>
<script src="{{ asset('backend/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('backend/js/jquery.nicescroll.js') }}"></script>
<script src="{{ asset('backend/js/jquery.scrollTo.js') }}"></script>

</body>
</html>
