document.addEventListener("DOMContentLoaded", () => {

    // ─── Fade-in on scroll ───────────────────────────────────────────────────
    const observerOptions = {
        root: null,
        rootMargin: "0px",
        threshold: 0.1,
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("bcc-is-visible");
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll(".bcc-fade-in-section").forEach((section) => {
        observer.observe(section);
    });

    // ─── Collection filter helpers ───────────────────────────────────────────
    const articles = document.querySelectorAll(".bcc-collection-item");

    function updateGridOffsets() {
        // Stagger offsets only make sense in grid mode
        const grid = document.querySelector(".bcc-collections-grid");
        if (grid && grid.getAttribute("data-view") === "list") {
            articles.forEach((a) => a.classList.remove("bcc-md-mt-32"));
            return;
        }
        let visibleCount = 0;
        articles.forEach((article) => {
            if (article.style.display !== "none") {
                if (visibleCount % 2 === 1) {
                    article.classList.add("bcc-md-mt-32");
                } else {
                    article.classList.remove("bcc-md-mt-32");
                }
                visibleCount++;
            }
        });
    }

    updateGridOffsets();

    // ─── Category filter links ───────────────────────────────────────────────
    const filterLinks = document.querySelectorAll(".bcc-filter-link");

    filterLinks.forEach((link) => {
        link.addEventListener("click", (e) => {
            e.preventDefault();
            const category = link.getAttribute("data-filter");

            // Update bcc-active state
            filterLinks.forEach((f) => f.classList.remove("bcc-active"));
            link.classList.add("bcc-active");

            // Show / hide articles
            articles.forEach((article) => {
                const cat = article.getAttribute("data-category");
                if (category === "all" || cat === category) {
                    article.style.display = "";
                    article.classList.remove("bcc-is-visible");
                    setTimeout(() => article.classList.add("bcc-is-visible"), 50);
                } else {
                    article.style.display = "none";
                    article.classList.remove("bcc-is-visible");
                }
            });

            updateGridOffsets();
        });
    });

    // ─── View Toggle (Grid ↔ List) ───────────────────────────────────────────
    const viewBtns = document.querySelectorAll(".bcc-view-btn");
    const grid     = document.querySelector(".bcc-collections-grid");

    if (viewBtns.length && grid) {
        viewBtns.forEach((btn) => {
            btn.addEventListener("click", () => {
                const view = btn.getAttribute("data-view");

                // Update button bcc-active state
                viewBtns.forEach((b) => b.classList.remove("bcc-is-active"));
                btn.classList.add("bcc-is-active");

                // Apply view to grid
                grid.setAttribute("data-view", view);

                // In list mode disable stagger; in grid mode re-apply
                updateGridOffsets();

                // Re-trigger fade-in for visible items so they animate smoothly
                const visible = [...articles].filter((a) => a.style.display !== "none");
                visible.forEach((a) => a.classList.remove("bcc-is-visible"));
                setTimeout(() => {
                    visible.forEach((a) => a.classList.add("bcc-is-visible"));
                }, 50);

                // Persist preference in sessionStorage
                try { sessionStorage.setItem("bcc-view", view); } catch(e) {}
            });
        });

        // Restore persisted view preference on page load
        try {
            const saved = sessionStorage.getItem("bcc-view");
            if (saved && (saved === "grid" || saved === "list")) {
                grid.setAttribute("data-view", saved);
                viewBtns.forEach((b) => {
                    b.classList.toggle("bcc-is-active", b.getAttribute("data-view") === saved);
                });
                updateGridOffsets();
            }
        } catch(e) {}
    }

    // ─── Lightbox Modal ───────────────────────────────────────────────────────
    if (!document.getElementById("bcc-image-modal")) {
        const modal = document.createElement("div");
        modal.id = "bcc-image-modal";
        modal.innerHTML = `
            <button id="bcc-modal-close">
                <span class="material-symbols-outlined" style="font-size:24px;">close</span>
            </button>
            <div class="bcc-modal-content-wrapper">
                <img id="bcc-modal-image" src="" alt="" />
                <div id="bcc-modal-caption-container">
                    <p id="bcc-modal-caption"></p>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    const modal                 = document.getElementById("bcc-image-modal");
    const modalImage            = document.getElementById("bcc-modal-image");
    const modalCaptionContainer = document.getElementById("bcc-modal-caption-container");
    const modalCaption          = document.getElementById("bcc-modal-caption");

    function openModal(imgSrc, imgAlt) {
        modalImage.src = imgSrc;
        if (imgAlt) {
            modalCaption.textContent = imgAlt;
            modalCaptionContainer.classList.add("bcc-has-caption");
        } else {
            modalCaptionContainer.classList.remove("bcc-has-caption");
        }
        modal.classList.add("bcc-is-open");
        document.body.style.overflow = "hidden";
    }

    function closeModal() {
        modal.classList.remove("bcc-is-open");
        document.body.style.overflow = "";
        setTimeout(() => {
            modalImage.src = "";
            modalCaptionContainer.classList.remove("bcc-has-caption");
        }, 500);
    }

    modal.addEventListener("click", (e) => {
        if (e.target === modal || e.target.closest("#bcc-modal-close")) closeModal();
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && modal.classList.contains("bcc-is-open")) closeModal();
    });

    articles.forEach((article) => {
        article.addEventListener("click", (e) => {
            if (e.target.closest("a")) return;
            const img = article.querySelector("img");
            if (img) {
                let src = img.getAttribute("src");
                if (src && src.includes("w=")) src = src.replace(/w=\d+/, "w=2000");
                openModal(src, img.getAttribute("data-alt"));
            }
        });
    });

});
