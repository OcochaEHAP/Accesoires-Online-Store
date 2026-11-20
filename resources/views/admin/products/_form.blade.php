@php
    $isEdit = $mode === 'edit';

    $existingOptions = $isEdit
        ? $product->options
            ->map(
                fn($option) => [
                    'name' => $option->name,
                    'values' => $option->values
                        ->map(
                            fn($value) => [
                                'value' => $value->value,
                            ],
                        )
                        ->values()
                        ->all(),
                ],
            )
            ->values()
            ->all()
        : [];

    $formOptions = old('options', $existingOptions);

    $hasOptions = old('has_options', $isEdit ? $product->has_options : false);
@endphp

<style>
    .product-page {
        max-width: 1150px;
        margin: 0 auto;
    }

    .product-page .page-title {
        font-weight: 700;
        letter-spacing: -0.6px;
    }

    .product-card {
        border: 1px solid #e9edf2;
        border-radius: 14px;
        box-shadow: 0 3px 15px rgba(20, 30, 50, .035);
    }

    .product-card .card-header {
        background: transparent;
        border-bottom: 1px solid #edf0f4;
        padding: 20px 22px;
    }

    .product-card .card-body {
        padding: 22px;
    }

    .product-card .form-control,
    .product-card .form-select {
        border-color: #dfe4ea;
        border-radius: 9px;
        padding: 11px 13px;
    }

    .product-card .form-control:focus,
    .product-card .form-select:focus {
        border-color: #6478e8;
        box-shadow: 0 0 0 3px rgba(100, 120, 232, .12);
    }

    .field-label {
        font-size: .875rem;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .muted-help {
        color: #8a94a3;
        font-size: .8rem;
        margin-top: 6px;
    }

    .option-card {
        background: #fafbfc;
        border: 1px solid #e9edf2;
        border-radius: 11px;
        padding: 17px;
        margin-bottom: 14px;
    }

    .option-value-row {
        display: flex;
        gap: 9px;
        margin-bottom: 9px;
    }

    .image-preview {
        width: 100%;
        height: 145px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid #e9edf2;
    }

    .upload-area {
        border: 2px dashed #dce2eb;
        border-radius: 12px;
        padding: 30px 15px;
        text-align: center;
        cursor: pointer;
        transition: .2s;
    }

    .upload-area:hover {
        border-color: #6478e8;
        background: #f8f9ff;
    }

    .save-bar {
        position: sticky;
        bottom: 12px;
        z-index: 10;
        background: rgba(255, 255, 255, .96);
        backdrop-filter: blur(10px);
        border: 1px solid #e9edf2;
        border-radius: 12px;
        padding: 13px 17px;
        box-shadow: 0 5px 25px rgba(20, 30, 50, .08);
    }
</style>

<div class="container-fluid product-page py-3">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="text-muted small mb-1">
                Catalog / Products / {{ $isEdit ? 'Edit' : 'Create' }}
            </div>

            <h3 class="page-title mb-1">
                {{ $isEdit ? 'Edit product' : 'Create product' }}
            </h3>

            <p class="text-muted mb-0">
                {{ $isEdit ? 'Update your product information and configuration.' : 'Add a new product to your store.' }}
            </p>
        </div>

        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left me-1"></i>
            Back to products
        </a>
    </div>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-3 mb-4">
            <div class="fw-semibold mb-1">
                Please check the following:
            </div>

            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $isEdit ? route('products.update', $product) : route('products.store') }}"
        method="POST" enctype="multipart/form-data" id="productForm">
        @csrf

        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="row g-4">

            {{-- Main column --}}
            <div class="col-lg-8">

                {{-- General information --}}
                <div class="card product-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-1 fw-bold">General information</h5>
                        <small class="text-muted">
                            Basic details about your product.
                        </small>
                    </div>

                    <div class="card-body">
                        <div class="mb-3">
                            <label class="field-label">Product name *</label>

                            <input type="text" name="name" class="form-control"
                                placeholder="e.g. Attack Shark X11"
                                value="{{ old('name', $isEdit ? $product->name : '') }}" required>
                        </div>



                        <div>
                            <label class="field-label">Description</label>

                            <textarea name="description" class="form-control" rows="5" placeholder="Describe your product...">{{ old('description', $isEdit ? $product->description : '') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Pricing --}}
                <div class="card product-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-1 fw-bold">Pricing</h5>
                        <small class="text-muted">
                            Set the product's purchase and selling prices.
                        </small>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="field-label">Cost price *</label>

                                <input type="number" name="cost_price" class="form-control" min="0"
                                    step="0.01" value="{{ old('cost_price', $isEdit ? $product->cost_price : '') }}"
                                    placeholder="0.00" required>
                                <div class="muted-help">
                                    How much the product costs you.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="field-label">Selling price</label>

                                <input type="number" name="sell_price" class="form-control" min="0"
                                    step="0.01" value="{{ old('sell_price', $isEdit ? $product->sell_price : '') }}"
                                    placeholder="0.00">
                                <div class="muted-help">
                                    The price customers pay.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Options --}}
                <div class="card product-card mb-4">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center gap-3">
                            <div>
                                <h5 class="mb-1 fw-bold">Product options</h5>
                                <small class="text-muted">
                                    Add choices such as color, size or edition.
                                </small>
                            </div>

                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" name="has_options"
                                    value="1" id="hasOptions" {{ $hasOptions ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="hasOptions">
                                    Enable
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">

                        <div id="optionsPanel" style="{{ $hasOptions ? '' : 'display:none;' }}">

                            <div id="optionsContainer">
                                @foreach ($formOptions as $optionIndex => $option)
                                    <div class="option-card" data-option-row>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <strong>Option</strong>

                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-remove-option>
                                                <i class="bi bi-trash"></i>
                                                Remove
                                            </button>
                                        </div>

                                        <label class="field-label">Option name</label>

                                        <input type="text" class="form-control mb-3"
                                            name="options[{{ $optionIndex }}][name]"
                                            value="{{ $option['name'] ?? '' }}" placeholder="e.g. Color" required
                                            data-option-name>

                                        <label class="field-label">Values</label>

                                        <div data-values-container>
                                            @foreach ($option['values'] ?? [] as $valueIndex => $value)
                                                <div class="option-value-row" data-value-row>
                                                    <input type="text" class="form-control"
                                                        name="options[{{ $optionIndex }}][values][{{ $valueIndex }}][value]"
                                                        value="{{ $value['value'] ?? '' }}" placeholder="e.g. Black"
                                                        required>

                                                    <button type="button" class="btn btn-outline-danger"
                                                        data-remove-value>
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button" class="btn btn-sm btn-outline-primary mt-2"
                                            data-add-value>
                                            <i class="bi bi-plus-lg me-1"></i>
                                            Add value
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-outline-primary rounded-3" id="addOption">
                                <i class="bi bi-plus-lg me-1"></i>
                                Add another option
                            </button>

                            <div class="muted-help mt-3">
                                Customers will select one value from each option when ordering.
                            </div>
                        </div>

                        <div id="noOptionsMessage" class="text-center py-4"
                            style="{{ $hasOptions ? 'display:none;' : '' }}">
                            <i class="bi bi-sliders fs-2 text-muted"></i>
                            <p class="fw-semibold mt-2 mb-1">
                                This is a simple product
                            </p>
                            <small class="text-muted">
                                Enable options if customers need to choose variations.
                            </small>
                        </div>

                    </div>
                </div>

                {{-- Images --}}
                <div class="card product-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-1 fw-bold">Product images</h5>
                        <small class="text-muted">
                            Upload product photos.
                        </small>
                    </div>

                    <div class="card-body">

                        <input type="file" name="images[]" id="productImages" accept="image/*" multiple
                            class="d-none">

                        <label for="productImages" class="upload-area w-100">
                            <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>
                            <div class="fw-semibold mt-2">
                                Click to upload images
                            </div>
                            <small class="text-muted">
                                PNG, JPG or WEBP. Maximum 5 MB per image.
                            </small>
                        </label>

                        <div id="imagePreviews" class="row g-3 mt-2"></div>

                    </div>
                </div>

            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">

                <div class="card product-card mb-4">
                    <div class="card-header">
                        <h6 class="fw-bold mb-0">Product summary</h6>
                    </div>

                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Product type</span>
                            <strong id="productTypeLabel">
                                {{ $hasOptions ? 'Configurable' : 'Simple' }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Options</span>
                            <strong id="optionCount">
                                {{ $hasOptions ? count($formOptions) : 0 }}
                            </strong>
                        </div>

                        <hr>

                        <div class="small text-muted">
                            Product prices apply to the entire product.
                            Options do not have separate prices or stock.
                        </div>
                    </div>
                </div>

                @if ($isEdit)
                    <div class="card product-card mb-4">
                        <div class="card-header">
                            <h6 class="fw-bold mb-0">Current images</h6>
                        </div>

                        <div class="card-body">
                            @forelse($product->images as $image)
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('products/' . $image->image) }}"
                                        alt="Product image"
                                        style="width:65px;height:65px;object-fit:cover;border-radius:9px;">

                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">
                                            Product image
                                        </small>

                                        <button type="submit" form="delete-image-{{ $image->id }}"
                                            class="btn btn-link text-danger p-0 small">
                                            Delete image
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted small mb-0">
                                    No images uploaded yet.
                                </p>
                            @endforelse
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- Save bar --}}
        <div class="save-bar d-flex justify-content-between align-items-center gap-3 mt-3">
            <a href="{{ route('products.index') }}" class="btn btn-light rounded-3">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary rounded-3 px-4">
                <i class="bi bi-check-lg me-1"></i>

                {{ $isEdit ? 'Save changes' : 'Create product' }}
            </button>
        </div>

    </form>
</div>

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const hasOptions = document.getElementById('hasOptions');
            const optionsPanel = document.getElementById('optionsPanel');
            const optionsContainer = document.getElementById('optionsContainer');
            const noOptionsMessage = document.getElementById('noOptionsMessage');

            const addOptionButton = document.getElementById('addOption');
            const optionCount = document.getElementById('optionCount');
            const productTypeLabel = document.getElementById('productTypeLabel');

            const imageInput = document.getElementById('productImages');
            const imagePreviews = document.getElementById('imagePreviews');

            let optionIndex = 0;
            let valueIndex = 0;

            // Start indexes after existing rows.
            document.querySelectorAll('[data-option-row]').forEach(row => {
                const inputs = row.querySelectorAll('input[name]');

                inputs.forEach(input => {
                    const match = input.name.match(/options\[(\d+)\]/);
                    if (match) optionIndex = Math.max(optionIndex, Number(match[1]) + 1);

                    const valueMatch = input.name.match(/\[values\]\[(\d+)\]/);
                    if (valueMatch) valueIndex = Math.max(valueIndex, Number(valueMatch[1]) + 1);
                });
            });

            function updateSummary() {
                const count = optionsContainer.querySelectorAll('[data-option-row]').length;

                optionCount.textContent = hasOptions.checked ? count : 0;
                productTypeLabel.textContent = hasOptions.checked ? 'Configurable' : 'Simple';
            }

            function toggleOptions() {
                const enabled = hasOptions.checked;

                optionsPanel.style.display = enabled ? '' : 'none';
                noOptionsMessage.style.display = enabled ? 'none' : '';

                optionsPanel.querySelectorAll('input').forEach(input => {
                    input.disabled = !enabled;
                });

                updateSummary();
            }

            function createValueRow(index, currentValue = '') {
                const row = document.createElement('div');
                row.className = 'option-value-row';
                row.dataset.valueRow = '';

                const input = document.createElement('input');
                input.type = 'text';
                input.className = 'form-control';
                input.name = `options[${index}][values][${valueIndex++}][value]`;
                input.placeholder = 'e.g. Black';
                input.value = currentValue;
                input.required = true;

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'btn btn-outline-danger';
                remove.dataset.removeValue = '';
                remove.innerHTML = '<i class="bi bi-x-lg"></i>';

                row.append(input, remove);

                return row;
            }

            function createOptionRow() {
                const index = optionIndex++;

                const card = document.createElement('div');
                card.className = 'option-card';
                card.dataset.optionRow = '';

                card.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <strong>New option</strong>

                <button type="button"
                        class="btn btn-sm btn-outline-danger"
                        data-remove-option>
                    <i class="bi bi-trash"></i> Remove
                </button>
            </div>

            <label class="field-label">Option name</label>

            <input type="text"
                   class="form-control mb-3"
                   name="options[${index}][name]"
                   placeholder="e.g. Color"
                   required
                   data-option-name>

            <label class="field-label">Values</label>

            <div data-values-container></div>

            <button type="button"
                    class="btn btn-sm btn-outline-primary mt-2"
                    data-add-value>
                <i class="bi bi-plus-lg me-1"></i>
                Add value
            </button>
        `;

                const valuesContainer = card.querySelector('[data-values-container]');
                valuesContainer.appendChild(createValueRow(index));

                return card;
            }

            hasOptions.addEventListener('change', toggleOptions);

            addOptionButton.addEventListener('click', function() {
                optionsContainer.appendChild(createOptionRow());
                toggleOptions();
            });

            document.addEventListener('click', function(event) {

                const addValue = event.target.closest('[data-add-value]');

                if (addValue) {
                    const card = addValue.closest('[data-option-row]');
                    const index = card.querySelector('[data-option-name]')
                        .name.match(/options\[(\d+)\]/)[1];

                    card.querySelector('[data-values-container]')
                        .appendChild(createValueRow(index));

                    return;
                }

                const removeValue = event.target.closest('[data-remove-value]');

                if (removeValue) {
                    const container = removeValue.closest('[data-values-container]');
                    const rows = container.querySelectorAll('[data-value-row]');

                    if (rows.length <= 1) {
                        alert('Each option needs at least one value.');
                        return;
                    }

                    removeValue.closest('[data-value-row]').remove();
                    return;
                }

                const removeOption = event.target.closest('[data-remove-option]');

                if (removeOption) {
                    removeOption.closest('[data-option-row]').remove();
                    updateSummary();
                }
            });

            imageInput.addEventListener('change', function() {
                imagePreviews.innerHTML = '';

                Array.from(this.files).forEach(file => {
                    if (!file.type.startsWith('image/')) return;

                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4';

                    const img = document.createElement('img');
                    img.className = 'image-preview';
                    img.alt = file.name;
                    img.src = URL.createObjectURL(file);

                    const name = document.createElement('small');
                    name.className = 'text-muted d-block text-truncate mt-1';
                    name.textContent = file.name;

                    col.append(img, name);
                    imagePreviews.appendChild(col);
                });
            });

            toggleOptions();
        });
    </script>
@endsection
