<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>

    <style>

        body{
            margin:0;
            padding:0;
            background:#f4f6f9;
            font-family:Arial;
        }

        .box{
            width:400px;
            margin:80px auto;
            background:white;
            padding:30px;
            border-radius:12px;
            box-shadow:0 0 15px rgba(0,0,0,.1);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:12px;
            margin-top:12px;
            border:1px solid #ddd;
            border-radius:6px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:20px;
            border:none;
            border-radius:6px;
            background:#0d6efd;
            color:white;
            cursor:pointer;
        }

        button:hover{
            background:#0b5ed7;
        }

    </style>

</head>
<body>

<div class="box">

<h2>Edit Student</h2>

<form action="{{ route('update', $student->id) }}" method="POST">

    @csrf

    <input 
    type="text"
    name="name"
    value="{{ $student->name }}"
    placeholder="Enter Name"
    required>

    <input 
    type="email"
    name="email"
    value="{{ $student->email }}"
    placeholder="Enter Email"
    required>

    <input 
    type="password"
    name="password"
    value="{{ $student->password }}"
    placeholder="Enter New Password"
    required>

    <button type="submit">
        Update Student
    </button>

</form>

</div>

</body>
</html>