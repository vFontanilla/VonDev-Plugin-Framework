<?php
/**
 * Admin settings template.
 *
 * @package VonDev\AdventureBookingIntegration
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$sections = $settings_builder->sections();
?>

<div class="wrap adventure-booking-integration-admin">
    <h1><?php esc_html_e('Adventure Booking Integration', 'adventure-booking-integration'); ?></h1>
    <p><?php esc_html_e('Manage platform integrations, automation services, and framework modules.', 'adventure-booking-integration'); ?></p>

    <form method="post" action="options.php">
        <?php
        settings_fields($settings_builder->option_group());
        ?>

        <?php if (! empty($sections)) : ?>
            <nav class="nav-tab-wrapper adventure-booking-integration-tabs" aria-label="<?php esc_attr_e('Adventure Booking Integration settings tabs', 'adventure-booking-integration'); ?>">
                <?php foreach ($sections as $index => $section) : ?>
                    <?php
                    $section_id = (string) ($section['id'] ?? '');
                    $tab_id = 'adventure-booking-integration-tab-' . sanitize_html_class($section_id);
                    $panel_id = 'adventure-booking-integration-panel-' . sanitize_html_class($section_id);
                    $is_active = 0 === $index;
                    ?>
                    <a
                        href="#<?php echo esc_attr($panel_id); ?>"
                        id="<?php echo esc_attr($tab_id); ?>"
                        class="nav-tab adventure-booking-integration-tab<?php echo $is_active ? ' nav-tab-active' : ''; ?>"
                        role="tab"
                        aria-controls="<?php echo esc_attr($panel_id); ?>"
                        aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
                    >
                        <?php echo esc_html((string) ($section['title'] ?? $section_id)); ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="adventure-booking-integration-tab-panels">
                <?php foreach ($sections as $index => $section) : ?>
                    <?php
                    $section_id = (string) ($section['id'] ?? '');
                    $tab_id = 'adventure-booking-integration-tab-' . sanitize_html_class($section_id);
                    $panel_id = 'adventure-booking-integration-panel-' . sanitize_html_class($section_id);
                    $is_active = 0 === $index;
                    ?>
                    <section
                        id="<?php echo esc_attr($panel_id); ?>"
                        class="adventure-booking-integration-tab-panel<?php echo $is_active ? ' is-active' : ''; ?>"
                        role="tabpanel"
                        aria-labelledby="<?php echo esc_attr($tab_id); ?>"
                    >
                        <?php $settings_builder->render_configured_section($section_id); ?>

                        <?php if ('google_sheets' === $section_id) : ?>
                            <div class="adventure-booking-integration-connection-test">
                                <h2><?php esc_html_e('Connection Test', 'adventure-booking-integration'); ?></h2>
                                <p><?php esc_html_e('Save settings before running the connection test.', 'adventure-booking-integration'); ?></p>
                                <button type="button" class="button button-secondary" id="vondev-google-sheets-test">
                                    <?php esc_html_e('Test Google Sheets Connection', 'adventure-booking-integration'); ?>
                                </button>
                                <span id="vondev-google-sheets-test-result" class="vondev-google-sheets-test-result" aria-live="polite"></span>
                            </div>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <?php do_settings_sections($settings_builder->page()); ?>
        <?php endif; ?>

        <?php submit_button(); ?>
    </form>
</div>
