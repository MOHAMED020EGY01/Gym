<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('style/style.css') }}" />
    <!-- Font Awesome CDN link for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
</head>

<body>
    <div class="wrapper">
        <div class="title"><span>Login Form</span></div>
        <form action="#" method="post">
            @csrf
            <div class="row">
                <i class="fas fa-user"></i>
                <input type="text" name="name" placeholder="name" required />
            </div>
            <div class="row">
                <i class="fas fa-phone"></i>
                <input type="text" name="phone" placeholder="phone" required />
            </div>
            <div class="row">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required />
            </div>
            <button id="showpassword">
                <i class="fas fa-eye-slash"></i>
                </button>
            <div class="row button">
                <input type="submit" value="Login" />
            </div>
        </form>
    </div>
    <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>