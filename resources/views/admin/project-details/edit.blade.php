@extends('layouts.admin', ['active' => 'coding-projects'])

@section('title', 'Edit Project Detail - ' . $codingProject->title)

@push('styles')
<style>
    .card-custom { margin-bottom: 24px; }
    .card-header-dark {
        background: rgba(9, 9, 11, 0.65);
        border-bottom: 1px solid var(--border-color);
        padding: 16px 24px;
        font-weight: 600;
    }
    .code-area {
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 13px;
        background: #0d1117 !important;
        color: #a5b4fc !important;
    }
    .schema-row, .snippet-row {
        background: rgba(9, 9, 11, 0.55);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
    }
</style>
@endpush

@section('content')
    <div class="admin-page-header mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.coding_projects.index') }}" class="btn btn-outline-light btn-sm rounded-2">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
            <h3 class="fw-bold mb-0">{{ $codingProject->title }}</h3>
        </div>
        <span class="badge bg-indigo bg-opacity-20 text-indigo border border-indigo px-3 py-2 rounded-2" style="background: rgba(99,102,241,0.15); color: #a5b4fc;">
            {{ $codingProject->year }} · {{ ucfirst($codingProject->category) }}
        </span>
    </div>

    @if($errors->any())
        <div class="alert alert-danger bg-danger bg-opacity-20 text-danger border-0 rounded-3 mb-4">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.project-details.update', $codingProject->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-custom">
            <div class="card-header-dark text-indigo d-flex align-items-center gap-2">
                <i class="fas fa-project-diagram"></i> System Architecture
            </div>
            <div class="p-4">
                <p class="text-secondary small mb-3">Jelaskan alur sistem project ini dalam bahasa Inggris &amp; Indonesia (opsional).</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">System Architecture (English)</label>
                        <textarea name="system_architecture" class="form-control" rows="5" placeholder="1. User opens page&#10;2. Request handled by Controller...">{{ old('system_architecture', $detail->system_architecture ?? '') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">System Architecture (Indonesia - Opsional)</label>
                        <textarea name="system_architecture_id" class="form-control" rows="5" placeholder="1. User membuka halaman&#10;2. Request dikirim ke Backend Controller...">{{ old('system_architecture_id', $detail->system_architecture_id ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-custom">
            <div class="card-header-dark d-flex justify-content-between align-items-center">
                <span class="text-success"><i class="fas fa-database me-2"></i>Database Schema</span>
                <button type="button" class="btn btn-sm btn-outline-success rounded-2" onclick="addSchemaRow()">+ Tambah Tabel</button>
            </div>
            <div class="p-4">
                <p class="text-secondary small mb-3">Tambahkan tabel-tabel database yang digunakan dalam project ini.</p>
                <div id="schema-container">
                    @php
                        $schemas = old('database_schema', $detail->database_schema ?? []);
                        if (is_string($schemas)) $schemas = json_decode($schemas, true) ?? [];
                    @endphp
                    @forelse($schemas as $i => $schema)
                    <div class="schema-row" id="schema-{{ $i }}">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <input type="text" name="database_schema[{{ $i }}][table]" class="form-control" placeholder="Nama tabel" value="{{ $schema['table'] ?? '' }}">
                            </div>
                            <div class="col-md-7">
                                <input type="text" name="database_schema[{{ $i }}][columns]" class="form-control" placeholder="Kolom: id, name, email, created_at, ..." value="{{ $schema['columns'] ?? '' }}">
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-outline-danger admin-remove-row" onclick="removeRow('schema-{{ $i }}')" aria-label="Hapus tabel database"><i class="fas fa-trash" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="schema-row" id="schema-0">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <input type="text" name="database_schema[0][table]" class="form-control" placeholder="Nama tabel">
                            </div>
                            <div class="col-md-7">
                                <input type="text" name="database_schema[0][columns]" class="form-control" placeholder="Kolom: id, name, email, created_at, ...">
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-outline-danger admin-remove-row" onclick="removeRow('schema-0')" aria-label="Hapus tabel database"><i class="fas fa-trash" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card-custom">
            <div class="card-header-dark d-flex justify-content-between align-items-center">
                <span class="text-warning"><i class="fas fa-code me-2"></i>Code Snippets</span>
                <button type="button" class="btn btn-sm btn-outline-warning rounded-2" onclick="addSnippetRow()">+ Tambah Snippet</button>
            </div>
            <div class="p-4">
                <p class="text-secondary small mb-3">Tambahkan cuplikan kode backend terbaik Anda.</p>
                <div id="snippet-container">
                    @php
                        $snippets = old('code_snippets', $detail->code_snippets ?? []);
                        if (is_string($snippets)) $snippets = json_decode($snippets, true) ?? [];
                    @endphp
                    @forelse($snippets as $j => $snippet)
                    <div class="snippet-row" id="snippet-{{ $j }}">
                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <input type="text" name="code_snippets[{{ $j }}][title]" class="form-control" placeholder="Judul snippet (e.g: Auth Middleware)" value="{{ $snippet['title'] ?? '' }}">
                            </div>
                            <div class="col-md-5">
                                <select name="code_snippets[{{ $j }}][language]" class="form-select">
                                    <option value="php" {{ ($snippet['language'] ?? '') == 'php' ? 'selected' : '' }}>PHP</option>
                                    <option value="javascript" {{ ($snippet['language'] ?? '') == 'javascript' ? 'selected' : '' }}>JavaScript</option>
                                    <option value="sql" {{ ($snippet['language'] ?? '') == 'sql' ? 'selected' : '' }}>SQL</option>
                                    <option value="kotlin" {{ ($snippet['language'] ?? '') == 'kotlin' ? 'selected' : '' }}>Kotlin</option>
                                    <option value="java" {{ ($snippet['language'] ?? '') == 'java' ? 'selected' : '' }}>Java</option>
                                    <option value="html" {{ ($snippet['language'] ?? '') == 'html' ? 'selected' : '' }}>HTML</option>
                                    <option value="css" {{ ($snippet['language'] ?? '') == 'css' ? 'selected' : '' }}>CSS</option>
                                </select>
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-outline-danger admin-remove-row" onclick="removeRow('snippet-{{ $j }}')" aria-label="Hapus code snippet"><i class="fas fa-trash" aria-hidden="true"></i></button>
                            </div>
                        </div>
                        <textarea name="code_snippets[{{ $j }}][code]" class="form-control code-area" rows="6" placeholder="Paste kode di sini...">{{ $snippet['code'] ?? '' }}</textarea>
                    </div>
                    @empty
                    <div class="snippet-row" id="snippet-0">
                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <input type="text" name="code_snippets[0][title]" class="form-control" placeholder="Judul snippet (e.g: Auth Middleware)">
                            </div>
                            <div class="col-md-5">
                                <select name="code_snippets[0][language]" class="form-select">
                                    <option value="php">PHP</option>
                                    <option value="javascript">JavaScript</option>
                                    <option value="sql">SQL</option>
                                    <option value="kotlin">Kotlin</option>
                                    <option value="java">Java</option>
                                    <option value="html">HTML</option>
                                    <option value="css">CSS</option>
                                </select>
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-outline-danger admin-remove-row" onclick="removeRow('snippet-0')" aria-label="Hapus code snippet"><i class="fas fa-trash" aria-hidden="true"></i></button>
                            </div>
                        </div>
                        <textarea name="code_snippets[0][code]" class="form-control code-area" rows="6" placeholder="Paste kode di sini..."></textarea>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card-custom">
            <div class="card-header-dark text-info"><i class="fas fa-cogs me-2"></i>Technical Specs</div>
            <div class="p-4">
                <p class="text-secondary small mb-3">Info teknis tambahan: server, dependencies khusus, dll. (English &amp; Indonesia opsional).</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Technical Specs (English)</label>
                        <textarea name="technical_specs" class="form-control" rows="4" placeholder="- PHP 8.2 + Laravel 12&#10;- PostgreSQL Database">{{ old('technical_specs', $detail->technical_specs ?? '') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Technical Specs (Indonesia - Opsional)</label>
                        <textarea name="technical_specs_id" class="form-control" rows="4" placeholder="- PHP 8.2 + Laravel 12&#10;- Basis Data PostgreSQL">{{ old('technical_specs_id', $detail->technical_specs_id ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 admin-form-actions">
            <button type="submit" class="btn btn-primary px-4 py-2 rounded-3" style="background: var(--primary); border: none;"><i class="fas fa-save me-2"></i>Simpan Technical Details</button>
            <a href="{{ route('admin.coding_projects.index') }}" class="btn btn-outline-light px-4 py-2 rounded-3">Batal</a>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    let schemaCount = {{ max(1, count($schemas ?? [])) }};
    let snippetCount = {{ max(1, count($snippets ?? [])) }};

    function addSchemaRow() {
        const container = document.getElementById('schema-container');
        const div = document.createElement('div');
        div.className = 'schema-row';
        div.id = 'schema-' + schemaCount;
        div.innerHTML = `
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="database_schema[${schemaCount}][table]" class="form-control" placeholder="Nama tabel">
                </div>
                <div class="col-md-7">
                    <input type="text" name="database_schema[${schemaCount}][columns]" class="form-control" placeholder="Kolom: id, name, email, ...">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-outline-danger admin-remove-row" onclick="removeRow('schema-${schemaCount}')" aria-label="Hapus tabel database"><i class="fas fa-trash" aria-hidden="true"></i></button>
                </div>
            </div>`;
        container.appendChild(div);
        schemaCount++;
    }

    function addSnippetRow() {
        const container = document.getElementById('snippet-container');
        const div = document.createElement('div');
        div.className = 'snippet-row';
        div.id = 'snippet-' + snippetCount;
        div.innerHTML = `
            <div class="row g-2 mb-2">
                <div class="col-md-6">
                    <input type="text" name="code_snippets[${snippetCount}][title]" class="form-control" placeholder="Judul snippet">
                </div>
                <div class="col-md-5">
                    <select name="code_snippets[${snippetCount}][language]" class="form-select">
                        <option value="php">PHP</option>
                        <option value="javascript">JavaScript</option>
                        <option value="sql">SQL</option>
                        <option value="kotlin">Kotlin</option>
                        <option value="java">Java</option>
                        <option value="html">HTML</option>
                        <option value="css">CSS</option>
                    </select>
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-outline-danger admin-remove-row" onclick="removeRow('snippet-${snippetCount}')" aria-label="Hapus code snippet"><i class="fas fa-trash" aria-hidden="true"></i></button>
                </div>
            </div>
            <textarea name="code_snippets[${snippetCount}][code]" class="form-control code-area" rows="6" placeholder="Paste kode di sini..."></textarea>`;
        container.appendChild(div);
        snippetCount++;
    }

    function removeRow(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }
</script>
@endpush
