@extends('layouts.app')
@section('title', 'Админ: Альбомы')
@section('content')
<div class="max-w-7xl mx-auto w-full px-4 py-6 sm:px-6 sm:py-10">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 text-xs text-violet-400 font-semibold uppercase tracking-wider mb-1">
                <span>Панель управления</span>
                <span>/</span>
                <span>Альбомы</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Управление альбомами</h1>
        </div>
        <a href="{{ route('admin.albums.create') }}"
           class="w-full sm:w-auto justify-center bg-[#6d5898] hover:bg-[#5825b5] text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-all shadow-lg flex items-center gap-2">
            + Добавить альбом
        </a>
    </div>
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-950/60 border border-emerald-500/40 text-emerald-300 text-sm">
            {{ session('success') }}
        </div>
    @endif
    <div class="bg-main-dark border border-gray-800 rounded-3xl overflow-hidden shadow-xl">
        <div class="hidden lg:grid grid-cols-12 gap-4 items-center px-6 py-4 bg-main-light/60 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-gray-800">
            <div class="col-span-1">Обложка</div>
            <div class="col-span-3">Название</div>
            <div class="col-span-2">Автор</div>
            <div class="col-span-2">Статус</div>
            <div class="col-span-2">Дата выхода</div>
            <div class="col-span-1 text-center">Треков</div>
            <div class="col-span-1 text-right">Действия</div>
        </div>
        <div class="space-y-3 px-3 py-3 lg:space-y-0 lg:divide-y lg:divide-gray-800/80 lg:px-0 lg:py-0">
            @forelse($album as $item)
                <div class="flex flex-col gap-3 rounded-2xl border border-white bg-main-dark px-4 py-4 hover:bg-main-light/30 transition-colors text-sm sm:px-6 sm:py-4 lg:grid lg:grid-cols-12 lg:items-center lg:gap-4 lg:rounded-none lg:border-0">
                    <div class="lg:col-span-1">
                        <img src="{{ $item->cover_url }}" alt="{{ $item->title }}" class="w-12 h-12 object-cover rounded-xl border border-gray-700 bg-gray-900">
                    </div>
                    <div class="min-w-0 font-semibold text-white lg:col-span-3">
                        <a href="{{ route('admin.albums.show', $item) }}" class="hover:text-violet-300 transition-colors truncate block">
                            {{ $item->title }}
                        </a>
                    </div>
                    <div class="min-w-0 text-gray-400 truncate lg:col-span-2">
                        <span class="text-xs text-gray-500 lg:hidden">Автор: </span>
                        {{ $item->author?->name ?? '—' }}
                    </div>
                    <div class="lg:col-span-2">
                        <span class="mr-1 text-xs text-gray-500 lg:hidden">Статус:</span>
                        <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $item->status?->name === 'published' ? 'bg-emerald-950 text-emerald-300 border border-emerald-800' : 'bg-yellow-950 text-yellow-300 border border-yellow-800' }}">
                            {{ $item->status?->name ?? 'черновик' }}
                        </span>
                    </div>
                    <div class="text-gray-400 lg:col-span-2">
                        <span class="text-xs text-gray-500 lg:hidden">Дата: </span>
                        {{ $item->release_date?->format('d.m.Y') ?? '—' }}
                    </div>
                    <div class="text-left font-medium text-gray-300 lg:col-span-1 lg:text-center">
                        <span class="text-xs font-normal text-gray-500 lg:hidden">Треков: </span>
                        {{ $item->tracks->count() }}
                    </div>
                    <div class="flex flex-wrap items-center justify-start gap-x-3 gap-y-1 lg:col-span-1 lg:justify-end">
                        <a href="{{ route('admin.albums.edit', $item) }}" class="text-xs text-yellow-400 hover:text-yellow-300 transition-colors p-1.5 hover:bg-yellow-400/10 rounded-lg" title="Редактировать">
                            Изменить
                        </a>
                        <form action="{{ route('admin.albums.destroy', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-400 hover:text-red-300 transition-colors p-1.5 hover:bg-red-400/10 rounded-lg cursor-pointer" title="Удалить">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-6 py-12 text-center text-gray-500">
                    Альбомов пока нет.
                </div>
            @endforelse
        </div>
        <div class="border-t border-gray-800 px-4 py-4 sm:px-6">
            {{ $album->links() }}
        </div>
    </div>
</div>
@endsection
