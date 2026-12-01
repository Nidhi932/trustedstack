<?php
function OptInOutShortcode()
{
    $optInMessage = 'You have opted to start receiving behaviorally targeted and interest based ads by TrustedStack.';
    $optOutMessage = 'You have opted-out. Your preference to opt-out is stored in an opt-out cookie.';
    $optOutContent = "<p>You are at present opted-out from being behaviorally targeted and shown interest based ads by TrustedStack. You may click on the above button if you want to start receiving Interest-based advertisements from TrustedStack.</p>";
    ob_start();
    get_template_part('/template-parts/shortcodes/shortcode', 'opt-in-out', array(
        'optInMessage' =>  $optInMessage,
        'optOutMessage' => $optOutMessage,
        'optOutContent' => $optOutContent,
    ));
    $ret = ob_get_contents();
    ob_end_clean();
    return $ret;
}
add_shortcode('opt-in-out', 'OptInOutShortcode');
