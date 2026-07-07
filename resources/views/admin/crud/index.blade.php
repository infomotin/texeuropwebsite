@extends('layouts/admin')

@section('title', $config['title'])

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">{{ $config['title'] }}</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Administrate entries and manage dynamic settings for this module.</p>
    </div>
    <div style="display: flex; gap: 10px; align-items: center;">
        @if(in_array($module, ['subscribers', 'contact_submissions']))
            <button type="button" id="sendMailSelectedBtn" class="btn btn-warning" style="display: none; padding: 8px 16px; font-weight: 600; border-radius: 4px; border: none; align-items: center; gap: 8px; cursor: pointer;">
                <i class="fa-solid fa-envelope"></i> Email Selected
            </button>
            <button type="button" id="sendMailAllBtn" class="btn btn-info" style="padding: 8px 16px; font-weight: 600; border-radius: 4px; border: none; display: inline-flex; align-items: center; gap: 8px; background-color: var(--accent); cursor: pointer;">
                <i class="fa-solid fa-paper-plane"></i> Email All
            </button>
        @endif
        <!-- Gated Create Button -->
        @if(Auth::user()->hasPermission("create-{$module}") && $module !== 'contact_submissions')
            <a href="{{ route('admin.crud.create', $module) }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Create {{ $config['singular'] }}
            </a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Records ({{ $records->total() }} total)</span>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($records->isEmpty())
            <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No records found. Click create to add one.</p>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            @if(in_array($module, ['subscribers', 'contact_submissions']))
                                <th style="width: 40px; text-align: center;"><input type="checkbox" id="selectAll" style="width: 16px; height: 16px; cursor: pointer;"></th>
                            @endif
                            @foreach($config['columns'] as $col)
                                <th>{{ str_replace('_', ' ', $col) }}</th>
                            @endforeach
                            <th style="width: 150px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $record)
                        <tr>
                            @if(in_array($module, ['subscribers', 'contact_submissions']))
                                <td style="text-align: center;"><input type="checkbox" class="record-checkbox" value="{{ $record->email }}" style="width: 16px; height: 16px; cursor: pointer;"></td>
                            @endif
                            @foreach($config['columns'] as $col)
                                <td>
                                    @php
                                        $val = $record->$col;
                                    @endphp

                                    @if(is_array($val))
                                        <!-- Render JSON / array properties -->
                                        @foreach($val as $k => $v)
                                            <div style="font-size: 12px; margin-bottom: 3px;">
                                                <strong style="color: var(--text-muted);">{{ ucfirst($k) }}:</strong>
                                                <span>{{ Str::limit($v, 40) }}</span>
                                            </div>
                                        @endforeach
                                    @elseif(preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $val) || in_array($col, ['image', 'image_path', 'thumbnail_path']))
                                        <!-- Render Images -->
                                        @if($val)
                                            @if(Str::startsWith($val, 'http'))
                                                <img src="{{ $val }}" style="max-height: 40px; border-radius: 4px;">
                                            @else
                                                <img src="{{ asset('storage/' . $val) }}" style="max-height: 40px; border-radius: 4px;">
                                            @endif
                                        @else
                                            <span style="color: var(--text-muted); font-size: 12px;">No Image</span>
                                        @endif
                                    @elseif($col === 'created_at' || $col === 'updated_at' || $col === 'deadline')
                                        <!-- Format dates -->
                                        {{ $val ? \Carbon\Carbon::parse($val)->format('M d, Y') : 'N/A' }}
                                    @elseif($col === 'status')
                                        <!-- Render Status badge -->
                                        <span class="badge {{ in_array($val, ['active', 'published', 'subscribed', 'read', 'replied']) ? 'badge-success' : 'badge-danger' }}">
                                            {{ $val }}
                                        </span>
                                    @else
                                        <!-- Plain text -->
                                        {{ Str::limit(strip_tags($val), 60) }}
                                    @endif
                                </td>
                            @endforeach
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    @if(Auth::user()->hasPermission("edit-{$module}"))
                                        <a href="{{ route('admin.crud.edit', [$module, $record->id]) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                    @endif
                                    @if(Auth::user()->hasPermission("delete-{$module}"))
                                        <form action="{{ route('admin.crud.destroy', [$module, $record->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div style="padding: 20px; border-top: 1px solid var(--border-color);">
                <x-admin-pagination :paginator="$records" />
            </div>
        @endif
    </div>
</div>

@if(in_array($module, ['subscribers', 'contact_submissions']))
<!-- Send Mail Modal Overlay -->
<div id="sendMailModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 10000; justify-content: center; align-items: center; padding: 20px;">
    <div class="card" style="width: 100%; max-width: 600px; background: #152036; border: 1px solid var(--border-color); border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); overflow: hidden;">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; border-bottom: 1px solid var(--border-color); background: #1a273f;">
            <span class="card-title" style="margin: 0; font-size: 16px; font-weight: 600; color: #fff; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-paper-plane" style="color: var(--accent);"></i> Compose Broadcast Email
            </span>
            <button type="button" id="closeMailModal" style="background: none; border: none; color: #a0aec0; font-size: 24px; cursor: pointer; line-height: 1; padding: 0;">&times;</button>
        </div>
        <div class="card-body" style="padding: 20px;">
            <form action="{{ route('admin.crud.send_email', $module) }}" method="POST" id="sendMailForm">
                @csrf
                <input type="hidden" name="recipients_type" id="recipientsType" value="selected">
                
                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 500; color: #a0aec0;">Recipients</label>
                    <div id="recipientsCount" style="font-size: 14px; color: #fff; font-weight: 600;">0 recipient(s) selected</div>
                    <div id="selectedEmailsContainer" style="max-height: 100px; overflow-y: auto; border: 1px solid var(--border-color); padding: 10px; border-radius: 4px; margin-top: 10px; font-size: 12px; color: #a0aec0; background: #121b2d; display: flex; flex-wrap: wrap; gap: 6px;">
                        <!-- Badges injected by JS -->
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 500; color: #a0aec0;">Subject <span style="color: var(--danger);">*</span></label>
                    <input type="text" name="subject" class="form-control" placeholder="Enter email subject line" required style="width: 100%; background: #121b2d; border: 1px solid var(--border-color); color: #fff; padding: 10px; border-radius: 4px;">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" style="display: block; margin-bottom: 8px; font-weight: 500; color: #a0aec0;">Message Body (HTML enabled) <span style="color: var(--danger);">*</span></label>
                    <textarea name="message" class="form-control" rows="8" placeholder="Write your message here... You can use HTML tags like <p>, <strong>, <ul>, etc." required style="width: 100%; background: #121b2d; border: 1px solid var(--border-color); color: #fff; padding: 10px; border-radius: 4px; resize: vertical; line-height: 1.5;"></textarea>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 25px; padding-top: 15px; border-top: 1px solid var(--border-color);">
                    <button type="button" id="cancelMailModal" class="btn btn-secondary" style="background: var(--border-color); border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; color: #fff;">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background: var(--accent); border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; color: #fff; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-paper-plane"></i> Send Mail
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAllCheckbox = document.getElementById('selectAll');
    const recordCheckboxes = document.querySelectorAll('.record-checkbox');
    const sendMailSelectedBtn = document.getElementById('sendMailSelectedBtn');
    const sendMailAllBtn = document.getElementById('sendMailAllBtn');
    
    const sendMailModal = document.getElementById('sendMailModal');
    const closeMailModal = document.getElementById('closeMailModal');
    const cancelMailModal = document.getElementById('cancelMailModal');
    const sendMailForm = document.getElementById('sendMailForm');
    const recipientsTypeInput = document.getElementById('recipientsType');
    const recipientsCountDiv = document.getElementById('recipientsCount');
    const selectedEmailsContainer = document.getElementById('selectedEmailsContainer');
    
    function getSelectedEmails() {
        return Array.from(recordCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.value);
    }
    
    function updateSelectedButtonVisibility() {
        const selected = getSelectedEmails();
        if (sendMailSelectedBtn) {
            if (selected.length > 0) {
                sendMailSelectedBtn.style.display = 'inline-flex';
            } else {
                sendMailSelectedBtn.style.display = 'none';
            }
        }
    }
    
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function () {
            recordCheckboxes.forEach(cb => {
                cb.checked = selectAllCheckbox.checked;
            });
            updateSelectedButtonVisibility();
        });
    }
    
    recordCheckboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = Array.from(recordCheckboxes).every(c => c.checked);
            }
            updateSelectedButtonVisibility();
        });
    });
    
    function openModal(type) {
        recipientsTypeInput.value = type;
        
        // Remove previous hidden email inputs
        const existingHiddenInputs = sendMailForm.querySelectorAll('input[name="emails[]"]');
        existingHiddenInputs.forEach(el => el.remove());
        
        if (type === 'selected') {
            const selectedEmails = getSelectedEmails();
            recipientsCountDiv.textContent = selectedEmails.length + ' recipient(s) selected';
            selectedEmailsContainer.style.display = 'flex';
            selectedEmailsContainer.innerHTML = '';
            
            selectedEmails.forEach(email => {
                const badge = document.createElement('span');
                badge.style.background = 'var(--accent)';
                badge.style.color = '#fff';
                badge.style.padding = '4px 8px';
                badge.style.borderRadius = '4px';
                badge.style.fontSize = '11px';
                badge.style.fontWeight = '600';
                badge.textContent = email;
                selectedEmailsContainer.appendChild(badge);
                
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'emails[]';
                hiddenInput.value = email;
                sendMailForm.appendChild(hiddenInput);
            });
        } else {
            recipientsCountDiv.textContent = 'All active recipients in this module';
            selectedEmailsContainer.style.display = 'none';
        }
        
        sendMailModal.style.display = 'flex';
    }
    
    function closeModal() {
        sendMailModal.style.display = 'none';
    }
    
    if (sendMailSelectedBtn) {
        sendMailSelectedBtn.addEventListener('click', () => openModal('selected'));
    }
    if (sendMailAllBtn) {
        sendMailAllBtn.addEventListener('click', () => openModal('all'));
    }
    if (closeMailModal) closeMailModal.addEventListener('click', closeModal);
    if (cancelMailModal) cancelMailModal.addEventListener('click', closeModal);
    
    // Close modal when clicking outside content card
    sendMailModal.addEventListener('click', function(e) {
        if (e.target === sendMailModal) {
            closeModal();
        }
    });
});
</script>
@endif
@endsection
