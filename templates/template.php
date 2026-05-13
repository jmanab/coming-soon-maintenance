<?php

if (!defined('ABSPATH')) {
    exit;
}

$mode = get_option('csm_mode', 'coming_soon');

$title = 'Coming Soon';
$heading = 'We’re Launching Something Exciting';
$text = 'Our website is currently under development. Stay tuned — we’ll be live soon.';

if ($mode === 'maintenance') {

    $title = 'Maintenance Mode';

    $heading = 'We’re Improving The Experience';

    $text = 'Our website is temporarily under maintenance. Please check back shortly.';
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

<meta charset="<?php bloginfo('charset'); ?>">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="robots" content="noindex,nofollow">

<title><?php echo esc_html($title); ?></title>

<link rel="stylesheet" href="<?php echo esc_url(CSM_PLUGIN_URL . 'assets/css/style.css'); ?>">

</head>

<body>

<div class="csm-wrapper">

    <div class="csm-container">

        <!-- Left -->
        <div class="csm-left">

            <img
                src="<?php echo esc_url(CSM_PLUGIN_URL . 'assets/images/rocket.png'); ?>"
                alt="Rocket"
            >

        </div>

        <!-- Right -->
        <div class="csm-right">

            <img
                class="csm-banner"
                src="<?php echo esc_url(CSM_PLUGIN_URL . 'assets/images/coming-soon.png'); ?>"
                alt="Coming Soon"
            >

            <h1><?php echo esc_html($heading); ?></h1>

            <p><?php echo esc_html($text); ?></p>

        </div>

    </div>

</div>

</body>
</html>