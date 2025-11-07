<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register</title>
</head>

<body>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <h2>Register</h2>
            <label>Nama:</label>
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name')
                <small>{{ $message }}</small>
            @enderror
            <br>

            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email')
                <small>{{ $message }}</small>
            @enderror
            <br>

            <label>Password:</label>
            <input type="password" name="password" value="{{ old('password') }}">
            @error('password')
                <small>{{ $message }}</small>
            @enderror
            <br>

            <label>Password Confirmation</label>
            <input type="password" name="password_confirmation" value="{{ old('password_confirmation') }}">
            <button type="submit">Register</button>
    </form>

</body>

</html>
