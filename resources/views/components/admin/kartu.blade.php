{{--
    Komponen: <x-admin.kartu />  (resources/views/components/admin/kartu.blade.php)
    Kartu standar halaman admin: judul + deskripsi + tombol di kanan (slot "actions") + isi.

      title, description : header (opsional; tanpa title & actions, header tidak dibuat)
      flush              : true = isi tanpa padding (untuk tabel yang memenuhi kartu)

    <x-admin.kartu title="..." description="...">
        <x-slot:actions> ...tombol... </x-slot:actions>
        isi kartu
    </x-admin.kartu>
--}}
@props(['title' => null, 'description' => null, 'flush' => false])

<section {{ $attributes->merge(['class' => 'adm-card min-w-0']) }}>

    @if ($title || isset($actions))
        <div class="adm-card-head">
            <div class="min-w-0">
                @if ($title)
                    <h2 class="adm-title">{{ $title }}</h2>
                @endif
                @if ($description)
                    <p class="adm-desc">{{ $description }}</p>
                @endif
            </div>

            @isset($actions)
                <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    <div class="{{ $flush ? '' : 'adm-card-body' }}">
        {{ $slot }}
    </div>
</section>