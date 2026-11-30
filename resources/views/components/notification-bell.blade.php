<a href="{{ route('notifications.index') }}"
    class="relative w-10 h-10 rounded-xl bg-burgundy-800 flex items-center justify-center text-burgundy-300 hover:bg-burgundy-700 transition"
    title="Notifications">

    <span class="text-xl">♧</span>

    @if(($unreadNotifications ?? 0) > 0)
        <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 bg-red-500 text-white text-[10px] font-bold rounded-full border-2 border-burgundy-900 flex items-center justify-center">
            {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
        </span>
    @endif

</a>
