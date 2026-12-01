@extends('admin.layout.app')

@section('page-title', 'Detail Pendaftar')

@section('content')

    @php $p = $pendaftaran; @endphp

    @if (session('success'))
        <x-alert type="success"> {{ session('success') }}</x-alert>
    @endif
    @if (session('error'))
        <x-alert type="error"> {{ session('error') }}</x-alert>
    @endif

    <a href="{{ route('admin.pendaftar.index') }}"
       class="inline-flex w-fit items-center gap-1.5 text-sm font-semibold transition
              text-slate-600 hover:text-cyan-700 dark:text-slate-300 dark:hover:text-cyan-400">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/>
        </svg>
        Kembali ke Data Pendaftar
    </a>

    {{-- DATA PENGAJUAN LENGKAP --}}
    <x-admin.ringkasan-pendaftar :pendaftaran="$p" />

    {{-- VERIFIKASI & DOKUMEN --}}
    <x-admin.kartu title="Verifikasi & Penerbitan Dokumen" description="Tentukan status pendaftaran, lalu kelola surat dan sertifikat." flush>
        <div class="divide-y divide-slate-200 px-5 dark:divide-slate-800 md:px-6">
            <x-admin.status-verifikasi :pendaftaran="$p" />
            <x-admin.dokumen jenis="balasan" :pendaftaran="$p" />
            <x-admin.dokumen jenis="selesai" :pendaftaran="$p" />
            <x-admin.sertifikat :pendaftaran="$p" />
        </div>
    </x-admin.kartu>

@endsection