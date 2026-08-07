document.addEventListener("DOMContentLoaded", () => {
	// 1. Scroll Reveal Animation using Intersection Observer
	const revealElements = document.querySelectorAll(".reveal");

	const revealOptions = {
		threshold: 0.15,
		rootMargin: "0px 0px -50px 0px",
	};

	const revealOnScroll = new IntersectionObserver(function (entries, observer) {
		entries.forEach((entry) => {
			if (!entry.isIntersecting) {
				return;
			} else {
				entry.target.classList.add("active");
				observer.unobserve(entry.target);
			}
		});
	}, revealOptions);

	revealElements.forEach((el) => {
		revealOnScroll.observe(el);
	});

	// 2. Animated Number Counter
	const counters = document.querySelectorAll(".counter");
	let hasAnimated = false;

	const animateCounters = () => {
		counters.forEach((counter) => {
			counter.innerText = "0";

			const updateCounter = () => {
				const target = +counter.getAttribute("data-target");
				const c = +counter.innerText.replace(/,/g, "");

				// Determine increment based on target size
				let increment = target / 100;

				if (counter.classList.contains("float-counter")) {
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

	// Trigger counters when dashboard or ticker comes into view
	const statsSection = document.querySelector(".stats-ticker");
	const heroDashboard = document.querySelector(".dashboard-preview");

	const counterObserver = new IntersectionObserver(
		(entries) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting && !hasAnimated) {
					animateCounters();
					hasAnimated = true;
				}
			});
		},
		{ threshold: 0.5 },
	);

	if (statsSection) counterObserver.observe(statsSection);
	if (heroDashboard) counterObserver.observe(heroDashboard);

	// Initial trigger for hero dashboard since it's likely visible on load
	setTimeout(() => {
		if (!hasAnimated) {
			animateCounters();
			hasAnimated = true;
		}
	}, 500);

	// 3. Calculator Logic
	const roomsInput = document.getElementById("rooms");
	const roomsVal = document.getElementById("rooms-val");
	const adrInput = document.getElementById("adr");
	const adrVal = document.getElementById("adr-val");
	const totalRevenueOutput = document.getElementById("total-revenue");

	const calculateRevenue = () => {
		const rooms = parseInt(roomsInput.value);
		const adr = parseInt(adrInput.value);

		// Update labels
		roomsVal.innerText = rooms.toLocaleString();
		adrVal.innerText = adr.toLocaleString();

		// Calculation: Rooms * ADR * 30 days * 90% occupancy
		const daysInMonth = 30;
		const estimatedOccupancy = 0.9;
		const total = rooms * adr * daysInMonth * estimatedOccupancy;

		totalRevenueOutput.innerText = Math.round(total).toLocaleString();
	};

	// Add event listeners
	if (roomsInput && adrInput) {
		roomsInput.addEventListener("input", calculateRevenue);
		adrInput.addEventListener("input", calculateRevenue);

		// Initial calculation
		calculateRevenue();
	}

	// 4. Services Slider (Mobile & Tablet only)
	const servicesGrid = document.getElementById("servicesGrid");
	const servicesDots = document.getElementById("servicesDots");

	if (servicesGrid && servicesDots) {
		const cards = servicesGrid.querySelectorAll(".service-card");
		const cardCount = cards.length;
		let currentIndex = 0;
		let autoSlideInterval = null;
		let isAutoSliding = true;
		let userInteracted = false;

		// Create dots
		const dots = [];
		for (let i = 0; i < cardCount; i++) {
			const dot = document.createElement("button");
			dot.className = "dot" + (i === 0 ? " active" : "");
			dot.setAttribute("aria-label", "Slide " + (i + 1));
			dot.addEventListener("click", () => {
				goToSlide(i);
				resetAutoSlide();
			});
			servicesDots.appendChild(dot);
			dots.push(dot);
		}

		// Check if slider mode is active (mobile/tablet)
		const isSliderMode = () => window.innerWidth <= 1024;

		// Go to specific slide
		const goToSlide = (index) => {
			if (!isSliderMode()) return;
			currentIndex = (index + cardCount) % cardCount;
			const card = cards[currentIndex];
			if (card) {
				const cardWidth = card.offsetWidth;
				const gap = parseFloat(getComputedStyle(servicesGrid).gap) || 24;
				const targetScroll = currentIndex * (cardWidth + gap);
				servicesGrid.scrollTo({
					left: targetScroll,
					behavior: "smooth",
				});
			}
			updateDots();
		};

		// Update active dot based on scroll position
		const updateDots = () => {
			dots.forEach((dot, i) => {
				dot.classList.toggle("active", i === currentIndex);
			});
		};

		// Track scroll position to update active dot
		const handleScroll = () => {
			if (!isSliderMode()) return;
			const scrollLeft = servicesGrid.scrollLeft;
			const cardWidth = cards[0]?.offsetWidth || 0;
			const gap = parseFloat(getComputedStyle(servicesGrid).gap) || 24;
			if (cardWidth > 0) {
				const newIndex = Math.round(scrollLeft / (cardWidth + gap));
				if (
					newIndex !== currentIndex &&
					newIndex >= 0 &&
					newIndex < cardCount
				) {
					currentIndex = newIndex;
					updateDots();
				}
			}
		};

		// Auto-slide every 2 seconds
		const startAutoSlide = () => {
			if (autoSlideInterval) clearInterval(autoSlideInterval);
			autoSlideInterval = setInterval(() => {
				if (!isSliderMode() || !isAutoSliding || userInteracted) return;
				goToSlide(currentIndex + 1);
			}, 2000);
		};

		// Reset auto-slide timer after user interaction
		const resetAutoSlide = () => {
			userInteracted = true;
			isAutoSliding = false;
			if (autoSlideInterval) clearInterval(autoSlideInterval);
			// Resume auto-slide after 5 seconds of inactivity
			setTimeout(() => {
				userInteracted = false;
				isAutoSliding = true;
				startAutoSlide();
			}, 5000);
		};

		// Pause auto-slide while user is touching/dragging
		let touchStartX = 0;
		let isDragging = false;

		servicesGrid.addEventListener(
			"touchstart",
			(e) => {
				touchStartX = e.touches[0].clientX;
				isDragging = true;
				isAutoSliding = false;
				if (autoSlideInterval) clearInterval(autoSlideInterval);
			},
			{ passive: true },
		);

		servicesGrid.addEventListener(
			"touchend",
			() => {
				isDragging = false;
				// Resume auto-slide after a short delay
				setTimeout(() => {
					if (!isDragging) {
						isAutoSliding = true;
						startAutoSlide();
					}
				}, 3000);
			},
			{ passive: true },
		);

		// Also handle mouse drag for desktop testing
		servicesGrid.addEventListener("mousedown", (e) => {
			touchStartX = e.clientX;
			isDragging = true;
			isAutoSliding = false;
			if (autoSlideInterval) clearInterval(autoSlideInterval);
		});

		servicesGrid.addEventListener("mouseup", () => {
			isDragging = false;
			setTimeout(() => {
				if (!isDragging) {
					isAutoSliding = true;
					startAutoSlide();
				}
			}, 3000);
		});

		// Listen to scroll events for dot updates
		servicesGrid.addEventListener("scroll", handleScroll, { passive: true });

		// Handle window resize
		let resizeTimeout;
		window.addEventListener("resize", () => {
			clearTimeout(resizeTimeout);
			resizeTimeout = setTimeout(() => {
				if (isSliderMode()) {
					servicesDots.style.display = "flex";
					startAutoSlide();
				} else {
					servicesDots.style.display = "none";
					if (autoSlideInterval) clearInterval(autoSlideInterval);
				}
			}, 200);
		});

		// Initialize
		if (isSliderMode()) {
			servicesDots.style.display = "flex";
			startAutoSlide();
		} else {
			servicesDots.style.display = "none";
		}
	}
});
