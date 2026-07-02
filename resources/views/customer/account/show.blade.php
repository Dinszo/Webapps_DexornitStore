@extends('customer.layouts.customer')

@section('title', 'My Account')
@section('page-title', 'My Account')

@section('content')

<div class="dash-welcome">
    <div>
        <h2 class="dash-welcome__title">My Account 👤</h2>
        <p class="dash-welcome__sub">Manage your profile and account security.</p>
    </div>
</div>

<!-- Profile Information Card -->
<div class="dash-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <h3 class="dash-card__title" style="margin-bottom:0;">Profile Information</h3>
        <button onclick="toggleEditMode()" id="editBtn" class="admin-header__btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            <span id="editBtnText">Edit Profile</span>
        </button>
    </div>

    <!-- View Mode -->
    <div id="viewMode">
        <div style="display: grid; gap: 20px;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #666; font-size: 0.85rem;">
                    Full Name
                </label>
                <div style="padding: 12px 16px; background: var(--color-cream); border: 2px solid var(--border-color); border-radius: 8px; font-size: 0.95rem;">
                    {{ $user->name }}
                </div>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #666; font-size: 0.85rem;">
                    Email
                </label>
                <div style="padding: 12px 16px; background: var(--color-cream); border: 2px solid var(--border-color); border-radius: 8px; font-size: 0.95rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                    <span>{{ $user->email }}</span>
                    @if($user->email_verified_at)
                        <span class="badge badge--green">
                            <span class="dot dot--green"></span>Verified
                        </span>
                    @else
                        <span class="badge badge--orange">
                            <span class="dot dot--orange"></span>Not Verified
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #666; font-size: 0.85rem;">
                    Registration Date
                </label>
                <div style="padding: 12px 16px; background: var(--color-cream); border: 2px solid var(--border-color); border-radius: 8px; font-size: 0.95rem;">
                    {{ $user->created_at->format('d M Y, H:i') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Mode -->
    <div id="editMode" style="display: none;">
        <form method="POST" action="{{ route('customer.account.update') }}" id="profileForm">
            @csrf
            @method('PATCH')

            <div style="display: grid; gap: 20px;">
                <div>
                    <label for="name" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 0.85rem; color: #666;">
                        Full Name <span style="color: var(--color-coral);">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="255"
                        style="width: 100%; padding: 10px 14px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 0.95rem; transition: all 0.2s;"
                        placeholder="Enter full name"
                    >
                    @error('name')
                        <span style="color: var(--color-coral); font-size: 0.85rem; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="email" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 0.85rem; color: #666;">
                        Email <span style="color: var(--color-coral);">*</span>
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email', $user->email) }}"
                        required
                        maxlength="255"
                        style="width: 100%; padding: 10px 14px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 0.95rem; transition: all 0.2s;"
                        placeholder="email@example.com"
                    >
                    @error('email')
                        <span style="color: var(--color-coral); font-size: 0.85rem; margin-top: 4px; display: block;">{{ $message }}</span>
                    @enderror
                    <small style="color: #666; font-size: 0.85rem; margin-top: 4px; display: block;">
                        Changing email will require re-verification
                    </small>
                </div>

                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <button type="submit" class="admin-header__btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Save Changes
                    </button>
                    <button type="button" onclick="toggleEditMode()" class="admin-header__btn admin-header__btn--secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        Cancel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>


<!-- Password Change Card -->
<div class="dash-card">
    <h3 class="dash-card__title">Change Password</h3>

    <form method="POST" action="{{ route('customer.account.change-password') }}">
        @csrf

        <div style="display: grid; gap: 20px;">
            <div>
                <label for="current_password" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 0.85rem; color: #666;">
                    Current Password <span style="color: var(--color-coral);">*</span>
                </label>
                <input 
                    type="password" 
                    id="current_password" 
                    name="current_password" 
                    required
                    style="width: 100%; padding: 10px 14px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 0.95rem; transition: all 0.2s;"
                    placeholder="Enter current password"
                >
                @error('current_password')
                    <span style="color: var(--color-coral); font-size: 0.85rem; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 0.85rem; color: #666;">
                    New Password <span style="color: var(--color-coral);">*</span>
                </label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    minlength="8"
                    style="width: 100%; padding: 10px 14px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 0.95rem; transition: all 0.2s;"
                    placeholder="Minimum 8 characters"
                >
                @error('password')
                    <span style="color: var(--color-coral); font-size: 0.85rem; margin-top: 4px; display: block;">{{ $message }}</span>
                @enderror
                <small style="color: #666; font-size: 0.85rem; margin-top: 4px; display: block;">
                    Password must be at least 8 characters
                </small>
            </div>

            <div>
                <label for="password_confirmation" style="display: block; font-weight: 600; margin-bottom: 8px; font-size: 0.85rem; color: #666;">
                    Confirm New Password <span style="color: var(--color-coral);">*</span>
                </label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required
                    minlength="8"
                    style="width: 100%; padding: 10px 14px; border: 2px solid var(--border-color); border-radius: 8px; font-size: 0.95rem; transition: all 0.2s;"
                    placeholder="Re-enter new password"
                >
            </div>

            <button type="submit" class="admin-header__btn" style="width: 100%; justify-content: center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Change Password
            </button>
        </div>
    </form>
</div>

@push('styles')
<style>
/* ─── Dashboard Layout ───────────────────────────────────────── */
.dash-welcome         { margin-bottom: 28px; }
.dash-welcome__title  { font-family: var(--font-heading); font-size: 1.7rem; font-weight: 700; margin-bottom: 6px; }
.dash-welcome__sub    { color: #666; font-size: .95rem; }

/* Card container */
.dash-card         { background: var(--color-white); border: var(--border-width) solid var(--border-color); border-radius: 12px; padding: 24px; box-shadow: var(--shadow-brutal); margin-bottom: 20px; }
.dash-card__title  { font-family: var(--font-heading); font-size: 1.2rem; font-weight: 700; margin-bottom: 20px; }

/* Badges */
.badge         { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border: 2px solid var(--border-color); border-radius: 50px; font-size: .72rem; font-weight: 700; text-transform: uppercase; }
.badge--green  { background: var(--color-pastel-green); }
.badge--orange { background: var(--color-pastel-yellow); }
.dot           { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
.dot--green    { background: #4caf50; }
.dot--orange   { background: #ff9800; }

input[type="password"]:focus,
input[type="text"]:focus,
input[type="email"]:focus {
    outline: none;
    border-color: var(--color-coral);
    box-shadow: 0 0 0 3px rgba(255, 99, 71, 0.1);
}
</style>
@endpush

@push('scripts')
<script>
function toggleEditMode() {
    const viewMode = document.getElementById('viewMode');
    const editMode = document.getElementById('editMode');
    const editBtn = document.getElementById('editBtn');
    const editBtnText = document.getElementById('editBtnText');
    
    if (viewMode.style.display === 'none') {
        // Switch to view mode
        viewMode.style.display = 'block';
        editMode.style.display = 'none';
        editBtnText.textContent = 'Edit Profile';
        editBtn.classList.remove('admin-header__btn--secondary');
    } else {
        // Switch to edit mode
        viewMode.style.display = 'none';
        editMode.style.display = 'block';
        editBtnText.textContent = 'Cancel';
        editBtn.classList.add('admin-header__btn--secondary');
    }
}

// Show edit mode if there are validation errors
@if($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        toggleEditMode();
    });
@endif
</script>
@endpush

@endsection
