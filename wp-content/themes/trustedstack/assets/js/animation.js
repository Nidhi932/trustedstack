(() => {
    function animateHandler(classVal){
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
              if (entry.intersectionRatio > 0) {
                if(window.innerWidth > 767){
                    entry.target.classList.add("active");
                }
              }
            });
        }, { threshold: 0.5 });
        
        document.querySelectorAll(`.${classVal}`).forEach(el => {
            if(el){
                observer.observe(el);
            }
        })
    }

    function init() {
        document.addEventListener('DOMContentLoaded',() => {
            animateHandler('heading-animate')
            // animateHandler('animate-arrow-wrap')
            animateHandler('circle-wrap')
            animateHandler('graph-wrap')
        })
    }

    init();
})();