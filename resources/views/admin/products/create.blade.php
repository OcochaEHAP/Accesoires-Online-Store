@extends('layouts.admin')

@section('title', 'Create Product')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>Create Product</h3>

        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="card shadow-sm">

        <div class="card-body">

            <form action="{{ route('products.store') }}" method="POST"  enctype="multipart/form-data">

                @csrf

                <div class="row">

                    <!-- Name -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Product Name

                        </label>

                        <input
                            data-name-input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            required>

                    </div>

                    <!-- SKU -->


<div class="col-12 mb-3">
    <div class="form-check form-switch">
        <input
            class="form-check-input"
            type="checkbox"
            name="has_variants"
            value="1"
            id="hasVariants"
            data-variants-toggle
            {{ old('has_variants') ? 'checked' : '' }}
        >

        <label class="form-check-label" for="hasVariants">
            This product has variants
        </label>
    </div>
</div>

{{-- Simple product fields --}}
<div class="row" data-simple-fields>
    <div class="col-md-4 mb-3">
        <label class="form-label">Cost Price</label>
        <input
            type="number"
            step="0.01"
            min="0"
            name="cost_price"
            class="form-control"
            value="{{ old('cost_price') }}"
        >
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Selling Price</label>
        <input
            type="number"
            step="0.01"
            min="0"
            name="sell_price"
            class="form-control"
            value="{{ old('sell_price') }}"
        >
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Stock</label>
        <input
            type="number"
            min="0"
            name="stock"
            class="form-control"
            value="{{ old('stock', 0) }}"
        >
    </div>
</div>

{{-- Configurable product fields --}}
<div data-variants-section hidden>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Product Options</h5>
                <small class="text-muted">
                    Define options such as Color, Size, Storage, etc.
                </small>
            </div>

            <button type="button" class="btn btn-outline-primary btn-sm" data-add-option>
                <i class="bi bi-plus-lg me-1"></i>
                Add Option
            </button>
        </div>

        <div class="card-body">
            <div data-options-container></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Variants</h5>
                <small class="text-muted">
                    Create the combinations you actually want to sell.
                </small>
            </div>

            <button type="button" class="btn btn-primary btn-sm" data-add-variant>
                <i class="bi bi-plus-lg me-1"></i>
                Add Variant
            </button>
        </div>

        <div class="card-body">
            <div data-variants-container>
                <p class="text-muted mb-0" data-no-variants-message>
                    Define your options first, then add variants.
                </p>
            </div>
        </div>
    </div>
</div>

                            <div class="col-12 mb-3">

                                <label class="form-label">

                                    Description

                                </label>

                                <textarea
                                    name="description"
                                    rows="5"
                                    class="form-control">{{ old('description') }}</textarea>

                            </div>



    </div>

</div>
            {{-- Option template --}}
<template data-option-template>
    <div class="border rounded p-3 mb-3" data-option-row>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <strong>Option</strong>

            <button type="button" class="btn btn-sm btn-outline-danger" data-remove-option>
                <i class="bi bi-trash"></i>
            </button>
        </div>

        <div class="mb-3">
            <label class="form-label">Option Name</label>
            <input
                type="text"
                class="form-control"
                data-option-name
                placeholder="e.g. Color"
                required
            >
        </div>

        <label class="form-label">Values</label>

        <div data-option-values></div>

        <button type="button" class="btn btn-sm btn-outline-secondary mt-2" data-add-value>
            <i class="bi bi-plus-lg me-1"></i>
            Add Value
        </button>
    </div>
</template>

{{-- Option value template --}}
<template data-option-value-template>
    <div class="input-group mb-2" data-option-value-row>
        <input
            type="text"
            class="form-control"
            data-option-value
            placeholder="e.g. Black"
            required
        >

        <button type="button" class="btn btn-outline-danger" data-remove-value>
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
</template>

{{-- Variant template --}}
<template data-variant-template>
    <div class="border rounded p-3 mb-3" data-variant-row>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <strong data-variant-title>Variant</strong>

            <button type="button" class="btn btn-sm btn-outline-danger" data-remove-variant>
                <i class="bi bi-trash"></i>
            </button>
        </div>

        <div class="row g-3 mb-3" data-variant-selections></div>

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Cost Price</label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    class="form-control"
                    data-variant-cost
                    required
                >
            </div>

            <div class="col-md-4">
                <label class="form-label">Selling Price</label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    class="form-control"
                    data-variant-sell
                >
            </div>

            <div class="col-md-4">
                <label class="form-label">Stock</label>
                <input
                    type="number"
                    min="0"
                    class="form-control"
                    data-variant-stock
                    value="0"
                    required
                >
            </div>
        </div>
    </div>
</template>


                    {{-- Images  --}}

                    <hr class="my-4">

                    <h5 class="mb-3">
                        Product Images
                    </h5>

            <div class="mb-3">

                <div
                    id="dropZone"
                    class="border border-2 rounded text-center p-5 bg-light">

                    <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>

                    <h5 class="mt-3">
                        Drag & Drop Images Here
                    </h5>

                    <p class="text-muted">
                        or click the button below
                    </p>

                    <input
                        type="file"
                        name="images[]"
                        id="images"
                        class="d-none"
                        multiple
                        accept="image/*">

                    <button
                        type="button"
                        id="browseBtn"
                        class="btn btn-outline-primary">

                        Choose Images

                    </button>

                </div>

            </div>

            <div id="previewContainer" class="row g-3"></div>


                </div>

                <hr>

                <div class="text-end">

                    <a href="{{ route('products.index') }}"
                       class="btn btn-secondary">

                        Cancel

                    </a>

                    <button class="btn btn-primary">

                        <i class="bi bi-check-lg"></i>

                        Save Product

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


@endsection



@section('scripts')

<script>

document.addEventListener('DOMContentLoaded', () => {
    initProductTypeToggle();
    initProductOptions();
    initProductVariants();
});

let optionCounter = 0;
let valueCounter = 0;
let variantCounter = 0;

const optionsContainer = document.querySelector('[data-options-container]');
const variantsContainer = document.querySelector('[data-variants-container]');

function initProductTypeToggle() {
    const toggle = document.querySelector('[data-variants-toggle]');
    const simpleFields = document.querySelector('[data-simple-fields]');
    const variantsSection = document.querySelector('[data-variants-section]');

    if (!toggle || !simpleFields || !variantsSection) return;

    function applyState() {
        const enabled = toggle.checked;

        simpleFields.hidden = enabled;
        variantsSection.hidden = !enabled;

        simpleFields.querySelectorAll('input').forEach(input => {
            input.disabled = enabled;
        });

        variantsSection.querySelectorAll('input, select').forEach(input => {
            input.disabled = !enabled;
        });

        if (enabled && optionsContainer.children.length === 0) {
            addOption();
        }
    }

    toggle.addEventListener('change', applyState);
    applyState();
}

function initProductOptions() {
    const addButton = document.querySelector('[data-add-option]');

    addButton?.addEventListener('click', addOption);

    optionsContainer.addEventListener('click', event => {
        if (event.target.closest('[data-remove-option]')) {
            event.target.closest('[data-option-row]').remove();
            refreshAllVariantSelections();
        }

        if (event.target.closest('[data-add-value]')) {
            const optionRow = event.target.closest('[data-option-row]');
            addOptionValue(optionRow);
        }

        if (event.target.closest('[data-remove-value]')) {
            const valueRow = event.target.closest('[data-option-value-row]');
            valueRow.remove();
            refreshAllVariantSelections();
        }
    });

    optionsContainer.addEventListener('input', event => {
        if (
            event.target.matches('[data-option-name]') ||
            event.target.matches('[data-option-value]')
        ) {
            refreshAllVariantSelections();
        }
    });
}

function addOption() {
    const template = document.querySelector('[data-option-template]');
    const fragment = template.content.cloneNode(true);

    const optionRow = fragment.querySelector('[data-option-row]');
    const optionIndex = optionCounter++;

    optionRow.dataset.optionIndex = optionIndex;

    const nameInput = optionRow.querySelector('[data-option-name]');
    nameInput.name = `options[${optionIndex}][name]`;

    optionsContainer.appendChild(optionRow);

    addOptionValue(optionRow);
    refreshAllVariantSelections();
}

function addOptionValue(optionRow) {
    const template = document.querySelector('[data-option-value-template]');
    const fragment = template.content.cloneNode(true);

    const valueRow = fragment.querySelector('[data-option-value-row]');
    const optionIndex = optionRow.dataset.optionIndex;
    const valueIndex = optionRow.querySelectorAll('[data-option-value-row]').length;
    const valueKey = `value_${valueCounter++}`;

    const valueInput = valueRow.querySelector('[data-option-value]');

    valueInput.name =
        `options[${optionIndex}][values][${valueIndex}][value]`;

    valueInput.dataset.valueKey = valueKey;

    const hiddenKey = document.createElement('input');
    hiddenKey.type = 'hidden';
    hiddenKey.name =
        `options[${optionIndex}][values][${valueIndex}][key]`;
    hiddenKey.value = valueKey;

    valueRow.appendChild(hiddenKey);

    optionRow.querySelector('[data-option-values]').appendChild(valueRow);

    refreshAllVariantSelections();
}

function initProductVariants() {
    const addButton = document.querySelector('[data-add-variant]');

    addButton?.addEventListener('click', addVariant);

    variantsContainer.addEventListener('click', event => {
        if (event.target.closest('[data-remove-variant]')) {
            event.target.closest('[data-variant-row]').remove();
            updateVariantMessage();
        }
    });

    variantsContainer.addEventListener('change', event => {
        if (event.target.matches('[data-option-select]')) {
            updateVariantTitle(event.target.closest('[data-variant-row]'));
        }
    });
}

function addVariant() {
    const optionRows = [...optionsContainer.querySelectorAll('[data-option-row]')];

    if (optionRows.length === 0) {
        alert('Add at least one product option first.');
        return;
    }

    const hasEmptyOption = optionRows.some(option =>
        option.querySelectorAll('[data-option-value-row]').length === 0
    );

    if (hasEmptyOption) {
        alert('Add at least one value to every product option.');
        return;
    }

    const template = document.querySelector('[data-variant-template]');
    const fragment = template.content.cloneNode(true);

    const variantRow = fragment.querySelector('[data-variant-row]');
    const variantIndex = variantCounter++;

    variantRow.dataset.variantIndex = variantIndex;

    variantRow.querySelector('[data-variant-cost]').name =
        `variants[${variantIndex}][cost_price]`;

    variantRow.querySelector('[data-variant-sell]').name =
        `variants[${variantIndex}][sell_price]`;

    variantRow.querySelector('[data-variant-stock]').name =
        `variants[${variantIndex}][stock]`;

    variantsContainer.appendChild(variantRow);

    renderVariantSelections(variantRow);
    updateVariantMessage();
}

function refreshAllVariantSelections() {
    variantsContainer.querySelectorAll('[data-variant-row]').forEach(row => {
        renderVariantSelections(row);
    });
}

function renderVariantSelections(variantRow) {
    const selectionContainer = variantRow.querySelector('[data-variant-selections]');
    const variantIndex = variantRow.dataset.variantIndex;

    // Preserve existing selections where the same values still exist.
    const previousSelections = {};

    selectionContainer.querySelectorAll('[data-option-select]').forEach(select => {
        previousSelections[select.dataset.optionIndex] = select.value;
    });

    selectionContainer.innerHTML = '';

    const optionRows = [...optionsContainer.querySelectorAll('[data-option-row]')];

    optionRows.forEach(optionRow => {
        const optionIndex = optionRow.dataset.optionIndex;
        const optionName = optionRow.querySelector('[data-option-name]').value.trim();

        const values = [...optionRow.querySelectorAll('[data-option-value-row]')]
            .map(row => row.querySelector('[data-option-value]'))
            .filter(input => input.value.trim() !== '');

        const column = document.createElement('div');
        column.className = 'col-md-6';

        const label = document.createElement('label');
        label.className = 'form-label';
        label.textContent = optionName || `Option ${Number(optionIndex) + 1}`;

        const select = document.createElement('select');
        select.className = 'form-select';
        select.required = true;
        select.dataset.optionSelect = '';
        select.dataset.optionIndex = optionIndex;
        select.name = `variants[${variantIndex}][option_values][]`;

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = `Select ${optionName || 'value'}`;
        placeholder.disabled = true;
        placeholder.selected = true;

        select.appendChild(placeholder);

        values.forEach(input => {
            const option = document.createElement('option');
            option.value = input.dataset.valueKey;
            option.textContent = input.value.trim();

            if (previousSelections[optionIndex] === option.value) {
                option.selected = true;
                placeholder.selected = false;
            }

            select.appendChild(option);
        });

        column.appendChild(label);
        column.appendChild(select);
        selectionContainer.appendChild(column);
    });

    updateVariantTitle(variantRow);
}

function updateVariantTitle(variantRow) {
    const selectedValues = [...variantRow.querySelectorAll('[data-option-select]')]
        .map(select => select.selectedOptions[0]?.textContent)
        .filter(value => value && !value.startsWith('Select '));

    const title = variantRow.querySelector('[data-variant-title]');

    title.textContent = selectedValues.length
        ? selectedValues.join(' / ')
        : 'New Variant';
}

function updateVariantMessage() {
    const message = document.querySelector('[data-no-variants-message]');

    if (message) {
        message.hidden = variantsContainer.querySelectorAll('[data-variant-row]').length > 0;
    }
}








const browseBtn = document.getElementById('browseBtn');
const input = document.getElementById('images');
const preview = document.getElementById('previewContainer');

browseBtn.addEventListener('click', () => input.click());

input.addEventListener('change', function () {

    preview.innerHTML = '';

    Array.from(this.files).forEach(file => {

        const reader = new FileReader();

        reader.onload = function (e) {

            const col = document.createElement('div');
            col.className = 'col-md-3';

            col.innerHTML = `
                <div class="card h-100">
                    <img
                        src="${e.target.result}"
                        class="card-img-top"
                        style="height:180px;object-fit:cover;">

                    <div class="card-body text-center">
                        <small class="text-truncate d-block">${file.name}</small>
                    </div>
                </div>
            `;

            preview.appendChild(col);

        };

        reader.readAsDataURL(file);

    });

});
</script>

@endsection
