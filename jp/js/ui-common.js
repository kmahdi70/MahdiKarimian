/**
 * jp/js/ui-common.js — رفتارهای مشترک صفحه‌های هیراگانا و کاتاکانا.
 *
 * این توابع پیش‌تر در هر صفحه تکرار می‌شدند؛ اینجا یک‌بار تعریف می‌شوند.
 * پیش‌نیاز: jQuery پیش از این فایل لود شود.
 */

/* پخش صدای دکمه‌ای که کنارش تگ audio است */
function ClickAudio(obj) {
    var audio = $(obj).next("audio")[0];
    if (audio) {
        audio.play();
    }
}

/* پخش صدای یک صدا/واژه: صدای در حال پخش را می‌بندد و دکمه را نشانه‌دار می‌کند */
function PlayMp3(btn) {
    var audio = btn.nextElementSibling;
    if (!audio || audio.tagName.toLowerCase() !== "audio") {
        return;
    }

    var active = document.querySelectorAll(".kata-play.playing");
    for (var i = 0; i < active.length; i++) {
        active[i].classList.remove("playing");
    }
    document.querySelectorAll("audio").forEach(function (a) {
        if (!a.paused) {
            a.pause();
        }
    });

    try {
        audio.currentTime = 0;
    } catch (e) {
        /* بعضی مرورگرها پیش از لود اجازهٔ جابه‌جایی نمی‌دهند */
    }
    audio.onplaying = function () { btn.classList.add("playing"); };
    audio.onended = function () { btn.classList.remove("playing"); };
    audio.onerror = function () { btn.classList.remove("playing"); };

    var playing = audio.play();
    if (playing && typeof playing.catch === "function") {
        playing.catch(function () { btn.classList.remove("playing"); });
    }
}

/* جست‌وجوی سراسری در واژه‌های همهٔ بخش‌ها (کادرهای .kana-filter-all) */
function FilterAllKanaWords(input) {
    var query = (input.value || "").trim().toLowerCase();
    var articles = document.querySelectorAll('.docs-article[id^="section-"]');
    var total = 0;
    var shownTotal = 0;

    for (var a = 0; a < articles.length; a++) {
        var tables = articles[a].querySelectorAll("table.words-table");
        if (!tables.length) {
            continue;
        }
        var shown = 0;
        for (var t = 0; t < tables.length; t++) {
            var rows = tables[t].querySelectorAll("tbody tr");
            total += rows.length;
            for (var r = 0; r < rows.length; r++) {
                var hit = query === "" || rows[r].textContent.toLowerCase().indexOf(query) !== -1;
                rows[r].style.display = hit ? "" : "none";
                if (hit) {
                    shown++;
                }
            }
        }
        articles[a].style.display = (query !== "" && shown === 0) ? "none" : "";
        shownTotal += shown;
    }

    var count = document.getElementById("kanaCountAll");
    if (count) {
        count.textContent = shownTotal + " / " + total;
    }
    var empty = document.getElementById("kanaEmptyAll");
    if (empty) {
        empty.style.display = (query !== "" && shownTotal === 0) ? "block" : "none";
    }
}
