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

	// Elemen Modal
	const modalOverlay = document.getElementById("modalOverlay");
	const modalTitle = document.getElementById("modalTitle");
	const modalDesc = document.getElementById("modalDesc");
	const closeModal = document.getElementById("closeModal");

	// Elemen Drawer
	const menuToggle = document.getElementById("menuToggle");
	const drawerMenu = document.getElementById("drawerMenu");
	const closeDrawer = document.getElementById("closeDrawer");
	const drawerBackdrop = document.getElementById("drawerBackdrop");

	const cardElements = [];

	// Padding kanan pas agar kartu terakhir dapat di-scroll penuh
	track.style.paddingRight = "25vw";

	// 1. RENDER CARDS
	cardsData.forEach((item, index) => {
		const cardEl = document.createElement("div");
		cardEl.classList.add("card");
		cardEl.innerHTML = `
            <div class="card-inner">
                <img src="${item.img}" alt="${item.title}" loading="lazy">
                <div class="card-footer">
                    <span class="card-title">${item.title}</span>
                    <button class="toggle-btn" aria-label="Open details for ${item.title}">+</button>
                </div>
            </div>
        `;

		cardEl.addEventListener("click", () => {
			modalTitle.innerText = item.title;
			modalDesc.innerText = item.desc;
			modalOverlay.classList.add("active");
			if (modalOverlay.hasAttribute("aria-hidden")) {
				modalOverlay.setAttribute("aria-hidden", "false");
			}
		});

		track.appendChild(cardEl);

		// Rotasi individual asli kartu (-4° dan 3°)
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

	function getMaxScroll() {
		return Math.max(0, scrollWrapper.scrollWidth - scrollWrapper.clientWidth);
	}

	// 2. SCROLL & FLY ANIMATION LOOP
	let currentScroll = 0;
	let targetScroll = 0;

	const scrollSpeed = 0.85;
	const ease = 0.08;

	function animate() {
		currentScroll += (targetScroll - currentScroll) * ease;
		scrollWrapper.scrollLeft = currentScroll;

		const maxScroll = getMaxScroll();
		const scrollProgress = maxScroll > 0 ? currentScroll / maxScroll : 0;

		// EFEK PARALLAX BACKGROUND
		const bgTranslateX = scrollProgress * -8;
		bgLayer.style.transform = `translateX(${bgTranslateX}%)`;

		// PERHITUNGAN KETINGGIAN & KEMIRINGAN LINTASAN PAS DI TENGAH
		cardElements.forEach((item) => {
			const { el, baseRotation, isHovered } = item;

			const relativePos = el.offsetLeft - currentScroll;

			// Titik tengah layar (0.5) dengan faktor kemiringan yang tidak terlalu ekstrem (0.28)
			const rawFlyY = (relativePos - window.innerWidth * 0.5) * 0.28;

			// Offset dinaikkan sedikit (+10px) agar galeri kembali ke area tengah vertikal layar
			const offsetY = 10;
			const flyY = rawFlyY + offsetY;

			const targetHover = isHovered ? 1 : 0;
			item.hoverProgress += (targetHover - item.hoverProgress) * 0.1;

			const scale = 1 + item.hoverProgress * 0.05;

			// Rotasi berimbang mengikuti garis lintasan
			const flyRotation = rawFlyY * 0.01;

			const currentRotation =
				baseRotation * (1 - item.hoverProgress) +
				flyRotation * (1 - item.hoverProgress);

			const currentFlyY = flyY - item.hoverProgress * 15;

			el.style.transform = `translateY(${currentFlyY}px) rotate(${currentRotation}deg) scale(${scale})`;
		});

		requestAnimationFrame(animate);
	}

	// 3. KONTROL MOUSE WHEEL & TRACKPAD
	scrollWrapper.addEventListener(
		"wheel",
		(e) => {
			e.preventDefault();
			const delta =
				Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
			targetScroll += delta * scrollSpeed;
			const maxScroll = getMaxScroll();
			targetScroll = Math.max(0, Math.min(targetScroll, maxScroll));
		},
		{ passive: false },
	);

	// 4. TOUCH / SWIPE SUPPORT UNTUK MOBILE
	let isTouching = false;
	let startX = 0;
	let touchStartScroll = 0;

	scrollWrapper.addEventListener(
		"touchstart",
		(e) => {
			isTouching = true;
			startX = e.touches[0].clientX;
			touchStartScroll = targetScroll;
		},
		{ passive: true },
	);

	scrollWrapper.addEventListener(
		"touchmove",
		(e) => {
			if (!isTouching) return;
			const currentX = e.touches[0].clientX;
			const diffX = startX - currentX;

			targetScroll = touchStartScroll + diffX * 1.2;
			const maxScroll = getMaxScroll();
			targetScroll = Math.max(0, Math.min(targetScroll, maxScroll));
		},
		{ passive: true },
	);

	scrollWrapper.addEventListener("touchend", () => {
		isTouching = false;
	});

	requestAnimationFrame(animate);

	// 5. MODAL EVENT HANDLERS
	const closeModalFunc = () => {
		modalOverlay.classList.remove("active");
		if (modalOverlay.hasAttribute("aria-hidden")) {
			modalOverlay.setAttribute("aria-hidden", "true");
		}
	};

	if (closeModal) closeModal.addEventListener("click", closeModalFunc);
	if (modalOverlay) {
		modalOverlay.addEventListener("click", (e) => {
			if (e.target === modalOverlay) closeModalFunc();
		});
	}

	// 6. DRAWER MENU EVENT HANDLERS
	if (menuToggle && drawerMenu && closeDrawer && drawerBackdrop) {
		const openDrawerFunc = () => {
			drawerMenu.classList.add("active");
			drawerBackdrop.classList.add("active");
			drawerMenu.setAttribute("aria-hidden", "false");
		};

		const closeDrawerFunc = () => {
			drawerMenu.classList.remove("active");
			drawerBackdrop.classList.remove("active");
			drawerMenu.setAttribute("aria-hidden", "true");
		};

		menuToggle.addEventListener("click", openDrawerFunc);
		closeDrawer.addEventListener("click", closeDrawerFunc);
		drawerBackdrop.addEventListener("click", closeDrawerFunc);
	}
});
