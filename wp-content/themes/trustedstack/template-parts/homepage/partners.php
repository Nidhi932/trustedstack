<?php 
    if(getField('partners')['partners_title']){ 
    $partners = getField('partners');
    $partnersData = $partners['partners_data'];
?>
<section class="partners-wrap show-block" id="partners-publishers" style="display:none;">
    <div class="container">
        <h2 class="heading heading-animate">
            <span><?php echo $partners['partners_title'] ?></span>
        </h2>
        <p class="desc"><?php echo $partners['partners_description'] ?></p>
        <?php get_template_part('template-parts/components/animated-dots'); ?>
    </div>
    <div class="brand-container">
        <div class="top-brands brands flex">
            <?php for ($i=0; $i < 2; $i++) { ?>
                <ul class="flex" >
                    <?php
                        if( $partnersData ){
                            foreach( $partnersData['partners_top_data'] as $index => $data ) {
                    ?>
                        <li class="item-<?php echo $index; ?>">
                            <div class="img-wrap">
                                <img src="<?php echo $data['partners_list'] ?>" alt="TrsutedStack - Brand">
                            </div>
                        </li>
                    <?php
                    } } ?>
                </ul>
            <?php } ?>
        </div>

        <div class="bottom-brands brands flex">
            <?php for ($i=0; $i < 2; $i++) { ?>
                <ul class="flex" >
                    <?php
                        if( $partnersData ){
                            foreach( $partnersData['partners_bottom_data'] as $index => $data ) {
                    ?>
                        <li class="item-<?php echo $index; ?>">
                            <div class="img-wrap">
                                <img src="<?php echo $data['partners_list'] ?>" alt="TrsutedStack - Brand">
                            </div>
                        </li>
                    <?php
                    } } ?>
                </ul>
            <?php } ?>
        </div>
    </div>
</section>
<script>
    const topList = document.querySelectorAll('.top-brands ul');
    const bottomList = document.querySelectorAll('.bottom-brands ul');
    const topData = <?php echo json_encode($partnersData['partners_top_data']); ?>;
    const bottomData = <?php echo json_encode($partnersData['partners_bottom_data']); ?>;

    if(window.innerWidth >= 768){
        topList.forEach(list => {
            list.style.minWidth = `${topData.length * 260}px`;
        });
        bottomList.forEach(list => {
            list.style.minWidth = `${bottomData.length * 240}px`;
        });
    }
    else{
        topList.forEach(list => {
            list.style.minWidth = `${topData.length * 180}px`;
        });
        bottomList.forEach(list => {
            list.style.minWidth = `${bottomData.length * 180}px`;
        });
    }
</script>
<?php } ?>