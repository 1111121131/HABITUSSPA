@extends('layouts.admin')

@section('title', 'Iniciar sesión | HABITUSSPA')

@push('styles')
<style>
  .hero,
  .contact-btn {
    display: none !important;
  }
  body {
    background: linear-gradient(135deg, #b3926e 0%, #f4ebe1 100%);
    min-height: 100vh;
  }
  .login-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 40px);
  }
  .login-card {
    background: rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    box-shadow: 0 20px 45px rgba(62, 35, 15, 0.18);
    max-width: 420px;
    width: 100%;
    padding: 36px 32px 32px;
    text-align: center;
    backdrop-filter: blur(6px);
  }
  .login-card__logo {
    width: 350px;
    margin: 0 auto 20px;
  }
  .login-card__title {
    font-size: 1.6rem;
    margin-bottom: 24px;
    color: #3e230f;
    font-weight: 700;
  }
  .login-card__field {
    margin-bottom: 18px;
    text-align: left;
  }
  .login-card__label {
    display: block;
    font-size: 0.92rem;
    font-weight: 600;
    color: #3e230f;
    margin-bottom: 6px;
  }
  .login-card__input {
    width: 93%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid rgba(62, 35, 15, 0.18);
    background: #fff;
    color: #2b2b2b;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }
  .login-card__input:focus {
    outline: none;
    border-color: rgba(62, 35, 15, 0.45);
    box-shadow: 0 0 0 3px rgba(62, 35, 15, 0.15);
  }
  .login-card__actions {
    margin-top: 28px;
  }
  .login-card__button {
    width: 100%;
    padding: 12px 18px;
    border-radius: 999px;
    border: none;
    background: #3e230f;
    color: #fff;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: transform 0.15s ease, filter 0.2s ease;
  }
  .login-card__button:hover {
    filter: brightness(1.05);
  }
  .login-card__button:active {
    transform: translateY(1px);
  }
  .login-card__error {
    background: rgba(248, 113, 113, 0.12);
    border: 1px solid rgba(248, 113, 113, 0.3);
    color: #991b1b;
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 16px;
    text-align: left;
  }
  .login-card__footer {
    margin-top: 18px;
    font-size: 0.9rem;
    color: rgba(62, 35, 15, 0.72);
  }
  .login-card__footer a {
    color: #3e230f;
    font-weight: 600;
    text-decoration: none;
  }
  .login-card__footer a:hover {
    text-decoration: underline;
  }
  .login-card__remember {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 8px;
    font-size: 0.9rem;
    color: #3e230f;
  }
  @media (max-width: 600px) {
    .login-card {
      padding: 28px 24px;
    }
    .login-card__title {
      font-size: 1.4rem;
    }
  }
</style>
@endpush

@section('content')
  <div class="login-wrapper">
    <div class="login-card">
      <img src="{{ asset('images/Logo_header.png') }}" alt="Habitus logo" class="login-card__logo">
      <h1 class="login-card__title">Panel administrativo</h1>

      @if ($errors->any())
        <div class="login-card__error">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.perform') }}">
        @csrf
        <div class="login-card__field">
          <label for="username" class="login-card__label">Usuario</label>
          <input type="text" id="username" name="username" value="{{ old('username') }}" class="login-card__input" required autocomplete="username">
        </div>

        <div class="login-card__field">
          <label for="password" class="login-card__label">Contraseña</label>
          <input type="password" id="password" name="password" class="login-card__input" required autocomplete="current-password">
        </div>

        <label class="login-card__remember">
          <input type="checkbox" name="remember" value="1">
          <span>Recordarme en este dispositivo</span>
        </label>

        <div class="login-card__actions">
          <button type="submit" class="login-card__button">Ingresar</button>
        </div>
      </form>

      <div class="login-card__footer">
        <p>¿Necesitas volver? <a href="{{ url('/') }}">Ir al inicio</a></p>
      </div>
    </div>
  </div>
@endsection
