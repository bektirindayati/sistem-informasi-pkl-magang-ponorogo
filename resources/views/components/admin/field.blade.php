{{-- resources/views/components/admin/field.blade.php --}}
@props(['label' => ''])

<div {{ $attributes }}>
    <label class="adm-field-label">{{ $label }}</label>
    {{ $slot }}
</div>