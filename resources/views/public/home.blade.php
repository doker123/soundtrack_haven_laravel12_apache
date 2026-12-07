@extends('layouts.app')
@section('title', 'Soundtrack Haven — Главная')
@section('content')
<div class="max-w-7xl mx-auto px-6 py-8 flex flex-col gap-14 w-full m-auto">
    <section data-carousel class="flex flex-col gap-6">
        <div class="flex justify-between items-end gap-4">
            <div>
                <h2 class="text-2xl md:text-3xl font-extrabold text-white">Новые релизы альбомов</h2>
                <p class="text-xs md:text-sm text-gray-400 mt-1">Свежие игровые оригинальные сборники</p>
            </div>
            @if($latestAlbums->isNotEmpty())
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button"
                            id="albums-prev-btn"
                            aria-label="Прокрутить альбомы влево"
                            class="w-9 h-9 rounded-xl bg-main-dark border border-gray-800 text-gray-300 hover:text-white hover:border-violet-500/50 hover:bg-main-light/40 transition-all flex items-center justify-center disabled:opacity-35 disabled:cursor-not-allowed cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6"/>
                        </svg>
                    </button>
                    <button type="button"
                            id="albums-next-btn"
                            aria-label="Прокрутить альбомы вправо"
                            class="w-9 h-9 rounded-xl bg-main-dark border border-gray-800 text-gray-300 hover:text-white hover:border-violet-500/50 hover:bg-main-light/40 transition-all flex items-center justify-center disabled:opacity-35 disabled:cursor-not-allowed cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
        <div class="carousel-track flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory no-scrollbar pb-2">
            @forelse($latestAlbums as $album)
                <a href="{{route('public.albums.show', $album)}}" class="block w-56 sm:w-64 shrink-0 snap-start">
                    <div class="h-full bg-main-dark border border-gray-800 rounded-2xl p-4 flex flex-col hover:border-violet-500/50 transition-all group shadow-lg">
                        <div class="overflow-hidden rounded-xl mb-3 aspect-square bg-gray-900 relative">
                            <img src="{{ $album->cover_url }}"
                                 alt="{{ $album->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <h3 class="font-bold text-white text-sm truncate" title="{{ $album->title }}">
                            {{ $album->title }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-1 truncate">
                            {{ $album->author?->name ?? 'Неизвестный автор' }}
                        </p>
                        <div class="mt-auto pt-3 flex items-center justify-between text-[11px] text-gray-500">
                            <span>{{ $album->release_date?->format('Y') ?? '—' }}</span>
                            <span>{{ $album->tracks->count() }} треков</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="w-full py-12 text-center text-gray-500 bg-main-dark border border-gray-800 rounded-2xl">
                    Альбомов пока нет.
                </div>
            @endforelse
        </div>
    </section>
    <section id="featured-tracks" class="flex flex-col gap-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-extrabold text-white">Треки, которые стоит послушать</h2>
            <p class="text-xs md:text-sm text-gray-400 mt-1">Популярные композиции из игровых миров</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4">
            @forelse($featuredTracks as $index => $track)
                <div class="bg-main-dark border border-gray-800 hover:border-violet-500/40 rounded-2xl p-3 flex items-center justify-between transition-colors group cursor-pointer"
                        data-track-id="{{ $track->id }}"
                        data-track-url="{{ route('tracks.stream', $track) }}"
                        data-track-title="{{ $track->title }}"
                        data-track-author="{{ $track->author?->name ?? 'Неизвестный автор' }}"
                        data-track-cover="{{ $track->album?->cover_url ?? asset('images/default-cover.svg') }}"
                        data-track-duration="{{ $track->duration_ms ? (int)($track->duration_ms / 1000) : 0 }}">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-gray-900 shrink-0 border border-gray-700/60">
                            <img src="{{ $track->album?->cover_url ?? asset('images/default-cover.svg') }}"
                                 alt="{{ $track->title }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-semibold text-white text-sm truncate group-hover:text-violet-300 transition-colors">
                                {{ $track->title }}
                            </h4>
                            <p class="text-xs text-gray-400 truncate mt-0.5">
                                {{ $track->author?->name ?? '—' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pl-2 shrink-0">
                        <span class="text-xs font-mono text-gray-500">
                            {{ $track->duration_ms ? gmdate('i:s', (int)($track->duration_ms / 1000)) : '' }}
                        </span>
                        @auth
                            <form action="{{ route('public.favorites.toggle', $track) }}"
                                  method="POST">
                                @csrf
                                <button type="submit"
                                        class="p-1.5 rounded-lg transition-colors
                                        {{ auth()->user()->favoriteTracks()->where('track_id', $track->id)->exists()
                                            ? 'text-red-500 hover:text-red-400'
                                            : 'text-gray-400 hover:text-red-400' }}"
                                        title="Добавить в избранное">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         width="20"
                                         height="20"
                                         viewBox="0 0 24 24"
                                         fill="{{ auth()->user()->favoriteTracks()->where('track_id', $track->id)->exists() ? 'currentColor' : 'none' }}"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                    </svg>
                                </button>
                            </form>
                        @endauth
                        @auth
                            @if(auth()->user()->playlists->isNotEmpty())
                                <div class="relative playlist-menu-container">
                                    <button type="button"
                                            class="playlist-menu-btn text-gray-400 hover:text-white p-1.5 rounded-lg hover:bg-main-light/50 transition-colors cursor-pointer"
                                            title="В плейлист">
                                        +
                                    </button>
                                    <div class="playlist-dropdown hidden absolute right-0 bottom-full pb-2 w-56 z-50">
                                        <div class="bg-main-dark border border-gray-700 rounded-xl shadow-2xl p-2 max-h-60 overflow-y-auto">
                                            <div class="text-[10px] font-semibold text-gray-400 uppercase px-2 py-1">В плейлист:</div>
                                            @foreach(auth()->user()->playlists as $p)
                                                <form action="{{ route('public.playlists.tracks.add', $p) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="track_id" value="{{ $track->id }}">
                                                    <button type="submit"
                                                            class="w-full text-left px-2 py-1.5 text-xs text-gray-300 hover:text-white hover:bg-violet-600/30 rounded-lg truncate block transition-colors cursor-pointer">
                                                        {{ $p->title }}
                                                    </button>
                                                </form>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-full py-10 text-center text-gray-500 bg-main-dark border border-gray-800 rounded-2xl">
                    Треки пока не добавлены.
                </div>
            @endforelse
        </div>
    </section>
    <section data-carousel class="flex flex-col gap-6">
        <div class="flex justify-between items-end gap-4">
            <div>
                <h2 class="text-2xl md:text-3xl font-extrabold text-white">Легендарные авторы</h2>
                <p class="text-xs md:text-sm text-gray-400 mt-1">Композиторы, создавшие звук великих игр</p>
            </div>
            @if($popularAuthors->isNotEmpty())
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button"
                            id="authors-prev-btn"
                            aria-label="Прокрутить авторов влево"
                            class="w-9 h-9 rounded-xl bg-main-dark border border-gray-800 text-gray-300 hover:text-white hover:border-violet-500/50 hover:bg-main-light/40 transition-all flex items-center justify-center disabled:opacity-35 disabled:cursor-not-allowed cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6"/>
                        </svg>
                    </button>
                    <button type="button"
                            id="authors-next-btn"
                            aria-label="Прокрутить авторов вправо"
                            class="w-9 h-9 rounded-xl bg-main-dark border border-gray-800 text-gray-300 hover:text-white hover:border-violet-500/50 hover:bg-main-light/40 transition-all flex items-center justify-center disabled:opacity-35 disabled:cursor-not-allowed cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </button>
                </div>
            @endif
        </div>
        <div class="carousel-track flex gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory no-scrollbar pb-2">
            @forelse($popularAuthors as $author)
                <a href="{{route('public.authors.show', $author)}}" class="block w-44 sm:w-48 md:w-52 shrink-0 snap-start">
                    <div class="h-full bg-main-dark border border-gray-800 rounded-2xl p-4 flex flex-col items-center text-center hover:border-violet-500/50 transition-all group">
                        <div class="w-24 h-24 rounded-full overflow-hidden bg-gray-900 mb-3 border-2 border-gray-700 group-hover:border-violet-400 transition-colors shadow-md">
                            <img src="{{ asset('storage/' . $author->image) }}"
                                 alt="{{ $author->name }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <h3 class="font-bold text-white text-sm truncate max-w-full">
                            {{ $author->name }}
                        </h3>
                        <p class="text-[11px] text-gray-400 mt-1">
                            {{ $author->albums_count }} альбомов · {{ $author->tracks_count }} треков
                        </p>
                    </div>
                </a>
            @empty
                <div class="w-full py-10 text-center text-gray-500 bg-main-dark border border-gray-800 rounded-2xl">
                    Авторы пока не добавлены.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
