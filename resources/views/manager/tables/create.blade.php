<!DOCTYPE html>
<html>
<head><title>Add Table</title></head>
<body>
<h1>Add Table</h1>

<form method="POST" action="{{ route('manager.tables.store') }}">
    @csrf
    <div>
        <label>Table Number</label>
        <input type="text" name="number" value="{{ old('number') }}" required>
    </div>
    <div>
        <label>Capacity</label>
        <input type="number" name="capacity" value="{{ old('capacity') }}">
    </div>
    <button type="submit">Save</button>
</form>
</body>
</html>
