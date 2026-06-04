<!DOCTYPE html>
<html>
<head>
    <title>Input Validation</title>
</head>
<body>

<form method="POST" action="/register">
    @csrf

    <label>Username:</label>
    <input type="text" name="username" value="{{ old('username') }}">

    <br><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}">

    <br><br>

    <button type="submit">Submit</button>
</form>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

</body>
</html>