<!DOCTYPE html>
<html>
<head>
    <title>View Solution</title>
</head>
<body style="font-family: sans-serif; margin: 40px;">
    <h1>Solution Details</h1>
    <p><strong>ID:</strong> {{ $solution->id }}</p>
    <p><strong>Problem ID:</strong> {{ $solution->problem_id }}</p>
    <p><strong>Title:</strong> {{ $solution->title }}</p>
    <p><strong>Description:</strong> {{ $solution->description }}</p>
    <a href="{{ route('solutions.index') }}">Back to List</a>
</body>
</html>