</div>
<footer class="footer about-footer">
    <div class="container">
        <div class="footer-content-wrapper flex justify-between">
            <div class="left-wrap">
                <div class="logo">
                    <a href="<?php echo site_url('/'); ?>" title="TrustedStack">
                        <?php get_template_part( '/template-parts/logo/logo', 'footer' );  ?>
                    </a>
                </div>
                <div class="supporting-members-wrap flex items-center">
                    <?php get_template_part('template-parts/components/supporting-members'); ?>
                    <img loading="lazy" class="nai-logo" src="<?php echo THEME_ROOT . '/assets/images/NAI-logo.png'; ?>" alt="Network Advertising Initiative">
                </div>
            </div>
            <div class="link-wrap flex justify-end">
                <ul class="footer-links">
                    <li>
                        <a href="<?php echo site_url('/'); ?>" title="TrustedStack">Trusted Stack</a>
                    </li>
                    <li>
                        <a href="<?php echo site_url('/about-trustedstack'); ?>" title="About TrustedStack">About TrustedStack</a>
                    </li>
                    <li>
                        <a href="<?php echo site_url('/terms-of-service'); ?>" title="TrustedStack - Terms of Service">Terms of Service</a>
                    </li>
                    <li>
                        <a href="<?php echo site_url('/inventorypolicies'); ?>" title="TrustedStack - Inventory Policy">Inventory Policy</a>
                    </li>
                    <li style="display:none;" id="dnslink">
                        <a href="#" onclick="__cmp('showScreen'); return false">Do Not Sell or Share My Personal Information</a>
                    </li>
                </ul>
                <ul class="footer-links">
                    <li>
                        <a href="<?php echo site_url('/privacy-policy'); ?>" title="TrustedStack - Privacy Policy">Privacy Policy</a>
                    </li>
                    <li>
                        <a href="<?php echo site_url('/preferences'); ?>" title="TrustedStack - Preferences">Preferences</a>
                    </li>
                    <li>
                        <a href="<?php echo site_url('/ad-quality-policy'); ?>" title="TrustedStack - Ad Quality Policy">Ad Quality Policy</a>
                    </li>
                    <li>
                        <a href="<?php echo site_url('/optout'); ?>" title="TrustedStack - Ad Opt Out">Opt Out</a>
                    </li>
                    <li>
                        <a href="https://pub.trustedstack.com/login" title="TrustedStack - Publisher Login" target="_blank">Publisher Login</a>
                    </li>
                </ul>
            </div>         
        </div>
        <div class="copy-right-text">
            Copyright &copy; <?php echo date("Y"); ?>. <a title="TrustedStack" href="/">TrustedStack</a>
        </div>
    </div>
</footer>
</div>
<style>
    <?php
        include_once(THEME_DIR . '/assets/dist/css/footer/footer-common.css');
        include_once(THEME_DIR . '/assets/dist/css/footer/footer-about.css');
    ?>
</style>
<?php
// This template has no reCAPTCHA form. Keep all footer hooks and deferred CSS,
// but omit the loader echoed by the shared anonymous footer callback.
ob_start();
wp_footer();
$about_footer_output = ob_get_clean();
echo preg_replace(
    '~<script\b(?=[^>]*\bid\s*=\s*([\x22\x27])recaptcha_source\1)[^>]*>\s*</script\s*>~i',
    '',
    $about_footer_output
);
?>
<script>
    function checkDNS(){
        if(!('__cmp' in window) || typeof(__cmp) !== 'function'){return}
        
        __cmp('getCMPData', true, function (x){
            var possibleKeys = ['CCPA','USVCDPA','USCPA','USUCPA','USCAPDP','USTDPSA','USOCDPA','USMTCDPA','USFDBR','USDPDPA','USICDPA','USNEDPA','USNHPA','USNJDPA','USTIPA','USMCDPA','USRIDTPPA','USINCDPA','USKYACDP','USMDODPA']; //add possible regulations where to show the DNS-link
            if('regulationKey' in x && possibleKeys.indexOf(x.regulationKey) != -1)
            {
                document.getElementById('dnslink').style.display='flex'; /* show the link*/
                document.body.classList.add('custom-cmp')
            }
            else{
                document.getElementById('dnslink').style.display='none'; /* don’t show the link*/
                document.body.classList.remove('custom-cmp')
            }
        });
    }
setInterval(checkDNS,1000);
</script>

</body>

</html>
