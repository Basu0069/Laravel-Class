<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h1>Student Registration</h1>

@if($errors->any())
<div style="color:red;">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="/submit-form">
    @csrf

    Username:
    <input type="text" name="username"><br>
    @error('username') <span style="color:red;">{{ $message }}</span> @enderror
    <br>

    Name:
    <input type="text" name="name"><br>
    @error('name') <span style="color:red;">{{ $message }}</span> @enderror
    <br>

    Password:
    <input type="password" name="password"><br>
    @error('password') <span style="color:red;">{{ $message }}</span> @enderror
    <br>

    Email:
    <input type="email" name="email"><br>
    @error('email') <span style="color:red;">{{ $message }}</span> @enderror
    <br>

    <button type="submit">Submit</button>
</form>

</body>
</html>