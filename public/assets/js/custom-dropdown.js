(function () {
    'use strict';

    const SELECTOR = 'select.form-select.custom-input';

    const instances = new Map();
    let activeDropdown = null;

    function copySelectAppearance(select, trigger, wrapper) {
        const style = window.getComputedStyle(select);

        const properties = [
            'height',
            'min-height',
            'padding-top',
            'padding-right',
            'padding-bottom',
            'padding-left',
            'border',
            'border-radius',
            'font-family',
            'font-size',
            'font-weight',
            'line-height',
            'color',
            'box-sizing',
            'text-align'
        ];

        properties.forEach(function (property) {
            trigger.style.setProperty(
                property,
                style.getPropertyValue(property)
            );
        });

        wrapper.style.marginTop = style.marginTop;
        wrapper.style.marginRight = style.marginRight;
        wrapper.style.marginBottom = style.marginBottom;
        wrapper.style.marginLeft = style.marginLeft;

        trigger.style.width = '100%';
        trigger.style.backgroundColor = '#ffffff';
    }

    function closeDropdown() {
        if (!activeDropdown) return;

        activeDropdown.menu.remove();
        activeDropdown.wrapper.classList.remove('open');
        activeDropdown.trigger.setAttribute('aria-expanded', 'false');

        activeDropdown = null;
    }

    function positionMenu(item) {
        const rect = item.trigger.getBoundingClientRect();

        const spaceBelow = window.innerHeight - rect.bottom - 8;
        const spaceAbove = rect.top - 8;

        const openAbove =
            spaceBelow < 180 && spaceAbove > spaceBelow;

        const availableSpace = openAbove ? spaceAbove : spaceBelow;

        const maxHeight = Math.max(
            100,
            Math.min(240, availableSpace)
        );

        item.menu.style.width = rect.width + 'px';
        item.menu.style.left = rect.left + 'px';
        item.menu.style.maxHeight = maxHeight + 'px';

        item.menu.style.top = openAbove
            ? Math.max(5, rect.top - maxHeight - 4) + 'px'
            : rect.bottom + 4 + 'px';
    }

    function refreshDropdown(item) {
        const select = item.select;

        const selectedOption =
            select.options[select.selectedIndex];

        item.label.textContent = selectedOption
            ? selectedOption.textContent.trim()
            : '';

        item.trigger.disabled = select.disabled;

        item.menu.innerHTML = '';

        Array.from(select.options).forEach(function (option, index) {
            if (option.hidden) return;

            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'abimanya-dropdown-option';

            button.textContent = option.textContent.trim();

            button.setAttribute('role', 'option');

            const isSelected = index === select.selectedIndex;

            button.setAttribute(
                'aria-selected',
                String(isSelected)
            );

            if (isSelected) {
                button.classList.add('selected');
            }

            button.disabled = option.disabled;

            button.addEventListener('click', function () {
                if (option.disabled) return;

                select.selectedIndex = index;

                /* Preserve existing native select event handling */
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
        });

        item.trigger.setAttribute(
            'aria-label',
            selectedOption
                ? selectedOption.textContent.trim()
                : 'Select an option'
        );
    }

    function openDropdown(item) {
        if (item.select.disabled) return;

        if (activeDropdown === item) {
            closeDropdown();
            return;
        }

        closeDropdown();

        activeDropdown = item;

        document.body.appendChild(item.menu);

        item.wrapper.classList.add('open');
        item.trigger.setAttribute('aria-expanded', 'true');

        positionMenu(item);

        const selected = item.menu.querySelector('.selected');

        if (selected) {
            selected.scrollIntoView({
                block: 'nearest'
            });
        }
    }

    function createDropdown(select) {
        if (instances.has(select)) return;

        const wrapper = document.createElement('div');
        wrapper.className = 'abimanya-dropdown-wrapper';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'abimanya-dropdown-trigger';

        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const label = document.createElement('span');

        const arrow = document.createElement('span');
        arrow.className = 'abimanya-dropdown-arrow';

        trigger.append(label, arrow);

        const menu = document.createElement('div');
        menu.className = 'abimanya-dropdown-menu';
        menu.setAttribute('role', 'listbox');

        const item = {
            select: select,
            wrapper: wrapper,
            trigger: trigger,
            label: label,
            menu: menu
        };

        instances.set(select, item);

        copySelectAppearance(select, trigger, wrapper);

        /* Keep the original select and its ID/classes intact */
        select.classList.add('abimanya-native-select');

        select.insertAdjacentElement('afterend', wrapper);
        wrapper.appendChild(trigger);

        trigger.addEventListener('click', function () {
            openDropdown(item);
        });

        /* Existing JS changes to the native select stay supported */
        select.addEventListener('change', function () {
            refreshDropdown(item);
        });

        select.addEventListener('invalid', function (event) {
            event.preventDefault();
            trigger.focus();
        });

        /* Refresh when existing JS adds or removes options */
        const optionObserver = new MutationObserver(function () {
            refreshDropdown(item);
        });

        optionObserver.observe(select, {
            childList: true,
            subtree: true,
            characterData: true,
            attributes: true
        });

        refreshDropdown(item);
    }

    function initializeDropdowns() {
        document.querySelectorAll(SELECTOR).forEach(function (select) {
            createDropdown(select);
        });
    }

    /* Close when clicking outside */
    document.addEventListener('click', function (event) {
        if (!activeDropdown) return;

        if (
            activeDropdown.wrapper.contains(event.target) ||
            activeDropdown.menu.contains(event.target)
        ) {
            return;
        }

        closeDropdown();
    });

    /* Escape key */
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDropdown();
        }
    });

    /* Reposition menu while scrolling or resizing */
    window.addEventListener('resize', function () {
        if (activeDropdown) {
            positionMenu(activeDropdown);
        }
    });

    window.addEventListener('scroll', function () {
        if (activeDropdown) {
            positionMenu(activeDropdown);
        }
    }, true);

    /* Initialize existing dropdowns */
    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeDropdowns
        );
    } else {
        initializeDropdowns();
    }

    /* Support select elements added dynamically later */
    const pageObserver = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            mutation.addedNodes.forEach(function (node) {
                if (node.nodeType !== 1) return;

                if (node.matches && node.matches(SELECTOR)) {
                    createDropdown(node);
                }

                if (node.querySelectorAll) {
                    node.querySelectorAll(SELECTOR).forEach(
                        createDropdown
                    );
                }
            });
        });
    });

    pageObserver.observe(document.body, {
        childList: true,
        subtree: true
    });

    /* Manual UI refresh for programmatic value changes */
    window.refreshAbimanyaDropdowns = function () {
        instances.forEach(function (item) {
            refreshDropdown(item);
        });
    };

})();