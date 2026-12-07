<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dinas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Admin dinas: barcode & tautan SKM yang diingatkan ke pendaftar saat mengunduh sertifikat. */
class SkmAdminController extends Controller
{
    public function index(Request $request)
    {
        $admin = $request->user();

        return view('admin.skm.index', [
            'dinas'       => $this->dinas($request),
            // Super admin memilih dinas; admin dinas hanya mengelola dinasnya sendiri.
            'daftarDinas' => $admin->isSuperAdmin()
                ? Dinas::orderBy('nama_dinas')->get(['id', 'nama_dinas'])
                : collect(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $dinas = $this->dinas($request) ?? abort(404);

        $data = $request->validate([
            'skm_tautan' => ['nullable', 'url:http,https', 'max:500'],
            'skm_gambar' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ], [
            'skm_tautan.url'    => 'Tautan harus diawali http:// atau https://',
            'skm_gambar.image'  => 'Berkas harus berupa gambar.',
            'skm_gambar.mimes'  => 'Gambar harus berformat PNG, JPG, atau WEBP.',
            'skm_gambar.max'    => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('skm_gambar')) {
            if ($dinas->skm_gambar) {
                Storage::disk('public')->delete($dinas->skm_gambar);
            }
            $data['skm_gambar'] = $request->file('skm_gambar')->store('skm', 'public');
        } else {
            unset($data['skm_gambar']);   // tanpa unggahan baru, gambar lama tetap
        }

        $dinas->update($data);

        return back()->with('success', 'Pengaturan SKM berhasil disimpan.');
    }

    public function hapusGambar(Request $request): RedirectResponse
    {
        $dinas = $this->dinas($request) ?? abort(404);

        if ($dinas->skm_gambar) {
            Storage::disk('public')->delete($dinas->skm_gambar);
            $dinas->update(['skm_gambar' => null]);
        }

        return back()->with('success', 'Gambar barcode SKM dihapus.');
    }

    /** Admin dinas selalu dinasnya sendiri; super admin memakai dinas yang dipilih (?dinas=ID). */
    private function dinas(Request $request): ?Dinas
    {
        $admin = $request->user();
        $id    = $admin->isSuperAdmin() ? $request->integer('dinas') : $admin->dinas_id;

        return $id ? Dinas::find($id) : null;
    }
}