/**
 * main.js — Bali Cabin Elementor Theme
 * Menangani: Scroll Reveal, Animated Counter, Calculator, Services Slider
 *
 * Diadaptasi dari bali-cabin/script.js
 */

document.addEventListener("DOMContentLoaded", () => {

    // ─── 1. Scroll Reveal Animation ─────────────────────────────────────────
    const revealElements = document.querySelectorAll(".bc-reveal");

    const revealOptions = {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px",
    };

    const revealOnScroll = new IntersectionObserver(function (entries, observer) {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("active");
            observer.unobserve(entry.target);
        });
    }, revealOptions);

    revealElements.forEach((el) => revealOnScroll.observe(el));

    // ─── 2. Animated Number Counter ─────────────────────────────────────────
    const counters = document.querySelectorAll(".bc-counter");
    let hasAnimated = false;

    const animateCounters = () => {
        counters.forEach((counter) => {
            counter.innerText = "0";

            const updateCounter = () => {
                const target = +counter.getAttribute("data-target");
                const c = +counter.innerText.replace(/,/g, "");
                let increment = target / 100;

                if (counter.classList.contains("bc-float-counter")) {
                    if (c < target) {
                        counter.innerText = (c + increment).toFixed(1);
                        setTimeout(updateCounter, 20);
                    } else {
                        counter.innerText = target.toFixed(1);
                    }
                } else {
                    if (c < target) {
                        counter.innerText = Math.ceil(c + increment).toLocaleString();
                        setTimeout(updateCounter, 20);
                    } else {
                        counter.innerText = target.toLocaleString();
                    }
                }
            };

            updateCounter();
        });
    };

    // Trigger counters saat dashboard atau ticker masuk viewport
    const statsSection    = document.querySelector(".bc-stats-ticker");
    const heroDashboard   = document.querySelector(".bc-dashboard-preview");

    const counterObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting && !hasAnimated) {
                    animateCounters();
                    hasAnimated = true;
                }
            });
        },
        { threshold: 0.3 }
    );

    if (statsSection)  counterObserver.observe(statsSection);
    if (heroDashboard) counterObserver.observe(heroDashboard);

    // Trigger awal untuk dashboard yang mungkin langsung terlihat saat load
    setTimeout(() => {
        if (!hasAnimated && counters.length > 0) {
            animateCounters();
            hasAnimated = true;
        }
    }, 600);

    // ─── 3. Calculator Logic ─────────────────────────────────────────────────
    // Bisa ada banyak kalkulator di satu halaman (multiple widgets), jadi
    // kita loop setiap .bc-calculator-section secara terpisah.
    document.querySelectorAll(".bc-calculator-section").forEach((section) => {
        const roomsInput  = section.querySelector(".bc-rooms-input");
        const roomsVal    = section.querySelector(".bc-rooms-val");
        const adrInput    = section.querySelector(".bc-adr-input");
        const adrVal      = section.querySelector(".bc-adr-val");
        const totalOutput = section.querySelector(".bc-total-revenue");
        const occupancy   = parseFloat(section.dataset.occupancy || "0.9");

        if (!roomsInput || !adrInput) return;

        const calculateRevenue = () => {
            const rooms = parseInt(roomsInput.value);
            const adr   = parseInt(adrInput.value);

            if (roomsVal)    roomsVal.innerText  = rooms.toLocaleString();
            if (adrVal)      adrVal.innerText    = adr.toLocaleString();
            if (totalOutput) totalOutput.innerText = Math.round(rooms * adr * 30 * occupancy).toLocaleString();
        };

        roomsInput.addEventListener("input", calculateRevenue);
        adrInput.addEventListener("input", calculateRevenue);
        calculateRevenue(); // Initial
    });

    // ─── 4. Services Slider (Mobile & Tablet ≤ 1024px) ──────────────────────
    document.querySelectorAll(".bc-services-section").forEach((section) => {
        const grid     = section.querySelector(".bc-services-grid");
        const dotsWrap = section.querySelector(".bc-services-dots");

        if (!grid || !dotsWrap) return;

        const cards     = grid.querySelectorAll(".bc-service-card");
        const cardCount = cards.length;
        let currentIndex      = 0;
        let autoSlideInterval = null;
        let isAutoSliding     = true;
        let userInteracted    = false;

        // Buat dots
        const dots = [];
        for (let i = 0; i < cardCount; i++) {
            const dot = document.createElement("button");
            dot.className    = "bc-dot" + (i === 0 ? " active" : "");
            dot.setAttribute("aria-label", "Slide " + (i + 1));
            dot.addEventListener("click", () => { goToSlide(i); resetAutoSlide(); });
            dotsWrap.appendChild(dot);
            dots.push(dot);
        }

        const isSliderMode = () => window.innerWidth <= 1024;

        const goToSlide = (index) => {
            if (!isSliderMode()) return;
            currentIndex = (index + cardCount) % cardCount;
            const card = cards[currentIndex];
            if (card) {
                const cardWidth = card.offsetWidth;
                const gap = parseFloat(getComputedStyle(grid).gap) || 24;
                grid.scrollTo({ left: currentIndex * (cardWidth + gap), behavior: "smooth" });
            }
            updateDots();
        };

        const updateDots = () => {
            dots.forEach((dot, i) => dot.classList.toggle("active", i === currentIndex));
        };

        const handleScroll = () => {
            if (!isSliderMode()) return;
            const cardWidth = cards[0]?.offsetWidth || 0;
            const gap = parseFloat(getComputedStyle(grid).gap) || 24;
            if (cardWidth > 0) {
                const newIndex = Math.round(grid.scrollLeft / (cardWidth + gap));
                if (newIndex !== currentIndex && newIndex >= 0 && newIndex < cardCount) {
                    currentIndex = newIndex;
                    updateDots();
                }
            }
        };

        const startAutoSlide = () => {
            if (autoSlideInterval) clearInterval(autoSlideInterval);
            autoSlideInterval = setInterval(() => {
                if (!isSliderMode() || !isAutoSliding || userInteracted) return;
                goToSlide(currentIndex + 1);
            }, 2000);
        };

        const resetAutoSlide = () => {
            userInteracted = true;
            isAutoSliding  = false;
            if (autoSlideInterval) clearInterval(autoSlideInterval);
            setTimeout(() => {
                userInteracted = false;
                isAutoSliding  = true;
                startAutoSlide();
            }, 5000);
        };

        // Touch / drag handlers
        grid.addEventListener("touchstart",  () => { isAutoSliding = false; if (autoSlideInterval) clearInterval(autoSlideInterval); }, { passive: true });
        grid.addEventListener("touchend",    () => { setTimeout(() => { isAutoSliding = true; startAutoSlide(); }, 3000); }, { passive: true });
        grid.addEventListener("mousedown",   () => { isAutoSliding = false; if (autoSlideInterval) clearInterval(autoSlideInterval); });
        grid.addEventListener("mouseup",     () => { setTimeout(() => { isAutoSliding = true; startAutoSlide(); }, 3000); });
        grid.addEventListener("scroll",      handleScroll, { passive: true });

        // Resize handler
        let resizeTimeout;
        window.addEventListener("resize", () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                if (isSliderMode()) {
                    dotsWrap.style.display = "flex";
                    startAutoSlide();
                } else {
                    dotsWrap.style.display = "none";
                    if (autoSlideInterval) clearInterval(autoSlideInterval);
                }
            }, 200);
        });

        // Init
        if (isSliderMode()) {
            dotsWrap.style.display = "flex";
            startAutoSlide();
        } else {
            dotsWrap.style.display = "none";
        }
    });

    // ─── 5. Hero Typing Animation ───────────────────────────────────────────
    const textJs = document.querySelector(".bc-text-js");
    if (textJs) {
        const line1El = textJs.querySelector(".bc-line-1");
        const line2El = textJs.querySelector(".bc-line-2");

        if (line1El && line2El) {
            const textSets = [
                [line1El.innerText.trim(), line2El.innerText.trim()],
                ["Maximum revenue.", "Minimal hassle."],
                ["Seamless experience.", "Data-driven growth."]
            ];

            line1El.innerText = "";
            line2El.innerText = "";

            const cursor = document.createElement("span");
            cursor.innerText = "|";
            cursor.style.fontWeight = "400";
            cursor.style.color = "var(--bc-accent, #66b595)";
            cursor.style.animation = "bc-blink 1s step-end infinite";

            let currentSetIndex = 0;
            const typingSpeed = 70;
            const deletingSpeed = 40;
            const pauseBetweenSets = 3000;
            const pauseBetweenLines = 500;

            function startSet() {
                line1El.innerText = "";
                line2El.innerText = "";
                
                let text1 = textSets[currentSetIndex][0];
                let text2 = textSets[currentSetIndex][1];
                
                let i = 0;
                let j = 0;

                function typeLine1() {
                    if (i < text1.length) {
                        line1El.innerText = text1.substring(0, i + 1);
                        line1El.appendChild(cursor);
                        i++;
                        setTimeout(typeLine1, typingSpeed);
                    } else {
                        setTimeout(typeLine2, pauseBetweenLines);
                    }
                }

                function typeLine2() {
                    if (j < text2.length) {
                        line2El.innerText = text2.substring(0, j + 1);
                        line2El.appendChild(cursor);
                        j++;
                        setTimeout(typeLine2, typingSpeed);
                    } else {
                        setTimeout(deleteBothLines, pauseBetweenSets);
                    }
                }

                function deleteBothLines() {
                    if (j > 0) {
                        j--;
                        line2El.innerText = text2.substring(0, j);
                        line2El.appendChild(cursor);
                        setTimeout(deleteBothLines, deletingSpeed);
                    } else if (i > 0) {
                        i--;
                        line1El.innerText = text1.substring(0, i);
                        line1El.appendChild(cursor);
                        setTimeout(deleteBothLines, deletingSpeed);
                    } else {
                        currentSetIndex = (currentSetIndex + 1) % textSets.length;
                        setTimeout(startSet, 500);
                    }
                }

                line1El.appendChild(cursor);
                typeLine1();
            }

            setTimeout(startSet, 1000);
        }
    }

});
