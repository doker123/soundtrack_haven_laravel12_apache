<header class="w-full bg-sidebar-bg px-4 py-3 sm:px-6 sm:py-4 flex flex-wrap items-center justify-between border-b border-gray-800 text-white font-medium select-none shadow-md">
    <div class="shrink-0">
        <a href="{{route('home')}}" class="block text-4xl sm:text-5xl text-[#F5F5F7] hover:text-[#6d5898] active:text-[#5825b5] transition-colors tracking-wider">
            SH
        </a>
    </div>

    <button id="mobile-menu-btn" type="button" class="lg:hidden inline-flex items-center justify-center rounded-xl p-2 text-white hover:bg-sidebar-hover focus:outline-none focus:ring-2 focus:ring-white/70" aria-controls="site-menu" aria-expanded="false" aria-label="Открыть меню">
        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
    </button>

    <div id="site-menu" class="hidden w-full lg:flex lg:flex-1 lg:items-center lg:justify-between lg:ml-8">
        <nav class="mt-4 flex flex-col items-stretch gap-1 text-base lg:mt-0 lg:flex-row lg:items-center lg:gap-8">
        @can('admin')
            <div class="relative">
                <button id="admin-btn" type="button" class="flex w-full items-center justify-between gap-1 rounded-xl px-3 py-2 hover:bg-sidebar-hover hover:text-white active:text-[#5825b5] transition-colors focus:outline-none uppercase tracking-wider font-semibold text-red-400 select-none lg:w-auto lg:rounded-none lg:px-0 lg:py-0 lg:hover:bg-transparent lg:hover:text-[#6d5898]">
                    <span>Админ</span>
                    <svg class="dropdown-arrow w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="admin-menu" class="dropdown-menu mt-1 hidden w-full flex-col gap-1 rounded-2xl bg-sidebar-bg p-2 shadow-xl lg:absolute lg:left-0 lg:mt-2 lg:w-48 lg:z-50">
                    <a href="{{route('admin.dashboard')}}" class="p-2.5 rounded-xl hover:bg-sidebar-hover transition-colors text-sm block text-left">Панель управления</a>
                    <a href="{{route('admin.authors.index')}}" class="p-2.5 rounded-xl hover:bg-sidebar-hover transition-colors text-sm block text-left">Авторы</a>
                    <a href="{{route('admin.tracks.index')}}" class="p-2.5 rounded-xl hover:bg-sidebar-hover transition-colors text-sm block text-left">Треки</a>
                    <a href="{{route('admin.albums.index')}}" class="p-2.5 rounded-xl hover:bg-sidebar-hover transition-colors text-sm block text-left">Альбомы</a>
                    <a href="{{route('admin.users.index')}}" class="p-2.5 rounded-xl hover:bg-sidebar-hover transition-colors text-sm block text-left">Пользователи</a>
                    <a href="{{route('admin.appeals.index')}}" class="p-2.5 rounded-xl hover:bg-sidebar-hover transition-colors text-sm block text-left flex items-center justify-between">
                        <span>Заявки на разбан</span>
                        @php
                            $pendingAppealsCount = \App\Models\BanAppeal::where('status', 'pending')->count();
                        @endphp
                        @if($pendingAppealsCount > 0)
                            <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-red-500 text-white leading-none">
                                {{ $pendingAppealsCount }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        @endcan
        @auth
        <a href="{{ route('public.search') }}" class="rounded-xl px-3 py-2 hover:bg-sidebar-hover hover:text-white active:text-[#5825b5] transition-colors uppercase tracking-wider lg:rounded-none lg:px-0 lg:py-0 lg:hover:bg-transparent lg:hover:text-[#6d5898]">
            Поиск
        </a>
        <a href="{{route('public.favorites.index')}}" class="rounded-xl px-3 py-2 hover:bg-sidebar-hover hover:text-white active:text-[#5825b5] transition-colors uppercase tracking-wider lg:rounded-none lg:px-0 lg:py-0 lg:hover:bg-transparent lg:hover:text-[#6d5898]">
            Избранное
        </a>
        <a href="{{route('public.playlists.index')}}" class="rounded-xl px-3 py-2 hover:bg-sidebar-hover hover:text-white active:text-[#5825b5] transition-colors uppercase tracking-wider lg:rounded-none lg:px-0 lg:py-0 lg:hover:bg-transparent lg:hover:text-[#6d5898]">
            Плейлисты
        </a>
        <a href="{{route('public.history.index')}}" class="rounded-xl px-3 py-2 hover:bg-sidebar-hover hover:text-white active:text-[#5825b5] transition-colors uppercase tracking-wider lg:rounded-none lg:px-0 lg:py-0 lg:hover:bg-transparent lg:hover:text-[#6d5898]">
            История
        </a>
        @endauth
        </nav>
        <div class="mt-3 flex flex-col items-stretch gap-1 border-t border-white/20 pt-3 lg:mt-0 lg:flex-row lg:items-center lg:gap-4 lg:border-t-0 lg:pt-0">
        @auth
            <a href="{{route('public.settings.edit')}}" class="rounded-xl truncate block px-3 py-2 text-sm tracking-wide hover:bg-sidebar-hover hover:underline lg:max-w-30 lg:px-0 lg:py-0 lg:hover:bg-transparent">
                {{ Auth::user()->name }}
            </a>
            <form action="{{ route('public.logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="rounded-xl px-3 py-2 text-left text-sm text-white hover:bg-sidebar-hover hover:underline transition-colors cursor-pointer lg:px-0 lg:py-0 lg:hover:bg-transparent">
                    Выйти
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="rounded-xl px-3 py-2 text-sm tracking-wide hover:bg-sidebar-hover hover:underline lg:px-0 lg:py-0 lg:hover:bg-transparent">
                Войти
            </a>
            <a href="{{ route('register') }}" class="rounded-xl px-3 py-2 text-sm tracking-wide hover:bg-sidebar-hover hover:underline lg:px-0 lg:py-0 lg:hover:bg-transparent">
                Регистрация
            </a>
        @endif
        </div>
    </div>
</header>
