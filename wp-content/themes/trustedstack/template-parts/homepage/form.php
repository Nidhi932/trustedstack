<?php 
    if(getField('contact')['contact_title']){ 
        $contact = getField('contact');
        $contactData = $contact['contact_address'];
?>
    <section class="contact-section" id="contact-us">
        <div class="container show-block" style="display:none;">
            <div class="contact-wrapper flex justify-between">
                <div class="content-wrap">
                    <h2 class="heading heading-animate">
                        <span><?php echo $contact['contact_title'] ?></span>
                    </h2>
                    <div class="address-wrap">
                        <?php
                            $i=0;
                            if( $contactData ){
                                foreach( $contactData as $address ) {
                        ?>
                            <p>
                                <span class="icon"><?php echo $address['contact_address_icon'] ?></span>
                                <?php 
                                    $addressVal = $address['contact_address_value'];
                                    if(str_contains($addressVal, 'trustedstack.com')){
                                ?>
                                    <a href="mailto:<?php echo $address['contact_address_value'] ?>"><?php echo $address['contact_address_value'] ?></a>
                                <?php }
                                else{ ?>
                                    <span><?php echo $address['contact_address_value'] ?></span>
                                <?php } ?>
                            </p>
                        <?php $i++;} } ?>
                    </div>
                </div>
                <div class="form-wrap">
                    <h2 class="form-header">Get In Touch With Us!</h2>
                    <?php
                        if (have_posts()) :
                            while (have_posts()) : the_post();
                        ?>
                                <div class="content">
                                    <?php the_content(); ?>
                                </div>
                                <?php wp_reset_postdata(); ?>
                        <?php
                            endwhile;
                        endif;
                    ?>
                </div>
                <div class="icon-1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="63" height="62" viewBox="0 0 63 62" fill="none">
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 62.4082 0)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 55.8809 0)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 49.3557 0)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 42.8281 0)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 36.3027 0)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 29.7754 0)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 23.25 0)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 16.7246 0)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 10.1973 0)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 55.8809 6.93359)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 49.3555 6.93359)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 42.8281 6.93359)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 36.3027 6.93359)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 29.7754 6.93359)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 23.25 6.93359)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 16.7246 6.93359)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 55.8809 13.4609)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 49.3555 13.4609)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 42.8281 13.4609)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 36.3027 13.4609)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 29.7754 13.4609)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 23.25 13.4609)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 55.8809 19.9883)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 49.3555 19.9883)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 42.8301 19.9883)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 36.3027 19.9883)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 29.7754 19.9883)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 55.8809 26.5117)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 49.3555 26.5117)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 42.8301 26.5117)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 36.3027 26.5117)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 55.8809 33.0391)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 49.3555 33.0391)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 42.8281 33.0391)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 55.8809 39.5664)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 49.3555 39.5664)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 55.8809 46.0898)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 55.8809 52.6211)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 49.3555 46.0898)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 42.8281 39.5664)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 36.3027 33.0391)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 29.7754 26.5117)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 23.25 19.9883)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 16.7246 13.4609)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 10.1973 6.93359)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(-1 0 0 1 3.67188 0)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(4.37114e-08 1 1 -4.37114e-08 59.5527 6.93359)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(4.37114e-08 1 1 -4.37114e-08 59.5527 13.4609)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(4.37114e-08 1 1 -4.37114e-08 59.5527 19.9883)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(4.37114e-08 1 1 -4.37114e-08 59.5527 26.5117)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(4.37114e-08 1 1 -4.37114e-08 59.5527 33.0391)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(4.37114e-08 1 1 -4.37114e-08 59.5527 39.5664)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(4.37114e-08 1 1 -4.37114e-08 59.5527 46.0898)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(4.37114e-08 1 1 -4.37114e-08 59.5527 52.6211)" fill="#E0E0E0"/>
                        <circle cx="1.42763" cy="1.42763" r="1.42763" transform="matrix(4.37114e-08 1 1 -4.37114e-08 59.5527 59.1445)" fill="#E0E0E0"/>
                    </svg>
                </div>
            </div>
            <div class="animate-arrow-wrap">
                <span class="arrow arrow-anim one"></span>
                <span class="arrow arrow-anim two"></span>
                <span class="arrow arrow-anim three"></span>
                <span class="arrow arrow-anim four"></span>
                <span class="arrow arrow-anim five"></span>
                <span class="arrow arrow-anim six"></span>
                <span class="arrow arrow-anim seven"></span>
                <span class="arrow arrow-anim eight"></span>
                <span class="arrow nine"></span>
                <span class="arrow ten"></span>
            </div>
            <div class="arrow-anim-overlay"></div>
        </div>
    </section>
<?php } ?>