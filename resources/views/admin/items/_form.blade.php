@if ($errors->any())
    <div class="item-form-errors" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="item-form">
    @csrf
    @isset($item)
        @method('PUT')
    @endisset

    <div class="item-form-grid">
        <div class="item-field">
            <label for="name">Nama <span class="req">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $item->name ?? '') }}" maxlength="100" placeholder="Nama produk" required>
        </div>

        <div class="item-field">
            <label for="category_id">Kategori <span class="req">*</span></label>
            <div class="item-select">
                <div class="select-spinner"></div>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id ?? '') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <div class="select-arrow"></div>
            </div>
        </div>

        <div class="item-field">
            <label for="brand">Merek <span class="req">*</span></label>
            <input type="text" id="brand" name="brand" value="{{ old('brand', $item->brand ?? '') }}" maxlength="50" placeholder="Merek produk" required>
        </div>

        <div class="item-field">
            <label for="type">Tipe / Model <span class="req">*</span></label>
            <input type="text" id="type" name="type" value="{{ old('type', $item->type ?? '') }}" maxlength="50" placeholder="Tipe atau model" required>
        </div>
    </div>

    <div class="item-field">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" maxlength="500" placeholder="Deskripsi singkat produk...">{{ old('description', $item->description ?? '') }}</textarea>
    </div>

    <div class="item-field">
        <label for="specification">Spesifikasi</label>
        <textarea id="specification" name="specification" rows="3" placeholder="Ketik spesifikasi produk...">{{ old('specification', isset($item) && $item->specification ? $item->specification : '') }}</textarea>
    </div>

    <div class="item-form-bottom">
        <div class="item-field">
            <label for="image">Gambar (jpg, png, max 2MB)</label>
            <label for="image" class="item-file">
                <svg viewBox="0 0 24 24"><path d="M12 16V4m0 0-4 4m4-4 4 4"/><path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                <span class="item-file-text">Pilih gambar produk</span>
            </label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png" class="sr-only">
            @isset($item)
                @if ($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="item-preview" id="image-preview">
                @else
                    <img src="" alt="Preview" class="item-preview hidden" id="image-preview">
                @endif
            @else
                <img src="" alt="Preview" class="item-preview hidden" id="image-preview">
            @endisset
        </div>

        <label class="item-active" for="is_active">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
            <span>
                <strong>Status Aktif</strong>
                <small>Tampilkan produk di katalog</small>
            </span>
        </label>
    </div>

    <div class="item-form-actions">
        <button type="submit" class="primary">{{ $submitLabel }}</button>
        <a href="{{ route('dashboard') }}" class="item-cancel">Batal</a>
    </div>
</form>

<style>
.glass-form{border:1px solid rgba(255,255,255,.92);border-radius:27px;background:rgba(255,255,255,.62);box-shadow:0 14px 28px rgba(90,45,66,.10),inset 0 1px 0 #fff;backdrop-filter:blur(18px);padding:24px 26px}
.item-form{display:grid;gap:16px;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}
.item-form-errors{margin-bottom:16px;padding:12px 16px;border:1px solid rgba(239,68,68,.25);border-radius:16px;background:rgba(254,226,226,.55);color:#991b1b;font-size:11px;font-weight:650}
.item-form-errors ul{margin:0;padding-left:18px}
.item-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 16px}
.item-field{display:grid;gap:7px;min-width:0}
.item-field>label:first-child{font-size:11px;font-weight:750;color:#34343d}
.req{color:var(--red)}
.item-field input[type="text"]{width:100%;border:1px solid rgba(255,255,255,.92);border-radius:13px;background:rgba(255,255,255,.72);box-shadow:0 6px 16px rgba(111,55,77,.06);padding:0 14px;height:40px;font:inherit;font-size:12px;color:var(--ink);outline:0;transition:.2s}
.item-field input:focus{background:rgba(255,255,255,.92);border-color:rgba(227,6,19,.35);box-shadow:0 6px 18px rgba(227,6,19,.12)}
.item-select{position:relative;width:100%}
.item-select select{width:100%;border:1px solid rgba(255,255,255,.92);border-radius:13px;background:rgba(255,255,255,.72);box-shadow:0 6px 16px rgba(111,55,77,.06);padding:0 14px;height:40px;font:inherit;font-size:12px;color:#17171d;outline:0;cursor:pointer}
.item-select:after{content:"";position:absolute;right:15px;top:17px;width:7px;height:7px;border-right:2px solid var(--muted);border-bottom:2px solid var(--muted);transform:rotate(45deg);pointer-events:none}
.item-field textarea{width:100%;border:1px solid rgba(255,255,255,.92);border-radius:13px;background:rgba(255,255,255,.72);box-shadow:0 6px 16px rgba(111,55,77,.06);padding:11px 14px;height:auto;resize:vertical;line-height:1.5;font-size:13px;color:#17171d;outline:0;transition:.2s}
.item-field textarea::placeholder{color:#9a9ba6}
.item-field textarea:focus{background:rgba(255,255,255,.92);border-color:rgba(227,6,19,.35);box-shadow:0 6px 18px rgba(227,6,19,.12)}
.item-form-bottom{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:16px;align-items:start}
.item-form-actions{display:flex;align-items:center;gap:16px;padding-top:6px}
.item-cancel{font-size:12px;font-weight:700;color:var(--muted);text-decoration:none}
.item-cancel:hover{color:var(--red)}
.primary{height:38px;border:0;border-radius:13px;padding:0 16px;background:linear-gradient(110deg,#f13b50,var(--red-dark));color:#fff;font-size:11px;font-weight:750;box-shadow:0 8px 16px rgba(210,17,43,.14);cursor:pointer;display:inline-block;transition:.2s}
.primary:hover{filter:brightness(1.04);transform:translateY(-1px)}
.item-file{display:flex;align-items:center;gap:10px;height:40px;padding:0 14px;border:1px dashed rgba(227,6,19,.35);border-radius:13px;background:rgba(255,255,255,.55);cursor:pointer;transition:.2s;font-size:12px;font-weight:650;color:var(--red)}
.item-file:hover{background:rgba(255,255,255,.85)}
.item-file svg{width:17px;height:17px;flex:none;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.item-preview{width:96px;height:96px;object-fit:contain;margin-top:10px;border:1px solid rgba(255,255,255,.92);border-radius:13px;background:rgba(255,255,255,.65)}
.item-active{display:flex;align-items:center;gap:11px;padding:10px 14px;border:1px solid rgba(255,255,255,.92);border-radius:13px;background:rgba(255,255,255,.55);cursor:pointer;height:40px}
.item-active input{width:16px;height:16px;accent-color:var(--red);cursor:pointer;flex:none}
.item-active span{display:flex;flex-direction:column;line-height:1.25}
.item-active strong{font-size:12px;font-weight:750;color:#17171d}
.item-active small{font-size:10px;color:var(--muted)}
.tinymce-container{min-height:150px}
.tinymce-embedded{min-height:150px;box-sizing:border-box;outline:0;font-size:13px;color:#17171d;line-height:1.6}
#specification{display:none}
@media(max-width:720px){.glass-form{padding:18px;border-radius:23px}.item-form-grid,.item-form-bottom{grid-template-columns:1fr}}
</style>

@push('scripts')
<script>
tinymce.init({
    selector: '#specification',
    api_key: 'ihq1lmzs0fle99t5oa92322p45od1vaiwsec9sb53x6cinn8',
    menubar: false,
    plugins: 'lists link image table code help wordcount',
    toolbar: 'undo redo | formatselect | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | removeformat',
    content_style: 'body { font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif; color:#17171d; font-size:13px; line-height:1.6; }',
    content_class: 'tinymce-embedded',
    placeholder: 'Ketik spesifikasi produk...',
    min_height: 150
});
document.getElementById('image').addEventListener('change', function (e) {
    const preview = document.getElementById('image-preview');
    if (e.target.files && e.target.files[0]) {
        preview.src = URL.createObjectURL(e.target.files[0]);
        preview.classList.remove('hidden');
        document.querySelector('.item-file-text').textContent = e.target.files[0].name;
    }
});
</script>
@endpush