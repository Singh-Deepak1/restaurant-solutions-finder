<!DOCTYPE html>
<html>
<head>
    <title>Add Problem</title>
</head>
<body style="font-family: sans-serif; margin: 40px;">
    <h1>Add a New Problem</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('problems.store') }}" method="POST">
        @csrf
        
        <div style="margin-bottom: 15px;">
            <label>Title:</label><br>
            <input type="text" name="title" value="{{ old('title') }}" style="width: 300px; padding: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Description:</label><br>
            <textarea name="description" rows="5" style="width: 300px; padding: 5px;">{{ old('description') }}</textarea>
        </div>

        <button type="submit" style="padding: 8px 12px; background: green; color: white; border: none; border-radius: 4px;">Save Problem</button>
        <a href="{{ route('problems.index') }}">Cancel</a>
    </form>
</body>
</html>