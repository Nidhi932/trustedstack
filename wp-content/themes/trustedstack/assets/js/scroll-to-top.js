(function () {
    const backToTop = document.querySelector(".scroll-top-top")
    let isScrolling = false;


    function handleScroll() {
        if (!isScrolling) {
            isScrolling = true;
            
            requestAnimationFrame(function() {
                if (window.scrollY > 200) {
                    backToTop.classList.add('show');
                } else {
                    backToTop.classList.remove('show');
                }
                
                isScrolling = false;
            });
        }
    }

    document.addEventListener("scroll", handleScroll, {passive: true});


    backToTop.querySelector('.arrow-wrap')?.addEventListener("click", function(e) {
        e.preventDefault();

        // Disable smooth scrolling temporarily
        var smoothScrollingEnabled = document.documentElement.style.scrollBehavior;
        document.documentElement.style.scrollBehavior = 'auto';
        
        scrollToTop(1000); // Adjust speed by changing the duration (milliseconds)
        
        // Re-enable smooth scrolling after a short delay
        setTimeout(function() {
            document.documentElement.style.scrollBehavior = smoothScrollingEnabled;
            backToTop.classList.remove('show')
        }, 1000);
    });

    function scrollToTop(duration) {
        var start = window.pageYOffset;
        var startTime = 'now' in window.performance ? performance.now() : new Date().getTime();
    
        function scroll() {
            var elapsed = 'now' in window.performance ? performance.now() - startTime : new Date().getTime() - startTime;
            var progress = Math.min(elapsed / duration, 1);
            window.scrollTo(0, start * (1 - easeInOutCubic(progress)));
    
            if (progress < 1) {
                window.requestAnimationFrame(scroll);
            }
        }
    
        function easeInOutCubic(t) {
            return t < 0.5 ? 4 * t * t * t : (t - 1) * (2 * t - 2) * (2 * t - 2) + 1;
        }
    
        window.requestAnimationFrame(scroll);

 
    }
  
})();