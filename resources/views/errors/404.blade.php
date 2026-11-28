@extends('layouts.app')

@section('title', '404 — Halaman Tidak Ditemukan | LaporHAM')

@section('content')
    <div class="max-w-xl mx-auto px-6 py-20 text-center" data-reveal>
        <div class="bg-white rounded-2xl border border-border-subtle shadow-lg p-8 sm:p-10 flex flex-col items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-slate-100 border border-border-subtle text-navy flex items-center justify-center">
                <span class="material-symbols-outlined text-[32px]">search_off</span>
            </div>
            <span class="font-mono text-xs font-bold uppercase tracking-widest text-slate-500">HTTP 404 • Not Found</span>
            <h1 class="font-display font-bold text-2xl text-navy">Halaman atau Tiket Tidak Ditemukan</h1>
            <p class="text-sm text-slate-600 leading-relaxed">
                Sumber daya yang Anda cari tidak tersedia, telah dihapus, atau parameter ID tidak valid.
            </p>
            <a href="{{ route('home') }}" class="mt-2 inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-navy hover:bg-navy-light text-white text-sm font-semibold transition-colors">
                <span class="material-symbols-outlined text-[18px]">home</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
@endsection