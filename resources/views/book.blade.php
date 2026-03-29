<!DOCTYPE html>
<html>
<head>
    <title>Book Details</title>
</head>
<body>

    <h2>Book Details</h2>

    <p>Name: {{ $book['name'] }}</p>
    <p>Price: {{ $book['price'] }}</p>
    <p>Author: {{ $book['author'] }}</p>
    <p>Publication: {{ $book['publication'] }}</p>
    <p>Edition: {{ $book['edition'] }}</p>

</body>
</html>