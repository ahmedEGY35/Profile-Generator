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
                        value="password"
                        class="field-toggle"
                        data-field="password"
                        @checked(in_array('password', old('hidden_fields', [])))
                    >
                    <span>Password</span>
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
            </div>
        </div>

        <main class="profiles-grid">
            @if(isset($profiles) && count($profiles) > 0)
                @foreach($profiles as $profile)
                    <div class="profile-card">
                        <span class="profile-index">#{{ $loop->iteration }}</span>
                        <div class="card-row">
                            <span data-field="first_name">{{ $profile['first_name'] }}</span>
                            <span data-field="last_name">{{ $profile['last_name'] }}</span>
                        </div>
                        <div class="card-row">
                            <span data-field="postal_code">{{ $profile['postal_code'] }}</span>
                            <span data-field="password">{{ $profile['password'] }}</span>
                        </div>
                        <div class="card-row">
                            <span data-field="email">{{ $profile['email'] }}</span>
                        </div>
                    </div>
                @endforeach
            @else
                @for($i = 0; $i < 12; $i++)
                    <div class="profile-card">
                        <span class="profile-index">#{{ $i + 1 }}</span>
                        <div class="card-row">
                            <span data-field="first_name">First Name</span>
                            <span data-field="last_name">Last Name</span>
                        </div>
                        <div class="card-row">
                            <span data-field="postal_code">Postal code</span>
                            <span data-field="password">Password</span>
                        </div>
                        <div class="card-row">
                            <span data-field="email">firstnamelastname101@outlook.com</span>
                        </div>
                    </div>
                @endfor
            @endif
        </main>
    </div>

    <script>
        function applyFieldFilters() {
            document.querySelectorAll('.field-toggle').forEach((checkbox) => {
                const field = checkbox.dataset.field;
                const targets = document.querySelectorAll(`.profiles-grid [data-field="${field}"]`);

                targets.forEach((el) => {
                    el.classList.toggle('is-hidden', checkbox.checked);
                });
            });

            document.querySelectorAll('.card-row').forEach((row) => {
                const visibleItems = row.querySelectorAll('span:not(.is-hidden)');
                row.classList.toggle('is-hidden', visibleItems.length === 0);
            });
        }

        document.querySelectorAll('.field-toggle').forEach((checkbox) => {
            checkbox.addEventListener('change', applyFieldFilters);
        });

        applyFieldFilters();
    </script>
</body>
</html>
