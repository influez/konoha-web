/* Desa Konoha — public site interactions (no dependencies) */
(function () {
    "use strict";

    var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    document.body.classList.add("k-js");

    /* ---------- sticky nav ---------- */
    var nav = document.querySelector(".k-nav");
    if (nav) {
        var solidAt = 40;
        var hero = document.querySelector(".k-hero");
        var heroH = hero ? hero.offsetHeight * 0.55 : 120;
        var forced = document.body.classList.contains("k-solid-nav");

        var setNav = function () {
            if (forced) {
                nav.setAttribute("data-solid", "");
                return;
            }
            var y = window.scrollY;
            if (y > heroH) nav.setAttribute("data-solid", "");
            else nav.removeAttribute("data-solid");
        };
        setNav();
        window.addEventListener("scroll", setNav, { passive: true });

        var burger = nav.querySelector(".k-burger");
        var sheet = document.querySelector(".k-sheet");
        var closeSheet = function () {
            if (!sheet) return;
            sheet.hidden = true;
            if (burger) burger.setAttribute("aria-expanded", "false");
            document.body.style.overflow = "";
        };

        if (burger && sheet) {
            burger.addEventListener("click", function () {
                var open = burger.getAttribute("aria-expanded") === "true";
                burger.setAttribute("aria-expanded", open ? "false" : "true");
                sheet.hidden = open;
                document.body.style.overflow = open ? "" : "hidden";
            });
            sheet.addEventListener("click", function (e) {
                if (e.target.closest("a")) closeSheet();
            });
            window.addEventListener("keydown", function (e) {
                if (e.key === "Escape") closeSheet();
            });
        }
    }

    /* ---------- hero parallax + leaves ---------- */
    var media = document.querySelector(".k-hero-media");
    if (media && !reduce) {
        var target = 0;
        var current = 0;
        window.addEventListener("scroll", function () {
            var h = media.parentElement.offsetHeight;
            target = Math.min(1, Math.max(0, window.scrollY / h));
        }, { passive: true });

        var tick = function () {
            current += (target - current) * 0.08;
            media.style.transform = "translate3d(0," + (current * 14).toFixed(2) + "%,0) scale(" + (1 + current * 0.06).toFixed(3) + ")";
            requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }

    var leaves = document.querySelector(".k-hero-leaves");
    if (leaves && !reduce) {
        for (var i = 0; i < 9; i++) {
            var leaf = document.createElement("i");
            leaf.style.left = (4 + Math.random() * 92).toFixed(2) + "%";
            leaf.style.animationDuration = (11 + Math.random() * 9).toFixed(1) + "s";
            leaf.style.animationDelay = (-Math.random() * 14).toFixed(1) + "s";
            leaf.style.transform = "scale(" + (0.6 + Math.random() * 0.9).toFixed(2) + ")";
            leaf.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12C6 5 14 3.5 22 12c-8 8.5-16 7-20 0z"/></svg>';
            leaves.appendChild(leaf);
        }
    }

    /* ---------- word morph in the hero headline ---------- */
    var morph = document.querySelector("[data-morph]");
    if (morph) {
        var words = (morph.getAttribute("data-morph") || "").split("|").filter(Boolean);
        if (words.length > 1 && !reduce) {
            var wi = 0;
            var swap = function () {
                wi = (wi + 1) % words.length;
                var next = words[wi];
                morph.style.transition = "opacity .45s ease, transform .45s cubic-bezier(.2,.8,.2,1)";
                morph.style.opacity = "0";
                morph.style.transform = "translateY(-8px)";
                setTimeout(function () {
                    morph.textContent = next;
                    morph.style.opacity = "1";
                    morph.style.transform = "none";
                }, 420);
            };
            setTimeout(function () {
                setInterval(swap, 3600);
            }, 1600);
        }
    }

    /* ---------- reveal on scroll ---------- */
    var reveals = document.querySelectorAll(".k-reveal");
    if (reveals.length) {
        if (reduce || !("IntersectionObserver" in window)) {
            reveals.forEach(function (el) { el.classList.add("in"); });
        } else {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("in");
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.16, rootMargin: "0px 0px -8% 0px" });
            reveals.forEach(function (el) { io.observe(el); });
        }
    }

    /* ---------- stat counters ---------- */
    var stats = document.querySelectorAll("[data-count]");
    if (stats.length) {
        var animate = function (el) {
            var end = parseFloat(el.getAttribute("data-count")) || 0;
            var dec = parseInt(el.getAttribute("data-dec") || "0", 10);
            var pre = el.getAttribute("data-pre") || "";
            var suf = el.getAttribute("data-suf") || "";
            if (reduce) {
                el.textContent = pre + end.toFixed(dec) + suf;
                return;
            }
            var start = performance.now();
            var dur = 1400;
            var step = function (now) {
                var t = Math.min(1, (now - start) / dur);
                var eased = 1 - Math.pow(1 - t, 3);
                var val = end * eased;
                el.textContent = pre + val.toLocaleString("id-ID", { minimumFractionDigits: dec, maximumFractionDigits: dec }) + suf;
                if (t < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };
        if ("IntersectionObserver" in window) {
            var so = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animate(entry.target);
                        so.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.4 });
            stats.forEach(function (el) { so.observe(el); });
        } else {
            stats.forEach(animate);
        }
    }

    /* ---------- marquee: duplicate the track for a seamless loop ---------- */
    var track = document.querySelector(".k-marquee-track");
    if (track) {
        track.innerHTML = track.innerHTML + track.innerHTML;
    }

    /* ---------- lightbox ---------- */
    var lightbox = document.querySelector(".k-lightbox");
    if (lightbox) {
        var boxImg = lightbox.querySelector("img");
        var boxCap = lightbox.querySelector("figcaption");
        var open = function (href, title, meta) {
            boxImg.src = href;
            boxImg.alt = title || "";
            boxCap.innerHTML = "<b>" + (title || "") + "</b><span>" + (meta || "") + "</span>";
            lightbox.setAttribute("data-open", "");
            document.body.style.overflow = "hidden";
        };
        var close = function () {
            lightbox.removeAttribute("data-open");
            document.body.style.overflow = "";
        };
        document.querySelectorAll("[data-lightbox]").forEach(function (a) {
            a.addEventListener("click", function (e) {
                e.preventDefault();
                open(a.getAttribute("href"), a.getAttribute("data-title"), a.getAttribute("data-meta"));
            });
        });
        lightbox.addEventListener("click", function (e) {
            if (e.target === lightbox || e.target.closest(".k-lightbox-close")) close();
        });
        window.addEventListener("keydown", function (e) {
            if (e.key === "Escape") close();
        });
    }

    /* ---------- video placeholder ---------- */
    document.querySelectorAll("[data-video]").forEach(function (el) {
        el.addEventListener("click", function () {
            var note = el.querySelector("small");
            if (note) note.textContent = "Video demo — nonaktif di lab offline";
        });
    });
})();
