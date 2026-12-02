<?php
/**
 * Base document layout.
 *
 * @var string $mt_body Rendered page content.
 * @var string $mt_view Current view key.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mt_view = isset( $mt_view ) ? $mt_view : 'home';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'mt-view-' . $mt_view ); ?>>
<?php wp_body_open(); ?>
<a class="mt-skip" href="#main">Skip to content</a>

<?php mt_partial( 'header' ); ?>

<main id="main" class="mt-main">
	<?php echo $mt_body; // phpcs:ignore WordPress.Security.EscapeOutput ?>
</main>

<?php mt_partial( 'footer' ); ?>
<?php mt_partial( 'status-bar' ); ?>

<?php wp_footer(); ?>
</body>
</html>
