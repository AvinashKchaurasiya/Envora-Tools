<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Admin Login</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/8.2.0/mdb.min.css" rel="stylesheet">@vite(['resources/css/app.css','resources/css/theme.css','resources/js/app.js'])</head>
<body class="login-body">
<main class="login-card card">
<div class="card-body p-4 p-md-5">
<img class="login-logo default-logo" src="{{ asset('images/orbital-e-gear-logo-cropped.png') }}" alt="Orbital E Gear">
<p class="eyebrow mt-4 mb-1">Envora Tools</p>
<h1 class="h3">Admin sign in</h1>
<p class="text-muted mb-4">Manage website identity, SEO and public details.</p>
<form method="post" action="{{ route('admin.login.store') }}">@csrf<div class="mb-3">
<label class="form-label" for="email">Email address</label>
<input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3">
<label class="form-label" for="password">Password</label>
<input class="form-control" type="password" id="password" name="password" required>
</div>
<div class="form-check mb-4">
<input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
<label class="form-check-label" for="remember">Remember me</label>
</div>
<button class="btn btn-primary btn-lg w-100">Sign in</button>
</form>
</div>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/8.2.0/mdb.umd.min.js">
</script>
</body>
</html>

