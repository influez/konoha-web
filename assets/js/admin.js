/* Desa Konoha — admin console interactions (no dependencies) */
(function () {
    "use strict";

    document.body.classList.add("k-js");

    /* ---------- modal: open by data-modal-target, close on backdrop / X / Esc ---------- */
    var openModal = function (id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.setAttribute("data-open", "");
        document.body.style.overflow = "hidden";
        var first = el.querySelector("input, textarea, select, button");
        if (first) first.focus({ preventScroll: true });
    };

    var closeModal = function (el) {
        if (!el) return;
        el.removeAttribute("data-open");
        document.body.style.overflow = "";
    };

    document.addEventListener("click", function (e) {
        var trigger = e.target.closest("[data-modal-target]");
        if (trigger) {
            e.preventDefault();
            openModal(trigger.getAttribute("data-modal-target"));
            return;
        }
        var closer = e.target.closest("[data-modal-close]");
        if (closer) {
            e.preventDefault();
            closeModal(closer.closest(".k-modal"));
            return;
        }
        if (e.target.classList && e.target.classList.contains("k-modal")) {
            closeModal(e.target);
        }
    });

    window.addEventListener("keydown", function (e) {
        if (e.key !== "Escape") return;
        document.querySelectorAll(".k-modal[data-open]").forEach(closeModal);
    });

    /* ---------- delete confirmation (same behaviour as before) ---------- */
    document.addEventListener("submit", function (e) {
        var form = e.target;
        var msg = form.getAttribute("data-confirm");
        if (msg && !window.confirm(msg)) {
            e.preventDefault();
        }
    });

    /* ---------- jump to section from the sidebar ---------- */
    document.querySelectorAll("[data-jump]").forEach(function (link) {
        link.addEventListener("click", function (e) {
            var id = link.getAttribute("data-jump");
            var target = document.getElementById(id);
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: "smooth", block: "start" });
            document.querySelectorAll("[data-jump]").forEach(function (l) {
                l.removeAttribute("aria-current");
            });
            link.setAttribute("aria-current", "true");
            target.classList.remove("k-flash");
            void target.offsetWidth;
            target.classList.add("k-flash");
        });
    });

    /* ---------- file input: show chosen file name ---------- */
    document.querySelectorAll(".k-file").forEach(function (input) {
        var label = input.parentElement.querySelector("[data-file-name]");
        if (!label) return;
        var original = label.textContent;
        input.addEventListener("change", function () {
            label.textContent = input.files && input.files.length ? input.files[0].name : original;
        });
    });

    /* ---------- image preview inside edit modals ---------- */
    document.querySelectorAll("[data-preview-for]").forEach(function (input) {
        var img = document.getElementById(input.getAttribute("data-preview-for"));
        if (!img) return;
        input.addEventListener("change", function () {
            var file = input.files && input.files[0];
            if (!file) return;
            img.src = URL.createObjectURL(file);
            img.style.display = "block";
        });
    });

    /* ---------- auto-dismiss flash messages ---------- */
    document.querySelectorAll("[data-flash]").forEach(function (el) {
        setTimeout(function () {
            el.style.transition = "opacity .5s, transform .5s";
            el.style.opacity = "0";
            el.style.transform = "translateY(-6px)";
            setTimeout(function () { el.remove(); }, 520);
        }, 6000);
    });
})();
