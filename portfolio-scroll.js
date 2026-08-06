document.addEventListener("DOMContentLoaded", () => {
	const wrapper = document.getElementById("portfolioScrollWrapper");
	const track = document.getElementById("portfolioGalleryTrack");

	if (!wrapper || !track) return;

	const cardElements = [];

	document.querySelectorAll(".sd-card").forEach((el, index) => {
		const baseRotation = index % 2 === 0 ? -3 : 2.5;
		const cardObj = { el, baseRotation, isHovered: false, hoverProgress: 0 };

		el.addEventListener("mouseenter", () => { cardObj.isHovered = true; });
		el.addEventListener("mouseleave", () => { cardObj.isHovered = false; });

		cardElements.push(cardObj);
	});

	// ─── SCROLL-DRIVEN HORIZONTAL TRANSLATION ───────────────────────────────
	// The outer wrapper (.portfolio-h-wrapper) is 350vh tall.
	// The sticky viewport is 100vh. So the "scrollable" range is 350vh - 100vh = 250vh.
	// We map that range (0→1 progress) to the full horizontal width of the track.

	function updateGallery() {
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

			const currentRotation = (baseRotation + flyRotation) * (1 - item.hoverProgress);
			const currentFlyY = flyY * (1 - item.hoverProgress);

			el.style.transform = `translateY(${currentFlyY}px) rotate(${currentRotation}deg) scale(${scale})`;
		});

		requestAnimationFrame(animationLoop);
	}

	// ─── INIT ─────────────────────────────────────────────────────────────────
	window.addEventListener("scroll", updateGallery, { passive: true });
	window.addEventListener("resize", updateGallery, { passive: true });
	updateGallery();
	animationLoop();
});
