(function () {
    'use strict';

    var slugTouched = false;
    var autoSlug = '';

    function slugify(value) {
        return String(value || '')
            .normalize('NFKD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '')
            .slice(0, 120);
    }

    var title = document.querySelector('input[name="title"]');
    var slug = document.getElementById('slug');

    if (title && slug) {
        autoSlug = slugify(title.value);

        title.addEventListener('input', function () {
            if (!slugTouched) {
                autoSlug = slugify(title.value);
                slug.value = autoSlug;
            }
        });

        slug.addEventListener('input', function () {
            slugTouched = true;
        });

        slug.addEventListener('focus', function () {
            slugTouched = true;
        });
    }

    var maxima = {
        finding: 4,
        sources: 3,
        tool_options: 3,
        chat_replies: 3,
    };

    document.querySelectorAll('[data-add]').forEach(function (button) {
        button.addEventListener('click', function () {
            var type = button.getAttribute('data-add');
            var rows = document.querySelector('[data-rows="' + type + '"]');
            var template = document.querySelector('template[data-template="' + type + '"]');
            if (!rows || !template) return;

            var count = rows.querySelectorAll('.row').length;
            if (count >= (maxima[type] || 3)) return;

            var node = template.content.cloneNode(true);
            node.querySelectorAll('[name]').forEach(function (field) {
                field.name = field.name.replace(/__i__/g, String(count));
            });

            if (type === 'tool_options' || type === 'chat_replies') {
                node.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
                    checkbox.checked = true;
                });
                rows.querySelectorAll('.row').forEach(function (row, index) {
                    if (index === count) return;
                    row.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
                        if (checkbox.name.indexOf('fallback') !== -1) checkbox.checked = false;
                    });
                });
            }

            rows.appendChild(node);

            var addButton = document.querySelector('[data-add="' + type + '"]');
            if (addButton) addButton.disabled = rows.querySelectorAll('.row').length >= (maxima[type] || 3);
        });
    });
})();