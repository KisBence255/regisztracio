@extends('layout')

@section('content')

<style>
    .interest-tag-label {
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 5px;
        margin: 0;
    }

    .interest-tag {
        display: inline-block;
        padding: 6px 12px;
        border: 1px solid #ced4da;
        border-radius: 20px;
        transition: all 0.2s ease-in-out;
        background-color: #f8f9fa;
        color: #333;
        user-select: none;
    }

    .interest-tag.selected {
        background-color: #0d6efd;
        color: #fff;
        border-color: #0d6efd;
    }
</style>

<div class="container mt-4 mb-5">
    <div class="hatter">
        <h2>Edit Profile</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="p-4 rounded" style="background: rgba(255, 255, 255, 0.6); border: 1px solid #e1e5ea;">
                    <h4 style="color: var(--accent-color); margin-bottom: 20px;">Account Details</h4>

                    <div class="mb-3">
                        <small class="text-muted d-block fw-bold">Username</small>
                        <span class="fs-5">{{ $user->username }}</span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block fw-bold">Email Address</small>
                        <span>{{ $user->email }}</span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block fw-bold">Role</small>
                        <span class="badge bg-info text-dark">{{ ucfirst($user->role) }}</span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block fw-bold">Registration Date</small>
                        <span>{{ \Carbon\Carbon::parse($user->created_at)->format('Y-m-d H:i') }}</span>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label for="display_name">Display Name</label>
                            <input type="text" name="display_name" id="display_name" class="form-control" value="{{ old('display_name', $profile->display_name ?? '') }}">
                            @error('display_name') <div class="error-msg" style="display:block; color: red;">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 form-group mb-3">
                            <label for="birth_date">Date of Birth</label>
                            @if(!empty($profile->birth_date))
                                <input type="date" class="form-control bg-light" value="{{ $profile->birth_date }}" readonly>
                                <small class="text-muted">Cannot be changed later.</small>
                            @else
                                <input type="date" name="birth_date" id="birth_date" class="form-control" value="{{ old('birth_date') }}">
                                @error('birth_date') <div class="error-msg" style="display:block; color: red;">{{ $message }}</div> @enderror
                            @endif
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="gender">Gender</label>
                        @if(!empty($profile->gender))
                            <input type="text" class="form-control bg-light" value="{{ $profile->gender == 'male' ? 'Male' : 'Female' }}" readonly>
                            <small class="text-muted">Cannot be changed later.</small>
                        @else
                            <select name="gender" id="gender" class="form-control">
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender') <div class="error-msg" style="display:block; color: red;">{{ $message }}</div> @enderror
                        @endif
                    </div>

                    <div class="form-group mb-3">
                        <label for="bio">Bio</label>
                        <textarea name="bio" id="bio" rows="4" class="form-control">{{ old('bio', $profile->bio ?? '') }}</textarea>
                        @error('bio') <div class="error-msg" style="display:block; color: red;">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group mt-4">
                        <label>Interests (Select multiple)</label>
                        <div class="border rounded p-3" style="max-height: 180px; overflow-y: auto; background-color: #fff; border-color: #e1e5ea !important; display: flex; flex-wrap: wrap; gap: 10px;">
                            @foreach($all_interests as $interest)
                                @php
                                    $isSelected = is_array(old('interests'))
                                        ? in_array($interest->interests_id, old('interests'))
                                        : in_array($interest->interests_id, $user_interest_ids);
                                @endphp

                                <label class="interest-tag-label">
                                    <input type="checkbox" name="interests[]" value="{{ $interest->interests_id }}" style="display: none"
                                        onchange="toggleInterest(this, '{{ $interest->interests_id }}')"
                                        @checked($isSelected)>

                                    <span id="tag-{{ $interest->interests_id }}" class="interest-tag {{ $isSelected ? 'selected' : '' }}">
                                        {{ $interest->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('interests') <div class="error-msg" style="display:block; color: red;">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary mt-4">Save Changes</button>
                </form>

                <hr class="my-5">

                <h4 style="color: var(--accent-color); margin-bottom: 20px;">Change Password</h4>

                @if(session('password_success'))
                    <div class="alert alert-success">{{ session('password_success') }}</div>
                @endif
                @if(session('password_error'))
                    <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;">{{ session('password_error') }}</div>
                @endif

                <form action="{{ route('profile.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="current_password">Current Password</label>
                        <div class="position-relative">
                            <input type="password" name="current_password" id="current_password" class="form-control pe-5" required>
                            <span class="position-absolute" style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: #6c757d;" onclick="togglePasswordVisibility('current_password', 'eye-icon-1')">
                                <svg id="eye-icon-1" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
                            </span>
                        </div>
                        @error('current_password') <div class="error-msg" style="display:block; color: red;">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label for="new_password">New Password</label>
                            <div class="position-relative">
                                <input type="password" name="new_password" id="new_password" class="form-control pe-5" required>
                                <span class="position-absolute" style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: #6c757d;" onclick="togglePasswordVisibility('new_password', 'eye-icon-2')">
                                    <svg id="eye-icon-2" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
                                </span>
                            </div>
                            @error('new_password') <div class="error-msg" style="display:block; color: red;">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 form-group mb-3">
                            <label for="new_password_confirmation">Confirm New Password</label>
                            <div class="position-relative">
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control pe-5" required>
                                <span class="position-absolute" style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: #6c757d;" onclick="togglePasswordVisibility('new_password_confirmation', 'eye-icon-3')">
                                    <svg id="eye-icon-3" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
                                </span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-info mt-2 text-white">Save Password</button>
                </form>

                <hr class="my-5">
                <h4 style="color: #dc3545; margin-bottom: 20px;">Danger Zone</h4>

                <div class="p-4 rounded border border-danger bg-white">
                    <p class="text-muted" style="margin-bottom: 15px;">
                        By deleting your account, your data will become deactivated in the system. For security reasons, this process requires a verification code, which will be sent to your email address.
                    </p>

                    @if(session('deletion_error'))
                        <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;">{{ session('deletion_error') }}</div>
                    @endif

                    @if(session('deletion_code_sent'))
                        <div class="alert alert-success" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;">{{ session('deletion_code_sent') }}</div>

                        <form action="{{ route('profile.delete.confirm') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="deletion_code">6-digit verification code</label>
                                <input type="text" name="deletion_code" id="deletion_code" class="form-control" placeholder="123456" required>
                            </div>
                            <button type="submit" class="btn btn-danger mt-2">Permanently deactivate account</button>
                        </form>
                    @else
                        <form action="{{ route('profile.delete.send_code') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">Request deletion code via email</button>
                        </form>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function toggleInterest(checkbox, id) {
        const tag = document.getElementById('tag-' + id);
        if (checkbox.checked) {
            tag.classList.add('selected');
        } else {
            tag.classList.remove('selected');
        }
    }

    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        const eyeOpen = '<path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/>';
        const eyeClosed = '<path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.134 13.134 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.165.165-.337.328-.517.486l-.708-.709z"/><path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829l.822.822zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829z"/><path d="M3.35 5.47c-.18.16-.353.322-.518.487A13.134 13.134 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7.029 7.029 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12-.708.708z"/>';

        if (input.type === "password") {
            input.type = "text";
            icon.innerHTML = eyeClosed;
        } else {
            input.type = "password";
            icon.innerHTML = eyeOpen;
        }
    }
</script>
@endsection
