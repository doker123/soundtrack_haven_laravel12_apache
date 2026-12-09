@extends('layouts.app')
@section('title', 'Форма авторизации')
@section('content')
    <div class='form-auth flex-1 flex items-center justify-center px-4 py-8 sm:px-6 sm:py-12 grow'>
        <form class='flex w-full max-w-md flex-col gap-5' method="post" action="{{ url('/login') }}">
            @csrf
            <div class="flex flex-col gap-1">
                <label for="email-field" class="text-sm font-medium text-white">Электронная почта</label>
                <input
                    class="p-3 rounded-2xl text-black transition-colors placeholder-gray-100 bg-sidebar-bg focus:outline-none focus:ring-2 focus:border-transparent @error('email') border-2 border-red-500 focus:ring-red-500 @else border-none focus:ring-player-bg @enderror"
                    type="email"
                    id="email-field"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Введите почту"
                    required
                >
                @error('email')
                <span class="text-sm text-red-400 mt-1">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="password-field" class="text-sm font-medium text-white">Пароль</label>
                <input
                    class="p-3 rounded-2xl text-black transition-colors placeholder-gray-100 bg-sidebar-bg focus:outline-none focus:ring-2 focus:border-transparent @error('password') border-2 border-red-500 focus:ring-red-500 @else border-none focus:ring-player-bg @enderror"
                    type="password"
                    id="password-field"
                    name="password"
                    placeholder="Введите пароль"
                    required
                >
                @error('password')
                <span class="text-sm text-red-400 mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="link-rgister-container flex flex-wrap gap-x-1 gap-y-1 text-sm sm:text-base">
                <p>Нет аккаунта?</p>
                <a class="link-register underline text-player-dark" href="{{ route('register') }}">Зарегистрируйся</a>
            </div>

            <button class='submit-btn w-full p-3 hover:scale-105 active:scale-95 transition-all bg-sidebar-bg rounded-2xl duration-500 active:bg-sidebar-active' type="submit" id="submit-button" name="submit-button">Авторизоваться</button>
        </form>
    </div>
@endsection

