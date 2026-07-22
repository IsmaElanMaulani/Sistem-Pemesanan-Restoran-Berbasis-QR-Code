<ul role="list" class="flex flex-1 flex-col gap-y-1.5 -mx-2">
    <!-- Dashboard -->
    <li>
        <a href="{{ route('admin.dashboard') }}" 
            class="flex gap-x-3 rounded-lg p-2.5 text-sm font-semibold leading-6 transition {{ request()->routeIs('admin.dashboard') ? 'bg-orange-600 text-white shadow-sm shadow-orange-600/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v4.875h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            Dashboard
        </a>
    </li>

    <!-- Kelola Menu -->
    <li>
        <a href="{{ route('admin.menu.index') }}" 
            class="flex gap-x-3 rounded-lg p-2.5 text-sm font-semibold leading-6 transition {{ request()->routeIs('admin.menu.*') ? 'bg-orange-600 text-white shadow-sm shadow-orange-600/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
            </svg>
            Kelola Menu
        </a>
    </li>

    <!-- Kategori -->
    <li>
        <a href="{{ route('admin.kategori.index') }}" 
            class="flex gap-x-3 rounded-lg p-2.5 text-sm font-semibold leading-6 transition {{ request()->routeIs('admin.kategori.*') ? 'bg-orange-600 text-white shadow-sm shadow-orange-600/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.708 2.5.02L20.89 15.63c.725-.694.754-1.8.087-2.529l-9.582-9.582a2.25 2.25 0 00-1.591-.659zM8.25 8.25h.008v.008H8.25V8.25z" />
            </svg>
            Kategori Menu
        </a>
    </li>

    <!-- Meja & QR -->
    <li>
        <a href="{{ route('admin.meja.index') }}" 
            class="flex gap-x-3 rounded-lg p-2.5 text-sm font-semibold leading-6 transition {{ request()->routeIs('admin.meja.*') ? 'bg-orange-600 text-white shadow-sm shadow-orange-600/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5zM13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5z" />
            </svg>
            Meja & QR Code
        </a>
    </li>

    <!-- Kelola Reservasi -->
    <li>
        <a href="{{ route('admin.reservasi.index') }}" 
            class="flex gap-x-3 rounded-lg p-2.5 text-sm font-semibold leading-6 transition {{ request()->routeIs('admin.reservasi.*') ? 'bg-orange-600 text-white shadow-sm shadow-orange-600/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
            </svg>
            Kelola Reservasi
        </a>
    </li>

    <!-- Laporan Keuangan -->
    <li>
        <a href="{{ route('admin.laporan') }}" 
            class="flex gap-x-3 rounded-lg p-2.5 text-sm font-semibold leading-6 transition {{ request()->routeIs('admin.laporan*') ? 'bg-orange-600 text-white shadow-sm shadow-orange-600/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-1.5 3h1.5m-7.5-3h3m-3 3h3M5.25 5.25h13.5c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125H5.25a1.125 1.125 0 01-1.125-1.125V6.375c0-.621.504-1.125 1.125-1.125z" />
            </svg>
            Laporan Keuangan
        </a>
    </li>
</ul>
