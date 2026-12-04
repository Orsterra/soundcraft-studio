@auth
<div class="relative inline-block text-left" id="notif-wrapper">
    <!-- Tombol Lonceng + Badge Merah ala Gmail -->
    <button type="button" onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')"
        class="relative w-10 h-10 rounded-full bg-stone-900 hover:bg-stone-800 text-white flex items-center justify-center transition focus:outline-none shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        @if(($unreadNotificationCount ?? 0) > 0)
            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold min-w-[18px] h-[18px] px-1 flex items-center justify-center rounded-full shadow">
                {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown Daftar Notifikasi -->
    <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white border border-stone-200 rounded-2xl shadow-xl z-50 overflow-hidden text-stone-800">
        <div class="px-4 py-3 bg-[#FAF8F6] border-b border-stone-200/80 flex justify-between items-center">
            <span class="text-xs font-bold uppercase tracking-wider text-stone-700">Notifikasi ({{ $unreadNotificationCount ?? 0 }})</span>
            @if(($unreadNotificationCount ?? 0) > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-amber-800 hover:underline">Tandai dibaca</button>
                </form>
            @endif
        </div>

        <div class="max-h-80 overflow-y-auto divide-y divide-stone-100">
            @forelse($globalNotifications ?? [] as $notif)
                <a href="{{ route('notifications.read', $notif) }}"
                   class="block px-4 py-3 hover:bg-[#FAF8F6] transition {{ !$notif->is_read ? 'bg-amber-50/50' : '' }}">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-xs font-bold {{ !$notif->is_read ? 'text-stone-900' : 'text-stone-500' }}">
                            @if(!$notif->is_read)
                                <span class="inline-block w-2 h-2 bg-red-500 rounded-full mr-1"></span>
                            @endif
                            {{ $notif->title }}
                        </p>
                        <span class="text-[10px] text-stone-400 whitespace-nowrap">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-xs text-stone-500 mt-1 leading-relaxed">{{ $notif->message }}</p>
                </a>
            @empty
                <div class="p-6 text-center text-xs text-stone-400">Belum ada notifikasi baru.</div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener('click', function (event) {
        const wrapper = document.getElementById('notif-wrapper');
        const dropdown = document.getElementById('notif-dropdown');
        if (wrapper && dropdown && !wrapper.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>
@endauth