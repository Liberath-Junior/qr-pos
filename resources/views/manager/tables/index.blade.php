<!DOCTYPE html>
<html>
<head><title>Tables</title></head>
<body>
<h1>Tables</h1>
<a href="{{ route('manager.tables.create') }}">Add Table</a>

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1">
    <tr><th>Number</th><th>Capacity</th><th>Actions</th></tr>
    @foreach ($tables as $table)
        <tr>
            <td>{{ $table->number }}</td>
            <td>{{ $table->capacity ?? '-' }}</td>
            <td>
                <a href="{{ route('manager.tables.qr', $table) }}">QR</a>
                <a href="{{ route('manager.tables.edit', $table) }}">Edit</a>
                <form method="POST" action="{{ route('manager.tables.destroy', $table) }}" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
