<!DOCTYPE html>
<html>
<head>
    <title>Edit Solution</title>
</head>
<body style="font-family: sans-serif; margin: 40px;">
    <h1>Edit Solution: {{ $solution->title }}</h1>
    <form action="{{ route('solutions.update', $solution->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 15px;">
            <label>Problem ID:</label><br>
            <input type="number" name="problem_id" value="{{ $solution->problem_id }}" style="width: 300px; padding: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Title:</label><br>
            <input type="text" name="title" value="{{ $solution->title }}" style="width: 300px; padding: 5px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label>Description:</label><br>
            <textarea name="description" rows="5" style="width: 300px; padding: 5px;">{{ $solution->description }}</textarea>
        </div>
        <button type="submit" style="padding: 8px 12px; background: blue; color: white; border: none;">Update Solution</button>
        <a href="{{ route('solutions.index') }}">Cancel</a>
    </form>
</body>
</html>