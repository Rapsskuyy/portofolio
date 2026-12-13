    <div class="modal fade" id="editPostModal" tabindex="-1" aria-labelledby="editPostLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="editPostLabel">Edit Artikel</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form edit artikel"></button>
                </div>
                <form id="editPostForm" method="POST" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf @method('PUT')
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editPostTitle" class="form-label">Judul Artikel (English)</label>
                                <input type="text" name="title" id="editPostTitle" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editPostTitleId" class="form-label">Judul Artikel (Indonesia - Opsional)</label>
                                <input type="text" name="title_id" id="editPostTitleId" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editPostCategory" class="form-label">Kategori (English)</label>
                                <input type="text" name="category" id="editPostCategory" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editPostCategoryId" class="form-label">Kategori (Indonesia - Opsional)</label>
                                <input type="text" name="category_id" id="editPostCategoryId" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="editPostContent" class="form-label">Konten Artikel (English)</label>
                                <textarea name="content" id="editPostContent" class="form-control summernote-lazy" rows="6" required></textarea>
                            </div>
                            <div class="col-12">
                                <label for="editPostContentId" class="form-label">Konten Artikel (Indonesia - Opsional)</label>
                                <textarea name="content_id" id="editPostContentId" class="form-control summernote-lazy" rows="6"></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="editPostPublished">
                                    <label class="form-check-label" for="editPostPublished">Publikasikan Langsung</label>
                                </div>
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

    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addPostLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="addPostLabel">Tulis Artikel Baru</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form tambah artikel"></button>
                </div>
                <form action="{{ route('admin.posts.store') }}" method="POST" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Judul Artikel (English)</label>
                                <input type="text" name="title" class="form-control" placeholder="Article title..." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Judul Artikel (Indonesia - Opsional)</label>
                                <input type="text" name="title_id" class="form-control" placeholder="Judul artikel bahasa Indonesia...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kategori (English)</label>
                                <input type="text" name="category" class="form-control" placeholder="Laravel / Backend / Architecture">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kategori (Indonesia - Opsional)</label>
                                <input type="text" name="category_id" class="form-control" placeholder="Laravel / Backend / Arsitektur">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Konten Artikel (English)</label>
                                <textarea name="content" id="addPostContent" class="form-control summernote-lazy" rows="6" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Konten Artikel (Indonesia - Opsional)</label>
                                <textarea name="content_id" id="addPostContentId" class="form-control summernote-lazy" rows="6"></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="publishCheckAdd" checked>
                                    <label class="form-check-label" for="publishCheckAdd">Publikasikan Langsung</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Artikel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
