<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Reset Password</title></head><body>
<h1>Reset password</h1>
<form method="POST" action="{{ route('password.update') }}">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<label>Email</label><input type="email" name="email" value="{{ old('email', $email) }}" required>
<label>Password baru</label><input type="password" name="password" minlength="15" maxlength="128" required>
<label>Konfirmasi password</label><input type="password" name="password_confirmation" minlength="15" maxlength="128" required>
@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
<button type="submit">Simpan password</button>
</form>
</body></html>
