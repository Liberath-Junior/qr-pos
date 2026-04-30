<!DOCTYPE html>
<html>
<head><title>Categories</title></head>
<body>
<h1>Categories</h1>
<a href="{{ route('manager.categories.create') }}">Add Category</a>
@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif
<table border="1">
    <tr><th>Name</th><th>Actions</th></tr>
    @foreach ($categories as $cat)
        <tr>
            <td>{{ $cat->name }}</td>
            <td>
                <a href="{{ route('manager.categories.edit', $cat) }}">Edit</a>
                <form method="POST" action="{{ route('manager.categories.destroy', $cat) }}" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
