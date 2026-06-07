<nav x-data="{ open: false }" class="bg-[#090f1c] border-b border-slate-800/80 backdrop-blur-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="font-serif tracking-widest text-base font-bold text-white uppercase">
                        FLO <span class="text-indigo-400">ADMIN</span>
                    </a>
                </div>

                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex items-center">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="px-3 py-2 text-xs font-semibold tracking-wider uppercase rounded-md transition duration-150 ease-in-out {{ request()->routeIs('admin.dashboard') ? 'bg-slate-900 text-indigo-400 border border-slate-800' : 'text-slate-400 hover:text-slate-200' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.antrean.index') }}" 
                       class="px-3 py-2 text-xs font-semibold tracking-wider uppercase rounded-md transition duration-150 ease-in-out {{ request()->routeIs('admin.antrean.*') ? 'bg-slate-900 text-indigo-400 border border-slate-800' : 'text-slate-400 hover:text-slate-200' }}">
                        Antrean
                    </a>

                    <a href="{{ route('admin.layanan.index') }}" 
                       class="px-3 py-2 text-xs font-semibold tracking-wider uppercase rounded-md transition duration-150 ease-in-out {{ request()->routeIs('admin.layanan.*') ? 'bg-slate-900 text-indigo-400 border border-slate-800' : 'text-slate-400 hover:text-slate-200' }}">
                        Layanan
                    </a>

                    <a href="{{ route('admin.barber.index') }}" 
                       class="px-3 py-2 text-xs font-semibold tracking-wider uppercase rounded-md transition duration-150 ease-in-out {{ request()->routeIs('admin.barber.*') ? 'bg-slate-900 text-indigo-400 border border-slate-800' : 'text-slate-400 hover:text-slate-200' }}">
                        Barber
                    </a>

                    <a href="{{ route('home') }}" target="_blank" class="px-3 py-2 text-xs font-semibold tracking-wider uppercase text-slate-500 hover:text-slate-300 transition duration-150 ease-in-out flex items-center gap-1">
                        <span>Live Frontpage</span>
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-slate-800 rounded-lg text-xs font-medium text-slate-300 bg-slate-950/40 hover:bg-slate-900 hover:text-white focus:outline-none transition ease-in-out duration-150">
                            <div class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                                <span>{{ Auth::user()->name }}</span>
                            </div>
                            <div class="ms-1.5">
                                <svg class="fill-current h-4 w-4 text-slate-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="text-xs bg-slate-950 text-slate-400 hover:text-white hover:bg-slate-900">
                            {{ __('Profile Settings') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    class="text-xs bg-slate-950 text-red-400 hover:text-red-300 hover:bg-slate-900"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-slate-200 hover:bg-slate-900 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#070c16] border-t border-slate-900 px-2 pt-2 pb-4 space-y-1">
        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-slate-900 text-indigo-400' : 'text-slate-400' }}">
            Dashboard
        </a>
        <a href="{{ route('admin.antrean.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.antrean.*') ? 'bg-slate-900 text-indigo-400' : 'text-slate-400' }}">
            Kelola Antrean
        </a>
        <a href="{{ route('admin.layanan.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.layanan.*') ? 'bg-slate-900 text-indigo-400' : 'text-slate-400' }}">
            Kelola Layanan
        </a>
        <a href="{{ route('admin.barber.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.barber.*') ? 'bg-slate-900 text-indigo-400' : 'text-slate-400' }}">
            Kelola Barber
        </a>
        <a href="{{ route('home') }}" target="_blank" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-500">
            Lihat Halaman Depan ↗
        </a>

        <div class="pt-4 pb-1 border-t border-slate-900 mt-4">
            <div class="px-3 flex justify-between items-center">
                <div>
                    <div class="font-medium text-sm text-slate-200">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-xs text-slate-500">{{ Auth::user()->email }}</div>
                </div>
                <a href="{{ route('profile.edit') }}" class="text-xs text-indigo-400 underline">Profil</a>
            </div>

            <div class="mt-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-sm font-medium text-red-400 hover:bg-red-950/20">
                        {{ __('Log Out Panel') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>