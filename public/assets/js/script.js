document.addEventListener('DOMContentLoaded', function() {

    // ==========================================
    // 1. REGISZTRÁCIÓ KEZELÉSE (/register)
    // ==========================================
    const regButton = document.getElementById('btn-register');

    if (regButton) {
        // Felhasználónév ellenőrzése (amikor kikattint a mezőből)
        const usernameInput = document.getElementById('reg-username');
        usernameInput.addEventListener('blur', function() {
            const username = this.value;
            if(username.length > 0) {
                fetch('/check-username', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ username: username })
                })
                .then(response => response.json())
                .then(data => {
                    const errUsername = document.getElementById('err-username');
                    if(data.exists) {
                        errUsername.innerText = 'Ez a felhasználónév már foglalt!';
                        errUsername.style.display = 'block';
                        regButton.disabled = true;
                    } else {
                        errUsername.style.display = 'none';
                        regButton.disabled = false;
                    }
                });
            }
        });

        // Regisztráció gomb megnyomása
        regButton.addEventListener('click', function(e) {
            e.preventDefault();

            // Adatok kinyerése
            const username = document.getElementById('reg-username').value;
            const email = document.getElementById('reg-email').value;
            const password = document.getElementById('reg-pass').value;
            const passwordRe = document.getElementById('reg-pass-re').value;
            const termsChecked = document.getElementById('terms-checkbox').checked;

            // Hibaüzenetek elrejtése minden új próbálkozásnál
            document.querySelectorAll('.error-msg').forEach(el => {
                el.style.display = 'none';
                el.innerText = '';
            });

            // Frontend validáció (jelszó egyezés)
            if(password !== passwordRe) {
                const errPass = document.getElementById('err-pass');
                errPass.innerText = 'A jelszavak nem egyeznek!';
                errPass.style.display = 'block';
                return;
            }

            // Küldés a szervernek (UserController@store)
            fetch('/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    username: username,
                    email: email,
                    password: password,
                    password_confirmation: passwordRe,
                    terms: termsChecked ? 'yes' : '' // A backend 'accepted' szabálya ezt várja
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Siker -> Továbbküldés (Email verifikációra)
                    window.location.href = data.redirect;
                } else {
                    // Hiba -> Megjelenítés a megfelelő mezők alatt
                    if (data.errors) {
                        if (data.errors.username) {
                            document.getElementById('err-username').innerText = data.errors.username[0];
                            document.getElementById('err-username').style.display = 'block';
                        }
                        if (data.errors.email) {
                            document.getElementById('err-email').innerText = data.errors.email[0];
                            document.getElementById('err-email').style.display = 'block';
                        }
                        if (data.errors.password) {
                            document.getElementById('err-pass').innerText = data.errors.password[0];
                            document.getElementById('err-pass').style.display = 'block';
                        }
                        if (data.errors.terms) {
                            const errTerms = document.getElementById('err-terms');
                            if(errTerms) {
                                errTerms.innerText = data.errors.terms[0];
                                errTerms.style.display = 'block';
                            } else {
                                alert(data.errors.terms[0]);
                            }
                        }
                    }
                }
            })
            .catch(error => console.error('Hiba:', error));
        });
    }



    // ==========================================
    // 3. PROFIL LÉTREHOZÁSA (/profile-creation)
    // ==========================================

    // A) Dinamikus Avatar (Első betű)
    const nameInput = document.getElementById('display-name');
    const avatarLetter = document.getElementById('avatar-letter');

    if (nameInput && avatarLetter) {
        nameInput.addEventListener('input', function() {
            const val = this.value.trim();
            if (val.length > 0) {
                avatarLetter.innerText = val.charAt(0).toUpperCase();
            } else {
                avatarLetter.innerText = '?';
            }
        });
    }

    // B) Bio Karakterszámláló
    const bioInput = document.getElementById('profile-bio');
    const bioCount = document.getElementById('bio-count');

    if (bioInput && bioCount) {
        bioInput.addEventListener('input', function() {
            const currentLength = this.value.length;
            bioCount.innerText = currentLength;
            bioCount.style.color = currentLength >= 500 ? 'red' : '#666';
        });
    }

    // C) Érdeklődési körök (UI kijelölés)
    const tags = document.querySelectorAll('.interest-tag');
    tags.forEach(tag => {
        tag.addEventListener('click', function() {
            this.classList.toggle('selected');
        });
    });

    // D) PROFIL ADATOK ELKÜLDÉSE (ÚJ RÉSZ)
    // Ehhez a HTML-ben a gombnak adj egy id="btn-profile-save" azonosítót!
    const profileSaveBtn = document.getElementById('btn-profile-save');

    if (profileSaveBtn) {
        profileSaveBtn.addEventListener('click', function(e) {
            e.preventDefault();

            // Adatok összegyűjtése
            const displayName = document.getElementById('display-name').value;
            const gender = document.querySelector('input[name="gender"]:checked').value;
            const birthDate = document.getElementById('birth-date').value;
            const bio = document.getElementById('profile-bio').value;

            // AJAX kérés küldése (ProfilController@store)
            fetch('/profile-creation', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    display_name: displayName,
                    gender: gender,
                    birth_date: birthDate,
                    bio: bio
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Sikerült! Irány a főoldal.
                    window.location.href = data.redirect;
                } else {
                    // Hibák kezelése (Itt most egyszerű alerttel oldjuk meg, de csinálhatsz alá div-eket is mint a regisztrációnál)
                    if (data.errors) {
                        let errorText = "Kérlek javítsd a következő hibákat:\n";
                        for (let key in data.errors) {
                            errorText += "- " + data.errors[key][0] + "\n";
                        }
                        alert(errorText);
                    } else if (data.message) {
                        alert(data.message);
                    }
                }
            })
            .catch(error => console.error('Hiba a profil mentésekor:', error));
        });
    }

});

// ==========================================
// Segédfüggvény: Jelszó megjelenítése
// ==========================================
function togglePass(inputId) {
    const input = document.getElementById(inputId);
    if (input) {
        input.type = input.type === "password" ? "text" : "password";
    }
}
