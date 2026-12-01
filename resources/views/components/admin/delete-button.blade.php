{{--
    Komponen: <x-admin.delete-button :action="route('admin.instansi.destroy', $instansi->id)" confirm="Yakin ingin menghapus bidang ini?" />
    size: 'sm' (32px, untuk baris tabel; default) atau 'md' (36px). Parameter icon dipertahankan agar
    pemanggilan lama tidak error, tetapi tidak lagi ditampilkan (tampilan admin tanpa emoji).
--}}
@props(['action', 'confirm', 'label' => 'Hapus', 'icon' => null, 'size' => 'sm'])

<form action="{{ $action }}" method="POST" onsubmit="return confirm(@js($confirm))" {{ $attributes }}>
    @csrf
    @method('DELETE')
    <button type="submit" class="adm-btn {{ $size === 'md' ? '' : 'adm-btn-sm' }} adm-btn-bahaya">{{ $label }}</button>
</form>