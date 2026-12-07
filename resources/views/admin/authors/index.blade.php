@extends('layouts.app')
@section('title', 'Админ: Авторы')
@section('content')
<div class="max-w-7xl mx-auto w-full px-4 py-6 sm:px-6 sm:py-10">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 text-xs text-violet-400 font-semibold uppercase tracking-wider mb-1">
                <span>Панель управления</span>
                <span>/</span>
                <span>Авторы</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Композиторы и авторы</h1>
        </div>
        <a href="{{ route('admin.authors.create') }}"
           class="w-full sm:w-auto justify-center bg-[#6d5898] hover:bg-[#5825b5] text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all shadow-lg flex items-center gap-2">
            + Добавить автора
        </a>
    </div>
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-950/60 border border-emerald-500/40 text-emerald-300 text-sm">
            {{ session('success') }}
        </div>
    @endif
    <div class="bg-main-dark border border-gray-800 rounded-3xl overflow-hidden shadow-xl">
        <div class="hidden lg:grid grid-cols-12 gap-4 items-center px-6 py-4 bg-main-light/60 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-800">
            <div class="col-span-1">Аватар</div>
            <div class="col-span-4">Имя автора</div>
            <div class="col-span-3">Альбомов</div>
            <div class="col-span-2">Треков</div>
            <div class="col-span-2 text-right">Действия</div>
        </div>
        <div class="divide-y divide-gray-800/80">
            @forelse($authors as $author)
                <div class="flex flex-col gap-3 rounded-2xl border border-white bg-main-dark px-4 py-4 hover:bg-main-light/30 transition-colors text-sm sm:px-6 sm:py-4 lg:grid lg:grid-cols-12 lg:items-center lg:gap-4 lg:rounded-none lg:border-0 lg:py-3.5">
                    <div class="lg:col-span-1">
                        <img src="{{ asset('storage/' . $author->image) }}" alt="{{ $author->name }}" class="w-10 h-10 object-cover rounded-full border border-gray-700 bg-gray-900">
                    </div>
                    <div class="min-w-0 font-semibold text-white truncate lg:col-span-4">
                        <a href="{{ route('admin.authors.show', $author) }}" class="hover:text-violet-300 transition-colors">
                            {{ $author->name }}
                        </a>
                    </div>
                    <div class="text-gray-400 lg:col-span-3">
                        {{ $author->albums->count() }} альбомов
                    </div>
                    <div class="text-gray-400 lg:col-span-2">
                        {{ $author->tracks->count() }} треков
                    </div>
                    <div class="flex flex-wrap items-center justify-start gap-x-4 gap-y-1 lg:col-span-2 lg:justify-end">
                        <a href="{{ route('admin.authors.edit', $author) }}" class="text-xs text-yellow-400 hover:text-yellow-300 hover:underline">
                            Изменить
                        </a>
                        <form action="{{ route('admin.authors.destroy', $author) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-400 hover:text-red-300 hover:underline cursor-pointer">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-6 py-12 text-center text-gray-500">
                    Авторов пока нет.
                </div>
            @endforelse
        </div>
        <div class="border-t border-gray-800 px-4 py-4 sm:px-6">
            {{ $authors->links() }}
        </div>
    </div>
</div>
@endsection

