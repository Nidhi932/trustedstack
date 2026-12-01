<?php get_template_part('template-parts/header/header', 'general'); ?>
<style>
    .main{background: #ECF9FF}
    .login-wrapper,.logo-wrapper form {display: none;}
    .inner-wrap,.page-wrapper{
        display: flex;
        flex: 1;
        flex-direction: column;
    }
    .page-wrapper{display: flex;justify-content: flex-start;padding: 0 20px;height: 100%;margin: 140px 0;}
    .page-content{display: flex;align-items: center;justify-content: center;flex-direction: column;}
    .img-wrapper{text-align: center;margin-bottom: 32px;}
    .heading{font-size: 42px;line-height: 52px;color: #010101;margin-bottom: 8px;text-align: center;font-weight: 700;}
    .description{color: #606060;font-size: 18px;line-height: 28px;margin-bottom: 32px;text-align: center;}
    .page-cta{padding: 11px 24px;color: #fff;font-weight: 500;font-size: 20px;line-height: 38px;border-radius: 8px;
        background: linear-gradient(to left, #2248D0 50%, #0C2C9A 50%) right;
        background-size: 200%;
        transition: .25s ease-out;
    }
    .page-cta svg{
        margin-bottom: -9px;
        position: relative;
        transition: all .25s ease-in-out;
        right: 0;
    }
    .page-cta:hover{
        background-position: left;
        box-shadow: 0px 12px 20px 0px rgba(38, 74, 201, 0.25);
    }
    .page-cta:hover svg{
        right: -4px;
    }
    .login-wrapper-mobile{display: none}

    @media only screen and (max-width:799px){
        .page-wrapper{
            margin-top: 56px;
            margin-bottom: 56px;
        }
        .heading{
            font-size: 36px;
            line-height: 46px;
        }
        .description{
            line-height: 30px
        }
    }
</style>
<section class="page-wrapper">
    <div class="page-content">
        <div class="img-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" width="108" height="137" viewBox="0 0 108 137" fill="none">
                <g clip-path="url(#clip0_3173_1510)">
                    <path d="M46.3032 55.7333V61.6201H39.2051V55.7333H46.3032ZM68.7967 55.7333V61.6201H61.6986V55.7333H68.7967Z" fill="#2248D0"/>
                    <path d="M79.4679 86.0288C75.1754 83.5401 70.9549 81.6975 66.7583 80.477C62.5618 79.2805 58.3173 78.6823 54.0248 78.6823C49.7323 78.6823 45.4638 79.2805 41.2193 80.477C37.0228 81.7214 32.7783 83.564 28.5098 86.0288V81.5778C32.8742 78.8019 37.1906 76.6961 41.4112 75.3081C45.6317 73.9441 49.8282 73.2501 54.0008 73.2501C58.1734 73.2501 62.3459 73.9441 66.5425 75.3081C70.739 76.6721 75.0555 78.778 79.4439 81.5778V86.0288H79.4679Z" fill="#2248D0"/>
                    <path d="M107.5 128.218C107.5 133.075 83.5437 137 54 137C24.4563 137 0.5 133.075 0.5 128.218C0.5 123.36 24.4563 119.411 54 119.411C83.5437 119.411 107.5 123.336 107.5 128.218Z" fill="#D0ECFF"/>
                    <path d="M10.1875 61.6201V0H97.8354V123.216H10.1875V61.5962V61.6201ZM92.9674 74.8056L94.0945 32.3535L83.0156 31.0852C73.7113 30.0084 71.7209 27.7111 70.6658 16.7272L69.3948 3.63738L16.1586 5.98253L15.0555 57.4562C14.432 85.7656 14.8397 111.323 15.9907 114.242C17.5494 118.287 26.9497 119.292 54.9587 118.43L91.8643 117.282L92.9914 74.8295L92.9674 74.8056ZM89.85 15.9135C89.85 11.4865 87.2122 7.96873 83.8789 7.96873C80.5456 7.96873 77.9078 11.5104 77.9078 15.9135C77.9078 20.3167 80.5696 23.8583 83.8789 23.8583C87.1882 23.8583 89.85 20.3167 89.85 15.9135Z" fill="#2248D0"/>
                </g>
                <defs>
                    <clipPath id="clip0_3173_1510">
                    <rect width="107" height="137" fill="white" transform="translate(0.5)"/>
                    </clipPath>
                </defs>
            </svg>
        </div>
        <p class="heading">Page Not Found</p>
        <p class="description">Looks like something went wrong. We are working on it.</p>
        <a class="page-cta" href="<?php echo get_home_url(); ?>">
            Go Home 
            <svg xmlns="http://www.w3.org/2000/svg" width="33" height="32" viewBox="0 0 33 32" fill="none">
            <path d="M25.1667 16L17.1667 24M8.5 16H25.1667H8.5ZM25.1667 16L17.1667 8L25.1667 16Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
    </div>
</section>

<?php get_footer(); ?>