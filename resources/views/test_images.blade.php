@php
$files = array_diff(scandir(public_path('images')), ['.', '..']);
@endphp
<!DOCTYPE html>
<html>
<body>
    @foreach($files as $file)
        <div style="display:inline-block; margin: 10px; border: 1px solid black; padding: 10px; text-align: center;">
            <img src="/images/{{ $file }}" style="max-height: 150px; max-width: 150px;" />
            <br />
            <small>{{ $file }}</small>
        </div>
    @endforeach
</body>
</html>
