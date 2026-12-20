    <div class="modal fade" id="editAchievementModal" tabindex="-1" aria-labelledby="editAchievementLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="editAchievementLabel"><i class="fas fa-edit text-primary me-2" aria-hidden="true"></i>Edit Sertifikat / Dokumen</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form edit"></button>
                </div>
                <form id="editAchievementForm" method="POST" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editAchTitle" class="form-label">Judul (English)</label>
                                <input type="text" name="title" id="editAchTitle" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editAchTitleId" class="form-label">Judul (Indonesia - Opsional)</label>
                                <input type="text" name="title_id" id="editAchTitleId" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editAchIssuer" class="form-label">Penerbit / Instansi (English)</label>
                                <input type="text" name="issuer" id="editAchIssuer" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editAchIssuerId" class="form-label">Penerbit / Instansi (Indonesia - Opsional)</label>
                                <input type="text" name="issuer_id" id="editAchIssuerId" class="form-control" placeholder="Kosongkan jika sama...">
                            </div>
                            <div class="col-md-4">
                                <label for="editAchCategory" class="form-label">Kategori</label>
                                <select name="category" id="editAchCategory" class="form-select bg-dark text-white border-secondary">
                                    <option value="olympiad">Olimpiade</option>
                                    <option value="internship">Sertifikat Magang</option>
                                    <option value="recommendation">Surat Rekomendasi</option>
                                    <option value="certification">Sertifikasi Lainnya</option>
                                    <option value="academic">Akademik</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="editAchDate" class="form-label">Tahun/Tgl</label>
                                <input type="text" name="issued_date" id="editAchDate" class="form-control" placeholder="2025">
                            </div>
                            <div class="col-md-4">
                                <label for="editAchOrder" class="form-label">Urutan</label>
                                <input type="number" name="order" id="editAchOrder" class="form-control" min="0" value="0">
                            </div>
                            <div class="col-12">
                                <label for="editAchUrl" class="form-label">Link Dokumen / Google Drive / PDF (Opsional)</label>
                                <input type="url" name="credential_url" id="editAchUrl" class="form-control" placeholder="https://drive.google.com/...">
                            </div>
                            <div class="col-md-6">
                                <label for="editAchDesc" class="form-label">Ringkasan (English - Opsional)</label>
                                <textarea name="description" id="editAchDesc" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="editAchDescId" class="form-label">Ringkasan (Indonesia - Opsional)</label>
                                <textarea name="description_id" id="editAchDescId" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mt-1">
                                    <input class="form-check-input" type="checkbox" name="is_visible" value="1" id="editAchVisible">
                                    <label class="form-check-label" for="editAchVisible">Tampilkan di website publik</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addAchievementModal" tabindex="-1" aria-labelledby="addAchievementLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="addAchievementLabel"><i class="fas fa-plus-circle text-primary me-2" aria-hidden="true"></i>Tambah Sertifikat / Dokumen</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form tambah"></button>
                </div>
                <form action="{{ route('admin.achievements.store') }}" method="POST" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Judul (English)</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Internship Completion Certificate" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Judul (Indonesia - Opsional)</label>
                                <input type="text" name="title_id" class="form-control" placeholder="cth: Sertifikat Selesai Magang">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Penerbit / Instansi (English)</label>
                                <input type="text" name="issuer" class="form-control" placeholder="e.g. PT INDI Technology / SMKN 1 Depok" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Penerbit / Instansi (Indonesia - Opsional)</label>
                                <input type="text" name="issuer_id" class="form-control" placeholder="Kosongkan jika sama...">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kategori</label>
                                <select name="category" class="form-select bg-dark text-white border-secondary">
                                    <option value="olympiad">Olimpiade</option>
                                    <option value="internship">Sertifikat Magang</option>
                                    <option value="recommendation">Surat Rekomendasi</option>
                                    <option value="certification" selected>Sertifikasi Lainnya</option>
                                    <option value="academic">Akademik</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tahun/Tgl</label>
                                <input type="text" name="issued_date" class="form-control" placeholder="2025">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Urutan</label>
                                <input type="number" name="order" class="form-control" min="0" value="0">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Link Dokumen / Google Drive / PDF (Opsional)</label>
                                <input type="url" name="credential_url" class="form-control" placeholder="https://drive.google.com/...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ringkasan (English - Opsional)</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ringkasan (Indonesia - Opsional)</label>
                                <textarea name="description_id" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mt-1">
                                    <input class="form-check-input" type="checkbox" name="is_visible" value="1" id="addAchVisible" checked>
                                    <label class="form-check-label" for="addAchVisible">Tampilkan di website publik</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-plus me-1"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
