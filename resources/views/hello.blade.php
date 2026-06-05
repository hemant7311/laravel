<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
    padding:40px;
}

.table-box{
    width:90%;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 0 15px rgba(0,0,0,.1);
}

.box{
    width:400px;
    margin:0 auto 30px;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:12px;
    margin-top:12px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    border:none;
    background:#0d6efd;
    color:white;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#0d6efd;
    color:white;
    text-align:left;
    padding:14px;
}

td{
    padding:14px;
    border-bottom:1px solid #ddd;
}

.edit-btn{
    color:#0d6efd;
    margin-right:15px;
    font-size:20px;
}

.delete-btn{
    color:red;
    font-size:20px;
}

</style>

</head>

<body>


<div class="table-box">

<h2>Students Data</h2>

<table>

<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Image</th>
    <th>Action</th>
</tr>

@foreach($students as $studentData)

<tr>

<td>{{ $studentData->name }}</td>

<td>{{ $studentData->email }}</td>

<td>

@if($studentData->image)

<img src="{{ asset('images/' . $studentData->image) }}" alt="Student Image" style="width: 40px; height: 40px;">

@endif

</td>

<td>

<a href="{{ route('edit', $studentData->id) }}" class="edit-btn">
<i class="bi bi-pencil-square"></i>
</a>

<a
href="{{ route('delete', $studentData->id) }}"
class="delete-btn"
onclick="return confirm('Delete this record?')">

<i class="bi bi-trash-fill"></i>

</a>

</td>

</tr>

@endforeach

</table>

</div>

</body>
</html>