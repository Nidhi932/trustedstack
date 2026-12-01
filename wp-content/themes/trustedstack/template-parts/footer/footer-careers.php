</div>
<div class="careers-footer-band"></div>
<footer class="careers-footer">
    <div class="container">
        <div class="careers-footer__top flex justify-between items-center">
            <div class="careers-footer__logo">
                <a href="<?php echo site_url('/'); ?>" title="TrustedStack">
                    <?php get_template_part('/template-parts/logo/logo', 'footer'); ?>
                </a>
            </div>
            <div class="careers-footer__links flex">
                <ul class="careers-footer__col">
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
                <ul class="careers-footer__col">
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
                </ul>
            </div>
        </div>
        <div class="careers-footer__copy">
            Copyright &copy; <?php echo date('Y'); ?>. TrustedStack
        </div>
    </div>
</footer>
</div>
<?php wp_footer(); ?>
<script>
    function checkDNS(){
        if(!('__cmp' in window) || typeof(__cmp) !== 'function'){return}

        __cmp('getCMPData', true, function (x){
            var possibleKeys = ['CCPA','USVCDPA','USCPA','USUCPA','USCAPDP','USTDPSA','USOCDPA','USMTCDPA','USFDBR','USDPDPA','USICDPA','USNEDPA','USNHPA','USNJDPA','USTIPA','USMCDPA','USRIDTPPA','USINCDPA','USKYACDP','USMDODPA'];
            if('regulationKey' in x && possibleKeys.indexOf(x.regulationKey) != -1)
            {
                document.getElementById('dnslink').style.display='flex';
                document.body.classList.add('custom-cmp')
            }
            else{
                document.getElementById('dnslink').style.display='none';
                document.body.classList.remove('custom-cmp')
            }
        });
    }
setInterval(checkDNS,1000);
</script>

</body>

</html>
