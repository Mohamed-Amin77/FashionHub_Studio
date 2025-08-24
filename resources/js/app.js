import "./bootstrap";
// import "bootstrap/dist/css/bootstrap.min.css";
// import "bootstrap/dist/js/bootstrap.bundle.min.js";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById("menuToggle");
    const panel = document.getElementById("menuPanel");
    if (!btn || !panel) return;

    const open = () => {
        panel.classList.add("open");
        btn.setAttribute("aria-expanded", "true");
    };
    const close = () => {
        panel.classList.remove("open");
        btn.setAttribute("aria-expanded", "false");
    };

    btn.addEventListener("click", (e) => {
        e.stopPropagation();
        panel.classList.contains("open") ? close() : open();
    });

    document.addEventListener("click", (e) => {
        if (
            panel.classList.contains("open") &&
            !panel.contains(e.target) &&
            e.target !== btn
        )
            close();
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") close();
    });
});
