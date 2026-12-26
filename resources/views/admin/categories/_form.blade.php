@if ($errors->any())
    <div class="item-form-errors" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $action }}" class="category-form">
    @csrf
    @isset($category)
        @method('PUT')
    @endisset

    <div class="item-field">
        <label for="name">Nama Kategori <span class="req">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}" maxlength="100" placeholder="Nama kategori" required>
    </div>

    <div class="item-field">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" maxlength="500" placeholder="Deskripsi singkat kategori...">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <div class="item-form-actions">
        <button type="submit" class="primary">{{ $submitLabel }}</button>
        <a href="{{ route('admin.categories.index') }}" class="item-cancel">Batal</a>
    </div>
</form>

<style>
.item-form{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}
.item-form-errors{margin-bottom:16px;padding:12px 16px;border:1px solid rgba(254,226,226,.35);border-radius:16px;background:rgba(254,226,226,.55);color:#dc2626;font-size:11px;font-weight:650}
.item-form-errors ul{margin:0;padding-left:18px}
.item-field{display:grid;gap:7px;margin-bottom:12px}
.item-field>label:first-child{font-size:11px;font-weight:750;color:#34343d}
.req{color:var(--red)}
.item-field input[type="text"],
.item-field textarea{width:100%;border:1px solid rgba(255,255,255,.92);border-radius:13px;background:rgba(255,255,255,.72);box-shadow:0 6px 16px rgba(111,55,77,.06);padding:0 14px;height:40px;font:inherit;font-size:12px;color:var(--ink);outline:0;transition:.2s}
.item-field input::placeholder,
.item-field textarea::placeholder{color:#9a9ba6}
.item-field input:focus,
.item-field textarea:focus{background:rgba(255,255,255,.92);border-color:rgba(227,6,19,.35);box-shadow:0 6px 18px rgba(227,6,19,.12)}
.item-field textarea{height:auto;padding:11px 14px;resize:vertical;line-height:1.5}
.item-form-actions{display:flex;align-items:center;gap:12px;padding-top:4px}
.item-cancel{font-size:12px;font-weight:700;color:var(--muted);text-decoration:none}
.item-cancel:hover{color:var(--red)}
.primary{height:44px;width:100%;border:0;border-radius:16px;padding:0 20px;background:linear-gradient(110deg,#f13b50,var(--red-dark));color:#fff;font-size:13px;font-weight:750;box-shadow:0 11px 22px rgba(210,17,43,.16);cursor:pointer;transition:.2s}
.primary:hover{filter:brightness(1.04);transform:translateY(-1px)}
.item-cancel{font-size:12px;font-weight:700;color:var(--muted);text-decoration:none}
.item-cancel:hover{color:var(--red)}
</style>

@push('scripts')
<script>
    document.querySelectorAll('.item-field input, .item-field textarea').forEach(el => {
        el.addEventListener('focus', () => el.parentElement.classList.add('focused'));
        el.addEventListener('blur', () => el.parentElement.classList.remove('focused'));
    });
</script>
@endpush
