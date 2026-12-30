@extends('layouts.mobile')

@section('title', 'Masuk')

@section('content')
<main class="mx-auto flex min-h-screen max-w-md flex-col justify-center px-6">
    <div class="rounded-[1.75rem] bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-extrabold">Presensi Sekolah</h1>
        <p class="mt-1 text-sm text-slate-500">Masuk dengan NIS / NIP atau email.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium" for="identity">NIS / NIP / Email</label>
                <input id="identity" name="identity" value="{{ old('identity') }}" required autofocus
                       class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-brand focus:outline-none">
                @error('identity')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium" for="password">Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-brand focus:outline-none">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded"> Ingat saya
            </label>

            <button type="submit" class="w-full rounded-xl bg-brand py-3 text-sm font-bold text-white">
                Masuk
            </button>
        </form>
    </div>
</main>
@endsection