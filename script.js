document.addEventListener('DOMContentLoaded', function() {
    
    // === Mobile Nav Toggle Logic ===
    const toggleButton = document.querySelector('.mobile-nav-toggle');
    const mainHeader = document.querySelector('.main-header');

    if (toggleButton && mainHeader) {
        
        toggleButton.addEventListener('click', function() {
            mainHeader.classList.toggle('nav-open');
            const isExpanded = mainHeader.classList.contains('nav-open');
            toggleButton.setAttribute('aria-expanded', isExpanded);
        });

        // Close mobile nav when a link is clicked
        const navLinks = document.querySelectorAll('.main-nav a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (mainHeader.classList.contains('nav-open')) {
                    mainHeader.classList.remove('nav-open');
                    toggleButton.setAttribute('aria-expanded', false);
                }
            });
        });
    }

    // === Fading Slideshow Logic ===
    // !! This code was unwrapped from the extra listener !!
    let slideIndex = 0;
    showSlides(); // This line starts the slideshow

    function showSlides() {
        let i;
        // Get all elements with the class "slide" inside the slideshow
        let slides = document.querySelectorAll(".slideshow-container .slide");
        
        // 1. Hide all slides
        for (i = 0; i < slides.length; i++) {
            slides[i].classList.remove("active");
        }
        
        // 2. Increment index
        slideIndex++;
        
        // 3. Reset index to 1 if it goes past the last slide
        if (slideIndex > slides.length) {
            slideIndex = 1;
        }
        
        // 4. Show the current slide (checking if slides exist)
        if (slides.length > 0) {
            slides[slideIndex - 1].classList.add("active");
        }
        
        // 5. Wait 4 seconds, then run the function again
        setTimeout(showSlides, 4000); 
    }
    // !! End of slideshow logic !!

    // === Doctor Slider Logic ===
    const slider = document.querySelector('.scrollable-doctor-list');
    const prevButton = document.getElementById('prev-slide');
    const nextButton = document.getElementById('next-slide');
    
    if (!slider || !prevButton || !nextButton) {
        return; 
    }

    const cards = document.querySelectorAll('.doc-card');
    const gap = 20; 

    if (cards.length === 0) {
        if(prevButton) prevButton.style.display = 'none';
        if(nextButton) nextButton.style.display = 'none';
        return; 
    }

    let currentSlide = 0; 

    function getCardsPerView() {
        const containerWidth = document.querySelector('.doctor-list-container').offsetWidth;
        const cardWidth = cards[0].offsetWidth;
        
        let perView = Math.floor((containerWidth + gap) / (cardWidth + gap));
        return Math.max(1, perView); 
    }

    function updateSlider() {
        if (cards.length === 0) return; // Add check here too

        const cardsPerView = getCardsPerView();
        const totalCards = cards.length;
        
        const maxSlide = totalCards - cardsPerView;

        if (currentSlide < 0) currentSlide = 0;
        if (currentSlide > maxSlide) currentSlide = maxSlide;

        const slideDistance = cards[0].offsetWidth + gap;
        const offset = currentSlide * slideDistance;

        slider.style.transform = `translateX(-${offset}px)`;

        prevButton.style.opacity = currentSlide === 0 ? '0.4' : '1';
        prevButton.style.cursor = currentSlide === 0 ? 'not-allowed' : 'pointer';
        
        nextButton.style.opacity = currentSlide >= maxSlide ? '0.4' : '1';
        nextButton.style.cursor = currentSlide >= maxSlide ? 'not-allowed' : 'pointer';
    }

    nextButton.addEventListener('click', () => {
        const cardsPerView = getCardsPerView();
        const maxSlide = cards.length - cardsPerView;
        // Adjust slide to move by 'cardsPerView' or at least 1
        currentSlide = Math.min(currentSlide + (cardsPerView > 1 ? cardsPerView : 1), maxSlide); 
        updateSlider();
    });

    prevButton.addEventListener('click', () => {
        const cardsPerView = getCardsPerView();
        // Adjust slide to move by 'cardsPerView' or at least 1
        currentSlide = Math.max(currentSlide - (cardsPerView > 1 ? cardsPerView : 1), 0); 
        updateSlider();
    });

    window.addEventListener('resize', updateSlider);

    updateSlider(); // Initial call

    // === Footer Year Script ===
    const yearSpan = document.getElementById("year");
    if (yearSpan) {
        yearSpan.textContent = new Date().getFullYear();
    }
});