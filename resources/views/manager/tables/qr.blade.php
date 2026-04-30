<!DOCTYPE html>
<html>
<head><title>QR Code</title></head>
<body>
<h1>QR Code for Table {{ $table->number }}</h1>
<p>Guest entry URL:</p>
<textarea rows="3" cols="80" readonly>{{ $qrUrl }}</textarea>
<p>
    <a href="{{ $qrUrl }}" target="_blank">Open guest page</a>
</p>
<a href="{{ route('manager.tables.index') }}">Back</a>
</body>
</html>
