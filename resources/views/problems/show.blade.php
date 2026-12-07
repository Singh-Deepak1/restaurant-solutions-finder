<!DOCTYPE html>
<html>
<head>
    <title>View Problem</title>
</head>
<body style="font-family: sans-serif; margin: 40px;">
    <h1>Problem Details</h1>
    <p><strong>ID:</strong> {{ $problem->id }}</p>
    <p><strong>Title:</strong> {{ $problem->title }}</p>
    <p><strong>Description:</strong> {{ $problem->description }}</p>
    
    <a href="{{ route('problems.index') }}">Back to List</a>
</body>
</html>