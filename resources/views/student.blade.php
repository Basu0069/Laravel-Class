<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Add User</h2>
    <form action="/student" method="post"></form>
    @csrf 


    Name: 
    <input type="text" name="name" required>
    <br>

    Email: 
    <input type="email" name="email" required>
    <br>

    Age: 
    <input type="number" name="age" required>
    <br>

    <button type="submit">Add User</button>
</form>

@if($errors -> any()) 
    @foreach($errors -> all() as $error)
        <p style ="color:red">{{ $error }}</p>
    @endforeach
@endif
</body>
</html>