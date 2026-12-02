@once
<div id="statusConfirmModal" class="fixed inset-0 z-[70] hidden items-center justify-center px-4"
     role="dialog" aria-modal="true" aria-labelledby="statusConfirmTitle">
    <div class="absolute inset-0 bg-slate-900/45 backdrop-blur-sm" onclick="cancelStatusChange()"></div>

    <div class="adm-card adm-card-body relative w-full max-w-md rounded-2xl border border-blue-200 shadow-xl dark:border-slate-700">
        {{-- Header Modal --}}
        <div class="flex items-start gap-3">
            <div id="statusConfirmIconWrap" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600 dark:bg-slate-800 dark:text-cyan-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <h3 id="statusConfirmTitle" class="adm-title">Konfirmasi Perubahan Status</h3>
                <p id="statusConfirmDesc" class="adm-desc mt-1 leading-relaxed"></p>
            </div>
            <button type="button" onclick="cancelStatusChange()" aria-label="Tutup"
                    class="rounded-lg p-1 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600 dark:hover:bg-slate-800 dark:hover:text-slate-200">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Kotak Peringatan Penarikan Dokumen (Muncul jika ada surat/sertifikat terbit) --}}
        <div id="statusTerbitWarning" class="mt-3.5 hidden rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs leading-relaxed text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
            <p class="font-bold">Perhatian: Dokumen Sudah Diterbitkan</p>
            <p class="mt-0.5">Mengubah status pendaftaran ini dapat menarik surat balasan, surat selesai, atau sertifikat yang sudah diterbitkan dari akun pendaftar.</p>
        </div>

        {{-- Input Alasan (Muncul hanya untuk Perlu Revisi / Ditolak) --}}
        <div id="statusReasonWrapper" class="mt-3.5 hidden">
            <label id="statusReasonLabel" for="statusReasonTextarea" class="adm-field-label"></label>
            <textarea id="statusReasonTextarea" rows="4" class="adm-textarea"></textarea>
            <p id="statusReasonError" class="mt-1 hidden text-xs font-semibold text-rose-600">Alasan wajib diisi sebelum menyimpan perubahan.</p>
        </div>

        {{-- Tombol Aksi Modal --}}
        <div class="mt-5 flex justify-end gap-2 border-t border-slate-200 pt-4 dark:border-slate-800">
            <button type="button" onclick="cancelStatusChange()"
                    class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-300 bg-slate-50 px-3.5 text-xs sm:text-sm font-bold text-slate-700 shadow-sm transition-all duration-150 hover:border-slate-400 hover:bg-slate-100 active:scale-[0.98] dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                Batal
            </button>
            <button type="button" id="statusConfirmSubmitBtn" onclick="confirmStatusChange()"
                    class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-blue-700 bg-blue-600 px-4 text-xs sm:text-sm font-bold text-white shadow-sm transition-all duration-150 hover:bg-blue-700 active:scale-[0.98] dark:border-cyan-600 dark:bg-cyan-600 dark:hover:bg-cyan-500">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span id="statusConfirmBtnText">Ya, Simpan Status</span>
            </button>
        </div>
    </div>
</div>

<script>
    let activeStatusForm = null;
    let activeStatusValue = null;

    const STATUS_META = {
        pending: {
            title: 'Kembalikan ke Menunggu Verifikasi?',
            desc: 'Status pendaftaran akan dikembalikan ke antrean menunggu verifikasi ulang oleh admin.',
            btnText: 'Ya, Ubah Status',
            btnClass: 'border-amber-600 bg-amber-600 hover:bg-amber-700 text-white',
            iconClass: 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-300',
            needReason: false,
        },
        diterima: {
            title: 'Terima Pengajuan Magang?',
            desc: 'Pendaftar akan dinyatakan Diterima dan akses pembuatan Surat Balasan, Surat Selesai, serta Sertifikat Magang akan dibuka.',
            btnText: 'Ya, Terima Pengajuan',
            btnClass: 'border-emerald-700 bg-emerald-600 hover:bg-emerald-700 text-white',
            iconClass: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300',
            needReason: false,
        },
        revisi: {
            title: 'Minta Perbaikan Berkas (Revisi)?',
            desc: 'Pendaftar akan diminta memperbaiki berkas pengajuan sesuai catatan yang Anda tuliskan di bawah ini.',
            btnText: 'Kirim Catatan Revisi',
            btnClass: 'border-orange-600 bg-orange-600 hover:bg-orange-700 text-white',
            iconClass: 'bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-300',
            needReason: true,
            reasonLabel: 'Catatan Revisi untuk Pendaftar (Wajib)',
            reasonPlaceholder: 'Contoh: Surat pengantar kampus belum distempel resmi, silakan unggah ulang...',
        },
        ditolak: {
            title: 'Tolak Pengajuan Magang?',
            desc: 'Pengajuan magang ini akan ditolak dan alasan penolakan akan ditampilkan pada halaman status pendaftar.',
            btnText: 'Ya, Tolak Pengajuan',
            btnClass: 'border-rose-700 bg-rose-600 hover:bg-rose-700 text-white',
            iconClass: 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300',
            needReason: true,
            reasonLabel: 'Alasan Penolakan (Wajib)',
            reasonPlaceholder: 'Contoh: Kuota peserta magang pada bidang yang dipilih telah penuh untuk periode tersebut...',
        },
        selesai: {
            title: 'Tandai Magang Telah Selesai?',
            desc: 'Status peserta akan diperbarui menjadi Magang Selesai. Pastikan Surat Selesai Magang dan Sertifikat telah diproses.',
            btnText: 'Ya, Tandai Selesai',
            btnClass: 'border-cyan-700 bg-cyan-600 hover:bg-cyan-700 text-white',
            iconClass: 'bg-cyan-100 text-cyan-700 dark:bg-cyan-500/20 dark:text-cyan-300',
            needReason: false,
        },
    };

    function handleStatusSelectChange(select) {
        const form = select.closest('.js-status-form');
        const value = select.value;

        if (value === form.dataset.currentStatus) {
            return;
        }

        activeStatusForm = form;
        activeStatusValue = value;

        const meta = STATUS_META[value] || {
            title: 'Konfirmasi Perubahan Status',
            desc: 'Apakah Anda yakin ingin mengubah status pendaftaran ini?',
            btnText: 'Ya, Simpan',
            btnClass: 'border-blue-700 bg-blue-600 hover:bg-blue-700 text-white',
            iconClass: 'bg-blue-100 text-blue-600',
            needReason: false,
        };

        const modal = document.getElementById('statusConfirmModal');
        const titleEl = document.getElementById('statusConfirmTitle');
        const descEl = document.getElementById('statusConfirmDesc');
        const iconWrap = document.getElementById('statusConfirmIconWrap');
        const terbitWarning = document.getElementById('statusTerbitWarning');
        const reasonWrap = document.getElementById('statusReasonWrapper');
        const reasonLabel = document.getElementById('statusReasonLabel');
        const textarea = document.getElementById('statusReasonTextarea');
        const reasonError = document.getElementById('statusReasonError');
        const submitBtn = document.getElementById('statusConfirmSubmitBtn');
        const btnText = document.getElementById('statusConfirmBtnText');

        titleEl.textContent = meta.title;
        descEl.textContent = meta.desc;
        btnText.textContent = meta.btnText;

        iconWrap.className = `flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ${meta.iconClass}`;
        submitBtn.className = `inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border px-4 text-xs sm:text-sm font-bold shadow-sm transition-all duration-150 active:scale-[0.98] ${meta.btnClass}`;

        // Tampilkan peringatan jika surat/sertifikat sudah pernah diterbitkan
        terbitWarning.classList.toggle('hidden', form.dataset.adaTerbit !== '1');

        // Tampilkan textarea jika status revisi / ditolak
        reasonError.classList.add('hidden');
        if (meta.needReason) {
            const hiddenInput = form.querySelector(
                value === 'ditolak' ? '.js-alasan-penolakan-input' : '.js-alasan-revisi-input'
            );
            reasonLabel.textContent = meta.reasonLabel;
            textarea.placeholder = meta.reasonPlaceholder;
            textarea.value = hiddenInput?.value || '';
            reasonWrap.classList.remove('hidden');
        } else {
            reasonWrap.classList.add('hidden');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        if (meta.needReason) {
            setTimeout(() => textarea.focus(), 50);
        }
    }

    function confirmStatusChange() {
        if (!activeStatusForm || !activeStatusValue) return;

        const meta = STATUS_META[activeStatusValue];
        if (meta?.needReason) {
            const textarea = document.getElementById('statusReasonTextarea');
            const reasonError = document.getElementById('statusReasonError');

            if (!textarea.value.trim()) {
                reasonError.classList.remove('hidden');
                textarea.focus();
                return;
            }

            const hiddenInput = activeStatusForm.querySelector(
                activeStatusValue === 'ditolak' ? '.js-alasan-penolakan-input' : '.js-alasan-revisi-input'
            );
            if (hiddenInput) hiddenInput.value = textarea.value;
        }

        const modal = document.getElementById('statusConfirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');

        activeStatusForm.submit();
    }

    function cancelStatusChange() {
        const modal = document.getElementById('statusConfirmModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');

        if (activeStatusForm) {
            const select = activeStatusForm.querySelector('.js-status-dropdown');
            if (select) select.value = activeStatusForm.dataset.currentStatus;
        }

        activeStatusForm = null;
        activeStatusValue = null;
    }

    document.addEventListener('keydown', (e) => {
        const modal = document.getElementById('statusConfirmModal');
        if (modal && e.key === 'Escape' && !modal.classList.contains('hidden')) {
            cancelStatusChange();
        }
    });
</script>
@endonce