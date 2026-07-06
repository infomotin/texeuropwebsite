@extends('layouts/admin')

@section('title', 'Create Page')

@section('styles')
<style>
    .color-pickers {
        display: flex;
        gap: 15px;
    }
    .color-picker-item {
        flex: 1;
    }
</style>
@endsection

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Create New Page</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Build a custom page layout using dynamic content blocks.</p>
</div>

<form id="page-form" action="{{ route('admin.pages.store') }}" method="POST">
    @csrf
    <input type="hidden" name="content_layout" id="content_layout_input" value="[]">

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px; margin-bottom: 30px;">
        <!-- Left: Page Details & Builder -->
        <div>
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Page Layout Designer</span>
                </div>
                <div class="card-body">
                    <!-- Page Builder Layout -->
                    <div class="builder-layout">
                        <!-- Builder Elements Palette -->
                        <div class="builder-sidebar">
                            <h4 style="font-size: 12px; text-transform: uppercase; color: var(--text-muted); margin-bottom: 15px;">Elements</h4>
                            <div id="palette-list">
                                <div class="draggable-item" data-type="content_block">
                                    <i class="fa-solid fa-align-left" style="color: var(--primary);"></i> Content Block
                                </div>
                                <div class="draggable-item" data-type="box">
                                    <i class="fa-regular fa-square" style="color: var(--secondary);"></i> Box Card
                                </div>
                                <div class="draggable-item" data-type="image">
                                    <i class="fa-regular fa-image" style="color: var(--warning);"></i> Image Upload
                                </div>
                                <div class="draggable-item" data-type="video">
                                    <i class="fa-solid fa-circle-play" style="color: var(--danger);"></i> Video Embed
                                </div>
                                <div class="draggable-item" data-type="link">
                                    <i class="fa-solid fa-link" style="color: #a855f7;"></i> Hyperlink Button
                                </div>
                                <div class="draggable-item" data-type="file">
                                    <i class="fa-solid fa-file-arrow-up" style="color: #06b6d4;"></i> File Download
                                </div>
                            </div>
                            <div style="margin-top: 20px; font-size: 11px; color: var(--text-muted); line-height: 1.4;">
                                <i class="fa-solid fa-circle-info"></i> Drag elements from here into the canvas on the right to build your layout.
                            </div>
                        </div>

                        <!-- Builder Canvas -->
                        <div>
                            <div id="canvas-list" class="canvas-container">
                                <div class="builder-empty-msg" id="empty-msg">
                                    <i class="fa-solid fa-arrows-to-dot" style="font-size: 32px; color: var(--text-muted); margin-bottom: 10px; display: block;"></i>
                                    Canvas is empty. Drag blocks here to build page layout.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Settings & Meta -->
        <div>
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Page Configurations</span>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="title" class="form-label">Page Title</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="e.g. About Us" value="{{ old('title') }}" required>
                        @error('title')
                            <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="slug" class="form-label">URL Slug</label>
                        <input type="text" name="slug" id="slug" class="form-control" placeholder="e.g. about-us" value="{{ old('slug') }}" required>
                        <small class="form-text">Accessible at: <code>site.com/{slug}</code></small>
                        @error('slug')
                            <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Publishing Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        @error('status')
                            <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Inject Dynamic Form Fields config -->
                    @include('admin.partials.dynamic_fields', ['module' => 'pages', 'model' => null])
                </div>
            </div>

            <!-- Publish Actions -->
            <div class="card" style="border-top: 2px solid var(--primary);">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary" style="width: 100%; height: 42px;">
                        <i class="fa-solid fa-floppy-disk"></i> Create & Publish Page
                    </button>
                    <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary" style="width: 100%; margin-top: 10px; background-color: var(--border-color);">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<!-- Load SortableJS from CDN -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const palette = document.getElementById('palette-list');
        const canvas = document.getElementById('canvas-list');
        const emptyMsg = document.getElementById('empty-msg');
        const pageForm = document.getElementById('page-form');
        const contentLayoutInput = document.getElementById('content_layout_input');
        const slugInput = document.getElementById('slug');
        const titleInput = document.getElementById('title');

        // Auto-generate slug from title
        titleInput.addEventListener('input', function() {
            if (!slugInput.value || slugInput.dataset.edited !== 'true') {
                slugInput.value = titleInput.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '');
            }
        });

        slugInput.addEventListener('change', function() {
            slugInput.dataset.edited = 'true';
        });

        // Initialize Sortable on Palette (Clone)
        new Sortable(palette, {
            group: {
                name: 'shared',
                pull: 'clone',
                put: false
            },
            sort: false,
            animation: 150
        });

        // Initialize Sortable on Canvas (Receive)
        const canvasSortable = new Sortable(canvas, {
            group: 'shared',
            animation: 150,
            handle: '.element-handle',
            onAdd: function(evt) {
                // Remove the cloned item and replace it with our structured editable element
                const type = evt.clone.dataset.type;
                evt.item.remove();
                
                addBuilderElement(type);
                toggleEmptyMessage();
            },
            onUpdate: function() {
                // Sorting updated
            }
        });

        function toggleEmptyMessage() {
            const elements = canvas.querySelectorAll('.builder-element');
            if (elements.length > 0) {
                emptyMsg.style.display = 'none';
            } else {
                emptyMsg.style.display = 'block';
            }
        }

        // Global element ID counter
        let elementIdCounter = 0;

        // Render builder block in canvas
        function addBuilderElement(type, data = null) {
            const id = 'el_' + (++elementIdCounter);
            const wrapper = document.createElement('div');
            wrapper.className = 'builder-element';
            wrapper.dataset.type = type;
            wrapper.dataset.id = id;

            let fieldsHtml = '';

            if (type === 'content_block') {
                const titleVal = data ? (data.title || '') : '';
                const contentVal = data ? (data.content || '') : '';
                fieldsHtml = `
                    <div class="form-group">
                        <label class="form-label">Block Title</label>
                        <input type="text" class="form-control field-title" value="${titleVal}" placeholder="Enter heading...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Body Content</label>
                        <textarea class="form-control field-content" rows="4" placeholder="Write text content...">${contentVal}</textarea>
                    </div>
                `;
            } else if (type === 'box') {
                const contentVal = data ? (data.content || '') : '';
                const bgColor = data ? (data.bg_color || '#1b2a47') : '#1b2a47';
                const textColor = data ? (data.text_color || '#ffffff') : '#ffffff';
                const paddingVal = data ? (data.padding || '20') : '20';
                fieldsHtml = `
                    <div class="form-group">
                        <label class="form-label">Box Content</label>
                        <textarea class="form-control field-content" rows="3" placeholder="Enter card box text...">${contentVal}</textarea>
                    </div>
                    <div class="color-pickers">
                        <div class="form-group color-picker-item">
                            <label class="form-label">Background Color</label>
                            <input type="color" class="form-control field-bg-color" value="${bgColor}" style="padding: 2px 5px; height: 35px;">
                        </div>
                        <div class="form-group color-picker-item">
                            <label class="form-label">Text Color</label>
                            <input type="color" class="form-control field-text-color" value="${textColor}" style="padding: 2px 5px; height: 35px;">
                        </div>
                        <div class="form-group color-picker-item">
                            <label class="form-label">Padding (px)</label>
                            <input type="number" class="form-control field-padding" value="${paddingVal}" min="0" max="100">
                        </div>
                    </div>
                `;
            } else if (type === 'image') {
                const urlVal = data ? (data.url || '') : '';
                const captionVal = data ? (data.caption || '') : '';
                fieldsHtml = `
                    <div class="form-group">
                        <label class="form-label">Upload Image File</label>
                        <input type="file" class="form-control field-file-uploader" accept="image/*">
                        <input type="hidden" class="field-url" value="${urlVal}">
                        <div class="upload-status" style="font-size: 11px; margin-top: 5px; color: var(--primary);">
                            ${urlVal ? `Active path: <code>${urlVal}</code>` : ''}
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Caption / Alt Text</label>
                        <input type="text" class="form-control field-caption" value="${captionVal}" placeholder="Enter caption...">
                    </div>
                `;
            } else if (type === 'video') {
                const urlVal = data ? (data.url || '') : '';
                const catVal = data ? (data.category || '') : '';
                fieldsHtml = `
                    <div class="form-group">
                        <label class="form-label">Video Embed Link (YouTube or Vimeo)</label>
                        <input type="text" class="form-control field-url" value="${urlVal}" placeholder="e.g. https://www.youtube.com/watch?v=...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Display Category</label>
                        <input type="text" class="form-control field-category" value="${catVal}" placeholder="e.g. Tutorial, Promotional">
                    </div>
                `;
            } else if (type === 'link') {
                const textVal = data ? (data.text || '') : '';
                const urlVal = data ? (data.url || '') : '';
                const targetVal = data ? (data.target || '_self') : '_self';
                fieldsHtml = `
                    <div class="form-group">
                        <label class="form-label">Button / Anchor Text</label>
                        <input type="text" class="form-control field-text" value="${textVal}" placeholder="e.g. Click Here">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Destination URL</label>
                        <input type="text" class="form-control field-url" value="${urlVal}" placeholder="e.g. /about-us or https://google.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Target</label>
                        <select class="form-control field-target">
                            <option value="_self" ${targetVal === '_self' ? 'selected' : ''}>Open in Same Tab</option>
                            <option value="_blank" ${targetVal === '_blank' ? 'selected' : ''}>Open in New Tab</option>
                        </select>
                    </div>
                `;
            } else if (type === 'file') {
                const labelVal = data ? (data.label || '') : '';
                const pathVal = data ? (data.path || '') : '';
                fieldsHtml = `
                    <div class="form-group">
                        <label class="form-label">Upload File (PDF, Docs, Zip)</label>
                        <input type="file" class="form-control field-file-uploader">
                        <input type="hidden" class="field-path" value="${pathVal}">
                        <div class="upload-status" style="font-size: 11px; margin-top: 5px; color: var(--primary);">
                            ${pathVal ? `Active path: <code>${pathVal}</code>` : ''}
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Display Label</label>
                        <input type="text" class="form-control field-label-text" value="${labelVal}" placeholder="e.g. Download Catalog (PDF)">
                    </div>
                `;
            }

            const headerLabel = type.replace('_', ' ');

            wrapper.innerHTML = `
                <div class="builder-element-header">
                    <span><i class="fa-solid fa-grip-vertical element-handle" style="margin-right: 8px;"></i> ${headerLabel} Element</span>
                    <div class="element-actions">
                        <button type="button" class="btn btn-danger btn-sm delete-element-btn" style="padding: 2px 6px;">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="builder-element-body">
                    ${fieldsHtml}
                </div>
            `;

            // Attach Delete Button Handler
            wrapper.querySelector('.delete-element-btn').addEventListener('click', function() {
                wrapper.remove();
                toggleEmptyMessage();
            });

            // Attach AJAX File Uploader Handler if exists
            const fileUploader = wrapper.querySelector('.field-file-uploader');
            if (fileUploader) {
                fileUploader.addEventListener('change', function(evt) {
                    const file = evt.target.files[0];
                    if (!file) return;

                    const statusDiv = wrapper.querySelector('.upload-status');
                    statusDiv.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Uploading...';

                    const formData = new FormData();
                    formData.append('file', file);

                    fetch('{{ route("admin.pages.upload_file") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(resData => {
                        if (resData.success) {
                            statusDiv.innerHTML = `<i class="fa-solid fa-circle-check"></i> Uploaded: <code>${resData.path}</code>`;
                            if (type === 'image') {
                                wrapper.querySelector('.field-url').value = resData.path;
                            } else if (type === 'file') {
                                wrapper.querySelector('.field-path').value = resData.path;
                            }
                        } else {
                            statusDiv.innerHTML = `<span style="color: var(--danger);"><i class="fa-solid fa-circle-xmark"></i> ${resData.message || 'Upload failed'}</span>`;
                        }
                    })
                    .catch(error => {
                        console.error('Upload Error:', error);
                        statusDiv.innerHTML = '<span style="color: var(--danger);"><i class="fa-solid fa-circle-xmark"></i> Network error during upload.</span>';
                    });
                });
            }

            canvas.appendChild(wrapper);
        }

        // Serialize Canvas Elements into JSON on Form Submission
        pageForm.addEventListener('submit', function(evt) {
            const elements = canvas.querySelectorAll('.builder-element');
            const layout = [];

            elements.forEach(function(el) {
                const type = el.dataset.type;
                const elementData = { type: type };

                if (type === 'content_block') {
                    elementData.title = el.querySelector('.field-title').value;
                    elementData.content = el.querySelector('.field-content').value;
                } else if (type === 'box') {
                    elementData.content = el.querySelector('.field-content').value;
                    elementData.bg_color = el.querySelector('.field-bg-color').value;
                    elementData.text_color = el.querySelector('.field-text-color').value;
                    elementData.padding = el.querySelector('.field-padding').value;
                } else if (type === 'image') {
                    elementData.url = el.querySelector('.field-url').value;
                    elementData.caption = el.querySelector('.field-caption').value;
                } else if (type === 'video') {
                    elementData.url = el.querySelector('.field-url').value;
                    elementData.category = el.querySelector('.field-category').value;
                } else if (type === 'link') {
                    elementData.text = el.querySelector('.field-text').value;
                    elementData.url = el.querySelector('.field-url').value;
                    elementData.target = el.querySelector('.field-target').value;
                } else if (type === 'file') {
                    elementData.path = el.querySelector('.field-path').value;
                    elementData.label = el.querySelector('.field-label-text').value;
                }

                layout.push(elementData);
            });

            contentLayoutInput.value = JSON.stringify(layout);
        });
    });
</script>
@endsection
