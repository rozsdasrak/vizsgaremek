@extends('layout')

@section('title', 'Jelszó Megváltoztatása - Dealr')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <!-- Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="text-center fw-bold mb-4">Jelszó Megváltoztatása</h2>

                        <form action="{{ route('password.update') }}" method="POST" id="passwordForm">
                            @csrf

                            <!-- Current Password -->
                            <div class="mb-4">
                                <label for="current_password" class="form-label fw-semibold">Jelenlegi Jelszó</label>
                                <div class="input-wrapper">
                                    <input type="password" class="form-control form-control-lg" id="current_password"
                                        name="current_password" placeholder="Add meg a jelenlegi jelszavad">
                                    <span class="validation-icon" id="current-icon"></span>
                                </div>
                                @error('current_password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password Requirements -->
                            <div class="alert alert-light border mb-4">
                                <p class="fw-semibold mb-2 small">Az új jelszónak tartalmaznia kell:</p>
                                <ul class="password-requirements mb-0 small" id="requirements">
                                    <li id="req-length">Legalább 8 karaktert</li>
                                    <li id="req-lowercase">Legalább 1 kisbetűt</li>
                                    <li id="req-uppercase">Legalább 1 nagybetűt</li>
                                    <li id="req-number">Legalább 1 számot</li>
                                    <li id="req-special">Legalább 1 speciális karaktert (!@#$%^&*)</li>
                                </ul>
                            </div>

                            <!-- New Password -->
                            <div class="mb-4">
                                <label for="new_password" class="form-label fw-semibold">Új Jelszó</label>
                                <div class="input-wrapper">
                                    <input type="password" class="form-control form-control-lg" id="new_password"
                                        name="new_password" placeholder="Add meg az új jelszót">
                                    <span class="validation-icon" id="new-icon"></span>
                                </div>
                                @error('new_password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirm New Password -->
                            <div class="mb-4">
                                <label for="new_password_confirmation" class="form-label fw-semibold">Új Jelszó
                                    Megerősítése</label>
                                <div class="input-wrapper">
                                    <input type="password" class="form-control form-control-lg"
                                        id="new_password_confirmation" name="new_password_confirmation"
                                        placeholder="Erősítsd meg az új jelszót">
                                    <span class="validation-icon" id="confirm-icon"></span>
                                </div>
                                <div class="match-indicator small mt-1" id="match-indicator"></div>
                                @error('new_password_confirmation')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3" id="submitBtn">
                                Jelszó Megváltoztatása
                            </button>

                            <!-- Back Link -->
                            <div class="text-center">
                                <a href="{{ route('profile') }}" class="text-decoration-none">
                                    ← Vissza a profilhoz
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Input Wrapper */
        .input-wrapper {
            position: relative;
            width: 100%;
        }

        .input-wrapper .form-control {
            width: 100%;
            padding-right: 45px;
        }

        /* Validation Icons */
        .validation-icon {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            pointer-events: none;
            color: transparent;
            font-weight: bold;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .validation-icon.valid {
            color: #28a745;
        }

        .validation-icon.invalid {
            color: #dc3545;
        }

        /* Input Validation States */
        input.valid {
            border-color: #28a745 !important;
            background-color: #f0fff4;
        }

        input.invalid {
            border-color: #dc3545 !important;
            background-color: #fff5f5;
        }

        /* Password Requirements List */
        .password-requirements {
            list-style: none;
            padding-left: 0;
            margin-left: 0;
        }

        .password-requirements li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 0.5rem;
            color: #666;
            transition: color 0.3s;
        }

        .password-requirements li::before {
            content: "✗";
            position: absolute;
            left: 0;
            color: #dc3545;
            font-weight: bold;
            transition: all 0.3s;
        }

        .password-requirements li.met {
            color: #28a745;
        }

        .password-requirements li.met::before {
            content: "✓";
            color: #28a745;
        }

        /* Match Indicator */
        .match-indicator {
            display: none;
            font-weight: 500;
        }

        .match-indicator.show {
            display: block;
        }

        .match-indicator.valid {
            color: #28a745;
        }

        .match-indicator.invalid {
            color: #dc3545;
        }

        /* Form Control Focus */
        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.15);
        }
    </style>

    <script>
        // ========================================
        // GET DOM ELEMENTS
        // ========================================
        const currentPassword = document.getElementById('current_password');
        const newPassword = document.getElementById('new_password');
        const confirmPassword = document.getElementById('new_password_confirmation');
        const submitBtn = document.getElementById('submitBtn');

        const currentIcon = document.getElementById('current-icon');
        const newIcon = document.getElementById('new-icon');
        const confirmIcon = document.getElementById('confirm-icon');

        const matchIndicator = document.getElementById('match-indicator');

        const reqLength = document.getElementById('req-length');
        const reqLowercase = document.getElementById('req-lowercase');
        const reqUppercase = document.getElementById('req-uppercase');
        const reqNumber = document.getElementById('req-number');
        const reqSpecial = document.getElementById('req-special');

        // ========================================
        // VALIDATION FUNCTIONS
        // ========================================

        function validateCurrentPassword() {
            const value = currentPassword.value;
            const isValid = value.length > 0;

            if (value.length === 0) {
                currentPassword.classList.remove('valid', 'invalid');
                currentIcon.classList.remove('valid', 'invalid');
                currentIcon.textContent = '';
                return null;
            }

            if (isValid) {
                currentPassword.classList.add('valid');
                currentPassword.classList.remove('invalid');
                currentIcon.textContent = '✓';
                currentIcon.classList.add('valid');
                currentIcon.classList.remove('invalid');
            } else {
                currentPassword.classList.add('invalid');
                currentPassword.classList.remove('valid');
                currentIcon.textContent = '✗';
                currentIcon.classList.add('invalid');
                currentIcon.classList.remove('valid');
            }

            return isValid;
        }

        function validateNewPassword() {
            const value = newPassword.value;

            if (value.length === 0) {
                newPassword.classList.remove('valid', 'invalid');
                newIcon.classList.remove('valid', 'invalid');
                newIcon.textContent = '';
                [reqLength, reqLowercase, reqUppercase, reqNumber, reqSpecial].forEach(req => {
                    req.classList.remove('met');
                });
                return null;
            }

            const hasLength    = value.length >= 8;
            const hasLowercase = /[a-z]/.test(value);
            const hasUppercase = /[A-Z]/.test(value);
            const hasNumber    = /[0-9]/.test(value);
            const hasSpecial   = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(value);

            reqLength.classList.toggle('met', hasLength);
            reqLowercase.classList.toggle('met', hasLowercase);
            reqUppercase.classList.toggle('met', hasUppercase);
            reqNumber.classList.toggle('met', hasNumber);
            reqSpecial.classList.toggle('met', hasSpecial);

            const isValid = hasLength && hasLowercase && hasUppercase && hasNumber && hasSpecial;

            if (isValid) {
                newPassword.classList.add('valid');
                newPassword.classList.remove('invalid');
                newIcon.textContent = '✓';
                newIcon.classList.add('valid');
                newIcon.classList.remove('invalid');
            } else {
                newPassword.classList.add('invalid');
                newPassword.classList.remove('valid');
                newIcon.textContent = '✗';
                newIcon.classList.add('invalid');
                newIcon.classList.remove('valid');
            }

            if (confirmPassword.value.length > 0) {
                validateConfirmPassword();
            }

            return isValid;
        }

        function validateConfirmPassword() {
            const newValue     = newPassword.value;
            const confirmValue = confirmPassword.value;

            if (confirmValue.length === 0) {
                confirmPassword.classList.remove('valid', 'invalid');
                confirmIcon.classList.remove('valid', 'invalid');
                confirmIcon.textContent = '';
                matchIndicator.classList.remove('show');
                return null;
            }

            const isValid = newValue === confirmValue && confirmValue.length > 0;

            if (isValid) {
                confirmPassword.classList.add('valid');
                confirmPassword.classList.remove('invalid');
                confirmIcon.textContent = '✓';
                confirmIcon.classList.add('valid');
                confirmIcon.classList.remove('invalid');
                matchIndicator.textContent = 'A jelszavak megegyeznek ✓';
                matchIndicator.classList.add('valid', 'show');
                matchIndicator.classList.remove('invalid');
            } else {
                confirmPassword.classList.add('invalid');
                confirmPassword.classList.remove('valid');
                confirmIcon.textContent = '✗';
                confirmIcon.classList.add('invalid');
                confirmIcon.classList.remove('valid');
                matchIndicator.textContent = 'A jelszavak nem egyeznek ✗';
                matchIndicator.classList.add('invalid', 'show');
                matchIndicator.classList.remove('valid');
            }

            return isValid;
        }

        function validateForm() {
            const currentValid = validateCurrentPassword();
            const newValid     = validateNewPassword();
            const confirmValid = validateConfirmPassword();

            const allValid = currentValid && newValid && confirmValid;
            submitBtn.disabled = !allValid;

            return allValid;
        }

        // ========================================
        // EVENT LISTENERS
        // ========================================
        currentPassword.addEventListener('input', validateForm);
        newPassword.addEventListener('input', validateForm);
        confirmPassword.addEventListener('input', validateForm);

        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                alert('Kérjük, töltse ki helyesen az összes mezőt!');
            }
        });

        // ========================================
        // INITIAL STATE
        // ========================================
        submitBtn.disabled = true;
    </script>
@endsection
