<?php
/*
   *Template Name: Preferences
   *Template Post Type: page
   *Description:
   */

include_once(THEME_DIR . '/app/Support/EnqueueAssetsInline.php');
add_action('wp_enqueue_scripts', function () {
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/wysiwyg-content.css');
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/header/header-common.css');
});
?>
<?php get_template_part('template-parts/header/header', 'general'); ?>
<style>
    #preferences-content-wrap a.modify-preference{
        display: inline-block;
        padding: 10px;
        border: 1px solid #000;
        text-decoration: none;
        color: black;
        cursor: pointer;
        font-weight: 400;
        background: transparent;
        box-shadow: inset 0 1px 6px 0 rgba(0, 0, 0, .04);
    }
    #preferences-content-wrap a.modify-preference:hover{
        background: #3f3f3f;
        color: #fff;
    }
    .skeleton-container p {
        width: 100%;
        height: 20px;
        margin-bottom: 14px;
        display: block;
        animation: skeleton-loading 1s linear infinite alternate;
    }
    .skeleton-container p:nth-of-type(1) {
        width: 50%;
        height: 32px;
    }
    @keyframes skeleton-loading {
        0% {
            background-color: hsl(200, 20%, 80%);
        }
        100% {
            background-color: hsl(200, 20%, 95%);
        }
    }
</style>
<section class="privacy-wrapper">
    <div class="title-wrap">
        <div class="container">
            <h2 class="page-title"><?php the_title(); ?></h2>
            <?php get_template_part('template-parts/components/animated-dots'); ?>
        </div>
	</div>
    <div class="privacy-content-wrapper">
        <div class="container privacy-container">
            <div class="content" id="preferences-content-wrap">
                <p>As per our <a href="/privacy-policy" style="text-decoration: underline">Privacy Policy</a>, based on your location and subject to certain local laws you have certain privacy rights towards the processing of your personal data.</p>
                <div id="eu-customers" style="display: none">
                    <h2>EU, EEA, UK Visitors, Customers</h2>
                    <h3>Web, Mobile Preferences</h3>
                    <p>We and our partners are using technologies like cookies and process personal data like the IP address or browser information in order to personalize the advertising that you see. This helps us to show you more relevant ads and improves your internet experience. We also use it in order to measure results or align our website content.</p>
                    <p>You may modify your web, mobile preferences regarding processing your personal data by clicking the below mentioned button.</p>
                    <p><a href="?cmpscreen" class="modify-preference">Modify your Preferences</a></p>
                    <h3>Privacy Rights Requests</h3>
                    <p>You may exercise your privacy rights below by selecting your country and providing us details of the nature of your request.</p>
                    <p>We will review your request, verify details and then resolve your request.</p>
                </div>

                <div id="us-state-customers" style="display: none">
                    <h2>California, Virginia, Connecticut, Utah, Colorado, Montana, Oregon, Texas, Florida, Delaware, Iowa, Nebraska, New Hampshire, New Jersey, Tennessee, Minnesota, Maryland, Indiana, Kentucky or Rhode Island US Visitors, Consumers</h2>
                    <h3>Web, Mobile Preferences</h3>
                    <p>If you want to opt-out of sale or sharing your personal information or use it for targeted advertising by us or our partners, you may do so by clicking the below mentioned button.</p>
                    <p><a href="?cmpscreen" class="modify-preference">Modify your Preferences</a></p>
                    <h4>Note</h4>
                    <p>If you have opted out already, then you may use the above button to opt-in.</p>
                    <h3>Privacy Rights Requests</h3>
                    <p>You may exercise your privacy rights below by selecting your country and state while providing us details of the nature of your request.</p>
                    <p>We will review your request, verify details and then resolve your request.</p>
                </div>

                <div id="default-customers" style="display: none">
                    <h2>Privacy Complaints</h2>
                    <p>You may send us a privacy related complaint by selecting your country and providing us details of the nature of your request.</p>
                    <p>We will review your request, verify details and then resolve your request.</p>
                </div>
            </div>
            <div class="skeleton-container">
                <p></p>
                <p></p>
                <p></p>
                <p></p><br>
                <p></p>
                <p></p>
                <p></p>
            </div>
            <p><iframe id="pr-iframe" title="WebForm" src="https://rlstg.privacyrequest.net/privacy-request/?flavor=57187ecb3e8eb171e72f4692cee377db" width="100%" height="310"></iframe></p>
        </div>
    </div>
</section>
<?php function privacy_scripts()
{ ?>
      <script type="text/javascript">
         (function(){
            function checkDNS(){
                __cmp('getCMPData', true, function (x){
                    var possibleUSARegulationKeys = ['CCPA','USVCDPA','USCPA','USUCPA','USCAPDP','USTDPSA','USOCDPA','USMTCDPA','USFDBR','USDPDPA','USICDPA','USNEDPA','USNHPA','USNJDPA','USTIPA','USMCDPA','USRIDTPPA','USINCDPA','USKYACDP','USMDODPA'];
                    var possibleGDPRRegulationKeys = ['GDPR'];
                    document.querySelector('.skeleton-container').style.display = 'none'
                    if('regulationKey' in x && possibleUSARegulationKeys.indexOf(x.regulationKey) != -1)
                    {
                        document.getElementById('us-state-customers').style.display = 'block';
                        document.getElementById('eu-customers').style.display = 'none';
                        document.getElementById('default-customers').style.display = 'none';
                    } else if('regulationKey' in x && possibleGDPRRegulationKeys.indexOf(x.regulationKey) != -1) {
                        document.getElementById('eu-customers').style.display = 'block';
                        document.getElementById('us-state-customers').style.display = 'none';
                        document.getElementById('default-customers').style.display = 'none';
                    }
                    else{
                        document.getElementById('default-customers').style.display = 'block';
                        document.getElementById('eu-customers').style.display = 'none';
                        document.getElementById('us-state-customers').style.display = 'none';
                    }

            });}
            setInterval(checkDNS,1000);
            function getCookies() {
                const cookies = document.cookie.split(';');
                const cookieList = [];
                for (let i = 0; i < cookies.length; i++) {
                    const cookie = cookies[i].trim();
                    const cookieParts = cookie.split('=');

                    if (cookieParts.length > 1) {
                    const name = cookieParts[0];
                    const value = cookieParts[1];
                    cookieList.push({ name, value });
                    }
                }
                return cookieList;
            }
            function readAndAppendCookies(){
                let iframe = document.getElementById("pr-iframe");
                if(iframe){
                    let userCookies = getCookies();
                    if(userCookies) {
                        let iframeUrl = new URL(iframe.src)?.origin || "https://privacyrequest.net";
                        iframe.onload = function() {          
                            iframe.contentWindow.postMessage(
                                {type: "_pr-cookies-data", data: JSON.stringify(userCookies) },
                                iframeUrl
                            )
                        }
                    }
                }
            }
            readAndAppendCookies();

            function animateDots() {
                document.querySelectorAll('.icon').forEach(elem => {
                    elem.classList.toggle('active')
                })
            }
            setInterval(animateDots,1500);

         })()
		</script>
<?php }
add_action('wp_footer', 'privacy_scripts', 20, 3);
?>
<?php get_footer(); ?>