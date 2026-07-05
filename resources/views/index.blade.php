<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
</head>
<body>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Marks</th>
        <th>Actions</th>
    </tr>

@foreach($students as $student)
<tr>
    <td>{{ $student->id }}</td>
    <td>{{ $student->name }}</td>
    <td>{{ $student->course }}</td>
    <td>{{ $student->marks }}</td>
    <td>
        <a href="/edit/{{ $student->id }}">Edit</a>
        <a href="/delete/{{ $student->id }}">Delete</a>
    </td>
</tr>
@endforeach

</table>

</body>
</html>