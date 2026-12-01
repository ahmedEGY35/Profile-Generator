<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(config('app.name', 'Profile Generator')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <div class="page-wrapper">
        <form action="<?php echo e(url('/')); ?>" method="POST" id="profile-form" class="top-bar">
            <?php echo csrf_field(); ?>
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
                    value="<?php echo e(old('count')); ?>"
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
                        <?php if(in_array('first_name', old('hidden_fields', []))): echo 'checked'; endif; ?>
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
                        <?php if(in_array('last_name', old('hidden_fields', []))): echo 'checked'; endif; ?>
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
                        <?php if(in_array('postal_code', old('hidden_fields', []))): echo 'checked'; endif; ?>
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
                        <?php if(in_array('password', old('hidden_fields', []))): echo 'checked'; endif; ?>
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
                        <?php if(in_array('email', old('hidden_fields', []))): echo 'checked'; endif; ?>
                    >
                    <span>Username</span>
                </label>
            </div>
        </div>

        <main class="profiles-grid">
            <?php if(isset($profiles) && count($profiles) > 0): ?>
                <?php $__currentLoopData = $profiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="profile-card">
                        <span class="profile-index">#<?php echo e($loop->iteration); ?></span>
                        <div class="card-row">
                            <span data-field="first_name"><?php echo e($profile['first_name']); ?></span>
                            <span data-field="last_name"><?php echo e($profile['last_name']); ?></span>
                        </div>
                        <div class="card-row">
                            <span data-field="postal_code"><?php echo e($profile['postal_code']); ?></span>
                            <span data-field="password"><?php echo e($profile['password']); ?></span>
                        </div>
                        <div class="card-row">
                            <span data-field="email"><?php echo e($profile['email']); ?></span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <?php for($i = 0; $i < 12; $i++): ?>
                    <div class="profile-card">
                        <span class="profile-index">#<?php echo e($i + 1); ?></span>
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
                <?php endfor; ?>
            <?php endif; ?>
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
<?php /**PATH E:\My_projects\Profile Generator\Profile_Generator\resources\views/home.blade.php ENDPATH**/ ?>