<nav class="fixed inset-x-4 bottom-4 z-20 mx-auto max-w-2xl rounded-full bg-white p-1.5 shadow-lg ring-1 ring-black/5"
     style="margin-bottom: env(safe-area-inset-bottom)">
    <ul class="flex items-center gap-1 text-xs font-medium">
        <li class="flex-1">
            <a href="{{ route('app.home') }}"
               class="flex flex-col items-center gap-0.5 rounded-full px-4 py-2 {{ request()->routeIs('app.home') ? 'bg-brand-light text-brand' : 'text-slate-500' }}">
                <x-heroicon-o-home class="size-5" />
                Beranda
            </a>
        </li>
        <li class="flex-1">
            <a href="#" class="flex flex-col items-center gap-0.5 rounded-full px-4 py-2 text-slate-500">
                <x-heroicon-o-bell class="size-5" />
                Notifikasi
            </a>
        </li>
        <li class="flex-1">
            <a href="#" class="flex flex-col items-center gap-0.5 rounded-full px-4 py-2 text-slate-500">
                <x-heroicon-o-user class="size-5" />
                Profil
            </a>
        </li>
    </ul>
</nav>