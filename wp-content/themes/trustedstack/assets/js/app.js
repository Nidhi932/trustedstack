(function ($) {
    const checkIfFieldUname = function (value) {
        if(value !== ''){
            return true;
        }else{
            return false;
        }
    }

    $('.login-wrapper input,.modal-content-inner input').each(function (index, item) {
        item.setAttribute('autocomplete', 'off')
    });


    $('.user-name, .user-pass').on('keyup focus blur change click', function () {
        if (true === checkIfFieldUname($('.user-name').val()) && true === checkIfFieldUname($('.user-pass').val()) ) {
            $('.login-cta').addClass('active');
        } else {
            $('.login-cta').removeClass('active');
        }
    });

    $('.user-name-mobile, .user-pass-mobile').on('keyup focus blur change click', function () {
        if (true === checkIfFieldUname($('.user-name-mobile').val()) && true === checkIfFieldUname($('.user-pass-mobile').val()) ) {
            $('.login-cta-mobile').addClass('active');
        } else {
            $('.login-cta-mobile').removeClass('active');
        }
    });

})(jQuery);

(function () {
    let canCardAnimate = false;
    let cardIndex = 0;
    

    function toggleMenu(){
        const toggleNav = (action) => document.body.classList[action]("nav-active");
  
        document.querySelector("#hamburger")?.addEventListener("click", () => toggleNav('toggle'));

        document.querySelectorAll('.mob-navbar-wrap li a').forEach(el => {
            el.addEventListener("click", () => toggleNav('remove'));
        })
        document.querySelector('.nav-contact').addEventListener("click", () => toggleNav('remove'));
    }

    function cardAnimationHandler() {
        const cards = document.querySelectorAll(".provide-list");
        cards.forEach((card, indexL) => {
            card.addEventListener("mouseenter", ()=>{cardIndex = indexL; cardIndexEffect(cards ,cardIndex); canCardAnimate=false;})
            card.addEventListener("mouseleave", ()=>{cardIndex = indexL; canCardAnimate=true;})
        });
        cards[cardIndex++]?.classList.add("active");
        setInterval(() => {
            if(canCardAnimate){
                cardIndexEffect(cards, cardIndex++%4);
            }else{
                cardIndex = 0;
            }
        }, 3000);
    }

    function cardIndexEffect(cards ,index){
        cards.forEach(card => card.classList.remove('active'));
        cards[index]?.classList.add('active');
    }

    const isElementInViewport = (el) => {
        const rect = el.getBoundingClientRect();
        return (
          rect.top < (window.innerHeight || document.documentElement.clientHeight) &&
          rect.bottom > 0
        );
    };

    function debounce(func, delay) {
        let debounceTimer
        return function () {
            const context = this
            const args = arguments
            clearTimeout(debounceTimer)
            debounceTimer = setTimeout(() => func.apply(context, args), delay)
        }
    }

    function scrollDebounce(){
        document.addEventListener("scroll", debounce(function(e) {
            if(cardListWrapper){
                canCardAnimate = isElementInViewport(cardListWrapper);
                if(!canCardAnimate) {
                    cardIndex = 0;
                    cardIndexEffect(cardListWrapper.querySelectorAll("li"), cardIndex);
                }
            }
            
        }, 250));
    }

    function init() {
        document.addEventListener('DOMContentLoaded',() => {
            cardListWrapper = document.querySelector(".provide-wrap .list-wrap");

            // if(window.innerWidth >= 1049) {
                cardAnimationHandler();
                scrollDebounce()
            // }
            toggleMenu();
            
        })
    }
    init();

})();
  