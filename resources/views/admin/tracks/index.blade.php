@extends('layouts.app')
@section('title', 'Админ: Треки')
@section('content')
<div class="max-w-7xl mx-auto w-full px-4 py-6 sm:px-6 sm:py-10">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 text-xs text-violet-400 font-semibold uppercase tracking-wider mb-1">
                <span>Панель управления</span>
                <span>/</span>
                <span>Треки</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Все треки</h1>
        </div>
        <a href="{{ route('admin.tracks.create') }}"
           class="w-full sm:w-auto justify-center bg-[#6d5898] hover:bg-[#5825b5] text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all shadow-lg flex items-center gap-2">
            + Загрузить трек
        </a>
    </div>
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-950/60 border border-emerald-500/40 text-emerald-300 text-sm">
            {{ session('success') }}
        </div>
    @endif
    <div class="bg-main-dark border border-gray-800 rounded-3xl overflow-hidden shadow-xl">
        <div class="hidden lg:grid grid-cols-12 gap-4 items-center px-6 py-4 bg-main-light/60 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-800">
            <div class="col-span-1 text-center">#</div>
            <div class="col-span-4">Название</div>
            <div class="col-span-2">Автор</div>
            <div class="col-span-2">Альбом</div>
            <div class="col-span-1 text-center">Время</div>
            <div class="col-span-2 text-right">Действия</div>
        </div>
        <div class="space-y-3 px-3 py-3 lg:space-y-0 lg:divide-y lg:divide-gray-800/80 lg:px-0 lg:py-0">
            @forelse($tracks as $index => $track)
                <div class="flex flex-col gap-3 rounded-2xl border border-white bg-main-dark px-4 py-4 hover:bg-main-light/30 transition-colors text-sm sm:px-6 sm:py-4 lg:grid lg:grid-cols-12 lg:items-center lg:gap-4 lg:rounded-none lg:border-0 lg:py-3.5">
                    <div class="text-gray-500 font-mono text-left lg:col-span-1 lg:text-center">
                        {{ $index + 1 }}
                    </div>
                    <div class="min-w-0 font-semibold text-white truncate lg:col-span-4">
                        <a href="{{ route('admin.tracks.show', $track) }}" class="hover:text-violet-300 transition-colors">
                            {{ $track->title }}
                        </a>
                    </div>
                    <div class="min-w-0 text-gray-400 truncate lg:col-span-2">
                        <span class="text-xs text-gray-500 lg:hidden">Автор: </span>
                        {{ $track->author?->name ?? '—' }}
                    </div>
                    <div class="min-w-0 text-gray-400 truncate text-xs lg:col-span-2">
                        <span class="text-gray-500 lg:hidden">Альбом: </span>
                        {{ $track->album?->title ?? '—' }}
                    </div>
                    <div class="text-right text-gray-400 font-mono text-xs lg:col-span-1 lg:text-center">
                        {{ $track->duration_ms ? gmdate('i:s', (int)($track->duration_ms / 1000)) : '—' }}
                    </div>
                    <div class="flex flex-wrap items-center justify-start gap-x-4 gap-y-1 lg:col-span-2 lg:justify-end">
                        <a href="{{ route('admin.tracks.edit', $track) }}" class="text-xs text-yellow-400 hover:text-yellow-300 hover:underline">
                            Изменить
                        </a>
                        <form action="{{ route('admin.tracks.destroy', $track) }}" method="POST">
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
                    Треков пока нет.
                </div>
            @endforelse
        </div>
        <div class="border-t border-gray-800 px-4 py-4 sm:px-6">
            {{ $tracks->links() }}
        </div>
    </div>
</div>
@endsection

