

<!DOCTYPE html>
<html>
<head>
    <title>Product Form</title>
</head>
<body>

<h2>Enter Product Details</h2>

<form action="/product-submit" method="POST">
    @csrf

    <label>Product Name:</label>
    <input type="text" name="name"><br><br>

    <label>Product Price:</label>
    <input type="text" name="price"><br><br>

    <button type="submit">Submit</button>
</form>

</body>
</html>