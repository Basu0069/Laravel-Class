<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit User</h2>

    <form action="/student/update/{{$student['id]}}" method="POST">

    @csrf 
    @method("PUT")

    Name: 
    <input type="text" name="" id="">

    Email: 
    <input type="text" name="email" id="" value ="{{$student['email']}}">
    <br>

    Age: 
    <input type="number" name="age" id="" value = "{{$student['age']}}">
    <br>
    <button type="submit">Update</button>
    </form>
    
@if($errors -> any())
@foreach($errors -> all() as $error)
<p style="color:red;">{{$error}}</p>
@endforeach
@endif

</body>
</html>


<!-- Create a view with post methdo, action- /Register  name , email, password, phone no. button  -->