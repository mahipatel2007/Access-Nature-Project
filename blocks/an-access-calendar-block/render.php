<?php
$calendar_title     = get_field('calendar_title');
$calendar_events    = get_field('calendar_events');
$calendar_button_link = get_field('view_more_link');

function get_event_date_markup($start_date, $end_date = '') {
    if (!$start_date) return '';

    $start = DateTime::createFromFormat('d/m/Y', $start_date);
    if (!$start) return '';

    $month = strtoupper($start->format('M'));
    $year  = $start->format('Y');
    $day1  = $start->format('d');

    $output = "<span>{$month}</span><span>{$day1}</span><span>{$year}</span>";

    if ($end_date) {
        $end = DateTime::createFromFormat('d/m/Y', $end_date);
        if ($end) {
            $day2 = $end->format('d');

            if ($start->format('M Y') === $end->format('M Y')) {
                $output = "<span>{$month}</span><span>{$day1}-{$day2}</span><span>{$year}</span>";
            }
        }
    }

    return $output;
}

?>
<section class="accessibility-calender">
    <div class="container">

        <?php if ($calendar_title): ?>
            <h2 class="mb-40 text-center"><?php echo esc_html($calendar_title); ?></h2>
        <?php endif; ?>

        <?php if ($calendar_events): ?>
            <?php foreach ($calendar_events as $event): ?>
                <?php
                $event_link        = $event['event_link'] ?? '';
                $event_title       = $event['event_title'] ?? '';
                $event_description = $event['event_description'] ?? '';
                $event_image       = $event['event_image'] ?? '';
                $start_date        = $event['event_date_start'] ?? '';
                $end_date          = $event['event_date_end'] ?? '';

                $date_output = get_event_date_markup($start_date, $end_date);
                ?>

                <a href="<?php echo esc_url($event_link); ?>" class="access-calender-card"
                   aria-label="Read more about <?php echo esc_attr($event_title); ?>">
                    <div class="content">
                        <div class="cal-badge bg-theme-green" aria-hidden="true">
                            <?php echo $date_output; ?>
                        </div>
                        <?php if ($event_title): ?>
                            <h3><?php echo esc_html($event_title); ?></h3>
                        <?php endif; ?>
                        <?php if ($event_description): ?>
                            <p><?php echo esc_html($event_description); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($event_image)): ?>
                        <div class="wp-block-image">
                            <img src="<?php echo esc_url($event_image['url']); ?>"
                                 width="<?php echo esc_attr($event_image['width']); ?>"
                                 height="<?php echo esc_attr($event_image['height']); ?>"
                                 class="img-fluid"
                                 alt="<?php echo esc_attr($event_image['alt']); ?>">
                        </div>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($calendar_button_link): ?>
        <div class="btn-row text-center">
            <a href="<?php echo esc_url($calendar_button_link['url']); ?>" 
                class="btn btn-outline-dark"
                target="<?php echo esc_attr($calendar_button_link['target'] ?: '_self'); ?>">
                <?php echo esc_html($calendar_button_link['title'] ?? 'View More Events'); ?>
            </a>
        </div>
        <?php endif; ?>

    </div>
</section>
