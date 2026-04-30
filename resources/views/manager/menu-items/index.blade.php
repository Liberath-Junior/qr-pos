<!DOCTYPE html>
<html>
<head><title>Menu Items</title></head>
<body>
<h1>Menu Items</h1>
<a href="{{ route('manager.menu-items.create') }}">Add Item</a>
@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif
<table border="1">
    <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Available</th>
        <th>Actions</th>
    </tr>
    @foreach ($items as $item)
        <tr>
            <td>
                @if ($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" width="50">
                @endif
            </td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->category->name ?? 'none' }}</td>
            <td>{{ $item->base_price }}</td>
            <td>{{ $item->is_available ? 'Yes' : 'No' }}</td>
            <td>
                <a href="{{ route('manager.menu-items.edit', $item) }}">Edit</a>
                <form method="POST" action="{{ route('manager.menu-items.toggle-availability', $item) }}" style="display:inline">
                    @csrf @method('PATCH')
                    <button type="submit">{{ $item->is_available ? 'Disable' : 'Enable' }}</button>
                </form>
                <form method="POST" action="{{ route('manager.menu-items.destroy', $item) }}" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
