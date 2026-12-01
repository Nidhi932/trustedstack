<?php 
    if(getField('services')['services_heading']){ 
        $services = getField('services');
        $servicesList = $services['services_list'];
?>
    <section class="services-wrap" id="services">
        <div class="container">
            <div class="content">
                <h2 class="heading heading-animate">
                    <span><?php echo $services['services_heading'] ?></span>
                </h2>
                <p class="desc"><?php echo $services['services_description'] ?></p>
            </div>
            <div class="wrapper">
                <ul class="list-wrap flex justify-between">
                    <?php
                        if( $servicesList ){
                            foreach( $servicesList as $service ) {
                    ?>
                        <li>
                            <div class="icon"><?php echo $service['services_icon']; ?></div>
                            <h3 class="sub-heading"><?php echo $service['services_title']; ?></h3>
                        </li>
                    <?php }; };?>
                </ul>
                <!-- <div class="icon-1"></div>
                <div class="icon-2"></div> -->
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
    </section>
<?php } ?>