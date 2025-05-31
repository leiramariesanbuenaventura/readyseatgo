document.addEventListener("DOMContentLoaded", () => {
    const keyFactsSection = document.querySelector("#key-facts");
    const factBlocks = document.querySelectorAll(".block");
    const counters = document.querySelectorAll('[id^="count-"]');

    // Count-up animation
    function animateCounter(counter) {
        const target = +counter.innerText;
        counter.innerText = '0';
        const speed = 1000; // Adjust for smoothness
        const increment = Math.ceil(target / speed);

        function update() {
            const current = +counter.innerText;
            if (current < target) {
                counter.innerText = Math.min(current + increment, target);
                requestAnimationFrame(update);
            } else {
                counter.innerText = target;
            }
        }

        update();
    }

    // Observer to trigger when key facts section is in view
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                keyFactsSection.classList.add("reveal-facts");

                // Animate count-up
                counters.forEach(animateCounter);

                // Show blocks with animation
                factBlocks.forEach(block => block.classList.add("visible"));

                observer.unobserve(keyFactsSection); // Only trigger once
            }
        });
    }, { threshold: 0.4 });

    if (keyFactsSection) {
        observer.observe(keyFactsSection);
    }

            const sun = document.getElementById('sun');
        const scrollIndicator = document.getElementById('scrollIndicator');
        const parallaxSection = document.querySelector('.parallax-section');
        const parallaxHeight = parallaxSection.offsetHeight;
        const comment1 = document.getElementById('comment1');
        const comment2 = document.getElementById('comment2');
        const comment3 = document.getElementById('comment3');
        
        // Comment trigger positions (0-1 representing % through parallax section)
        const commentTriggers = [
            { element: comment1, position: 0.2 },
            { element: comment2, position: 0.6 },
            { element: comment3, position: 0.4}
        ];
        
        window.addEventListener('scroll', function() {
            const scrollPosition = window.pageYOffset;
            const inParallax = scrollPosition <= parallaxHeight;
            
            if (inParallax) {
                const parallaxScrollPercent = scrollPosition / parallaxHeight;
                const scale = 1 + parallaxScrollPercent * 2;
                sun.style.transform = `scale(${scale})`;
                scrollIndicator.style.opacity = 1 - parallaxScrollPercent;
                
                // Show/hide comments based on scroll position
                commentTriggers.forEach(trigger => {
                    if (parallaxScrollPercent >= trigger.position - 0.9 && 
                        parallaxScrollPercent <= trigger.position + 0.8) {
                        trigger.element.classList.add('visible');
                    } else {
                        trigger.element.classList.remove('visible');
                    }
                });
            } else {
                scrollIndicator.style.opacity = 0;
                // Hide all comments when leaving parallax section
                commentTriggers.forEach(trigger => {
                    trigger.element.classList.remove('visible');
                });
            }
        });
});
