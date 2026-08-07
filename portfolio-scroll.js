document.addEventListener("DOMContentLoaded", () => {
	const wrapper = document.getElementById("portfolioScrollWrapper");
	const track = document.getElementById("portfolioGalleryTrack");

	if (!wrapper || !track) return;

	// ─── DEVICE DETECTION ────────────────────────────────────────────────────
	// On tablet/mobile (≤ 1024px) the portfolio switches to a native horizontal
	// swipe gallery (CSS scroll-snap). The scroll-driven translateX and the
	// hover-tilt animation loop are desktop-only features, so we skip them there.
	const touchQuery = window.matchMedia("(max-width: 1024px)");
	const isTouchLayout = () => touchQuery.matches;

	let cardElements = [];
	let animationFrameId = null;
	let isDesktopMode = false;

	// ─── SCROLL-DRIVEN HORIZONTAL TRANSLATION ───────────────────────────────
	// The outer wrapper (.portfolio-h-wrapper) is 350vh tall.
	// The sticky viewport is 100vh. So the "scrollable" range is 350vh - 100vh = 250vh.
	// We map that range (0→1 progress) to the full horizontal width of the track.

	function updateGallery() {
		if (!isDesktopMode) return;

		const wrapperTop = wrapper.getBoundingClientRect().top;
		const wrapperHeight = wrapper.offsetHeight;
		const viewportHeight = window.innerHeight;

		// scrolled: how many px we have scrolled *into* the wrapper
		// 0 when wrapper's top is at viewport top, positive as we scroll down
		const scrolled = -wrapperTop;
		const totalScrollable = wrapperHeight - viewportHeight;

		// Clamp between 0 and 1
		const progress = Math.max(0, Math.min(1, scrolled / totalScrollable));

		// Track must move from 0 to -(trackScrollWidth - viewportWidth)
		const overflow = track.scrollWidth - track.parentElement.offsetWidth;
		const translateX = -(progress * overflow);

		track.style.transform = `translateX(${translateX}px)`;
	}

	// ─── HOVER TILT ANIMATION LOOP ───────────────────────────────────────────
	function animationLoop() {
		if (!isDesktopMode) return;

		cardElements.forEach((item) => {
			const { el, baseRotation } = item;

			const targetHover = item.isHovered ? 1 : 0;
			item.hoverProgress += (targetHover - item.hoverProgress) * 0.12;

			const scale = 1 + item.hoverProgress * 0.06;

			const rect = el.getBoundingClientRect();
			const cardCenter = rect.left + rect.width / 2;
			const screenCenter = window.innerWidth / 2;
			const distFromCenter = (cardCenter - screenCenter) / screenCenter;

			const flyY = distFromCenter * 25;
			const flyRotation = distFromCenter * 3;

			const currentRotation =
				(baseRotation + flyRotation) * (1 - item.hoverProgress);
			const currentFlyY = flyY * (1 - item.hoverProgress);

			el.style.transform = `translateY(${currentFlyY}px) rotate(${currentRotation}deg) scale(${scale})`;
		});

		animationFrameId = requestAnimationFrame(animationLoop);
	}

	// ─── SETUP / TEARDOWN ────────────────────────────────────────────────────
	function setupDesktop() {
		if (isDesktopMode) return;
		isDesktopMode = true;

		cardElements = [];

		document.querySelectorAll(".sd-card").forEach((el, index) => {
			const baseRotation = index % 2 === 0 ? -3 : 2.5;
			const cardObj = { el, baseRotation, isHovered: false, hoverProgress: 0 };

			// Store handler references so they can be removed later
			cardObj.handleMouseEnter = () => {
				cardObj.isHovered = true;
			};
			cardObj.handleMouseLeave = () => {
				cardObj.isHovered = false;
			};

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

		// Stop the animation loop
		if (animationFrameId !== null) {
			cancelAnimationFrame(animationFrameId);
			animationFrameId = null;
		}

		// Remove listeners
		window.removeEventListener("scroll", updateGallery);
		window.removeEventListener("resize", updateGallery);

		// Remove hover listeners from cards using stored handler references
		cardElements.forEach((item) => {
			item.el.removeEventListener("mouseenter", item.handleMouseEnter);
			item.el.removeEventListener("mouseleave", item.handleMouseLeave);
		});
		cardElements = [];

		// Reset inline transforms so the CSS scroll-snap layout takes over cleanly
		track.style.transform = "";
		document.querySelectorAll(".sd-card").forEach((el) => {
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

	// Listen for crossing the 1024px breakpoint (e.g. rotating a tablet,
	// resizing a browser window, or switching to/from responsive mode).
	if (typeof touchQuery.addEventListener === "function") {
		touchQuery.addEventListener("change", handleLayoutChange);
	} else {
		// Fallback for older browsers
		window.addEventListener("resize", handleLayoutChange, { passive: true });
	}

	handleLayoutChange();
});
