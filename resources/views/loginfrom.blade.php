<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>

    <style>
        body{
            font-family:Arial;
            background:#f5f5f5;
        }

        .login-box{
            width:350px;
            margin:100px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        input{
            width:100%;
            padding:12px;
            margin-top:10px;
        }

        button{
            width:100%;
            padding:12px;
            background:blue;
            color:white;
            border:none;
            margin-top:15px;
        }
    </style>
</head>
<body>

<div class="login-box">

    <h2>Login</h2>

    <form action="{{ route('postdata') }}" method="POST" enctype="multipart/form-data">
        @csrf
    <input type="text" name="name" placeholder="Username"
    >
        <input type="email" name="email" placeholder="Email">

        <input type="file" name="image" placeholder="profile image">
        
        <input type="password" name="password" placeholder="Password">

        <button type="submit">Login</button>

    </form>

</div>

</body>
</html>