@extends('layouts.public')

@section('content')
<style>
    .production-shell { max-width: 1080px; }
    .production-kicker { color: #177245; font-size: .75rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .production-title { color: #17231d; font-weight: 800; letter-spacing: -.03em; }
    .production-panel { background: #fff; border: 1px solid #dce8e0; border-radius: 18px; box-shadow: 0 14px 35px rgba(21,55,36,.08); }
    .production-icon { align-items: center; background: #dff3e7; border-radius: 12px; color: #177245; display: inline-flex; height: 42px; justify-content: center; width: 42px; }
    .production-input { border: 1px solid #cbd9cf; border-radius: 10px; min-height: 48px; }
    .production-input:focus { border-color: #177245; box-shadow: 0 0 0 .2rem rgba(23,114,69,.14); }
    .production-list-item { border-bottom: 1px solid #e7eee9; padding: 1rem 0; }
    .production-list-item:last-child { border-bottom: 0; }
</style>

<div class="container production-shell py-4 py-lg-5">
    <div class="align-items-center d-flex justify-content-between mb-4">
        <div>
            <div class="production-kicker mb-2">Product catalogue</div>
            <h1 class="h2 production-title mb-1">Manage product sizes</h1>
            <p class="mb-0 text-muted">Configure the dimensions used when recording production.</p>
        </div>
        <a href="{{ route('production.dashboard') }}" class="btn btn-outline-dark">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
    @endif

    <div class="production-panel p-4">
        <div class="row g-4 align-items-end">
            <div class="col-lg-5">
                <label for="product_type" class="form-label fw-semibold">Select product</label>
                <select id="product_type" class="form-select production-input">
                    <option value="">Choose a product</option>
                    @foreach($productTypes as $type)
                        <option value="{{ $type->id }}">{{ ucfirst($type->name) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-lg-7" id="sizesSection" style="display:none;">
                <form method="POST" action="{{ route('production.sizes.store') }}" class="row g-2">
                    @csrf
                    <input type="hidden" name="product_type_id" id="selected_type_id">
                    <div class="col-sm">
                        <label for="size" class="visually-hidden">Size or dimension</label>
                        <input type="text" id="size" name="size" class="form-control production-input"
                               placeholder="Size or dimension, e.g. 12x12" required>
                    </div>
                    <div class="col-sm-auto">
                        <button class="btn btn-success h-100 px-3"><i class="bi bi-plus-lg me-1"></i> Add size</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="border-top mt-4 pt-3" id="sizesList" style="display:none;"></div>
    </div>
</div>

<script>
document.getElementById('product_type').addEventListener('change', function() {
    const typeId = this.value;
    const sizesSection = document.getElementById('sizesSection');
    const sizesList = document.getElementById('sizesList');
    const typeInput = document.getElementById('selected_type_id');

    if (!typeId) {
        sizesSection.style.display = 'none';
        sizesList.style.display = 'none';
        sizesList.innerHTML = '';
        typeInput.value = '';
        return;
    }

    typeInput.value = typeId;
    sizesSection.style.display = 'block';
    sizesList.style.display = 'block';

    fetch(`/production/sizes/load/${typeId}`)
        .then(res => res.json())
        .then(data => {
            sizesList.replaceChildren();
            if (data.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'py-3 text-muted';
                empty.textContent = 'No sizes added yet.';
                sizesList.append(empty);
            } else {
                data.forEach(size => {
                    const item = document.createElement('div');
                    item.className = 'align-items-center d-flex justify-content-between production-list-item';
                    const label = document.createElement('strong');
                    label.textContent = size.size;
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/production/sizes/${encodeURIComponent(size.id)}`;
                    form.className = 'd-inline';
                    form.onsubmit = () => confirm('Delete this size?');
                    const token = document.createElement('input');
                    token.type = 'hidden';
                    token.name = '_token';
                    token.value = document.querySelector('meta[name="csrf-token"]').content;
                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'DELETE';
                    const button = document.createElement('button');
                    button.type = 'submit';
                    button.className = 'btn btn-sm btn-outline-danger';
                    button.textContent = 'Delete';
                    form.append(token, method, button);
                    item.append(label, form);
                    sizesList.append(item);
                });
            }
        });
});
</script>
@endsection
