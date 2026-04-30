<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
<h1>Table {{ $table->number }}</h1>

<form method="POST" action="{{ route('guest.store', ['table' => $table->id]) }}">
    @csrf
    <label>Your Name</label>
    <input type="text" name="guest_name" required>
    <button type="submit">Start Ordering</button>
</form>
</body>
</html>
