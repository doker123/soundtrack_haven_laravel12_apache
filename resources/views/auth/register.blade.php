@extends('layouts.app')
@section('title', 'Форма регистрации')
@section('content')
<div class="form-register flex-1 flex items-center justify-center px-4 py-8 sm:px-6 sm:py-12 grow">
    <form class='flex w-full max-w-md flex-col gap-5' method="post" action="{{ url('/register') }}">
        @csrf
        <div class="flex flex-col gap-1">
             <label for="nameField" class="text-sm font-medium text-white">Имя</label>
             <input class='p-3 rounded-2xl text-black transition-colors placeholder-gray-100  bg-sidebar-bg border-none focus:outline-none focus:ring-2 focus:ring-player-bg focus:border-transparent' type="text" id="nameField" name="name" value="{{ old('name') }}" placeholder="Введите имя" aria-label="Введите имя" required>
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="flex flex-col gap-1">
             <label for="emailField" class="text-sm font-medium text-white">Электронная почта</label>
             <input class='p-3 rounded-2xl text-black transition-colors placeholder-gray-100 bg-sidebar-bg border-none focus:outline-none focus:ring-2 focus:ring-player-bg focus:border-transparent' type="email" id="emailField" name="email" value="{{ old('email') }}" placeholder="Введите почту" aria-label="Введите почту" required>
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="flex flex-col gap-1">
             <label for="passwordField" class="text-sm font-medium text-white">Пароль</label>
             <input class='p-3 rounded-2xl text-black transition-colors placeholder-gray-100 bg-sidebar-bg border-none focus:outline-none focus:ring-2 focus:ring-player-bg focus:border-transparent' type="password" id="passwordField" name="password" placeholder="Введите пароль" aria-label="Введите пароль" required>
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="flex flex-col gap-1">
             <label for="passwordField2" class="text-sm font-medium text-white">Подтверждение пароля</label>
             <input class='p-3 rounded-2xl text-black transition-colors placeholder-gray-100 bg-sidebar-bg border-none focus:outline-none focus:ring-2 focus:ring-player-bg focus:border-transparent' type="password" id="passwordField2" name="password_confirmation" placeholder="Повторите пароль" aria-label="Повторите пароль" required>
        </div>
        <div class="flex flex-col gap-1">
             <div class="flex items-start gap-2">
                 <input type="checkbox" name="agree_terms" id="agree-terms" required {{ old('agree_terms') ? 'checked' : '' }} class="mt-0.5 h-4 w-4 shrink-0">
                 <label for="agree-terms" class="min-w-0 break-words text-sm leading-5">Вы согласны с <a class="underline text-player-dark" href="{{ route('agreement') }}">пользовательским соглашением</a>?</label>
            </div>
            @error('agree_terms') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
         <div class="flex flex-wrap gap-x-1 gap-y-1 text-sm sm:text-base">
            <p>Есть аккаунт? </p>
            <a class="underline text-player-dark" href="{{ route('login') }}">Авторизуйся.</a>
        </div>
        <div class="flex items-center justify-center">
             <button class="submit-btn w-full p-3 hover:scale-105 active:scale-95 transition-all bg-sidebar-bg rounded-2xl duration-500 active:bg-sidebar-active" type="submit" id="submitButton" name="submitButton">Отправить</button>
        </div>
    </form>
</div>
@endsection
