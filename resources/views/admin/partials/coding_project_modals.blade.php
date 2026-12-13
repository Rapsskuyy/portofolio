    <div class="modal fade" id="editCodingProjectModal" tabindex="-1" aria-labelledby="editCodingProjectLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="editCodingProjectLabel"><i class="fas fa-edit text-primary me-2" aria-hidden="true"></i>Edit Project</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form edit project"></button>
                </div>
                <form id="editCodingProjectForm" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editCpTitle" class="form-label">Judul Project (English)</label>
                                <input type="text" name="title" id="editCpTitle" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editCpTitleId" class="form-label">Judul Project (Indonesia - Opsional)</label>
                                <input type="text" name="title_id" id="editCpTitleId" class="form-control" placeholder="Kosongkan jika judul sama...">
                            </div>
                            <div class="col-md-3">
                                <label for="editCpCategory" class="form-label">Kategori (EN)</label>
                                <input type="text" name="category" id="editCpCategory" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label for="editCpCategoryId" class="form-label">Kategori (ID - Opsional)</label>
                                <input type="text" name="category_id" id="editCpCategoryId" class="form-control" placeholder="cth: Desain / Model 3D">
                            </div>
                            <div class="col-md-2">
                                <label for="editCpType" class="form-label">Tipe</label>
                                <select name="type" id="editCpType" class="form-select bg-dark text-white border-secondary">
                                    <option value="school">School</option>
                                    <option value="internship">Internship</option>
                                    <option value="personal">Personal</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="editCpYear" class="form-label">Tahun</label>
                                <input type="number" name="year" id="editCpYear" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label for="editCpOrder" class="form-label">Urutan</label>
                                <input type="number" name="order" id="editCpOrder" class="form-control" min="0" value="0">
                            </div>
                            <div class="col-md-6">
                                <label for="editCpDescription" class="form-label">Deskripsi Singkat (English)</label>
                                <textarea name="description" id="editCpDescription" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="editCpDescriptionId" class="form-label">Deskripsi Singkat (Indonesia - Opsional)</label>
                                <textarea name="description_id" id="editCpDescriptionId" class="form-control" rows="3" placeholder="Opsional, tampil saat pengunjung memilih bahasa ID..."></textarea>
                            </div>
                            <div class="col-12">
                                <label for="editCpTechnologies" class="form-label">Teknologi (pisahkan dengan koma)</label>
                                <input type="text" name="technologies" id="editCpTechnologies" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editCpImageFile" class="form-label"><i class="fas fa-upload me-1 text-info" aria-hidden="true"></i> Upload Gambar (Dari Explorer Computer)</label>
                                <input type="file" name="image_file" id="editCpImageFile" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                                <small class="text-secondary">Pilih file image (PNG, JPG, GIF, atau WEBP) maks 5MB.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="editCpImageUrl" class="form-label">Atau Path/URL Gambar Manual</label>
                                <input type="text" name="image_url" id="editCpImageUrl" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editCpDemoUrl" class="form-label">Live Demo URL</label>
                                <input type="url" name="demo_url" id="editCpDemoUrl" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editCpGithubUrl" class="form-label">GitHub Repository URL</label>
                                <input type="url" name="github_url" id="editCpGithubUrl" class="form-control">
                            </div>
                            <div class="col-12"><hr class="my-2 border-secondary"></div>
                            <div class="col-12"><h3 class="h6 fw-bold text-indigo"><i class="fas fa-code me-2" aria-hidden="true"></i>Spesifikasi Teknis Backend</h3></div>
                            <div class="col-md-6">
                                <label for="editCpArch" class="form-label">System Architecture (English)</label>
                                <textarea name="architecture_diagram" id="editCpArch" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="editCpArchId" class="form-label">System Architecture (Indonesia - Opsional)</label>
                                <textarea name="architecture_diagram_id" id="editCpArchId" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <label for="editCpSchema" class="form-label">Database Schema</label>
                                <textarea name="database_schema" id="editCpSchema" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <label for="editCpSnippet" class="form-label">Code Snippet Terbaik</label>
                                <textarea name="code_snippet" id="editCpSnippet" class="form-control text-monospace" rows="4" style="font-family: monospace;"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-1" aria-hidden="true"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addCodingProjectLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="addCodingProjectLabel"><i class="fas fa-plus-circle text-primary me-2" aria-hidden="true"></i>Tambah Project Coding Baru</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form tambah project"></button>
                </div>
                <form action="{{ route('admin.coding_projects.store') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Judul Project (English)</label>
                                <input type="text" name="title" class="form-control" placeholder="Contoh: E-Commerce REST API" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Judul Project (Indonesia - Opsional)</label>
                                <input type="text" name="title_id" class="form-control" placeholder="Kosongkan jika judul sama...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Kategori (EN)</label>
                                <input type="text" name="category" class="form-control" value="web" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Kategori (ID - Opsional)</label>
                                <input type="text" name="category_id" class="form-control" placeholder="cth: Desain / Model 3D">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Tipe</label>
                                <select name="type" class="form-select bg-dark text-white border-secondary">
                                    <option value="school" selected>School</option>
                                    <option value="internship">Internship</option>
                                    <option value="personal">Personal</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="year" class="form-control" value="{{ date('Y') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Urutan</label>
                                <input type="number" name="order" class="form-control" min="0" value="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Deskripsi Singkat (English)</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Short description of the project's main features..." required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Deskripsi Singkat (Indonesia - Opsional)</label>
                                <textarea name="description_id" class="form-control" rows="3" placeholder="Opsional, tampil saat pengunjung memilih bahasa ID..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Teknologi (pisahkan dengan koma)</label>
                                <input type="text" name="technologies" class="form-control" placeholder="Laravel, MySQL, Redis, Docker">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-upload me-1 text-info"></i> Upload Gambar (Dari Explorer Computer)</label>
                                <input type="file" name="image_file" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                                <small class="text-secondary" style="font-size: 11px;">Pilih file image (PNG, JPG, GIF, atau WEBP) maks 5MB.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Atau Path/URL Gambar Manual</label>
                                <input type="text" name="image_url" class="form-control" placeholder="Contoh: images/coding-projects/demo.webp">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Live Demo URL</label>
                                <input type="url" name="demo_url" class="form-control" placeholder="https://myproject.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">GitHub Repository URL</label>
                                <input type="url" name="github_url" class="form-control" placeholder="https://github.com/Rapsskuyy/myproject">
                            </div>
                            <div class="col-12"><hr class="my-2 border-secondary"></div>
                            <div class="col-12"><h6 class="fw-bold text-indigo"><i class="fas fa-code me-2"></i>Spesifikasi Teknis Backend</h6></div>
                            <div class="col-md-6">
                                <label class="form-label">System Architecture (English)</label>
                                <textarea name="architecture_diagram" class="form-control" rows="3" placeholder="Client -> Controller -> Model -> DB..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">System Architecture (Indonesia - Opsional)</label>
                                <textarea name="architecture_diagram_id" class="form-control" rows="3" placeholder="Perancangan arsitektur sistem..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Database Schema</label>
                                <textarea name="database_schema" class="form-control" rows="3" placeholder="e.g. Users: id, name. Orders: id, user_id, amount."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Code Snippet Terbaik</label>
                                <textarea name="code_snippet" class="form-control text-monospace" rows="4" style="font-family: monospace;" placeholder="// Contoh potongan kode penting..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-plus me-1"></i> Simpan Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
