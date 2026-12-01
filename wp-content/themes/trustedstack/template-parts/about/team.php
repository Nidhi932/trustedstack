<?php
$team = $args['team'] ?? [];
$tabs  = $team['tabs'] ?? [];
if (empty($tabs)) {
    return;
}

$initialVisible = 4;
$loadStep = 4;
$moreText = 'More';
$lessText = 'Less';

?>
<section class="about-team" id="editorial-team"
    data-initial-visible="<?php echo esc_attr($initialVisible); ?>"
    data-load-step="<?php echo esc_attr($loadStep); ?>"
    data-more-text="<?php echo esc_attr($moreText); ?>"
    data-less-text="<?php echo esc_attr($lessText); ?>">

    <h2 class="about-team__title"><?php echo esc_html($team['title'] ?? 'Editorial Team'); ?></h2>

    <div class="about-team__tabs" role="tablist">
        <?php foreach ($tabs as $index => $tab) : ?>
            <button
                type="button"
                class="about-team__tab<?php echo $index === 0 ? ' is-active' : ''; ?>"
                role="tab"
                aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                data-tab="<?php echo esc_attr($tab['id']); ?>">
                <?php echo esc_html($tab['label']); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="about-team__panels">
        <?php foreach ($tabs as $index => $tab) : ?>
            <?php $members = $tab['members'] ?? []; ?>
            <div
                class="about-team__panel<?php echo $index === 0 ? ' is-active' : ''; ?>"
                role="tabpanel"
                id="tab-<?php echo esc_attr($tab['id']); ?>"
                data-panel="<?php echo esc_attr($tab['id']); ?>"
                data-total="<?php echo esc_attr(count($members)); ?>">

                <?php if (empty($members)) : ?>
                    <p class="about-team__empty">Profiles coming soon.</p>
                <?php else : ?>
                    <ul class="about-team__list">
                        <?php foreach ($members as $memberIndex => $member) : ?>
                            <li class="about-member<?php echo $memberIndex >= $initialVisible ? ' is-hidden' : ''; ?>">
                                <div class="about-member__avatar">
                                    <?php if (!empty($member['image'])) : ?>
                                        <img src="<?php echo esc_url($member['image']); ?>" alt="<?php echo esc_attr($member['name']); ?>" width="180" height="205" loading="lazy" />
                                    <?php else : ?>
                                        <span class="about-member__initials"><?php echo esc_html(trustedstack_member_initials($member['name'])); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="about-member__info">
                                    <h3 class="about-member__name"><?php echo esc_html($member['name']); ?></h3>
                                    <?php if (!empty($member['role'])) : ?>
                                        <p class="about-member__role"><?php echo esc_html($member['role']); ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($member['bio'])) : ?>
                                        <p class="about-member__bio"><?php echo esc_html($member['bio']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="about-team__cta-wrap">
        <button type="button" class="about-team__cta" data-team-toggle aria-expanded="false">
            <span class="about-team__cta-label"><?php echo esc_html($moreText); ?></span>
        </button>
    </div>
</section>
