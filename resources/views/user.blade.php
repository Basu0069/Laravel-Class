<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h2>
    User Form
</h2>

<form method="POST" action="/user">
    @csrf

    Username: 
    <input type="text" name="username" value= "{{ old('username') }}">


    @error('username')
    <p style = "color:red"> {{ $message}} </p> 
    @enderror 

    <br>
</form>
</body>
</html>