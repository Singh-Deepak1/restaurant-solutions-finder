<!DOCTYPE html>
<html>
<head>
    <title>All Problems</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 8px 12px; background: blue; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Restaurant Problems</h1>
    
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('problems.create') }}" class="btn">+ Add New Problem</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
        @foreach($problems as $problem)
        <tr>
            <td>{{ $problem->id }}</td>
            <td>{{ $problem->title }}</td>
            <td>{{ $problem->description }}</td>
            <td>
                <a href="{{ route('problems.edit', $problem->id) }}">Edit</a>
                
                <form action="{{ route('problems.destroy', $problem->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>