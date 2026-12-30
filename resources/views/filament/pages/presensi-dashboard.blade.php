<x-filament-panels::page>
    <style>
        .fi-main { padding: 0 !important; }
        .fi-page-header-main-ctn, .fi-page { gap: 0 !important; }
        .fi-body { background: #f1f7f6; }

        .pt-app { max-width: 760px; margin: 0 auto; padding-bottom: 110px; color: #0b2a2c; }
        .pt-ic { width: 22px; height: 22px; }

        /* ---------- Header ---------- */
        .pt-header {
            background: linear-gradient(135deg, #00383d 0%, #00595c 100%); color: #fff;
            padding: 22px 20px 64px; border-radius: 0 0 28px 28px;
            display: flex; justify-content: space-between; align-items: flex-start; gap: 12px;
        }
        .pt-header--sub { padding-bottom: 26px; align-items: center; }
        .pt-hello { font-size: .9rem; opacity: .85; }
        .pt-name, .pt-title { font-size: 1.5rem; font-weight: 800; line-height: 1.2; margin: 2px 0; }
        .pt-sub { font-size: .85rem; opacity: .85; }
        .pt-power {
            width: 40px; height: 40px; border-radius: 999px; border: 0; cursor: pointer; flex: none;
            background: rgba(255,255,255,.18); color: #fff; display: grid; place-items: center;
        }
        .pt-avatar {
            width: 52px; height: 52px; border-radius: 999px; background: #ffe9c4; color: #e29a1b;
            font-weight: 800; display: grid; place-items: center; flex: none;
        }
        .pt-header-left { display: flex; align-items: center; gap: 14px; }

        /* ---------- Beranda ---------- */
        .pt-home { margin-top: -48px; display: grid; gap: 0; }
        .pt-panel {
            background: #fff; border-radius: 28px; margin: 0 16px; padding: 18px 20px 20px;
            box-shadow: 0 8px 30px rgba(0,60,64,.10);
        }
        .pt-date { text-align: center; font-size: .9rem; color: #5b7274; }
        .pt-clock { text-align: center; font-size: 3rem; font-weight: 800; letter-spacing: -1px; line-height: 1.1; margin-bottom: 14px; }
        .pt-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .pt-card {
            border: 0; text-align: left; cursor: pointer; border-radius: 20px; min-height: 124px; padding: 14px 16px;
            display: flex; flex-direction: column; justify-content: space-between; font-family: inherit;
            transition: opacity .15s, transform .1s;
        }
        .pt-card:active:not(:disabled) { transform: scale(.98); }
        .pt-card:disabled { opacity: .55; cursor: not-allowed; }
        .pt-card-in { background: #00565a; color: #fff; }
        .pt-card-out { background: #d3eeee; color: #0b2a2c; }
        .pt-card-title { font-size: 1.1rem; font-weight: 800; }
        .pt-card-status { font-size: .82rem; opacity: .85; margin-top: 2px; }

        .pt-section { margin: 22px 16px 10px; font-size: 1.02rem; font-weight: 800; }
        .pt-services { display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin: 0 12px; }
        .pt-service { background: none; border: 0; cursor: pointer; text-align: center; font-family: inherit; color: inherit; padding: 4px 0; }
        .pt-service-ic { width: 48px; height: 48px; border-radius: 999px; margin: 0 auto 6px; display: grid; place-items: center; }
        .pt-service span { font-size: .72rem; font-weight: 600; display: block; line-height: 1.2; }
        .pt-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin: 0 16px; }
        .pt-stat { background: #fff; border-radius: 18px; padding: 12px 8px; text-align: center; box-shadow: 0 2px 10px rgba(0,60,64,.06); }
        .pt-stat b { display: block; font-size: 1.4rem; font-weight: 800; }
        .pt-stat small { color: #5b7274; font-size: .72rem; }

        /* ---------- Halaman tab ---------- */
        .pt-body { padding: 14px 16px 0; }
        .pt-body .pt-section { margin: 20px 0 10px; }
        .pt-stats3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .pt-list { display: grid; gap: 10px; }
        .pt-empty { background: #fff; border-radius: 24px; padding: 28px 16px; text-align: center; box-shadow: 0 2px 10px rgba(0,60,64,.06); }
        .pt-empty-ic { width: 44px; height: 44px; border-radius: 999px; background: #d3eeee; color: #00565a; display: grid; place-items: center; margin: 0 auto 10px; }
        .pt-empty b { display: block; margin-bottom: 4px; }
        .pt-empty small { color: #5b7274; }
        .pt-item { background: #e6f1f0; border-radius: 20px; padding: 14px; display: flex; gap: 12px; }
        .pt-item--white { background: #fff; box-shadow: 0 2px 10px rgba(0,60,64,.06); }
        .pt-item-ic { width: 40px; height: 40px; border-radius: 999px; display: grid; place-items: center; flex: none; }
        .pt-ok { background: #d4f1dc; color: #2e9a55; }
        .pt-no { background: #ffd9d9; color: #e04b4b; }
        .pt-warn { background: #ffe9c4; color: #e29a1b; }
        .pt-item-body { min-width: 0; flex: 1; }
        .pt-item-title { font-weight: 700; }
        .pt-item-meta { font-size: .78rem; color: #5b7274; margin-bottom: 4px; }
        .pt-item-line { font-size: .82rem; margin-top: 2px; word-break: break-word; }
        .pt-link { font-size: .82rem; color: #00565a; font-weight: 600; text-decoration: underline; display: inline-block; margin-top: 4px; }
        .pt-actions { display: flex; gap: 8px; margin-top: 10px; }
        .pt-btn { flex: 1; border: 0; border-radius: 12px; padding: 9px 0; font-weight: 700; cursor: pointer; font-family: inherit; }
        .pt-btn-ok { background: #00565a; color: #fff; }
        .pt-btn-no { background: #ffd9d9; color: #c23a3a; }

        .pt-profile { background: #fff; border-radius: 24px; padding: 4px 16px; box-shadow: 0 2px 10px rgba(0,60,64,.06); }
        .pt-row { display: flex; align-items: center; gap: 14px; padding: 14px 0; border-bottom: 1px solid #e3eeed; }
        .pt-row:last-child { border-bottom: 0; }
        .pt-row-ic { width: 40px; height: 40px; border-radius: 999px; background: #d3eeee; color: #00565a; display: grid; place-items: center; flex: none; }
        .pt-row small { display: block; color: #5b7274; font-size: .75rem; }
        .pt-row b { font-weight: 700; word-break: break-word; }
        .pt-logout {
            width: 100%; margin-top: 14px; border: 0; border-radius: 20px; padding: 14px; cursor: pointer;
            background: #ffdedb; color: #d9443c; font-weight: 700; font-family: inherit;
            display: flex; justify-content: center; align-items: center; gap: 8px;
        }

        /* ---------- Navigasi ---------- */
        .pt-nav {
            position: fixed; left: 50%; bottom: 12px; transform: translateX(-50%);
            width: min(560px, calc(100% - 24px)); z-index: 40; background: #fff;
            border-radius: 28px; padding: 6px; display: grid; gap: 4px;
            box-shadow: 0 8px 30px rgba(0,60,64,.18);
        }
        .pt-nav button {
            border: 0; background: none; cursor: pointer; font-family: inherit; position: relative;
            border-radius: 22px; padding: 8px 0; color: #0b2a2c; display: flex; flex-direction: column;
            align-items: center; gap: 2px; font-size: .7rem; font-weight: 600;
        }
        .pt-nav .active { background: #d3eeee; }
        .pt-badge {
            position: absolute; top: 2px; left: 55%; min-width: 16px; height: 16px; padding: 0 4px; border-radius: 999px;
            background: #e04b4b; color: #fff; font-size: .62rem; display: grid; place-items: center;
        }

        /* ---------- Tablet ---------- */
        @media (min-width: 640px) {
            .pt-header { padding: 28px 32px 78px; border-radius: 0 0 40px 40px; }
            .pt-header--sub { padding-bottom: 32px; }
            .pt-name, .pt-title { font-size: 1.9rem; }
            .pt-clock { font-size: 4rem; }
            .pt-card { min-height: 150px; padding: 18px 20px; }
            .pt-service-ic { width: 60px; height: 60px; }
            .pt-service span { font-size: .82rem; }
            .pt-body { padding: 18px 24px 0; }
            .pt-stat b { font-size: 1.8rem; }
        }

        /* ---------- Desktop ---------- */
        @media (min-width: 1024px) {
            .pt-app { max-width: 1180px; padding-left: 120px; padding-right: 16px; }
            .pt-header { border-radius: 0 0 40px 40px; }
            .pt-home { grid-template-columns: 1.05fr 1fr; gap: 20px; margin: -56px 16px 0; align-items: start; }
            .pt-panel { margin: 0; }
            .pt-side { display: grid; gap: 16px; padding-top: 56px; }
            .pt-box { background: #fff; border-radius: 28px; padding: 18px 8px 22px; box-shadow: 0 8px 30px rgba(0,60,64,.08); }
            .pt-box .pt-section { margin: 0 16px 14px; }
            .pt-box .pt-services, .pt-box .pt-stats { margin: 0 12px; }
            .pt-list { grid-template-columns: 1fr 1fr; }
            .pt-nav {
                left: 16px; top: 50%; bottom: auto; transform: translateY(-50%);
                width: 96px; grid-template-columns: 1fr !important;
            }
            .pt-nav button { padding: 12px 0; }
        }
    </style>

    @php
        $user = auth()->user();
        $isTeacher = $this->isTeacher();
        $tabs = $this->getTabs();
        $unread = $this->getUnreadCount();
        $in = $attendance?->date_clock_in;
        $out = $attendance?->date_clock_out;

        $services = $isTeacher
            ? [
                ['WFH', 'heroicon-o-home-modern', '#e6dcff', '#6d4ad6', 'wfh'],
                ['Izin', 'heroicon-o-document-text', '#d6eaff', '#2b7be0', 'izin'],
                ['Dinas Luar', 'heroicon-o-briefcase', '#ffe9c4', '#e29a1b', 'dinas'],
                ['Ubah Data', 'heroicon-o-user-circle', '#d4f1dc', '#2e9a55', 'ubahData'],
                ['Laporan', 'heroicon-o-chart-bar', '#ffd9d9', '#e04b4b', 'laporan'],
            ]
            : [
                ['WFH', 'heroicon-o-home-modern', '#e6dcff', '#6d4ad6', 'wfh'],
                ['Izin', 'heroicon-o-document-text', '#d6eaff', '#2b7be0', 'izin'],
                ['Pulang Cepat', 'heroicon-o-clock', '#ffe9c4', '#e29a1b', 'pulangCepat'],
                ['Ubah Data', 'heroicon-o-user-circle', '#d4f1dc', '#2e9a55', 'ubahData'],
                ['Laporan', 'heroicon-o-chart-bar', '#ffd9d9', '#e04b4b', 'laporan'],
            ];

        $initials = \Illuminate\Support\Str::of($user->name)->explode(' ')->filter()->take(2)
            ->map(fn ($w) => \Illuminate\Support\Str::substr($w, 0, 1))->implode('');
    @endphp

    <div
        class="pt-app"
        x-data="{
            loading: false,
            time: '',
            date: '',
            tick() {
                const d = new Date();
                this.time = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta' });
                this.date = d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta' });
            },
            withLocation(cb) {
                if (! navigator.geolocation) { alert('Browser tidak mendukung GPS.'); return; }
                this.loading = true;
                navigator.geolocation.getCurrentPosition(
                    (pos) => { this.loading = false; cb(pos.coords.latitude, pos.coords.longitude); },
                    () => { this.loading = false; alert('Izinkan akses lokasi di browser kamu.'); },
                    { enableHighAccuracy: true, timeout: 15000 }
                );
            },
            getLocation(method) {
                this.withLocation((la, lo) => {
                    this.loading = true;
                    $wire[method](la, lo).finally(() => this.loading = false);
                });
            }
        }"
        x-init="tick(); setInterval(() => tick(), 1000)"
    >

        {{-- =================== BERANDA =================== --}}
        @if ($tab === 'home')
            @php $summary = $this->getSummary(); @endphp

            <div class="pt-header">
                <div>
                    <div class="pt-hello">Selamat datang,</div>
                    <div class="pt-name">{{ $user->name }}</div>
                    <div class="pt-sub">{{ $this->getSubtitle() }}</div>
                </div>
                <form method="POST" action="{{ filament()->getLogoutUrl() }}">
                    @csrf
                    <button type="submit" class="pt-power" title="Keluar">
                        <x-filament::icon icon="heroicon-o-power" class="pt-ic" />
                    </button>
                </form>
            </div>

            <div class="pt-home">
                <div class="pt-panel">
                    <div class="pt-date" x-text="date"></div>
                    <div class="pt-clock" x-text="time"></div>

                    <div class="pt-cards">
                        <button type="button" class="pt-card pt-card-in"
                            x-on:click="getLocation('clockIn')"
                            x-bind:disabled="loading || {{ $attendance ? 'true' : 'false' }}">
                            <x-filament::icon icon="heroicon-o-arrow-right-end-on-rectangle" class="pt-ic" />
                            <div>
                                <div class="pt-card-title">Datang</div>
                                <div class="pt-card-status">
                                    @if ($in)
                                        {{ $in->format('H.i') }} · {{ $attendance->status === 'late' ? 'Terlambat '.$attendance->late_minutes.' mnt' : 'Tepat waktu' }}
                                    @else
                                        Belum absen
                                    @endif
                                </div>
                            </div>
                        </button>

                        <button type="button" class="pt-card pt-card-out"
                            x-on:click="getLocation('clockOut')"
                            x-bind:disabled="loading || {{ ($attendance && ! $out) ? 'false' : 'true' }}">
                            <x-filament::icon icon="heroicon-o-arrow-left-start-on-rectangle" class="pt-ic" />
                            <div>
                                <div class="pt-card-title">Pulang</div>
                                <div class="pt-card-status">
                                    @if ($out)
                                        {{ $out->format('H.i') }}@if ($attendance->early_leave_minutes > 0) · Lebih awal {{ $attendance->early_leave_minutes }} mnt @endif
                                    @else
                                        Belum absen
                                    @endif
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <div class="pt-side">
                    <div class="pt-box">
                        <div class="pt-section">Pengajuan &amp; Layanan</div>
                        <div class="pt-services">
                            @foreach ($services as [$label, $icon, $bg, $fg, $action])
                                @if ($action === 'wfh')
                                    <button type="button" class="pt-service"
                                        x-bind:disabled="loading"
                                        x-on:click="withLocation((la, lo) => $wire.mountAction('wfh', { latitude: la, longitude: lo }))">
                                @else
                                    <button type="button" class="pt-service" wire:click="mountAction('{{ $action }}')">
                                @endif
                                    <div class="pt-service-ic" style="background: {{ $bg }}; color: {{ $fg }};">
                                        <x-filament::icon :icon="$icon" class="pt-ic" />
                                    </div>
                                    <span>{{ $label }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-box">
                        <div class="pt-section">Ringkasan Bulan Ini</div>
                        <div class="pt-stats">
                            <div class="pt-stat"><b>{{ $summary['present'] }}</b><small>Hari hadir</small></div>
                            <div class="pt-stat"><b>{{ $summary['late'] }}</b><small>Kali terlambat</small></div>
                            <div class="pt-stat"><b>{{ $summary['minutes'] }}</b><small>Menit terlambat</small></div>
                        </div>
                    </div>
                </div>
            </div>

        {{-- =================== VERIFIKASI =================== --}}
        @elseif ($tab === 'verifikasi' && $isTeacher)
            @php
                $stats = $this->getVerifyStats();
                $pending = $this->getPendingSubmissions();
                $done = $this->getProcessedSubmissions();
            @endphp

            <div class="pt-header pt-header--sub">
                <div>
                    <div class="pt-title">Verifikasi Pengajuan</div>
                    <div class="pt-sub">{{ $this->getHomeroomLabel() }}</div>
                </div>
            </div>

            <div class="pt-body">
                <div class="pt-stats3">
                    <div class="pt-stat"><small>Menunggu</small><b style="color:#e29a1b">{{ $stats['pending'] }}</b></div>
                    <div class="pt-stat"><small>Disetujui</small><b style="color:#2e9a55">{{ $stats['approved'] }}</b></div>
                    <div class="pt-stat"><small>Ditolak</small><b style="color:#e04b4b">{{ $stats['rejected'] }}</b></div>
                </div>

                <div class="pt-section">Menunggu Verifikasi</div>
                @if ($pending->isEmpty())
                    <div class="pt-empty">
                        <div class="pt-empty-ic"><x-filament::icon icon="heroicon-o-clipboard-document-check" class="pt-ic" /></div>
                        <b>Tidak ada pengajuan baru</b>
                        <small>Semua pengajuan siswa sudah diproses.</small>
                    </div>
                @else
                    <div class="pt-list">
                        @foreach ($pending as $s)
                            <div class="pt-item pt-item--white" wire:key="pending-{{ $s->id }}">
                                <div class="pt-item-ic pt-warn"><x-filament::icon icon="heroicon-o-clock" class="pt-ic" /></div>
                                <div class="pt-item-body">
                                    <div class="pt-item-title">{{ $s->title() }}</div>
                                    <div class="pt-item-meta">{{ $s->user->name }} · {{ $s->user->number_identity }} · {{ $s->created_at->format('H.i') }}</div>
                                    @foreach ($s->detailLines() as $line)
                                        <div class="pt-item-line">{{ $line }}</div>
                                    @endforeach
                                    @if ($s->attachment)
                                        <a class="pt-link" href="{{ $s->attachmentUrl() }}" target="_blank" rel="noopener">Lihat lampiran</a>
                                    @endif
                                    <div class="pt-actions">
                                        <button type="button" class="pt-btn pt-btn-ok" wire:click="mountAction('approve', { id: {{ $s->id }} })">Setujui</button>
                                        <button type="button" class="pt-btn pt-btn-no" wire:click="mountAction('reject', { id: {{ $s->id }} })">Tolak</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="pt-section">Sudah Diproses</div>
                <div class="pt-list">
                    @forelse ($done as $s)
                        <div class="pt-item" wire:key="done-{{ $s->id }}">
                            <div class="pt-item-ic {{ $s->status === 'approved' ? 'pt-ok' : 'pt-no' }}">
                                <x-filament::icon :icon="$s->status === 'approved' ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle'" class="pt-ic" />
                            </div>
                            <div class="pt-item-body">
                                <div class="pt-item-title">{{ $s->title() }}</div>
                                <div class="pt-item-meta">{{ $s->user->name }} · {{ $s->user->number_identity }} · {{ $s->created_at->format('H.i') }}</div>
                                @foreach ($s->detailLines() as $line)
                                    <div class="pt-item-line">{{ $line }}</div>
                                @endforeach
                                @if ($s->status === 'rejected' && $s->review_note)
                                    <div class="pt-item-line" style="color:#c23a3a">Ditolak: {{ $s->review_note }}</div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="pt-empty"><small>Belum ada pengajuan yang diproses.</small></div>
                    @endforelse
                </div>
            </div>

        {{-- =================== NOTIFIKASI =================== --}}
        @elseif ($tab === 'notifikasi')
            @php $notifs = $this->getNotifications(); @endphp

            <div class="pt-header pt-header--sub">
                <div>
                    <div class="pt-title">Notifikasi</div>
                    <div class="pt-sub">{{ $notifs->count() }} pemberitahuan</div>
                </div>
            </div>

            <div class="pt-body">
                @if ($notifs->isEmpty())
                    <div class="pt-empty">
                        <div class="pt-empty-ic"><x-filament::icon icon="heroicon-o-bell" class="pt-ic" /></div>
                        <b>Belum ada notifikasi</b>
                        <small>Progres pengajuan kamu akan muncul di sini.</small>
                    </div>
                @else
                    <div class="pt-list">
                        @foreach ($notifs as $s)
                            @php
                                $cls = match ($s->status) { 'approved' => 'pt-ok', 'rejected' => 'pt-no', default => 'pt-warn' };
                                $ico = match ($s->status) { 'approved' => 'heroicon-o-check-circle', 'rejected' => 'heroicon-o-x-circle', default => 'heroicon-o-clock' };
                            @endphp
                            <div class="pt-item pt-item--white" wire:key="notif-{{ $s->id }}">
                                <div class="pt-item-ic {{ $cls }}"><x-filament::icon :icon="$ico" class="pt-ic" /></div>
                                <div class="pt-item-body">
                                    <div class="pt-item-title">{{ $s->title() }}</div>
                                    <div class="pt-item-meta">{{ $s->created_at->translatedFormat('d M Y') }} · {{ $s->created_at->format('H.i') }}</div>
                                    <div class="pt-item-line">{{ $s->statusLabel() }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        {{-- =================== PROFIL =================== --}}
        @else
            <div class="pt-header pt-header--sub">
                <div class="pt-header-left">
                    <div class="pt-avatar">{{ $initials }}</div>
                    <div>
                        <div class="pt-title" style="font-size:1.25rem">{{ $user->name }}</div>
                        <div class="pt-sub">{{ $this->getProfileSubtitle() }}</div>
                    </div>
                </div>
            </div>

            <div class="pt-body">
                <div class="pt-profile">
                    @foreach ($this->getProfileRows() as [$label, $value, $icon])
                        <div class="pt-row">
                            <div class="pt-row-ic"><x-filament::icon :icon="$icon" class="pt-ic" /></div>
                            <div><small>{{ $label }}</small><b>{{ $value }}</b></div>
                        </div>
                    @endforeach
                </div>

                <form method="POST" action="{{ filament()->getLogoutUrl() }}">
                    @csrf
                    <button type="submit" class="pt-logout">
                        <x-filament::icon icon="heroicon-o-arrow-right-start-on-rectangle" class="pt-ic" />
                        Keluar
                    </button>
                </form>
            </div>
        @endif

        {{-- =================== NAVIGASI =================== --}}
        <nav class="pt-nav" style="grid-template-columns: repeat({{ count($tabs) }}, 1fr);">
            @foreach ($tabs as $key => [$label, $icon])
                <button type="button" wire:click="setTab('{{ $key }}')" class="{{ $tab === $key ? 'active' : '' }}">
                    <x-filament::icon :icon="$icon" class="pt-ic" />
                    {{ $label }}
                    @if ($key === 'notifikasi' && $unread > 0)
                        <span class="pt-badge">{{ $unread }}</span>
                    @endif
                </button>
            @endforeach
        </nav>
    </div>
</x-filament-panels::page>