<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Lupa Password</title></head><body>
<h1>Lupa password</h1>
@if(session('status'))<p>{{ session('status') }}</p>@endif
<form method="POST" action="{{ route('password.email') }}">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
@error('email')<p>{{ $message }}</p>@enderror
<button type="submit">Kirim tautan reset</button>
</form>
</body></html>
