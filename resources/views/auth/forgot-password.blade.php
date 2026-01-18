@extends('layouts.auth')

@section('content')
<h1>Забули пароль?</h1>
<p class="account-subtitle">Введіть вашу електронну пошту, щоб отримати посилання для скидання пароля</p>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<!-- Form -->
<form action="{{route('forgot-password')}}" method="post">
	@csrf
	<div class="form-group">
		<input class="form-control" name="email" type="text" placeholder="Електронна пошта">
	</div>
	<div class="form-group mb-0">
		<button class="btn btn-primary btn-block" type="submit">Скинути пароль</button>
	</div>
</form>
<!-- /Form -->

<div class="text-center dont-have">Пам'ятаєте пароль? <a href="{{route('login')}}">Увійти</a></div>
@endsection
