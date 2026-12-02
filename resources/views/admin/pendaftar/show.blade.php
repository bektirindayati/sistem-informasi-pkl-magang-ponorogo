@extends('admin.layout.app')

@section('page-title', 'Detail Pendaftar')

@section('content')

    @php $p = $pendaftaran; @endphp

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if (session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    {{-- TOMBOL KEMBALI DI LUAR CARD (Berbingkai putih agar tegas & selaras dengan kartu) --}}
    <div>
        <a href="{{ route('admin.pendaftar.index') }}"
           class="adm-btn adm-btn-sm adm-btn-netral shadow-sm">
            <svg class="h-3.5 w-3.5 text-slate-500 dark:text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m15 19-7-7 7-7"/>
            </svg>
            Kembali ke Data Pendaftar
        </a>
    </div>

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