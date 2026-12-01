<section class="careers-partners" id="partners-publishers">
    <?php
        $img_base = THEME_ROOT . '/assets/images/careers';
        $logo_msn = [
            'src' => $img_base . '/logo-msn.svg',
            'active' => $img_base . '/logo-msn-color.svg',
            'width' => 92,
            'height' => 40,
            'alt' => 'MSN',
        ];
        $logo_yahoo = [
            'src' => $img_base . '/logo-yahoo.svg',
            'active' => $img_base . '/logo-yahoo-color.svg',
            'width' => 109,
            'height' => 30,
            'alt' => 'Yahoo',
        ];
        $logo_webmd = [
            'src' => $img_base . '/logo-webmd.svg',
            'active' => $img_base . '/logo-webmd-color.svg',
            'width' => 119,
            'height' => 33,
            'alt' => 'WebMD',
        ];
        $render_logo = function ($logo) {
            ?>
            <div class="careers-logo-card">
                <img
                    src="<?php echo esc_url($logo['src']); ?>"
                    width="<?php echo (int) $logo['width']; ?>"
                    height="<?php echo (int) $logo['height']; ?>"
                    alt="<?php echo esc_attr($logo['alt']); ?>"
                    data-src-default="<?php echo esc_url($logo['src']); ?>"
                    data-src-active="<?php echo esc_url($logo['active']); ?>"
                >
            </div>
            <?php
        };
    ?>
    <div class="container careers-partners__inner">
        <div class="careers-partners__copy">
            <p class="careers-kicker">Partners &amp; Publishers</p>
            <h2 class="careers-partners__title">Our valuable partner’s &amp; publisher’s</h2>
            <p class="careers-partners__desc">We’re big, but we’re not the biggest. That’s intentional. We set elevated standards for our publisher, advertiser, and data partners so we can deliver the highest quality inventory, demand, and targeting solutions.</p>
            <a class="careers-btn careers-btn--secondary" href="<?php echo site_url('/'); ?>#partners-publishers" title="Partners and publishers">
                Read More
                <img src="<?php echo THEME_ROOT; ?>/assets/images/careers/arrow-blue.svg" width="24" height="24" alt="">
            </a>
        </div>
        <div class="careers-partners__logos">
            <img class="careers-partners__quote" src="<?php echo THEME_ROOT; ?>/assets/images/careers/quote.svg" width="138" height="87" alt="">
            <div class="careers-partners__fade careers-partners__fade--top"></div>
            <div class="careers-partners__cols">
                <div class="careers-partners__col careers-partners__col--down">
                    <div class="careers-partners__track">
                        <?php for ($i = 0; $i < 2; $i++) : ?>
                        <div class="careers-partners__set">
                            <?php
                                $render_logo($logo_msn);
                                $render_logo($logo_yahoo);
                                $render_logo($logo_webmd);
                                $render_logo($logo_msn);
                                $render_logo($logo_yahoo);
                            ?>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="careers-partners__col careers-partners__col--up">
                    <div class="careers-partners__track">
                        <?php for ($i = 0; $i < 2; $i++) : ?>
                        <div class="careers-partners__set">
                            <?php
                                $render_logo($logo_webmd);
                                $render_logo($logo_msn);
                                $render_logo($logo_yahoo);
                                $render_logo($logo_msn);
                                $render_logo($logo_yahoo);
                                $render_logo($logo_webmd);
                            ?>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
            <div class="careers-partners__fade careers-partners__fade--bottom"></div>
        </div>
    </div>
</section>
