<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Restaurant</title>
</head>
<body>
<h1>Create Restaurant</h1>
@if ($errors->any())
    <div style="color:red; border:1px solid red; padding:10px; margin-bottom:10px;">
        <strong>Please fix the following errors:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.restaurants.store') }}">
    @csrf

    <h2>Restaurant Details</h2>
    <div>
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
    </div>
    <div>
        <label>Location</label>
        <input type="text" name="location" value="{{ old('location') }}">
    </div>
    <div>
        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone') }}">
    </div>

    <h2>Manager</h2>
    <div>
        <label>Name</label>
        <input type="text" name="manager_name" value="{{ old('manager_name') }}" required>
    </div>
    <div>
        <label>Email</label>
        <input type="email" name="manager_email" value="{{ old('manager_email') }}" required>
    </div>
    <div>
        <label>Password</label>
        <input type="password" name="manager_password" required>
    </div>

    <h2>Accountant</h2>
    <div>
        <label>Name</label>
        <input type="text" name="accountant_name" value="{{ old('accountant_name') }}" required>
    </div>
    <div>
        <label>Email</label>
        <input type="email" name="accountant_email" value="{{ old('accountant_email') }}" required>
    </div>
    <div>
        <label>Password</label>
        <input type="password" name="accountant_password" required>
    </div>

    <button type="submit">Create Restaurant</button>
</form>
</body>
</html>
