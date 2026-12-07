<!DOCTYPE html>
<html>
<head>
    <title>Edit Problem</title>
</head>
<body style="font-family: sans-serif; margin: 40px;">
    <h1>Edit Problem: {{ $problem->title }}</h1>

    <form action="{{ route('problems.update', $problem->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- This tells Laravel it's an update -->
        
        <div style="margin-bottom: 15px;">
            <label>Title:</label><br>
            <input type="text" name="title" value="{{ $problem->title }}" style="width: 300px; padding: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Description:</label><br>
            <textarea name="description" rows="5" style="width: 300px; padding: 5px;">{{ $problem->description }}</textarea>
        </div>

        <button type="submit" style="padding: 8px 12px; background: blue; color: white; border: none;">Update Problem</button>
        <a href="{{ route('problems.index') }}">Cancel</a>
    </form>
</body>
</html>