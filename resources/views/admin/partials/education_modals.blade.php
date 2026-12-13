    <div class="modal fade" id="editEducationModal" tabindex="-1" aria-labelledby="editEducationLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="editEducationLabel">Edit Pendidikan</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form edit pendidikan"></button>
                </div>
                <form id="editEducationForm" method="POST" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf @method('PUT')
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editEduInstitution" class="form-label">Institusi / Sekolah (English)</label>
                                <input type="text" name="institution" id="editEduInstitution" class="form-control" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editEduInstitutionId" class="form-label">Institusi / Sekolah (Indonesia - Opsional)</label>
                                <input type="text" name="institution_id" id="editEduInstitutionId" class="form-control" maxlength="150" placeholder="Kosongkan jika sama...">
                            </div>
                            <div class="col-md-6">
                                <label for="editEduDegree" class="form-label">Jenjang (English)</label>
                                <input type="text" name="degree" id="editEduDegree" class="form-control" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editEduDegreeId" class="form-label">Jenjang (Indonesia - Opsional)</label>
                                <input type="text" name="degree_id" id="editEduDegreeId" class="form-control" maxlength="150" placeholder="cth: Sekolah Menengah Kejuruan">
                            </div>
                            <div class="col-md-6">
                                <label for="editEduField" class="form-label">Jurusan / Bidang Studi (English)</label>
                                <input type="text" name="field_of_study" id="editEduField" class="form-control" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editEduFieldId" class="form-label">Jurusan / Bidang Studi (Indonesia - Opsional)</label>
                                <input type="text" name="field_of_study_id" id="editEduFieldId" class="form-control" maxlength="150" placeholder="cth: Pengembangan Perangkat Lunak & GIM">
                            </div>
                            <div class="col-md-6">
                                <label for="editEduStart" class="form-label">Tahun Mulai</label>
                                <input type="text" name="start_year" id="editEduStart" class="form-control" maxlength="30" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editEduEnd" class="form-label">Tahun Selesai</label>
                                <input type="text" name="end_year" id="editEduEnd" class="form-control" maxlength="30" placeholder="Kosong = Sekarang / Present">
                            </div>
                            <div class="col-md-6">
                                <label for="editEduDescription" class="form-label">Deskripsi (English)</label>
                                <textarea name="description" id="editEduDescription" class="form-control" rows="3" maxlength="1000"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="editEduDescriptionId" class="form-label">Deskripsi (Indonesia - Opsional)</label>
                                <textarea name="description_id" id="editEduDescriptionId" class="form-control" rows="3" maxlength="1000"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addEducationModal" tabindex="-1" aria-labelledby="addEducationLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="addEducationLabel">Tambah Pendidikan Baru</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form tambah pendidikan"></button>
                </div>
                <form action="{{ route('admin.educations.store') }}" method="POST" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Institusi / Sekolah (English)</label>
                                <input type="text" name="institution" class="form-control" placeholder="e.g. SMKN 1 Depok" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Institusi / Sekolah (Indonesia - Opsional)</label>
                                <input type="text" name="institution_id" class="form-control" placeholder="Kosongkan jika sama..." maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenjang (English)</label>
                                <input type="text" name="degree" class="form-control" placeholder="e.g. Vocational High School" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenjang (Indonesia - Opsional)</label>
                                <input type="text" name="degree_id" class="form-control" placeholder="cth: Sekolah Menengah Kejuruan" maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jurusan / Bidang Studi (English)</label>
                                <input type="text" name="field_of_study" class="form-control" placeholder="e.g. Software Engineering (PPLG)" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jurusan / Bidang Studi (Indonesia - Opsional)</label>
                                <input type="text" name="field_of_study_id" class="form-control" placeholder="cth: Pengembangan Perangkat Lunak & GIM" maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tahun Mulai</label>
                                <input type="text" name="start_year" class="form-control" placeholder="2024/2025" maxlength="30" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tahun Selesai</label>
                                <input type="text" name="end_year" class="form-control" placeholder="2026/2027 (kosong = Present)" maxlength="30">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Deskripsi (English)</label>
                                <textarea name="description" class="form-control" rows="3" maxlength="1000"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Deskripsi (Indonesia - Opsional)</label>
                                <textarea name="description_id" class="form-control" rows="3" maxlength="1000"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Pendidikan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
