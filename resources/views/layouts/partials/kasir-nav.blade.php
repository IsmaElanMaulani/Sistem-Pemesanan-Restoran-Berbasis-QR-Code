<ul role="list" class="flex flex-1 flex-col gap-y-1.5 -mx-2">
    <!-- Dashboard Kasir -->
    <li>
        <a href="{{ route('kasir.dashboard') }}"
            class="flex gap-x-3 rounded-lg p-2.5 text-sm font-semibold leading-6 transition {{ request()->routeIs('kasir.dashboard') ? 'bg-violet-600 text-white shadow-sm shadow-violet-600/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v4.875h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            Antrean Dapur (FIFO)
        </a>
    </li>

    <!-- Check-in Pre-Order -->
    <li>
        <a href="{{ route('kasir.checkin.show') }}"
            class="flex gap-x-3 rounded-lg p-2.5 text-sm font-semibold leading-6 transition {{ request()->routeIs('kasir.checkin.*') ? 'bg-violet-600 text-white shadow-sm shadow-violet-600/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
            </svg>
            Check-in Pre-Order
        </a>
    </li>

    <!-- Pesan Manual Walk-In -->
    <li>
        <a href="{{ route('kasir.manual-order.index') }}"
            class="flex gap-x-3 rounded-lg p-2.5 text-sm font-semibold leading-6 transition {{ request()->routeIs('kasir.manual-order.*') ? 'bg-violet-600 text-white shadow-sm shadow-violet-600/10' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
            </svg>
            Pesan Manual (Walk-In)
        </a>
    </li>

    <!-- Divider -->
    <li class="pt-4 mt-2 border-t border-slate-800">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider px-2.5 mb-2">Informasi</p>
    </li>

    <!-- Waktu Real-time -->
    <li>
        <div class="flex gap-x-3 rounded-lg p-2.5 text-sm text-slate-400">
            <svg class="h-6 w-6 shrink-0 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span id="kasir-clock" class="font-semibold text-slate-300 tabular-nums">--:--:--</span>
        </div>
    </li>
</ul>

<script>
(function() {
    function updateClock() {
        const el = document.getElementById('kasir-clock');
        if (el) {
            const now = new Date();
            el.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
    }
    updateClock();
    setInterval(updateClock, 1000);
})();
</script>
