/**
 * portfolio-scroll.js — Bali Cabin Elementor Theme
 * Sticky Horizontal Gallery: scroll-driven translateX + hover tilt animation
 *
 * Diadaptasi dari bali-cabin/portfolio-scroll.js
 * Prefix class diubah ke bc- agar sesuai dengan widget bc-portfolio.
 */

document.addEventListener("DOMContentLoaded", () => {
    const wrapper = document.getElementById("bc-portfolioScrollWrapper");
    const track   = document.getElementById("bc-portfolioGalleryTrack");

    if (!wrapper || !track) return;

    // ─── DEVICE DETECTION ─────────────────────────────────────────────────────
    // Pada tablet/mobile (≤ 1024px) portfolio beralih ke native horizontal swipe.
    const touchQuery    = window.matchMedia("(max-width: 1024px)");
    const isTouchLayout = () => touchQuery.matches;

    let cardElements    = [];
    let animationFrameId = null;
    let isDesktopMode   = false;

    // ─── SCROLL-DRIVEN HORIZONTAL TRANSLATION ─────────────────────────────────
    // Outer wrapper adalah 350vh tingginya.
    // Sticky viewport 100vh. Scrollable range = 350vh - 100vh = 250vh.
    // Progress (0→1) dimapping ke lebar horizontal track.

    function updateGallery() {
        if (!isDesktopMode) return;

        const wrapperTop    = wrapper.getBoundingClientRect().top;
        const wrapperHeight = wrapper.offsetHeight;
        const viewportHeight = window.innerHeight;

        const scrolled       = -wrapperTop;
        const totalScrollable = wrapperHeight - viewportHeight;

        const progress  = Math.max(0, Math.min(1, scrolled / totalScrollable));
        const overflow  = track.scrollWidth - track.parentElement.offsetWidth;
        const translateX = -(progress * overflow);

        track.style.transform = `translateX(${translateX}px)`;
    }

    // ─── HOVER TILT ANIMATION LOOP ────────────────────────────────────────────
    function animationLoop() {
        if (!isDesktopMode) return;

        cardElements.forEach((item) => {
            const { el, baseRotation } = item;

            const targetHover = item.isHovered ? 1 : 0;
            item.hoverProgress += (targetHover - item.hoverProgress) * 0.12;

            const scale = 1 + item.hoverProgress * 0.06;

            const rect        = el.getBoundingClientRect();
            const cardCenter  = rect.left + rect.width / 2;
            const screenCenter = window.innerWidth / 2;
            const distFromCenter = (cardCenter - screenCenter) / screenCenter;

            const flyY        = distFromCenter * 25;
            const flyRotation = distFromCenter * 3;

            const currentRotation = (baseRotation + flyRotation) * (1 - item.hoverProgress);
            const currentFlyY     = flyY * (1 - item.hoverProgress);

            el.style.transform = `translateY(${currentFlyY}px) rotate(${currentRotation}deg) scale(${scale})`;
        });

        animationFrameId = requestAnimationFrame(animationLoop);
    }

    // ─── SETUP / TEARDOWN ────────────────────────────────────────────────────
    function setupDesktop() {
        if (isDesktopMode) return;
        isDesktopMode = true;

        cardElements = [];

        document.querySelectorAll(".bc-sd-card").forEach((el, index) => {
            const baseRotation = index % 2 === 0 ? -3 : 2.5;
            const cardObj = { el, baseRotation, isHovered: false, hoverProgress: 0 };

            cardObj.handleMouseEnter = () => { cardObj.isHovered = true; };
            cardObj.handleMouseLeave = () => { cardObj.isHovered = false; };

            el.addEventListener("mouseenter", cardObj.handleMouseEnter);
            el.addEventListener("mouseleave", cardObj.handleMouseLeave);

            cardElements.push(cardObj);
        });

        window.addEventListener("scroll", updateGallery, { passive: true });
        window.addEventListener("resize", updateGallery, { passive: true });

        updateGallery();
        animationFrameId = requestAnimationFrame(animationLoop);
    }

    function teardownDesktop() {
        if (!isDesktopMode) return;
        isDesktopMode = false;

        if (animationFrameId !== null) {
            cancelAnimationFrame(animationFrameId);
            animationFrameId = null;
        }

        window.removeEventListener("scroll", updateGallery);
        window.removeEventListener("resize", updateGallery);

        cardElements.forEach((item) => {
            item.el.removeEventListener("mouseenter", item.handleMouseEnter);
            item.el.removeEventListener("mouseleave", item.handleMouseLeave);
        });
        cardElements = [];

        track.style.transform = "";
        document.querySelectorAll(".bc-sd-card").forEach((el) => {
            el.style.transform = "";
        });
    }

    // ─── INIT ─────────────────────────────────────────────────────────────────
    function handleLayoutChange() {
        if (isTouchLayout()) {
            teardownDesktop();
        } else {
            setupDesktop();
        }
    }

    if (typeof touchQuery.addEventListener === "function") {
        touchQuery.addEventListener("change", handleLayoutChange);
    } else {
        window.addEventListener("resize", handleLayoutChange, { passive: true });
    }

    handleLayoutChange();
});
