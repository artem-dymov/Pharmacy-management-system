@extends('layouts.auth')

@section('content')
<h1>Реєстрація</h1>
<p class="account-subtitle">Доступ до панелі управління</p>

<!-- Form -->
<form action="{{route('register')}}" method="POST">
	@csrf
	<div class="form-group">
		<input class="form-control" name="name" type="text" value="{{old('name')}}" placeholder="Повне ім'я">
	</div>
	<div class="form-group">
		<input class="form-control" name="email" type="text" value="{{old('email')}}" placeholder="Електронна пошта">
	</div>
	<div class="form-group">
		<input class="form-control" name="password" type="password" placeholder="Пароль">
	</div>
	<div class="form-group">
		<input class="form-control" name="password_confirmation" type="password" placeholder="Підтвердити пароль">
	</div>
	<div class="form-group mb-0">
		<button class="btn btn-primary btn-block" type="submit">Зареєструватися</button>
	</div>
</form>
<!-- /Form -->
								
<div class="text-center dont-have">Вже є обліковий запис? <a href="{{route('login')}}">Увійти</a></div>
@endsection


