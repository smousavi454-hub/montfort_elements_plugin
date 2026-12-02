<?php
/**
 * Plugin bootstrap for the industrial website module.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once MONTFORT_SITE_PATH . 'helpers.php';
require_once MONTFORT_SITE_PATH . 'class-montfort-content.php';
require_once MONTFORT_SITE_PATH . 'class-montfort-forms.php';
require_once MONTFORT_SITE_PATH . 'class-montfort-pdf.php';
require_once MONTFORT_SITE_PATH . 'class-montfort-site.php';

Montfort_Content::instance()->init();
Montfort_Forms::instance()->init();
Montfort_Site::instance()->init();
