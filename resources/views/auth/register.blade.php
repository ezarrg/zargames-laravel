@extends('layouts.app')
@section('title', 'Create account')
@section('content')
<main id="main" class="grid min-h-screen place-items-center px-6 pt-32 pb-20">
<div class="w-full max-w-md">
<div class="mb-8 text-center">
<h1 class="font-display text-4xl font-medium">{{ __('app.auth.create') }}</h1>
<p class="mt-3 text-sm text-mute">{{ __('app.auth.create_desc') }}</p>
</div>
@if($errors->any())
<div class="mb-5 rounded-xl border border-danger/30 bg-danger/10 px-4 py-3 text-sm text-danger">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
@endif
<form method="post" action="{{ route('register.store') }}" class="space-y-5 rounded-2xl border border-white/10 p-8">
@csrf
<div>
<label class="text-xs text-mute" for="name">{{ __('app.auth.fullname') }}</label>
<input id="name" class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" type="text" name="name" value="{{ old('name') }}" required autofocus>
</div>
<div>
<label class="text-xs text-mute" for="email">{{ __('app.auth.email') }}</label>
<input id="email" class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" type="email" name="email" value="{{ old('email') }}" required>
</div>
<div>
<label class="text-xs text-mute" for="password">{{ __('app.auth.password') }}</label>
<input id="password" class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" type="password" name="password" required>
<p class="mt-1 text-xs text-mute">{{ __('app.auth.min8') }}</p>
</div>
<div>
<label class="text-xs text-mute" for="password_confirmation">{{ __('app.auth.confirm') }}</label>
<input id="password_confirmation" class="w-full rounded-lg border border-white/10 bg-ink px-3 py-2" type="password" name="password_confirmation" required>
</div>
<button class="w-full rounded-full bg-acid px-6 py-3 font-medium text-ink" type="submit">{{ __('app.auth.createaccount') }}</button>
<p class="text-center text-sm text-mute">{{ __('app.auth.haveaccount') }} <a href="{{ route('login') }}" class="text-acid">{{ __('app.auth.signin') }}</a></p>
</form>
</div>
</main>
@endsection
