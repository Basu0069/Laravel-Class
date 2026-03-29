<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Studenform</title>
</head>
<body>
    <h2>
        Studdent form
    </h2>
    <form action="/students/store" method="POST">

@csrf 

    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>

    <button type="submit">Submit</button>
    
    </form>
</body>
</html>