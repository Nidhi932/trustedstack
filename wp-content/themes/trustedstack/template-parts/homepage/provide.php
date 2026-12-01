<?php 
    if(getField('provide_block')['provide_block_title']){ 
    $provideBlock = getField('provide_block');
    $partnersBlockList = $provideBlock['provide_block_list'];
?>
    <section class="provide-wrap">
        <div class="container show-block" style="display:none;">
            <h2 class="heading heading-animate">
            <span><?php echo $provideBlock['provide_block_title'] ?></span>
            </h2>
            <!-- <p class="desc"><?php // echo $provideBlock['provide_block_description'] ?></p> -->
            <ul class="list-wrap flex justify-between">
                <?php
                    if( $partnersBlockList ){
                        foreach( $partnersBlockList as $list ) {
                ?>
                    <li class="provide-list">
                        <h2 class="sub-heading"><?php echo $list['provide_list_title'] ?></h2>
                        <p class="sub-desc"><?php echo $list['provide_list_description'] ?></p>
                    </li>
                <?php } } ?>
            </ul>
            <!-- <div class="icon-1"></div>
            <div class="icon-2"></div> -->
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