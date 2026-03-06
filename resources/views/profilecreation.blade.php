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

    /* Kék szín a kiválasztott elemeknek */
    .interest-tag.selected {
        background-color: #0d6efd;
        color: #fff;
        border-color: #0d6efd;
    }
</style>

<div class="container reg-box">
    <div id="step-profile" class="step active">
        <h2>🌍 CREATE PROFILE</h2>

        <form action="/profile-creation" method="POST" enctype="multipart/form-data">
             @csrf

            <div class="avatar-wrapper">
                <div class="avatar-preview" id="avatar-container">
                    <img id="image-preview" src="" style="display:none; width:100%; height:100%; object-fit:cover; border-radius:50%;">
                    <span id="avatar-letter">?</span>
                </div>

                <input type="file" name="profile_image" id="profile_image" style="display: none;" accept="image/*">
                <a href="#" onclick="document.getElementById('profile_image').click(); return false;" style="font-size: 0.9em; color: var(--accent-color);">
                    Upload profile picture
                </a>
            </div>

            <div class="form-group">
                <label>Display Name</label>
                <input type="text" name="display_name" id="display-name" class="form-control" placeholder="e.g. John" value="{{ old('display_name') }}">
                @error('display_name') <div style="color:red; margin-top:5px; font-size:0.9em;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Gender</label>
                <div class="gender-options">
                    <label class="gender-label">
                        <input type="radio" name="gender" value="male" @checked(old('gender', 'male') == 'male')> &nbsp; Male
                    </label>
                    <label class="gender-label">
                        <input type="radio" name="gender" value="female" @checked(old('gender') == 'female')> &nbsp; Female
                    </label>
                </div>
                @error('gender') <div style="color:red; margin-top:5px; font-size:0.9em;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
                @error('birth_date') <div style="color:red; margin-top:5px; font-size:0.9em;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Bio (Max 500 characters)</label>
                <textarea name="bio" id="profile-bio" class="form-control" rows="4" maxlength="500" placeholder="Write a few words about yourself...">{{ old('bio') }}</textarea>
                <div style="text-align: right; font-size: 0.8em; color: #666; margin-top: 5px;">
                    <span id="bio-count">{{ strlen(old('bio', '')) }}</span>/500
                </div>
                @error('bio') <div style="color:red; margin-top:5px; font-size:0.9em;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Interests</label>
                <div class="interests-container" style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 5px; display: flex; flex-wrap: wrap; gap: 10px; background-color: #fafafa;">
                    @foreach($allInterests as $interest)
                        @php
                            // Ellenőrizzük, hogy volt-e hiba, és újra ki kell-e jelölni (old('interests'))
                            $isSelected = is_array(old('interests')) && in_array($interest->interests_id, old('interests'));
                        @endphp

                        <label class="interest-tag-label">
                            <input type="checkbox" name="interests[]" value="{{ $interest->interests_id }}" style="display: none"
                                onchange="toggleInterest(this, '{{ $interest->interests_id }}')"
                                @checked($isSelected)>

                            {{-- Maga a kattintható dizájnolt gomb --}}
                            <span id="tag-{{ $interest->interests_id }}" class="interest-tag {{ $isSelected ? 'selected' : '' }}">
                                {{ $interest->name }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('interests')
                    <div style="color:red; margin-top:5px; font-size:0.9em;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary mt-3">CREATE PROFILE</button>
        </form>
    </div>
</div>
<script>
    // Dinamikus színezés az érdeklődési köröknél
    function toggleInterest(checkbox, id) {
        const tag = document.getElementById('tag-' + id);
        if (checkbox.checked) {
            tag.classList.add('selected');
        } else {
            tag.classList.remove('selected');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // 1. Profil kép előnézet kezelése
        const fileInput = document.getElementById('profile_image');
        const preview = document.getElementById('image-preview');
        const letter = document.getElementById('avatar-letter');
        const nameInput = document.getElementById('display-name');

        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block'; // Kép megjelenítése
                    letter.style.display = 'none';   // Betű elrejtése
                }

                if (this.files[0]) {
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }

        // 2. Név kezdőbetűjének dinamikus frissítése (Avatar Letter)
        if (nameInput && letter) {
            nameInput.addEventListener('input', function() {
                const val = this.value.trim();
                // Csak akkor frissítjük a betűt, ha nincs éppen kép elől
                if (preview.style.display === 'none' || !preview.src) {
                    letter.innerText = val.length > 0 ? val.charAt(0).toUpperCase() : '?';
                }
            });

            // Kezdőérték beállítása (pl. ha hiba után tér vissza az oldal)
            if(nameInput.value.trim().length > 0 && preview.style.display === 'none') {
                letter.innerText = nameInput.value.trim().charAt(0).toUpperCase();
            }
        }

        // 3. Bio Character Counter
        const bioInput = document.getElementById('profile-bio');
        const bioCount = document.getElementById('bio-count');

        if (bioInput && bioCount) {
            bioInput.addEventListener('input', function() {
                const currentLength = this.value.length;
                bioCount.innerText = currentLength;
                bioCount.style.color = currentLength >= 500 ? 'red' : '#666';
            });
        }
    }); // Itt zárul le rendesen a DOMContentLoaded
</script>
@endsection
