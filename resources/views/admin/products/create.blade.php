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
{{--

                    <input data-slug-input
                    type="text"
                    name="slug"
                    hidden> --}}


                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            SKU

                        </label>

                        <input
                            type="text"
                            name="sku"
                            class="form-control"
                            value="{{ old('sku') }}">

                    </div>

                    {{-- <div class="col-md-6 mb-3 form-chek form-switch" style="padding-left: 1.5rem !important" data-variants-toggle>
                        <div class="form-check form-switch">
                        <input data-variants-section class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
                        <label class="form-check-label" for="flexSwitchCheckDefault">Variants</label>
                        </div>
                    </div> --}}

                    <div class="col-md-3 mb-3">

                        <div class="form-check form-switch">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="has_variants"
                                value="1"
                                data-variants-toggle
                            >

                            <label class="form-check-label">

                                Variants

                            </label>

                        </div>

                    </div>


                        <div data-simple-fields>
                            <!-- Cost Price -->
                            <div  class="col-md-6 mb-3">

                                <label class="form-label">

                                    Cost Price

                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="cost_price"
                                    class="form-control"
                                    value="{{ old('cost_price') }}"
                                    required>

                            </div>

                            <!-- Sell Price -->

                            <div  class="col-md-6 mb-3">

                                <label class="form-label">

                                    Sell Price

                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="sell_price"
                                    class="form-control"
                                    value="{{ old('sell_price') }}"
                                    required>

                            </div>

                            <!-- Stock -->

                            <div  class="col-md-6 mb-3">

                                <label class="form-label">

                                    Stock

                                </label>

                                <input
                                    type="number"
                                    name="stock"
                                    class="form-control"
                                    value="{{ old('stock',0) }}"
                                    required>

                            </div>

                            <!-- Description -->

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

                        <div data-variants-section hidden>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Product Variants
            </h5>

            <button
                type="button"
                class="btn btn-primary btn-sm"
                data-add-variant>

                <i class="bi bi-plus-lg me-1"></i>
                Add Variant

            </button>

        </div>

        <div class="card-body">

            <div data-variants-container></div>

        </div>

    </div>

</div>
                        {{-- variant row template --}}

                    <template data-variant-row-template>

<div class="card shadow-sm mb-3 border-0" data-variant-row>
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">
                <i class="bi bi-box-seam me-2"></i>
                Variant
            </h6>

            <button
                type="button"
                class="btn btn-sm btn-outline-danger"
                data-remove-variant>
                <i class="bi bi-trash"></i>
            </button>
        </div>

        <div class="row g-3">

            <!-- Variant Name -->
            <div class="col-md-6">
                <label class="form-label">
                    Variant Name
                </label>

                <input
                    type="text"
                    name="variants[__INDEX__][name]"
                    class="form-control"
                    placeholder="e.g. Black / 256GB">
            </div>

            <!-- Cost Price -->
            <div class="col-md-2">
                <label class="form-label">
                    Cost
                </label>

                <div class="input-group">
                    <span class="input-group-text">$</span>

                    <input
                        type="number"
                        step="0.01"
                        name="variants[__INDEX__][cost_price]"
                        class="form-control"
                        placeholder="0.00">
                </div>
            </div>

            <!-- Sale Price -->
            <div class="col-md-2">
                <label class="form-label">
                    Sale
                </label>

                <div class="input-group">
                    <span class="input-group-text">$</span>

                    <input
                        type="number"
                        step="0.01"
                        name="variants[__INDEX__][sell_price]"
                        class="form-control"
                        placeholder="0.00">
                </div>
            </div>

            <!-- Stock -->
            <div class="col-md-2">
                <label class="form-label">
                    Stock
                </label>

                <input
                    type="number"
                    name="variants[__INDEX__][stock]"
                    class="form-control"
                    placeholder="0">
            </div>

            <!-- Available -->
            <div class="col-12">

                <div class="form-check form-switch">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="variants[__INDEX__][available]"
                        value="1"
                        checked>

                    <label class="form-check-label">
                        Available
                    </label>

                </div>

            </div>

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

                    <!-- Featured -->

                    {{-- <div class="col-md-3 mb-3">

                        <div class="form-check form-switch">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="is_featured"
                                value="1">

                            <label class="form-check-label">

                                Featured

                            </label>

                        </div>

                    </div> --}}

                    <!-- Active -->

                    {{-- <div class="col-md-3 mb-3">

                        <div class="form-check form-switch">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="is_active"
                                value="1"
                                checked>

                            <label class="form-check-label">

                                Active

                            </label>

                        </div>

                    </div> --}}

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
//   initSlugGeneration();
  initVariantsToggle();
  initVariantRows();
//   initCoverImagePreview();
//   initGalleryPreview();
});

/* ------------------------------------------------------------------ */
/* 1. Auto-slug generation                                             */
/* ------------------------------------------------------------------ */
// function initSlugGeneration() {
//   const nameInput = document.querySelector('[data-name-input]');
//   const slugInput = document.querySelector('[data-slug-input]');

//   if (!nameInput || !slugInput) return;

//   // Only auto-fill the slug while the user hasn't manually typed in it.
//   let slugManuallyEdited = false;

//   slugInput.addEventListener('input', () => {
//     slugManuallyEdited = true;
//   });

//   nameInput.addEventListener('input', () => {
//     if (slugManuallyEdited) return;
//     slugInput.value = slugify(nameInput.value);
//   });
// }

// function slugify(text) {
//   return text
//     .toString()
//     .trim()
//     .toLowerCase()
//     .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // strip accents
//     .replace(/[^a-z0-9\s-]/g, '')
//     .replace(/\s+/g, '-')
//     .replace(/-+/g, '-')
//     .replace(/^-|-$/g, '');
// }


/* ------------------------------------------------------------------ */
/* 2. "Has variants" toggle                                            */
/* ------------------------------------------------------------------ */
function initVariantsToggle() {
  const toggle = document.querySelector('[data-variants-toggle]');
  const simpleFields = document.querySelector('[data-simple-fields]');
  const variantsSection = document.querySelector('[data-variants-section]');

  if (!toggle || !simpleFields || !variantsSection) return;

  const applyState = (hasVariants) => {
    simpleFields.hidden = hasVariants;
    variantsSection.hidden = !hasVariants;

    // Disable (not just hide) fields in the inactive section so they
    // never get submitted with the form.
    toggleFieldset(simpleFields, !hasVariants);
    toggleFieldset(variantsSection, hasVariants);

    // Always keep at least one variant row present once variants mode is on.
    if (hasVariants && getVariantRows().length === 0) {
      addVariantRow();
    }
  };

  toggle.addEventListener('change', () => applyState(toggle.checked));

  // Set initial state on page load (handles old input on validation errors).
  applyState(toggle.checked);
}

function toggleFieldset(container, enabled) {
  container.querySelectorAll('input, select, textarea').forEach((el) => {
    el.disabled = !enabled;
  });
}

/* ------------------------------------------------------------------ */
/* 3. Variant rows: add / remove                                       */
/* ------------------------------------------------------------------ */
let variantRowCounter = 0;

function initVariantRows() {
  const addBtn = document.querySelector('[data-add-variant]');
  const container = document.querySelector('[data-variants-container]');

  if (!addBtn || !container) return;

  // Seed the counter above any rows already rendered server-side
  // (e.g. re-showing the form after a validation error with old input).
  variantRowCounter = getVariantRows().length;

  addBtn.addEventListener('click', () => addVariantRow());

  // Event delegation so remove buttons work on rows added later too.
  container.addEventListener('click', (e) => {
    const removeBtn = e.target.closest('[data-remove-variant]');
    if (!removeBtn) return;

    const rows = getVariantRows();
    if (rows.length <= 1) {
      // Keep at least one row while variants mode is active.
      alert('You need at least one variant. Turn off "Has variants" if you want a single product without options.');
      return;
    }

    removeBtn.closest('[data-variant-row]').remove();
  });
}

function addVariantRow() {
  const template = document.querySelector('[data-variant-row-template]');
  const container = document.querySelector('[data-variants-container]');
  if (!template || !container) return;

  const index = variantRowCounter++;
  const html = template.innerHTML.replaceAll('__INDEX__', index);

  const wrapper = document.createElement('div');
  wrapper.innerHTML = html.trim();
  const row = wrapper.firstElementChild;
  row.setAttribute('data-variant-row', '');

  container.appendChild(row);
  wireVariantRowValidation(row);
}

function getVariantRows() {
  return Array.from(document.querySelectorAll('[data-variant-row]'));
}


/* ------------------------------------------------------------------ */
/* Sale price validation per row (sale price must be < price)         */
/* ------------------------------------------------------------------ */
function wireVariantRowValidation(row) {
  const price = row.querySelector('[data-variant-price]');
  const salePrice = row.querySelector('[data-variant-sale-price]');
  if (!price || !salePrice) return;

  const validate = () => {
    const priceVal = parseFloat(price.value);
    const saleVal = parseFloat(salePrice.value);

    if (!isNaN(saleVal) && !isNaN(priceVal) && saleVal >= priceVal) {
      salePrice.setCustomValidity('Sale price must be lower than the regular price.');
    } else {
      salePrice.setCustomValidity('');
    }
    salePrice.reportValidity();
  };

  price.addEventListener('input', validate);
  salePrice.addEventListener('input', validate);
}

// Wire validation for any rows already in the DOM on page load
// (e.g. old input re-rendered after a failed validation submit).
getVariantRows().forEach(wireVariantRowValidation);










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
