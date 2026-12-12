@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
<main id="main" class="grid min-h-screen place-items-center px-6 pt-32 pb-20">
<div class="w-full max-w-md">
<div class="mb-8 text-center">
<h1 class="font-display text-4xl font-medium">{{ __('app.auth.welcome') }}</h1>
<p class="mt-3 text-sm text-mute">{{ __('app.auth.signin_desc') }}</p>
</div>

@if($errors->any())
<div class="mb-5 rounded-xl border border-danger/30 bg-danger/10 px-4 py-3 text-sm text-danger">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
@endif

<form method="post" action="{{ route('login.attempt') }}" class="space-y-5 rounded-2xl border border-white/10 p-8">
@csrf
<div>
<label class="text-xs text-mute" for="email">{{ __('app.auth.email') }}</label>
<input id="email" class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" type="email" name="email" value="{{ old('email') }}" required autofocus>
</div>
<div>
<label class="text-xs text-mute" for="password">{{ __('app.auth.password') }}</label>
<input id="password" class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" type="password" name="password" required>
</div>
<button class="w-full rounded-full bg-acid px-6 py-3 font-medium text-ink" type="submit">{{ __('app.auth.signin') }}</button>
<p class="text-center text-sm text-mute">{{ __('app.auth.newhere') }} <a href="{{ route('register') }}" class="text-acid">{{ __('app.auth.createaccount') }}</a></p>
</form>

<div class="mt-6 rounded-xl border border-white/10 p-4 text-xs text-mute">
<p class="mb-1 font-medium">{{ __('app.auth.demo') }}</p>
<p>Admin - admin@zargames.test / admin123</p>
<p>User - user@zargames.test / user1234</p>
</div>
</div>
</main>
@endsection
