<!DOCTYPE html>
<html>
<head><title>Add Menu Item</title></head>
<body>
<h1>Add Menu Item</h1>
<form method="POST" action="{{ route('manager.menu-items.store') }}" enctype="multipart/form-data">
    @csrf
    <div>
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
    </div>
    <div>
        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select category</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label>Description</label>
        <textarea name="description">{{ old('description') }}</textarea>
    </div>
    <div>
        <label>Base Price</label>
        <input type="number" step="0.01" name="base_price" value="{{ old('base_price') }}" required>
    </div>
    <div>
        <label>Image</label>
        <input type="file" name="image">
    </div>
    <div>
        <label>Prep Time (minutes)</label>
        <input type="number" name="prep_time" value="{{ old('prep_time') }}">
    </div>
    <button type="submit">Save</button>
</form>
</body>
</html>
