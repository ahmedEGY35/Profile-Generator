<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Profile Generator') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="page-wrapper">
        <form action="{{ url('/') }}" method="POST" id="profile-form" class="top-bar">
            @csrf
            <div class="input-group">
                <label for="profile-count" class="prompt-label">
                    Select the number of profiles you want
                </label>
                <input
                    type="number"
                    id="profile-count"
                    name="count"
                    min="1"
                    max="12"
                    value="{{ old('count') }}"
                    placeholder="1 - 12"
                    class="count-input"
                    required
                >
            </div>

            <button type="submit" class="generate-btn">
                Generate Profile
            </button>
        </form>

        <div class="filter-bar">
            <span class="filter-label">Remove from profiles:</span>
            <div class="checkbox-list">
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        form="profile-form"
                        name="hidden_fields[]"
                        value="first_name"
                        class="field-toggle"
                        data-field="first_name"
                        @checked(in_array('first_name', old('hidden_fields', [])))
                    >
                    <span>First Name</span>
                </label>
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        form="profile-form"
                        name="hidden_fields[]"
                        value="last_name"
                        class="field-toggle"
                        data-field="last_name"
                        @checked(in_array('last_name', old('hidden_fields', [])))
                    >
                    <span>Last Name</span>
                </label>
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        form="profile-form"
                        name="hidden_fields[]"
                        value="postal_code"
                        class="field-toggle"
                        data-field="postal_code"
                        @checked(in_array('postal_code', old('hidden_fields', [])))
                    >
                    <span>Zip Code</span>
                </label>
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        form="profile-form"
                        name="hidden_fields[]"
                        value="email"
                        class="field-toggle"
                        data-field="email"
                        @checked(in_array('email', old('hidden_fields', [])))
                    >
                    <span>Username</span>
                </label>
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        form="profile-form"
                        name="hidden_fields[]"
                        value="password"
                        class="field-toggle"
                        data-field="password"
                        @checked(in_array('password', old('hidden_fields', [])))
                    >
                    <span>Password</span>
                </label>
            </div>
        </div>

        <div class="filter-bar" id="copy-all-bar">
            <span class="filter-label">Copy All:</span>
            <div class="checkbox-list">
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        class="copy-toggle"
                        data-field="first_name"
                        data-copy-target="first_name"
                        data-label="First Names"
                    >
                    <span>First Names</span>
                </label>
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        class="copy-toggle"
                        data-field="last_name"
                        data-copy-target="last_name"
                        data-label="Last Names"
                    >
                    <span>Last Names</span>
                </label>
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        class="copy-toggle"
                        data-field="postal_code"
                        data-copy-target="state"
                        data-label="States"
                    >
                    <span>States</span>
                </label>
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        class="copy-toggle"
                        data-field="postal_code"
                        data-copy-target="zip"
                        data-label="Zip Codes"
                    >
                    <span>Zip Codes</span>
                </label>
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        class="copy-toggle"
                        data-field="email"
                        data-copy-target="email"
                        data-label="Usernames"
                    >
                    <span>Usernames</span>
                </label>
                <label class="checkbox-item">
                    <input
                        type="checkbox"
                        class="copy-toggle"
                        data-field="password"
                        data-copy-target="password"
                        data-label="Passwords"
                    >
                    <span>Passwords</span>
                </label>
            </div>
        </div>

        <main class="profiles-grid">
            @if(isset($profiles) && count($profiles) > 0)
                @foreach($profiles as $profile)
                    @php
                        $postalParts = explode(' ', $profile['postal_code'], 2);
                        $stateCode   = count($postalParts) === 2 ? $postalParts[0] : '';
                        $zipOnly     = count($postalParts) === 2 ? $postalParts[1] : $profile['postal_code'];
                    @endphp
                    <div class="profile-card">
                        <span class="profile-index">#{{ $loop->iteration }}</span>
                        <div class="card-row">
                            <span data-field="first_name" data-copy="first_name">{{ $profile['first_name'] }}</span>
                            <span data-field="last_name" data-copy="last_name">{{ $profile['last_name'] }}</span>
                        </div>
                        <div class="card-row">
                            <span data-field="postal_code">@if($stateCode)<span data-copy="state">{{ $stateCode }}</span> @endif<span data-copy="zip">{{ $zipOnly }}</span></span>
                            <span data-field="email" data-copy="email">{{ $profile['email'] }}</span>
                        </div>
                        <div class="card-row">
                            <span data-field="password" data-copy="password">{{ $profile['password'] }}</span>
                        </div>
                    </div>
                @endforeach
            @else
                @for($i = 0; $i < 12; $i++)
                    <div class="profile-card">
                        <span class="profile-index">#{{ $i + 1 }}</span>
                        <div class="card-row">
                            <span data-field="first_name" data-copy="first_name">First Name</span>
                            <span data-field="last_name" data-copy="last_name">Last Name</span>
                        </div>
                        <div class="card-row">
                            <span data-field="postal_code"><span data-copy="state">State</span> <span data-copy="zip">Zip code</span></span>
                            <span data-field="email" data-copy="email">firstnamelastname101</span>
                        </div>
                        <div class="card-row">
                            <span data-field="password" data-copy="password">Password</span>
                        </div>
                    </div>
                @endfor
            @endif
        </main>
    </div>

    <div id="copy-toast" class="copy-toast" role="status" aria-live="polite"></div>

    <script>
        function applyFieldFilters() {
            document.querySelectorAll('.field-toggle').forEach((checkbox) => {
                const field = checkbox.dataset.field;
                const isHidden = checkbox.checked;

                // Hide/show the field inside all profile cards
                document.querySelectorAll(`.profiles-grid [data-field="${field}"]`).forEach((el) => {
                    el.style.display = isHidden ? 'none' : '';
                    el.classList.toggle('is-hidden', isHidden);
                });

                // Hide/show all matching checkbox options inside Copy All (e.g. both States and Zip Codes for postal_code)
                document.querySelectorAll(`.copy-toggle[data-field="${field}"]`).forEach((copyCheckbox) => {
                    const copyItem = copyCheckbox.closest('.checkbox-item');
                    if (copyItem) {
                        copyItem.style.display = isHidden ? 'none' : '';
                    }
                    if (isHidden && copyCheckbox.checked) {
                        copyCheckbox.checked = false;
                    }
                });
            });

            // Hide empty rows inside profile cards
            document.querySelectorAll('.card-row').forEach((row) => {
                const visibleItems = Array.from(row.querySelectorAll(':scope > span')).filter(
                    (span) => span.style.display !== 'none'
                );
                row.style.display = visibleItems.length === 0 ? 'none' : '';
            });

            // Hide the entire Copy All row if all fields are removed
            const copyAllBar = document.getElementById('copy-all-bar');
            if (copyAllBar) {
                const visibleCopyItems = Array.from(copyAllBar.querySelectorAll('.checkbox-item')).filter(
                    (item) => item.style.display !== 'none'
                );
                copyAllBar.style.display = visibleCopyItems.length === 0 ? 'none' : '';
            }
        }

        document.querySelectorAll('.field-toggle').forEach((checkbox) => {
            checkbox.addEventListener('change', applyFieldFilters);
        });

        applyFieldFilters();

        let toastTimeout;

        function showCopyToast(message) {
            const toast = document.getElementById('copy-toast');
            toast.textContent = message;
            toast.classList.add('is-visible');

            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                toast.classList.remove('is-visible');
            }, 3000);
        }

        async function copyTextToClipboard(text) {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
            } else {
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
            }
        }

        async function handleCopyAll() {
            const checkedBoxes = Array.from(document.querySelectorAll('.copy-toggle:checked'));

            if (checkedBoxes.length === 0) {
                document.getElementById('copy-toast').classList.remove('is-visible');
                return;
            }

            const selectedTargets = checkedBoxes.map((cb) => cb.dataset.copyTarget);
            const selectedLabels = checkedBoxes.map((cb) => cb.dataset.label);

            const cards = document.querySelectorAll('.profiles-grid .profile-card');
            const lines = [];

            cards.forEach((card) => {
                const values = selectedTargets
                    .map((target) => {
                        const el = card.querySelector(`[data-copy="${target}"]`);
                        return el ? el.textContent.trim() : '';
                    })
                    .filter(Boolean);

                if (values.length > 0) {
                    lines.push(values.join(' '));
                }
            });

            if (lines.length > 0) {
                await copyTextToClipboard(lines.join('\n'));
                showCopyToast(`All ${selectedLabels.join(', ')} are copied successfully`);
            }
        }

        document.querySelectorAll('.copy-toggle').forEach((checkbox) => {
            checkbox.addEventListener('change', handleCopyAll);
        });
    </script>
</body>
</html>
