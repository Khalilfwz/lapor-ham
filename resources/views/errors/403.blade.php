@extends('layouts.app')

@section('title', '403 — Akses Ditolak | LaporHAM')

@section('content')
    <div class="max-w-xl mx-auto px-6 py-20 text-center" data-reveal>
        <div class="bg-white rounded-2xl border border-border-subtle shadow-lg p-8 sm:p-10 flex flex-col items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-rose-50 border border-rose-200 text-crimson flex items-center justify-center">
                <span class="material-symbols-outlined text-[32px]">gpp_maybe</span>
            </div>
            <span class="font-mono text-xs font-bold uppercase tracking-widest text-crimson">HTTP 403 • Forbidden</span>
            <h1 class="font-display font-bold text-2xl text-navy">Akses Ditolak</h1>
            <p class="text-sm text-slate-600 leading-relaxed">
                Anda tidak memiliki otorisasi untuk mengakses halaman atau dokumen pengaduan ini. Aktivitas akses tidak sah telah dicatat dalam log audit keamanan.
            </p>
            <a href="{{ route('home') }}" class="mt-2 inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-navy hover:bg-navy-light text-white text-sm font-semibold transition-colors">
                <span class="material-symbols-outlined text-[18px]">home</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
@endsection