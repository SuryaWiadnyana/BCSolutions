// DATA CARDS DINAMIS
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
	const modalOverlay = document.getElementById("modalOverlay");
	const modalTitle = document.getElementById("modalTitle");
	const modalDesc = document.getElementById("modalDesc");
	const closeModal = document.getElementById("closeModal");

	// 1. RENDER CARDS
	cardsData.forEach((item) => {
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
	});

	// 2. CUSTOM SMOOTH & CONTROLLED SPEED SCROLL LOGIC
	let currentScroll = 0;
	let targetScroll = 0;
	let isScrolling = false;

	// UBAH NILAI INI UNTUK KECEPATAN SCROLL
	// 1.0 = normal, 0.5 = lebih lambat/halus, 2.0 = lebih cepat
	const scrollSpeed = 0.85;

	// Tingkat kehalusan transisi (0.05 - 0.2). Semakin kecil nilai 'ease', semakin mulus/creamy efeknya
	const ease = 0.08;

	function smoothScrollAnimation() {
		// Interpolasi linier (LERP) untuk pergerakan mulus tanpa patah-patah
		currentScroll += (targetScroll - currentScroll) * ease;

		scrollWrapper.scrollLeft = currentScroll;

		// Hentikan loop animasi saat posisi sudah cukup dekat
		if (Math.abs(targetScroll - currentScroll) > 0.5) {
			requestAnimationFrame(smoothScrollAnimation);
		} else {
			isScrolling = false;
		}
	}

	scrollWrapper.addEventListener(
		"wheel",
		(e) => {
			e.preventDefault();

			// Akumulasi target scroll dengan memperhitungkan sensitivitas kecepatan
			targetScroll += e.deltaY * scrollSpeed;

			// Batasi target scroll agar tidak keluar dari batas konten
			const maxScroll = scrollWrapper.scrollWidth - scrollWrapper.clientWidth;
			targetScroll = Math.max(0, Math.min(targetScroll, maxScroll));

			if (!isScrolling) {
				isScrolling = true;
				requestAnimationFrame(smoothScrollAnimation);
			}
		},
		{ passive: false },
	);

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
