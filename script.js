document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Scroll Reveal Animation using Intersection Observer
    const revealElements = document.querySelectorAll('.reveal');
    
    const revealOptions = {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    };
    
    const revealOnScroll = new IntersectionObserver(function(entries, observer) {
        entries.forEach(entry => {
            if (!entry.isIntersecting) {
                return;
            } else {
                entry.target.classList.add('active');
                observer.unobserve(entry.target);
            }
        });
    }, revealOptions);
    
    revealElements.forEach(el => {
        revealOnScroll.observe(el);
    });

    // 2. Animated Number Counter
    const counters = document.querySelectorAll('.counter');
    let hasAnimated = false;

    const animateCounters = () => {
        counters.forEach(counter => {
            counter.innerText = '0';
            
            const updateCounter = () => {
                const target = +counter.getAttribute('data-target');
                const c = +counter.innerText.replace(/,/g, '');
                
                // Determine increment based on target size
                let increment = target / 100;
                
                if (counter.classList.contains('float-counter')) {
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
    const statsSection = document.querySelector('.stats-ticker');
    const heroDashboard = document.querySelector('.dashboard-preview');
    
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !hasAnimated) {
                animateCounters();
                hasAnimated = true;
            }
        });
    }, { threshold: 0.5 });
    
    if (statsSection) counterObserver.observe(statsSection);
    if (heroDashboard) counterObserver.observe(heroDashboard);

    // Initial trigger for hero dashboard since it's likely visible on load
    setTimeout(() => {
        if(!hasAnimated) {
            animateCounters();
            hasAnimated = true;
        }
    }, 500);

    // 3. Calculator Logic
    const roomsInput = document.getElementById('rooms');
    const roomsVal = document.getElementById('rooms-val');
    const adrInput = document.getElementById('adr');
    const adrVal = document.getElementById('adr-val');
    const totalRevenueOutput = document.getElementById('total-revenue');

    const calculateRevenue = () => {
        const rooms = parseInt(roomsInput.value);
        const adr = parseInt(adrInput.value);
        
        // Update labels
        roomsVal.innerText = rooms.toLocaleString();
        adrVal.innerText = adr.toLocaleString();
        
        // Calculation: Rooms * ADR * 30 days * 90% occupancy
        const daysInMonth = 30;
        const estimatedOccupancy = 0.90;
        const total = rooms * adr * daysInMonth * estimatedOccupancy;
        
        totalRevenueOutput.innerText = Math.round(total).toLocaleString();
    };

    // Add event listeners
    if (roomsInput && adrInput) {
        roomsInput.addEventListener('input', calculateRevenue);
        adrInput.addEventListener('input', calculateRevenue);
        
        // Initial calculation
        calculateRevenue();
    }
});
