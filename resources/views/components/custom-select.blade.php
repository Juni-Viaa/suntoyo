@props(['name', 'options' => [], 'value' => '', 'label' => ''])

<div class="custom-select-wrapper">
    <input type="hidden" name="{{ $name }}" class="select-input" value="{{ $value }}">
    <div class="custom-select" data-select-name="{{ $name }}">
        <button type="button" class="select-trigger" aria-haspopup="listbox">
            <span class="select-label">{{ $label ?: ($options[$value] ?? 'Pilih...') }}</span>
            <svg class="select-arrow" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round"/></svg>
        </button>
        <div class="select-menu" role="listbox">
            @foreach ($options as $optValue => $optLabel)
                <button type="button" class="select-option {{ $optValue === $value ? 'selected' : '' }}" data-value="{{ $optValue }}" role="option" aria-selected="{{ $optValue === $value ? 'true' : 'false' }}">
                    {{ $optLabel }}
                </button>
            @endforeach
        </div>
    </div>
</div>

<style>
.custom-select-wrapper {
    position: relative;
}

.custom-select {
    position: relative;
    width: 100%;
}

.select-trigger {
    width: 100%;
    height: 38px;
    border: 1px solid rgba(255,255,255,.92);
    background: rgba(255,255,255,.62);
    backdrop-filter: blur(18px);
    border-radius: 31px;
    box-shadow: 0 9px 22px rgba(111,55,77,.07);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 16px;
    gap: 10px;
    cursor: pointer;
    color: var(--ink);
    font-size: 12px;
    font-family: inherit;
    transition: .2s;
    border: none;
}

.select-trigger:hover {
    background: rgba(255,255,255,.75);
}

.select-trigger.open {
    border-radius: 31px 31px 0 0;
    background: rgba(255,255,255,.75);
}

.select-arrow {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    color: var(--muted);
    transition: transform .2s;
}

.select-trigger.open .select-arrow {
    transform: rotate(180deg);
}

.select-menu {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: rgba(255,255,255,.75);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,.92);
    border-top: none;
    border-radius: 0 0 31px 31px;
    box-shadow: 0 9px 22px rgba(111,55,77,.07);
    display: none;
    flex-direction: column;
    max-height: 200px;
    overflow-y: auto;
    z-index: 10;
}

.select-menu.open {
    display: flex;
}

.select-option {
    padding: 11px 16px;
    text-align: left;
    background: transparent;
    border: none;
    cursor: pointer;
    color: var(--ink);
    font-size: 12px;
    font-family: inherit;
    transition: .15s;
    border-bottom: 1px solid rgba(255,255,255,.5);
}

.select-option:last-child {
    border-bottom: none;
}

.select-option:hover {
    background: rgba(227,6,19,.08);
    color: var(--red);
}

.select-option.selected {
    background: linear-gradient(110deg,#f13b50,var(--red));
    color: white;
}

.select-option.selected:hover {
    background: linear-gradient(110deg,#f13b50,var(--red));
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectName = "{{ $name }}";
    const wrapper = document.querySelector('[data-select-name="' + selectName + '"]');
    const trigger = wrapper.querySelector('.select-trigger');
    const menu = wrapper.querySelector('.select-menu');
    const options = wrapper.querySelectorAll('.select-option');
    const hidden = document.querySelector('input[name="' + selectName + '"]');

    trigger.addEventListener('click', function(e) {
        e.stopPropagation();
        trigger.classList.toggle('open');
        menu.classList.toggle('open');
    });

    options.forEach(option => {
        option.addEventListener('click', function(e) {
            e.preventDefault();
            const value = this.dataset.value;
            hidden.value = value;
            
            options.forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
            
            trigger.querySelector('.select-label').textContent = this.textContent;
            trigger.classList.remove('open');
            menu.classList.remove('open');
            
            // Trigger change event for AJAX handling
            hidden.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    document.addEventListener('click', function() {
        trigger.classList.remove('open');
        menu.classList.remove('open');
    });
});
</script>
