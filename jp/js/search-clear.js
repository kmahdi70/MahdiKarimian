/*
 * jp/js/search-clear.js — دکمهٔ پاک‌کردن کادر جست‌وجو.
 *
 * به‌محض اینکه در کادر جست‌وجو متنی باشد، یک آیکون × داخل خود کادر می‌آید؛
 * زدنش متن را پاک می‌کند و همان رویداد input را می‌فرستد تا فیلترهای صفحه
 * (شمارنده‌ها، پنهان‌شدن بخش‌ها و…) هم به حالت اول برگردند. کلید Escape هم
 * دقیقاً همین کار را می‌کند. روی موبایل و دسکتاپ یکسان است.
 */
(function () {
    'use strict';

    /* هر جایی که کادر جست‌وجوی صفحه داخلش نشسته است */
    var HOSTS = '.joyo-search, .word-search, .conv-search, .kata-search, .main-search-box .search-form';
    var INPUTS = 'input.form-control, input.search-input';
    var HOST_CLASS = 'jp-clear-host';

    /* کادرهای مجهزشده، برای هم‌گام‌کردن وضعیت دکمه با محتوای کادر */
    var records = [];

    function label() {
        var lang = (document.documentElement.lang || '').toLowerCase();
        return lang.indexOf('en') === 0 ? 'Clear search' : 'پاک کردن جست‌وجو';
    }

    function recordOf(input) {
        for (var i = 0; i < records.length; i++) {
            if (records[i].input === input) {
                return records[i];
            }
        }
        return null;
    }

    /* پاک‌کردن کادر و بازگرداندن نتیجهٔ جست‌وجو به حالت اول */
    function clearSearch(input) {
        if (!input) {
            return;
        }
        input.value = '';
        var record = recordOf(input);
        if (record) {
            record.sync();
        }
        /* همان رویدادی که تایپ می‌فرستد؛ فیلتر صفحه خودش به حالت اول برمی‌گردد */
        input.dispatchEvent(new Event('input', { bubbles: true }));

        /* صفحهٔ اصلی نتایج را سمت سرور می‌سازد؛ همان بستنِ نتایج را صدا می‌زنیم */
        if (typeof window.CloseSearchResults === 'function' && input.closest('.main-search-box')) {
            window.CloseSearchResults();
        }

        input.focus();
    }

    function attach(input) {
        var host = input.parentNode;
        if (!host || host.querySelector('.search-clear')) {
            return;
        }
        host.classList.add(HOST_CLASS);

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'search-clear';
        btn.setAttribute('aria-label', label());
        btn.title = btn.getAttribute('aria-label');
        btn.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' +
            '<line x1="6" y1="6" x2="18" y2="18"></line>' +
            '<line x1="18" y1="6" x2="6" y2="18"></line>' +
            '</svg>';
        host.appendChild(btn);

        var record = {
            input: input,
            sync: function () {
                host.classList.toggle('has-value', input.value !== '');
            }
        };
        records.push(record);

        input.addEventListener('input', record.sync);
        input.addEventListener('change', record.sync);
        input.addEventListener('search', record.sync);

        btn.addEventListener('click', function () {
            clearSearch(input);
        });

        record.sync();
    }

    /* Escape داخل کادر جست‌وجو (یا هر جای جعبهٔ جست‌وجو) همان پاک‌کردن است */
    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape' && event.key !== 'Esc') {
            return;
        }
        var target = event.target;
        if (!target || !target.closest) {
            return;
        }
        var input = target.closest(INPUTS);
        if (!input) {
            var host = target.closest(HOSTS);
            input = host ? host.querySelector(INPUTS) : null;
        }
        if (!input || !recordOf(input) || input.value === '') {
            return;
        }
        event.preventDefault();
        clearSearch(input);
    });

    function init() {
        var hosts = document.querySelectorAll(HOSTS);
        for (var i = 0; i < hosts.length; i++) {
            var inputs = hosts[i].querySelectorAll(INPUTS);
            for (var j = 0; j < inputs.length; j++) {
                attach(inputs[j]);
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
