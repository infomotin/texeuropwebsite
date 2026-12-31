@extends('layouts/admin')

@section('title', 'Edit Navigation Menu')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Edit Menu: {{ $menu->name }}</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Modify the navigation links hierarchy for your website.</p>
</div>

<form id="menu-form" action="{{ route('admin.menus.update', $menu->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="hidden" name="items" id="menu_items_input" value="[]">

    <div style="display: grid; grid-template-columns: 350px 1fr; gap: 30px; margin-bottom: 30px;">
        <!-- Left: Form & Link Adder -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            <!-- Menu configuration -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Menu Setup</span>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="name" class="form-label">Menu Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Header Menu" value="{{ old('name', $menu->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="slug" class="form-label">Menu Slug</label>
                        <input type="text" name="slug" id="slug" class="form-control" placeholder="e.g. header-menu" value="{{ old('slug', $menu->slug) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="location" class="form-label">Theme Location</label>
                        <select name="location" id="location" class="form-control">
                            <option value="">-- Unassigned --</option>
                            <option value="header" {{ $menu->location == 'header' ? 'selected' : '' }}>Header Main Navigation</option>
                            <option value="footer" {{ $menu->location == 'footer' ? 'selected' : '' }}>Footer Quick Links</option>
                            <option value="sidebar" {{ $menu->location == 'sidebar' ? 'selected' : '' }}>Sidebar Links</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Add Links Panel -->
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Add Navigation Link</span>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="link_title" class="form-label">Link Label</label>
                        <input type="text" id="link_title" class="form-control" placeholder="e.g. About Us">
                    </div>
                    <div class="form-group">
                        <label for="link_url" class="form-label">Destination URL</label>
                        <input type="text" id="link_url" class="form-control" placeholder="e.g. /about or https://...">
                    </div>
                    <div class="form-group">
                        <label for="link_target" class="form-label">Target window</label>
                        <select id="link_target" class="form-control">
                            <option value="_self">Open in Same Tab</option>
                            <option value="_blank">Open in New Tab</option>
                        </select>
                    </div>
                    <button type="button" id="add-menu-item-btn" class="btn btn-secondary" style="width: 100%;">
                        <i class="fa-solid fa-plus"></i> Add Link to Menu
                    </button>
                </div>
            </div>
        </div>

        <!-- Right: Visual Tree Builder -->
        <div>
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Visual Menu Structure</span>
                </div>
                <div class="card-body">
                    <div style="background-color: var(--bg-card); padding: 15px; border-radius: 4px; border: 1px dashed var(--border-color); margin-bottom: 20px; font-size: 13px; color: var(--text-muted);">
                        <i class="fa-solid fa-circle-info"></i> Customize the items hierarchy. Use the action buttons to edit label/URL/target, delete links, move them up/down, or nest them (indent/outdent) to construct drop-down submenus.
                    </div>

                    <!-- Visual Links Tree List container -->
                    <div id="menu-tree-container" style="min-height: 250px; background: var(--bg-darker); border-radius: 6px; padding: 20px; border: 1px solid var(--border-color); display: flex; flex-direction: column; gap: 10px;">
                        <!-- Empty placeholder -->
                        <div id="tree-empty" style="text-align: center; padding: 50px 0; color: var(--text-muted);">
                            <i class="fa-solid fa-network-wired" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                            Menu structure is empty. Add a link from the left to start structuring.
                        </div>
                    </div>

                    <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px;">
                        <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> Update Menu Layout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addBtn = document.getElementById('add-menu-item-btn');
        const treeContainer = document.getElementById('menu-tree-container');
        const treeEmpty = document.getElementById('tree-empty');
        const menuForm = document.getElementById('menu-form');
        const itemsInput = document.getElementById('menu_items_input');

        // Flat menuItems collection pre-loaded from DB
        @php
            function flattenMenu($items, $depth = 0) {
                $result = [];
                foreach ($items as $item) {
                    $result[] = [
                        'title' => $item['title'],
                        'url' => $item['url'],
                        'target' => $item['target'] ?? '_self',
                        'depth' => $depth
                    ];
                    if (!empty($item['children'])) {
                        $result = array_merge($result, flattenMenu($item['children'], $depth + 1));
                    }
                }
                return $result;
            }
            $flatItems = flattenMenu($menu->items ?: []);
            $flatJson = json_encode($flatItems);
        @endphp
        
        let menuItems = {!! $flatJson !!};
        let editingIndex = null;

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function applyInlineEdit(index) {
            const editNode = treeContainer.querySelector(`.tree-node[data-index="${index}"]`);
            if (!editNode) return false;

            const titleInput = editNode.querySelector('.edit-title-input');
            const urlInput = editNode.querySelector('.edit-url-input');
            const targetSelect = editNode.querySelector('.edit-target-select');
            if (!titleInput || !urlInput || !targetSelect) return false;

            const newTitle = titleInput.value.trim();
            if (!newTitle) {
                alert('Please enter a link label.');
                titleInput.focus();
                return false;
            }

            menuItems[index].title = newTitle;
            menuItems[index].url = urlInput.value.trim() || '#';
            menuItems[index].target = targetSelect.value;
            return true;
        }

        // Redraw the entire tree
        function renderTree() {
            const items = treeContainer.querySelectorAll('.tree-node');
            items.forEach(el => el.remove());

            if (menuItems.length === 0) {
                treeEmpty.style.display = 'block';
                return;
            }

            treeEmpty.style.display = 'none';

            menuItems.forEach(function(item, index) {
                const node = document.createElement('div');
                node.className = 'tree-node';
                node.dataset.index = index;
                node.style.marginLeft = (item.depth * 35) + 'px';
                node.style.backgroundColor = 'var(--bg-card)';
                node.style.border = '1px solid var(--border-color)';
                node.style.borderRadius = '4px';
                node.style.padding = '10px 15px';
                node.style.display = 'flex';
                node.style.justifyContent = 'space-between';
                node.style.alignItems = 'center';
                node.style.gap = '10px';
                node.style.flexWrap = 'wrap';

                let indentGuides = '';
                if (item.depth > 0) {
                    node.style.borderColor = 'var(--secondary)';
                    indentGuides = `<span style="color: var(--secondary); font-size: 11px; font-weight: bold; margin-right: 4px; white-space: nowrap;"><i class="fa-solid fa-turn-down-right"></i> Submenu item</span>`;
                }

                if (editingIndex === index) {
                    node.style.borderColor = 'var(--primary)';
                    node.innerHTML = `
                        <div style="display: flex; align-items: center; gap: 8px; flex: 1; flex-wrap: wrap;">
                            ${indentGuides}
                            <input type="text" class="form-control edit-title-input" value="${escapeHtml(item.title)}" placeholder="Link label" style="flex: 1; min-width: 140px; padding: 5px 10px; font-size: 13px;">
                            <input type="text" class="form-control edit-url-input" value="${escapeHtml(item.url)}" placeholder="/path or https://..." style="flex: 1; min-width: 160px; padding: 5px 10px; font-size: 13px;">
                            <select class="form-control edit-target-select" style="width: auto; min-width: 120px; padding: 5px 8px; font-size: 13px;">
                                <option value="_self" ${(item.target || '_self') === '_self' ? 'selected' : ''}>Same Tab</option>
                                <option value="_blank" ${item.target === '_blank' ? 'selected' : ''}>New Tab</option>
                            </select>
                        </div>
                        <div style="display: flex; gap: 6px;">
                            <button type="button" class="btn btn-primary btn-sm save-edit-btn" style="padding: 4px 10px;" title="Apply Changes"><i class="fa-solid fa-check"></i> Save</button>
                            <button type="button" class="btn btn-secondary btn-sm cancel-edit-btn" style="padding: 4px 8px; background-color: var(--border-color);" title="Cancel Edit"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    `;

                    const titleInput = node.querySelector('.edit-title-input');
                    const urlInput = node.querySelector('.edit-url-input');

                    const handleSave = () => {
                        if (applyInlineEdit(index)) {
                            editingIndex = null;
                            renderTree();
                        }
                    };
                    const handleCancel = () => {
                        editingIndex = null;
                        renderTree();
                    };

                    node.querySelector('.save-edit-btn').addEventListener('click', handleSave);
                    node.querySelector('.cancel-edit-btn').addEventListener('click', handleCancel);

                    [titleInput, urlInput].forEach(input => {
                        input.addEventListener('keydown', function(e) {
                            if (e.key === 'Enter') {
                                e.preventDefault();
                                handleSave();
                            } else if (e.key === 'Escape') {
                                e.preventDefault();
                                handleCancel();
                            }
                        });
                    });

                    treeContainer.appendChild(node);
                    titleInput.focus();
                    titleInput.select();
                    return;
                }

                const targetBadge = item.target === '_blank'
                    ? `<span style="font-size: 10px; color: var(--warning, #f59e0b); margin-left: 8px;" title="Opens in New Tab"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>`
                    : '';

                node.innerHTML = `
                    <div style="display: flex; align-items: center; gap: 8px;">
                        ${indentGuides}
                        <div>
                            <strong style="color: #fff;">${escapeHtml(item.title)}</strong>
                            <span style="font-size: 11px; color: var(--text-muted); margin-left: 10px;"><code>${escapeHtml(item.url)}</code></span>
                            ${targetBadge}
                        </div>
                    </div>
                    <div style="display: flex; gap: 6px;">
                        <button type="button" class="btn btn-secondary btn-sm edit-node-btn" style="padding: 2px 6px;" title="Edit Link"><i class="fa-solid fa-pen"></i></button>
                        <button type="button" class="btn btn-secondary btn-sm outdent-node-btn" style="padding: 2px 6px;" title="Decrease Indent"><i class="fa-solid fa-angle-left"></i></button>
                        <button type="button" class="btn btn-secondary btn-sm indent-node-btn" style="padding: 2px 6px;" title="Increase Indent"><i class="fa-solid fa-angle-right"></i></button>
                        <button type="button" class="btn btn-secondary btn-sm move-up-btn" style="padding: 2px 6px;" title="Move Up"><i class="fa-solid fa-angle-up"></i></button>
                        <button type="button" class="btn btn-secondary btn-sm move-down-btn" style="padding: 2px 6px;" title="Move Down"><i class="fa-solid fa-angle-down"></i></button>
                        <button type="button" class="btn btn-danger btn-sm delete-node-btn" style="padding: 2px 6px;" title="Delete Link"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                `;

                node.querySelector('.edit-node-btn').addEventListener('click', () => {
                    editingIndex = index;
                    renderTree();
                });
                node.querySelector('.delete-node-btn').addEventListener('click', () => deleteNode(index));
                node.querySelector('.move-up-btn').addEventListener('click', () => moveNode(index, -1));
                node.querySelector('.move-down-btn').addEventListener('click', () => moveNode(index, 1));
                node.querySelector('.indent-node-btn').addEventListener('click', () => indentNode(index, 1));
                node.querySelector('.outdent-node-btn').addEventListener('click', () => indentNode(index, -1));

                treeContainer.appendChild(node);
            });
        }

        // Render initial tree
        renderTree();

        // Add menu item
        addBtn.addEventListener('click', function() {
            const title = document.getElementById('link_title').value.trim();
            const url = document.getElementById('link_url').value.trim();
            const target = document.getElementById('link_target').value;

            if (!title) {
                alert('Please enter a link label.');
                return;
            }

            menuItems.push({
                title: title,
                url: url || '#',
                target: target,
                depth: 0
            });

            document.getElementById('link_title').value = '';
            document.getElementById('link_url').value = '';
            document.getElementById('link_target').value = '_self';

            renderTree();
        });

        // Delete Node
        function deleteNode(index) {
            if (editingIndex === index) {
                editingIndex = null;
            } else if (editingIndex !== null && index < editingIndex) {
                editingIndex -= 1;
            }
            menuItems.splice(index, 1);
            renderTree();
        }

        // Move Node
        function moveNode(index, dir) {
            const targetIndex = index + dir;
            if (targetIndex < 0 || targetIndex >= menuItems.length) return;

            const temp = menuItems[index];
            menuItems[index] = menuItems[targetIndex];
            menuItems[targetIndex] = temp;

            if (editingIndex === index) {
                editingIndex = targetIndex;
            } else if (editingIndex === targetIndex) {
                editingIndex = index;
            }

            renderTree();
        }

        // Indent/Outdent
        function indentNode(index, change) {
            const item = menuItems[index];
            if (index === 0 && change > 0) return;

            const prevItem = menuItems[index - 1];
            if (change > 0 && prevItem && item.depth >= prevItem.depth + 1) return;

            const newDepth = item.depth + change;
            if (newDepth >= 0 && newDepth <= 2) {
                item.depth = newDepth;
                renderTree();
            }
        }

        // Build Nested JSON on Save
        menuForm.addEventListener('submit', function(evt) {
            if (editingIndex !== null) {
                if (!applyInlineEdit(editingIndex)) {
                    evt.preventDefault();
                    return;
                }
                editingIndex = null;
            }

            const nestedItems = [];
            const stack = [];

            menuItems.forEach(function(item) {
                const node = {
                    title: item.title,
                    url: item.url,
                    target: item.target,
                    children: []
                };

                while (stack.length > 0 && stack[stack.length - 1].depth >= item.depth) {
                    stack.pop();
                }

                if (stack.length === 0) {
                    nestedItems.push(node);
                } else {
                    stack[stack.length - 1].node.children.push(node);
                }

                stack.push({
                    depth: item.depth,
                    node: node
                });
            });

            itemsInput.value = JSON.stringify(nestedItems);
        });
    });
</script>
@endsection
