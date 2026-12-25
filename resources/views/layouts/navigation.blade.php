<nav class="bg-[#E30613] text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="text-xl font-extrabold tracking-tight">
                    SUNTOYO<span class="font-light opacity-80"> INDONESIA</span>
                </a>

                <div class="hidden sm:flex items-center gap-5 text-sm font-medium">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard', 'admin.items.*') ? 'underline underline-offset-4' : 'opacity-85 hover:opacity-100' }}">Dashboard</a>
                    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'underline underline-offset-4' : 'opacity-85 hover:opacity-100' }}">Kategori</a>
                    <a href="{{ route('catalog.index') }}" class="opacity-85 hover:opacity-100">Katalog</a>
                </div>
            </div>

            <div class="flex items-center gap-4 text-sm">
                <span class="hidden sm:inline opacity-90">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded bg-white/15 hover:bg-white/25 px-3 py-1.5 font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
