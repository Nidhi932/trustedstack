<?php
$careers_jobs = [];
if (haveRows('job_openings')) {
    while (have_rows('job_openings')) {
        the_row();
        $careers_jobs[] = [
            'title' => getSubField('job_title'),
            'department' => getSubField('department'),
            'type' => getSubField('work_type'),
            'location' => getSubField('location'),
            'posted' => getSubField('date_posted'),
        ];
    }
}
?>
<section class="careers-jobs" id="job-openings">
    <div class="container">
        <div class="careers-jobs__head">
            <div class="careers-jobs__copy">
                <p class="careers-kicker">Job Openings</p>
                <h2 class="careers-jobs__title">Our current job openings (<span data-jobs-count><?php echo count($careers_jobs); ?></span>)</h2>
            </div>
            <label class="careers-jobs__search">
                <img src="<?php echo THEME_ROOT; ?>/assets/images/careers/search.svg" width="25" height="24" alt="">
                <input type="search" placeholder="Search jobs..." data-jobs-search autocomplete="off">
            </label>
        </div>
        <div class="careers-jobs__table-wrap">
            <table class="careers-jobs__table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Department</th>
                        <th>Work type</th>
                        <th>Location</th>
                        <th>Date posted</th>
                    </tr>
                </thead>
                <tbody data-jobs-body>
                    <?php foreach ($careers_jobs as $job) : ?>
                        <tr>
                            <td><?php echo esc_html($job['title']); ?></td>
                            <td><?php echo esc_html($job['department']); ?></td>
                            <td><?php echo esc_html($job['type']); ?></td>
                            <td><?php echo esc_html($job['location']); ?></td>
                            <td><?php echo esc_html($job['posted']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="careers-jobs__empty" data-jobs-empty<?php echo count($careers_jobs) ? ' hidden' : ''; ?>>No data found</p>
        </div>
        <div class="careers-jobs__pager" data-jobs-pager<?php echo count($careers_jobs) ? '' : ' hidden'; ?>>
            <div class="careers-jobs__page-nav">
                <button type="button" class="careers-jobs__icon-btn" data-jobs-prev aria-label="Previous page" disabled>
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M10 3L5 8l5 5" stroke="#333" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <span data-jobs-page>1</span>
                <button type="button" class="careers-jobs__icon-btn" data-jobs-next aria-label="Next page">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3l5 5-5 5" stroke="#333" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>
            <label class="careers-jobs__per-page">
                <select data-jobs-per-page>
                    <option value="10" selected>10 per page</option>
                    <option value="20">20 per page</option>
                </select>
            </label>
        </div>
    </div>
</section>
