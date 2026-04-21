<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="{{asset('css/success-msg.css')}}">
</head>
<body>

<div class="success-wrapper">
    <div class="success-card">
        <div class="icon">
            ✔
        </div>

        <h2>Registration Successful!</h2>

        <p>
            You have successfully registered. Your account will be activated soon.
            <br>
            You will receive a confirmation email once it is activated.
        </p>

        <a href="{{route('login')}}" class="btn-login">Go to Login</a>
    </div>
</div>

</body>
</html>
