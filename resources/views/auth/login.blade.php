@extends('layouts.auth')

@section('content')
<h1>Вхід</h1>
<p class="account-subtitle">Доступ до панелі управління</p>
@if (session('login_error'))
<x-alerts.danger :error="session('login_error')" />
@endif
<!-- Form -->
<form action="{{route('login')}}" method="post">
	@csrf
	<div class="form-group">
		<input class="form-control" name="email" type="text" placeholder="Електронна пошта">
	</div>
	<div class="form-group">
		<input class="form-control" name="password" type="password" placeholder="Пароль">
	</div>
	<div class="form-group">
		<button class="btn btn-primary btn-block" type="submit">Увійти</button>
	</div>
</form>
<!-- /Form -->

{{-- <div class="text-center forgotpass"><a href="{{route('forgot-password')}}">Forgot Password?</a></div> --}}

<div class="text-center dont-have">Немає облікового запису? <a href="{{route('register')}}">Зареєструватися</a></div>
@endsection

