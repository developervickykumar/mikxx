@foreach ($categories as $categorie)
@php
    $published = collect($categorie->children)->filter(fn($child) => !empty($child['code']))->count();
    $pending = collect($categorie->children)->filter(fn($child) => empty($child['code']))->count();
    $units = $published + $pending;
    $label = data_get($categorie->label_json, 'label');
@endphp

<div class="category-card @if($categorie->is_excluded) bg-light @endif" id="category-{{ $categorie->id }}">
    <div class="category-header">
        <div class="category-info d-flex align-items-start">
            <input type="checkbox" class="category-checkbox me-2" value="{{ $categorie->id }}">

            @include('backend.components.image-uploader', [
                'inputId' => "imageInput-{$categorie->id}",
                'imageUrl' => $categorie->image ? asset('storage/category/images/' . $categorie->image) : asset('images/no-img.jpg'),
                'categoryId' => $categorie->id
            ])

            <div class="category-details ms-2">
                <p class="mb-0 text-info font-size-11">{{ $categorie->level_name }}</p>
                <a href="#" class="category-link" data-category-id="{{ $categorie->id }}" data-category-name="{{ $categorie->name }}">
                    {{ $categorie->name }}
                </a>

                <div class="category-meta">
                    <span class="badge bg-info">{{ ucfirst($label) }}</span>
                    <small>Subcategories: {{ $categorie->children->count() }}</small>
                    <div class="expand-icon" data-category-id="{{ $categorie->id }}" onclick="toggleCategory(this)">
                        <i class="bx bx-chevron-down"></i>
                    </div>
                </div>

                <div class="mt-1">
                    <span class="badge bg-secondary">Units: {{ $units }}</span>
                    <span class="badge bg-success">Published: {{ $published }}</span>
                    <span class="badge bg-warning">Pending: {{ $pending }}</span>
                    <span class="badge bg-danger">Bugs: 1</span>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <button type="button" class="btn btn-soft-primary btn-sm" data-bs-toggle="modal"
                data-bs-target="#createSubcategoryModal" data-parent-id="{{ $categorie->id }}" data-parent-name="{{ $categorie->name }}">
                <i class="bx bx-duplicate"></i> Sub
            </button>

            <button type="button" class="btn btn-soft-success btn-sm edit-html" data-id="{{ $categorie->id }}"
                data-bs-toggle="modal" data-bs-target="#editHtmlModal">
                <i class="mdi mdi-code-tags" title="Edit HTML"></i>
            </button>

            <button class="btn btn-soft-secondary btn-sm lock-btn" data-id="{{ $categorie->id }}">
                <i class="bx bx-lock-alt"></i>
            </button>

            @if(!$categorie->is_protected)
            <button class="btn btn-soft-danger btn-sm delete-category" data-id="{{ $categorie->id }}">
                <i class="bx bx-trash"></i>
            </button>
            @endif
        </div>
    </div>

    <div class="category-content">
        <div class="row">
            <div class="col-md-4">
                <p><strong>Description:</strong> {{ $categorie->description ?? 'No description' }}</p>
                <p><strong>Functionality:</strong> {{ $categorie->functionality ?? 'Not specified' }}</p>
                <div class="categoryStatsExpanded"><span>Loading stats...</span></div>
            </div>
            <div class="col-md-4">
                <!-- Add buttons/actions if needed -->
            </div>
            <div class="col-md-4">
                <div class="subcategories-container" id="subcategories-{{ $categorie->id }}"></div>
            </div>
        </div>
    </div>
</div>
@endforeach
