<?php require_once __DIR__ . '/../../../app/includes/cssheader.php'; ?>
<div class="register-page">

    <div class="register-card">

        <!-- LEFT SIDE: Registration Form -->
        <div class="register-form-panel">

            <!-- Logo: Add your logo path inside src -->
            <a href="<?= url('/home') ?>">
                <div class="register-logo">
                    <img src="<?= url('assets/logo/company-logo.PNG') ?>" alt="Abimanya Doors Logo">
                </div>
            </a>

            <div class="register-heading">
                <h2>Create Your Account</h2>
                <p>Register to start customizing your doors.</p>
            </div>

            <div id="formAlert" class="alert alert-danger d-none" role="alert">
                Please correct the errors in the form.
            </div>

            <div id="formSuccessAlert" class="alert alert-success d-none" role="alert">
                User registration successfully!.
            </div>

            <form id="registerForm" action="" method="POST" novalidate>

                <!-- Personal Information -->
                <h2 class="section-heading">
                    <i class="bi bi-person me-2"></i>
                    Personal Information
                </h2>

                <div class="row">

                    <!-- Full Name -->
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">
                            Full Name <span class="required-star">*</span>
                        </label>

                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name" minlength="2" maxlength="100" autocomplete="name" required>

                        <div class="field-error" id="nameError"></div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">
                            Email Address <span class="required-star">*</span>
                        </label>

                        <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" maxlength="254" autocomplete="email" required>

                        <div class="field-error" id="emailError"></div>
                    </div>

                    <!-- Username -->
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">
                            Username <span class="required-star">*</span>
                        </label>

                        <input type="text" class="form-control" id="username" name="username" placeholder="Choose a username" minlength="3" maxlength="30" autocomplete="username" required>

                        <div class="field-error" id="usernameError"></div>

                        <div class="password-hint">
                            3–30 characters: letters, numbers, dots and underscores.
                        </div>
                    </div>

                    <!-- project Name -->
                    <div class="col-md-6 mb-3">
                        <label for="projectname" class="form-label">
                            Project Name <span class="required-star">*</span>
                        </label>

                        <input type="text" class="form-control" id="projectname" name="projectname" placeholder="Enter project name" required>

                        <div class="field-error" id="projectnameError"></div>
                    </div>


                    <!-- Phone -->
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">
                            Phone Number <span class="required-star">*</span>
                        </label>

                        <input type="tel" class="form-control" id="phone" name="phone_input" placeholder="Enter phone number" autocomplete="tel" required>

                        <div class="field-error" id="phoneError"></div>

                        <input type="hidden" name="phone_e164" id="phone_e164">

                        <input type="hidden" name="country_iso2" id="country_iso2">

                        <input type="hidden" name="country_name" id="country_name">

                        <div class="password-hint">
                            Select your country using the flag dropdown.
                        </div>
                    </div>

                </div>

                <!-- Address Information -->
                <h2 class="section-heading mt-4">
                    <i class="bi bi-geo-alt me-2"></i>
                    Address Information
                </h2>

                <div class="row">

                    <!-- State -->
                    <!-- <div class="col-md-6 mb-3">
                        <label for="state" class="form-label">
                            State / Province
                            <span class="required-star">*</span>
                        </label>

                        <input type="text" class="form-control" id="state" name="state" placeholder="Enter state or province" minlength="2" maxlength="100" autocomplete="address-level1" required>

                        <div class="field-error" id="stateError"></div>
                    </div> -->

                    <!-- City -->
                    <!-- <div class="col-md-6 mb-3">
                        <label for="city" class="form-label">
                            City <span class="required-star">*</span>
                        </label>

                        <input type="text" class="form-control" id="city" name="city" placeholder="Enter city" minlength="2" maxlength="100" autocomplete="address-level2" required>

                        <div class="field-error" id="cityError"></div>
                    </div> -->


                    <!-- Country -->
                    <div class="col-md-6 mb-3">
                        <label for="country" class="form-label">
                            Country <span class="required-star">*</span>
                        </label>

                        <select class="form-select" id="country" name="country" required>
                            <option value="">Select Country</option>
                        </select>

                        <div class="field-error" id="countryError"></div>
                    </div>

                    <!-- State -->
                    <div class="col-md-6 mb-3">
                        <label for="state" class="form-label">
                            State / Province <span class="required-star">*</span>
                        </label>

                        <select class="form-select" id="state" name="state" required disabled>
                            <option value="">Select State</option>
                        </select>

                        <div class="field-error" id="stateError"></div>
                    </div>

                    <!-- City -->
                    <div class="col-md-6 mb-3">
                        <label for="city" class="form-label">
                            City <span class="required-star">*</span>
                        </label>

                        <select class="form-select" id="city" name="city" required disabled>
                            <option value="">Select City</option>
                        </select>

                        <div class="field-error" id="cityError"></div>
                    </div>



                    <!-- PIN Code -->
                    <div class="col-md-6 mb-3">
                        <label for="pincode" class="form-label">
                            PIN Code / Postal Code
                            <span class="required-star">*</span>
                        </label>

                        <input type="text" class="form-control" id="pincode" name="pincode" placeholder="Enter PIN code" maxlength="10" autocomplete="postal-code" required>

                        <div class="field-error" id="pincodeError"></div>
                    </div>


                    <!-- Address -->
                    <div class="col-12 mb-3">
                        <label for="address" class="form-label">
                            Full Address <span class="required-star">*</span>
                        </label>

                        <textarea class="form-control" id="address" name="address" placeholder="House / Building, Street, Area, Postal Code" minlength="5" maxlength="500" autocomplete="street-address" required></textarea>

                        <div class="field-error" id="addressError"></div>
                    </div>

                </div>

                <!-- Security Information -->
                <h2 class="section-heading mt-4">
                    <i class="bi bi-shield-lock me-2"></i>
                    Account Security
                </h2>

                <div class="row">

                    <!-- Password -->
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">
                            Password <span class="required-star">*</span>
                        </label>

                        <input type="password" class="form-control" id="password" name="password" placeholder="Create a password" minlength="8" maxlength="128" autocomplete="new-password" required>

                        <div class="field-error" id="passwordError"></div>

                        <div class="password-hint">
                            Use 8+ characters, uppercase and lowercase letters,
                            a number and a special character.
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-6 mb-3">
                        <label for="confirm_password" class="form-label">
                            Confirm Password
                            <span class="required-star">*</span>
                        </label>

                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Re-enter password" minlength="8" maxlength="128" autocomplete="new-password" required>

                        <div class="field-error" id="confirm_passwordError"></div>
                    </div>

                </div>

                <!-- Submit -->
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-register">
                        <i class="bi bi-person-check me-2"></i>
                        Create Account
                    </button>
                </div>

                <div class="text-center mt-4">
                    <a href="<?= url('/login') ?>">
                        <span class="text-secondary">
                            Already have an account?
                        </span>
                    </a>


                    <button type="submit" class="btn btn-primary login-link">Sign In</button>
                </div>

            </form>

        </div>
        <!-- RIGHT SIDE: Door Image -->
        <div class="register-image-panel">
            <img src="<?= url('assets/images/door.jpeg') ?>" alt="Modern wooden door">
        </div>
    </div>
</div>
<!-- Load the intl-tel-input library first -->
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>
<script>
    window.APP_CONFIG = <?= json_encode([
                            'userRegisterUrl' => rtrim(getenv('APP_API_URL'), '/') . '/auth/register',
                            'loginUrl' => htmlspecialchars(url('login')),
                        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>




<!-- /========================================= -->
<!-- LOCATION CUSTOM DROPDOWNS -THIYAGUUU
   Country, State, City, District -->
<!-- =========================================  -->

<script>
   
(function () {
    'use strict';

    const dropdownIds = ['country', 'state', 'city'];

    const dropdownInstances = new Map();

    let activeDropdown = null;

    // Close dropdown
    function closeDropdown() {

        if (!activeDropdown) return;

        const item = activeDropdown;

        item.menu.remove();

        item.wrapper.classList.remove('open');

        item.trigger.style.display = 'flex';

        item.searchInput.style.display = 'none';

        item.trigger.setAttribute('aria-expanded', 'false');

        item.searchInput.value = '';

        activeDropdown = null;
    }

    // Position dropdown menu
    function positionMenu(item) {

        const rect = item.wrapper.getBoundingClientRect();

        const spaceBelow = window.innerHeight - rect.bottom - 8;
        const spaceAbove = rect.top - 8;

        const openAbove =
            spaceBelow < 180 && spaceAbove > spaceBelow;

        const maxHeight = Math.max(
            100,
            Math.min(240, openAbove ? spaceAbove : spaceBelow)
        );

        item.menu.style.position = 'fixed';

        item.menu.style.width = rect.width + 'px';

        item.menu.style.left = rect.left + 'px';

        item.menu.style.maxHeight = maxHeight + 'px';

        item.menu.style.top = openAbove
            ? Math.max(5, rect.top - maxHeight - 4) + 'px'
            : rect.bottom + 4 + 'px';
    }

    // Refresh dropdown options
    function refreshDropdown(item, searchText = '') {

        const select = item.select;

        const selectedOption =
            select.options[select.selectedIndex];

        item.label.textContent = selectedOption
            ? selectedOption.textContent.trim()
            : 'Select an option';

        item.trigger.disabled = select.disabled;

        // Remove only old options
        item.menu.querySelectorAll(
            '.location-custom-option, .location-no-result'
        ).forEach(function (element) {
            element.remove();
        });

        const filterText = searchText.trim().toLowerCase();

        let resultCount = 0;

        Array.from(select.options).forEach(function (option, index) {

            const optionText = option.textContent.trim();

            // Ignore placeholder
            if (!option.value) return;

            // Filter options
            if (
                filterText &&
                !optionText.toLowerCase().includes(filterText)
            ) {
                return;
            }

            const button = document.createElement('button');

            button.type = 'button';

            button.className = 'location-custom-option';

            button.textContent = optionText;

            button.setAttribute('role', 'option');

            button.setAttribute(
                'aria-selected',
                String(index === select.selectedIndex)
            );

            button.disabled = option.disabled;

            if (index === select.selectedIndex) {
                button.classList.add('selected');
            }

            button.addEventListener('click', function () {

                if (option.disabled) return;

                select.selectedIndex = index;

                // Trigger native events
                select.dispatchEvent(
                    new Event('input', { bubbles: true })
                );

                select.dispatchEvent(
                    new Event('change', { bubbles: true })
                );

                refreshDropdown(item);

                closeDropdown();

                item.trigger.focus();

            });

            item.menu.appendChild(button);

            resultCount++;

        });

        // No results
        if (resultCount === 0) {

            const noResult = document.createElement('div');

            noResult.className = 'location-no-result';

            noResult.textContent = 'No matching results found';

            item.menu.appendChild(noResult);
        }
    }

    // Open dropdown as textbox
    function openDropdown(item) {

        if (item.select.disabled) return;

        if (activeDropdown === item) {
            closeDropdown();
            return;
        }

        closeDropdown();

        activeDropdown = item;

        // Replace button with textbox
        item.trigger.style.display = 'none';

        item.searchInput.style.display = 'block';

        item.wrapper.classList.add('open');

        item.trigger.setAttribute('aria-expanded', 'true');

        // Reset search
        item.searchInput.value = '';

        // Show menu
        document.body.appendChild(item.menu);

        refreshDropdown(item);

        positionMenu(item);

        // Focus search textbox
        item.searchInput.focus();
    }

    // Create dropdown
    function createDropdown(select) {

        if (dropdownInstances.has(select)) return;

        const wrapper = document.createElement('div');

        wrapper.className = 'location-custom-wrapper';

        // Dropdown trigger
        const trigger = document.createElement('button');

        trigger.type = 'button';

        trigger.className = 'location-custom-trigger';

        trigger.setAttribute('aria-haspopup', 'listbox');

        trigger.setAttribute('aria-expanded', 'false');

        const label = document.createElement('span');

        const arrow = document.createElement('span');

        arrow.className = 'location-custom-arrow';

        trigger.append(label, arrow);

        // Search textbox
        const searchInput = document.createElement('input');

        searchInput.type = 'text';

        searchInput.className = 'location-dropdown-search';
        

        searchInput.placeholder = 'Type to search...';

        searchInput.autocomplete = 'off';

        searchInput.style.display = 'none';

        searchInput.setAttribute(
            'aria-label',
            'Search options'
        );

        // Dropdown menu
        const menu = document.createElement('div');

        menu.className = 'location-custom-menu';

        menu.setAttribute('role', 'listbox');

        const item = {
            select,
            wrapper,
            trigger,
            label,
            searchInput,
            menu
        };

        dropdownInstances.set(select, item);

        // Hide native select using existing CSS
        select.classList.add('location-native-select');

        select.insertAdjacentElement('afterend', wrapper);

        wrapper.appendChild(trigger);

        wrapper.appendChild(searchInput);

        // Trigger click
        trigger.addEventListener('click', function () {

            openDropdown(item);

        });

        // Search event - focus remains in textbox
        searchInput.addEventListener('input', function () {

            refreshDropdown(item, searchInput.value);

        });

        // Prevent outside click
        searchInput.addEventListener('click', function (event) {

            event.stopPropagation();

        });

        // Keyboard navigation
        searchInput.addEventListener('keydown', function (event) {

            const options = Array.from(
                item.menu.querySelectorAll(
                    '.location-custom-option:not(:disabled)'
                )
            );

            if (event.key === 'ArrowDown') {

                event.preventDefault();

                if (options.length > 0) {
                    options[0].focus();
                }

            }

            if (event.key === 'Enter') {

                event.preventDefault();

                if (options.length > 0) {
                    options[0].click();
                }

            }

            if (event.key === 'Escape') {

                closeDropdown();

                item.trigger.focus();

            }

        });

        // Keyboard support inside options
        menu.addEventListener('keydown', function (event) {

            const options = Array.from(
                item.menu.querySelectorAll(
                    '.location-custom-option:not(:disabled)'
                )
            );

            const currentIndex = options.indexOf(
                document.activeElement
            );

            if (event.key === 'ArrowDown') {

                event.preventDefault();

                const nextIndex = Math.min(
                    currentIndex + 1,
                    options.length - 1
                );

                if (options[nextIndex]) {
                    options[nextIndex].focus();
                }

            }

            if (event.key === 'ArrowUp') {

                event.preventDefault();

                if (currentIndex <= 0) {
                    item.searchInput.focus();
                } else {
                    options[currentIndex - 1].focus();
                }

            }

            if (event.key === 'Escape') {

                closeDropdown();

                item.trigger.focus();

            }

        });

        // Native select change
        select.addEventListener('change', function () {

            refreshDropdown(item);

        });

        // Observe dynamically updated options
        const observer = new MutationObserver(function () {

            if (activeDropdown === item) {

                refreshDropdown(
                    item,
                    item.searchInput.value
                );

            } else {

                refreshDropdown(item);

            }

        });

        observer.observe(select, {
            childList: true,
            subtree: true,
            characterData: true,
            attributes: true
        });

        refreshDropdown(item);
    }

    // Initialize dropdowns
    function initializeDropdowns() {

        dropdownIds.forEach(function (id) {

            const select = document.getElementById(id);

            if (select) {
                createDropdown(select);
            }

        });
    }

    // Close outside click
    document.addEventListener('click', function (event) {

        if (!activeDropdown) return;

        const item = activeDropdown;

        if (
            item.wrapper.contains(event.target) ||
            item.menu.contains(event.target)
        ) {
            return;
        }

        closeDropdown();

    });

    // Escape key
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && activeDropdown) {

            const item = activeDropdown;

            closeDropdown();

            item.trigger.focus();

        }

    });

    // Resize
    window.addEventListener('resize', function () {

        if (activeDropdown) {
            positionMenu(activeDropdown);
        }

    });

    // Scroll
    window.addEventListener('scroll', function () {

        if (activeDropdown) {
            positionMenu(activeDropdown);
        }

    }, true);

    // Initialize after DOM ready
    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeDropdowns
        );

    } else {

        initializeDropdowns();

    }

    // Dynamic dropdown support
    const pageObserver = new MutationObserver(function (mutations) {

        mutations.forEach(function (mutation) {

            mutation.addedNodes.forEach(function (node) {

                if (node.nodeType !== 1) return;

                if (
                    node.matches &&
                    dropdownIds.includes(node.id)
                ) {
                    createDropdown(node);
                }

                if (node.querySelectorAll) {

                    dropdownIds.forEach(function (id) {

                        const select = node.querySelector('#' + id);

                        if (select) {
                            createDropdown(select);
                        }

                    });

                }

            });

        });

    });

    pageObserver.observe(document.body, {
        childList: true,
        subtree: true
    });

    // Manual refresh
    window.refreshLocationDropdowns = function () {

        dropdownInstances.forEach(function (item) {

            refreshDropdown(
                item,
                activeDropdown === item
                    ? item.searchInput.value
                    : ''
            );

        });

    };

})();

</script>




<script src="<?= htmlspecialchars(assets('js/userregister.js')) ?>"></script>
<?php require_once __DIR__ . '/../../../app/includes/footer.php'; ?>