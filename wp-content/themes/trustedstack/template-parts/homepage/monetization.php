<?php 
    if(getField('monetization')['monetization_title']){ 
    $monetization = getField('monetization');
    $monetizationData = $monetization['monetization_data'];
?>
<section class="monetization-section">
    <div class="container">
        <h2 class="heading heading-animate">
            <span><?php echo $monetization['monetization_title'] ?></span>
        </h2>
        <div class="wrapper flex justify-center">
            <?php
                if( $monetizationData ){
                    foreach( $monetizationData as $iconData ) {
            ?>
                <div class="wrap">
                    <h3 class="sub-heading"><?php echo $iconData['monetization_list_title'] ?></h3>
                    <ul class="list-wrap flex flex-wrap justify-center">
                        <?php foreach( $iconData['monetization_icon_data'] as $data ) { ?>
                            <li>
                                <div class="icon"><?php echo $data['monetization_icon'] ?></div>
                                <div class="name"><?php echo $data['device_name'] ?></div>
                                <?php if( $data['device_note'] ){ ?>
                                    <div class="note"><?php echo $data['device_note'] ?></div>
                                <?php } ?>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } } ?>
        </div>
        <?php get_template_part('template-parts/components/animated-dots'); ?>
    </div>
</section>
<?php } ?>