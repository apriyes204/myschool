@extends('layouts.mobile')

@section('title', 'Beranda')

@section('content')
<header class="bg-[linear-gradient(135deg,#003f45,#006060)] pb-24 pt-8 text-white rounded-b-[2rem]">
    <div class="mx-auto flex max-w-2xl items-start justify-between px-6">
        <div>
            <p class="text-sm opacity-90">Selamat datang,</p>
            <h1 class="text-2xl font-extrabold leading-tight">{{ $user->name }}</h1>
            <p class="text-sm opacity-80">{{ $subtitle }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" title="Keluar"
                    class="grid size-10 place-items-center rounded-full bg-white/15 hover:bg-white/25">
                <x-heroicon-o-power class="size-5" />
            </button>
        </form>
    </div>
</header>

<main class="mx-auto -mt-20 max-w-2xl space-y-6 px-4 pb-32">
    {{-- Kartu jam & tombol presensi --}}
    <section class="rounded-[1.75rem] bg-white p-5 shadow-sm">
        <p id="date" class="text-center text-sm text-slate-500">{{ now()->format('d-m-Y') }}</p>
        <p id="clock" class="text-center text-6xl font-extrabold tracking-tight">{{ now()->format('H.i') }}</p>

        <div class="mt-5 grid grid-cols-2 gap-3">
            <button type="button" id="btn-in" data-url="{{ route('app.clock-in') }}"
                    @disabled($attendance !== null || ! $shift)
                    class="flex h-36 flex-col items-start justify-between rounded-3xl bg-brand p-4 text-white disabled:cursor-not-allowed disabled:opacity-70">
                <x-heroicon-o-arrow-right-end-on-rectangle class="size-6" />
                <span class="text-left">
                    <span class="block text-lg font-bold">Datang</span>
                    <span class="block text-sm opacity-80">{{ $inText }}</span>
                </span>
            </button>

            <button type="button" id="btn-out" data-url="{{ route('app.clock-out') }}"
                    @disabled($attendance === null || $attendance->date_clock_out !== null)
                    class="flex h-36 flex-col items-start justify-between rounded-3xl bg-brand-light p-4 text-brand-dark disabled:cursor-not-allowed disabled:opacity-60">
                <x-heroicon-o-arrow-left-start-on-rectangle class="size-6" />
                <span class="text-left">
                    <span class="block text-lg font-bold">Pulang</span>
                    <span class="block text-sm opacity-70">{{ $outText }}</span>
                </span>
            </button>
        </div>

        @if ($shift)
            <p class="mt-4 text-center text-xs text-slate-500">
                Jadwal hari ini: {{ str_replace(':', '.', substr($shift->clock_in_time, 0, 5)) }}
                – {{ str_replace(':', '.', substr($shift->clock_out_time, 0, 5)) }}
            </p>
        @else
            <p class="mt-4 rounded-xl bg-amber-50 p-3 text-center text-xs text-amber-700">
                Jadwal shift untuk akunmu belum diatur. Hubungi admin.
            </p>
        @endif
    </section>

    {{-- Menu layanan --}}
    <section>
        <h2 class="mb-3 text-base font-bold">Pengajuan &amp; Layanan</h2>
        <div class="grid grid-cols-4 gap-2 text-center text-xs font-medium">
            <a href="#" class="space-y-1.5">
                <span class="mx-auto grid size-14 place-items-center rounded-full bg-sky-100 text-sky-600">
                    <x-heroicon-o-document-text class="size-6" />
                </span>
                <span class="block">Izin</span>
            </a>
            <a href="#" class="space-y-1.5">
                <span class="mx-auto grid size-14 place-items-center rounded-full bg-amber-100 text-amber-500">
                    <x-heroicon-o-clock class="size-6" />
                </span>
                <span class="block">Pulang Cepat</span>
            </a>
            <a href="#" class="space-y-1.5">
                <span class="mx-auto grid size-14 place-items-center rounded-full bg-emerald-100 text-emerald-600">
                    <x-heroicon-o-pencil-square class="size-6" />
                </span>
                <span class="block">Ubah Data</span>
            </a>
            <a href="#" class="space-y-1.5">
                <span class="mx-auto grid size-14 place-items-center rounded-full bg-rose-100 text-rose-500">
                    <x-heroicon-o-chart-bar class="size-6" />
                </span>
                <span class="block">Laporan</span>
            </a>
        </div>
    </section>

    {{-- Riwayat --}}
    <section>
        <h2 class="mb-3 text-base font-bold">Riwayat Terakhir</h2>
        <div class="divide-y divide-slate-100 rounded-2xl bg-white shadow-sm">
            @forelse ($history as $row)
                <div class="flex items-center justify-between px-4 py-3 text-sm">
                    <div>
                        <p class="font-semibold">{{ $row->attendance_date->format('d-m-Y') }}</p>
                        <p class="text-xs text-slate-500">
                            Datang {{ $row->date_clock_in?->format('H.i') ?? '-' }}
                            · Pulang {{ $row->date_clock_out?->format('H.i') ?? '-' }}
                        </p>
                    </div>
                    @if ($row->late_minutes > 0)
                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-700">
                            Telat {{ $row->late_minutes }} mnt
                        </span>
                    @else
                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-700">
                            Tepat waktu
                        </span>
                    @endif
                </div>
            @empty
                <p class="px-4 py-6 text-center text-sm text-slate-500">Belum ada riwayat presensi.</p>
            @endforelse
        </div>
    </section>
</main>

@include('partials.bottom-nav')
@endsection

@push('scripts')
<script>
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    // jam dan tanggal (tampilan saja; waktu resmi tetap dari server)
    function tick() {
        const now = new Date();
        document.getElementById('clock').textContent =
            now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false });
        document.getElementById('date').textContent =
            now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
    }
    tick();
    setInterval(tick, 1000);

    function toast(message, ok = true) {
        const el = document.createElement('div');
        el.textContent = message;
        el.className = 'fixed left-1/2 top-4 z-50 -translate-x-1/2 rounded-full px-5 py-3 text-sm font-medium text-white shadow-lg '
            + (ok ? 'bg-emerald-600' : 'bg-rose-600');
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 3500);
    }

    function presensi(btn) {
        if (!navigator.geolocation) {
            return toast('Browser tidak mendukung GPS.', false);
        }

        btn.disabled = true;
        btn.classList.add('opacity-60');

        navigator.geolocation.getCurrentPosition(async (pos) => {
            try {
                const res = await fetch(btn.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        latitude: pos.coords.latitude,
                        longitude: pos.coords.longitude,
                    }),
                });
                const data = await res.json();
                toast(data.message ?? 'Terjadi kesalahan.', res.ok);

                if (res.ok) {
                    setTimeout(() => location.reload(), 1000);
                    return;
                }
            } catch (e) {
                toast('Terjadi kesalahan jaringan.', false);
            }
            btn.disabled = false;
            btn.classList.remove('opacity-60');
        }, () => {
            toast('Izinkan akses lokasi di browser kamu.', false);
            btn.disabled = false;
            btn.classList.remove('opacity-60');
        }, { enableHighAccuracy: true, timeout: 15000 });
    }

    document.getElementById('btn-in').addEventListener('click', (e) => presensi(e.currentTarget));
    document.getElementById('btn-out').addEventListener('click', (e) => presensi(e.currentTarget));
</script>
@endpush