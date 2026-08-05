const cardsData = [
	{
		title: "WELLNESS & SPA",
		img: "https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=800&q=80",
		desc: "Fasilitas kolam renang indoor, mandi uap, ruang garam, dan perawatan spa ala profesional.",
	},
	{
		title: "CUISINE",
		img: "https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80",
		desc: "Restoran eksklusif dengan pilihan menu lokal Hutsul dan kelezatan masakan Eropa.",
	},
	{
		title: "ЙОГА STRETCHING",
		img: "https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=800&q=80",
		desc: "Sesi relaksasi yoga dan perenggangan tubuh di area terbuka dikelilingi pemandangan alam.",
	},
	{
		title: "INFINITY POOL",
		img: "https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=800&q=80",
		desc: "Kolam renang tanpa batas dengan pemandangan pegunungan dan hutan yang memukau.",
	},
	{
		title: "ROOFTOP BAR",
		img: "https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=800&q=80",
		desc: "Nikmati racikan cocktail signature sambil menyaksikan matahari terbenam.",
	},
	{
		title: "FITNESS CENTER",
		img: "https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=800&q=80",
		desc: "Pusat kebugaran lengkap dengan peralatan gym modern untuk menjaga kebugaran Anda.",
	},
];

document.addEventListener("DOMContentLoaded", () => {
	const track = document.getElementById("galleryTrack");
	const scrollWrapper = document.getElementById("scrollWrapper");
	const bgLayer = document.getElementById("bgLayer");
	const modalOverlay = document.getElementById("modalOverlay");
	const modalTitle = document.getElementById("modalTitle");
	const modalDesc = document.getElementById("modalDesc");
	const closeModal = document.getElementById("closeModal");

	const cardElements = [];

	// 1. RENDER CARDS
	cardsData.forEach((item, index) => {
		const cardEl = document.createElement("div");
		cardEl.classList.add("card");
		cardEl.innerHTML = `
      <div class="card-inner">
        <img src="${item.img}" alt="${item.title}">
        <div class="card-footer">
          <span class="card-title">${item.title}</span>
          <button class="toggle-btn" aria-label="Open detail">+</button>
        </div>
      </div>
    `;

		cardEl.addEventListener("click", () => {
			modalTitle.innerText = item.title;
			modalDesc.innerText = item.desc;
			modalOverlay.classList.add("active");
		});

		track.appendChild(cardEl);

		const baseRotation = index % 2 === 0 ? -4 : 3;

		const cardObj = {
			el: cardEl,
			baseRotation,
			isHovered: false,
			hoverProgress: 0,
		};

		cardEl.addEventListener("mouseenter", () => {
			cardObj.isHovered = true;
			cardEl.classList.add("is-hovered");
		});

		cardEl.addEventListener("mouseleave", () => {
			cardObj.isHovered = false;
			cardEl.classList.remove("is-hovered");
		});

		cardElements.push(cardObj);
	});

	// 2. SCROLL & FLY ANIMATION LOOP
	let currentScroll = 0;
	let targetScroll = 0;

	const scrollSpeed = 0.85;
	const ease = 0.08;

	function animate() {
		currentScroll += (targetScroll - currentScroll) * ease;
		scrollWrapper.scrollLeft = currentScroll;

		// EFEK PARALLAX PADA BACKGROUND IMAGE (Background bergeser lambat)
		const maxScroll = scrollWrapper.scrollWidth - scrollWrapper.clientWidth;
		const scrollProgress = maxScroll > 0 ? currentScroll / maxScroll : 0;
		const bgTranslateX = scrollProgress * -8; // Bergeser maksimal -8%
		bgLayer.style.transform = `translateX(${bgTranslateX}%)`;

		// ANIMASI KARTU TURUN KE KANAN BAWAH + HOVER
		cardElements.forEach((item) => {
			const { el, baseRotation, isHovered } = item;

			const relativePos = el.offsetLeft - currentScroll;
			const flyY = (relativePos - window.innerWidth * 0.3) * 0.15;

			const targetHover = isHovered ? 1 : 0;
			item.hoverProgress += (targetHover - item.hoverProgress) * 0.1;

			const scale = 1 + item.hoverProgress * 0.05;
			const currentRotation =
				baseRotation * (1 - item.hoverProgress) +
				flyY * 0.02 * (1 - item.hoverProgress);
			const currentFlyY = flyY - item.hoverProgress * 15;

			el.style.transform = `translateY(${currentFlyY}px) rotate(${currentRotation}deg) scale(${scale})`;
		});

		requestAnimationFrame(animate);
	}

	scrollWrapper.addEventListener(
		"wheel",
		(e) => {
			e.preventDefault();

			targetScroll += e.deltaY * scrollSpeed;
			const maxScroll = scrollWrapper.scrollWidth - scrollWrapper.clientWidth;
			targetScroll = Math.max(0, Math.min(targetScroll, maxScroll));
		},
		{ passive: false },
	);

	requestAnimationFrame(animate);

	// 3. TUTUP MODAL
	closeModal.addEventListener("click", () => {
		modalOverlay.classList.remove("active");
	});

	modalOverlay.addEventListener("click", (e) => {
		if (e.target === modalOverlay) {
			modalOverlay.classList.remove("active");
		}
	});
});
