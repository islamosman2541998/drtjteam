<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>{{ tsetting('login_title', __('admin.dashboard')) }} · {{ tsetting('site_short_name', config('app.name')) }}</title>
  <link rel="icon" href="{{ media(setting('favicon'), 'assets/media/2022/08/cropped-logo-32x32.png') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/arabic.css') }}">
  <link rel="stylesheet" href="{{ asset(is_rtl() ? 'vendor/bootstrap/bootstrap.rtl.min.css' : 'vendor/bootstrap/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/toastr/toastr.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/admin/admin.css') }}?v={{ config('app.asset_version') }}">
  <style>
    :root { --login-color: {{ setting('login_color', '#1aa439') }}; }
    .login-page { background-image: linear-gradient(135deg, rgba(22,46,56,.88), rgba(22,46,56,.55)), url('{{ media(setting('login_bg'), 'assets/media/2022/08/doctor-istock-1113861-16539290861.jpg') }}'); }
  </style>
</head>
<body class="login-page">
  <div class="login-wrap">
    <div class="login-card">
      <div class="text-center mb-4">
        <img src="{{ media(setting('login_logo'), 'assets/media/2022/08/logo.png') }}" alt="" class="login-logo">
        <h1 class="h4 fw-bold mt-3 mb-1">{{ tsetting('login_title', __('admin.dashboard')) }}</h1>
        @if ($sub = tsetting('login_subtitle'))<p class="text-muted small mb-0">{{ $sub }}</p>@endif
      </div>

      <form method="POST" action="{{ route('admin.login.submit') }}" novalidate>
        @csrf
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="login">{{ __('admin.auth.login_field') }}</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" class="form-control @error('login') is-invalid @enderror" id="login" name="login" value="{{ old('login') }}" required autofocus autocomplete="username" dir="ltr">
          </div>
          @error('login')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="password">{{ __('admin.auth.password') }}</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password" dir="ltr">
            <button type="button" class="btn btn-outline-secondary" data-show-password title="{{ __('admin.auth.show_password') }}"><i class="bi bi-eye"></i></button>
          </div>
          @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        @if ($captcha)
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="captcha">{{ __('admin.auth.captcha') }}: <span dir="auto">{!! $captcha[0] !!}</span></label>
            <input type="text" inputmode="numeric" class="form-control @error('captcha') is-invalid @enderror" id="captcha" name="captcha" required autocomplete="off">
            <input type="hidden" name="captcha_token" value="{{ $captcha[1] }}">
            @error('captcha')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          </div>
        @endif
        @if (setting('login_remember', true))
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember" @checked(old('remember'))>
            <label class="form-check-label small" for="remember">{{ __('admin.auth.remember') }}</label>
          </div>
        @endif
        <button class="btn btn-login w-100 py-2 fw-semibold"><i class="bi bi-box-arrow-in-{{ is_rtl() ? 'left' : 'right' }}"></i> {{ __('admin.auth.submit') }}</button>
      </form>

      <div class="d-flex justify-content-between align-items-center mt-4 small">
        <a href="{{ lurl('', 'ar') }}" class="text-muted text-decoration-none"><i class="bi bi-house"></i> {{ __('admin.auth.back_to_site') }}</a>
        <div>
          <a href="{{ route('admin.locale', 'ar') }}" class="text-decoration-none {{ app()->getLocale() === 'ar' ? 'fw-bold' : 'text-muted' }}">العربية</a> ·
          <a href="{{ route('admin.locale', 'en') }}" class="text-decoration-none {{ app()->getLocale() === 'en' ? 'fw-bold' : 'text-muted' }}">English</a>
        </div>
      </div>
    </div>
  </div>
  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/toastr/toastr.min.js') }}"></script>
  <script>
    toastr.options = { positionClass: '{{ is_rtl() ? 'toast-top-left' : 'toast-top-right' }}', progressBar: true, closeButton: true, rtl: {{ is_rtl() ? 'true' : 'false' }} };
    @foreach (['success', 'error', 'warning', 'info'] as $type)
      @if (session($type)) toastr.{{ $type }}(@json(session($type))); @endif
    @endforeach
    @if ($errors->any()) toastr.error(@json($errors->first())); @endif
    document.querySelector('[data-show-password]').addEventListener('click', function () {
      var input = document.getElementById('password');
      input.type = input.type === 'password' ? 'text' : 'password';
      this.querySelector('i').className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
  </script>
</body>
</html>
