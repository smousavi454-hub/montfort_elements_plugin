<?php
/**
 * Contact form partial, used on the contact page and on product pages.
 *
 * @var array $args subject, type, product, compact.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'subject' => '',
		'type'    => 'General inquiry',
		'product' => '',
		'compact' => false,
	)
);

$state   = Montfort_Forms::state();
$errors  = $state['errors'];
$values  = $state['values'];
$sent    = isset( $_GET['sent'] ); // phpcs:ignore WordPress.Security.NonceVerification
$val     = function ( $key, $fallback = '' ) use ( $values ) {
	return isset( $values[ $key ] ) && '' !== $values[ $key ] ? $values[ $key ] : $fallback;
};
$types   = array( 'General inquiry', 'Product quotation', 'Service & maintenance', 'Spare parts', 'Engineering study', 'Supplier enquiry' );
?>
<form class="mt-form" id="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
	<input type="hidden" name="action" value="mt_contact">
	<?php wp_nonce_field( 'mt_contact', 'mt_nonce' ); ?>
	<input type="hidden" name="subject" value="<?php echo esc_attr( $val( 'subject', $args['subject'] ) ); ?>">
	<?php if ( $args['product'] ) : ?>
		<input type="hidden" name="product" value="<?php echo esc_attr( $args['product'] ); ?>">
	<?php endif; ?>

	<div class="mt-form__trap" aria-hidden="true">
		<label for="mt-website">Leave this field empty</label>
		<input id="mt-website" type="text" name="mt_website" tabindex="-1" autocomplete="off">
	</div>

	<?php if ( $sent ) : ?>
		<div class="mt-alert is-ok" role="status">
			<?php echo mt_icon( 'check' ); // phpcs:ignore ?>
			<div>
				<strong>Message received.</strong>
				<p>Our engineering team will reply within one business day. For urgent service, call <?php echo esc_html( mt_config( 'contact.phone' ) ); ?>.</p>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $errors['form'] ) ) : ?>
		<div class="mt-alert is-error" role="alert">
			<?php echo mt_icon( 'close' ); // phpcs:ignore ?>
			<div><strong><?php echo esc_html( $errors['form'] ); ?></strong></div>
		</div>
	<?php endif; ?>

	<div class="mt-form__grid">
		<div class="mt-field<?php echo isset( $errors['name'] ) ? ' is-invalid' : ''; ?>">
			<label for="mt-name">Name <span aria-hidden="true">*</span></label>
			<input id="mt-name" type="text" name="name" value="<?php echo esc_attr( $val( 'name' ) ); ?>" autocomplete="name" required aria-describedby="mt-name-error">
			<?php if ( isset( $errors['name'] ) ) : ?><p class="mt-field__error" id="mt-name-error"><?php echo esc_html( $errors['name'] ); ?></p><?php endif; ?>
		</div>

		<div class="mt-field">
			<label for="mt-company">Company</label>
			<input id="mt-company" type="text" name="company" value="<?php echo esc_attr( $val( 'company' ) ); ?>" autocomplete="organization">
		</div>

		<div class="mt-field<?php echo isset( $errors['email'] ) ? ' is-invalid' : ''; ?>">
			<label for="mt-email">Email <span aria-hidden="true">*</span></label>
			<input id="mt-email" type="email" name="email" value="<?php echo esc_attr( $val( 'email' ) ); ?>" autocomplete="email" required aria-describedby="mt-email-error">
			<?php if ( isset( $errors['email'] ) ) : ?><p class="mt-field__error" id="mt-email-error"><?php echo esc_html( $errors['email'] ); ?></p><?php endif; ?>
		</div>

		<div class="mt-field">
			<label for="mt-phone">Phone</label>
			<input id="mt-phone" type="tel" name="phone" value="<?php echo esc_attr( $val( 'phone' ) ); ?>" autocomplete="tel">
		</div>

		<div class="mt-field">
			<label for="mt-type">Inquiry type</label>
			<select id="mt-type" name="type">
				<?php foreach ( $types as $type ) : ?>
					<option value="<?php echo esc_attr( $type ); ?>"<?php echo $type === $val( 'type', $args['type'] ) ? ' selected' : ''; ?>><?php echo esc_html( $type ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="mt-field">
			<label for="mt-subject-display">Subject</label>
			<input id="mt-subject-display" type="text" value="<?php echo esc_attr( $args['subject'] ? $args['subject'] : 'Website inquiry' ); ?>" disabled>
		</div>

		<div class="mt-field mt-field--full<?php echo isset( $errors['message'] ) ? ' is-invalid' : ''; ?>">
			<label for="mt-message">Requirement <span aria-hidden="true">*</span></label>
			<textarea id="mt-message" name="message" rows="<?php echo $args['compact'] ? 4 : 6; ?>" required aria-describedby="mt-message-error" placeholder="Duty, medium, capacity, site conditions or the problem you need solved."><?php echo esc_textarea( $val( 'message' ) ); ?></textarea>
			<?php if ( isset( $errors['message'] ) ) : ?><p class="mt-field__error" id="mt-message-error"><?php echo esc_html( $errors['message'] ); ?></p><?php endif; ?>
		</div>
	</div>

	<label class="mt-check<?php echo isset( $errors['consent'] ) ? ' is-invalid' : ''; ?>">
		<input type="checkbox" name="consent" value="1"<?php echo ! empty( $values['consent'] ) ? ' checked' : ''; ?>>
		<span>I agree that my details may be used to respond to this inquiry.</span>
	</label>
	<?php if ( isset( $errors['consent'] ) ) : ?><p class="mt-field__error"><?php echo esc_html( $errors['consent'] ); ?></p><?php endif; ?>

	<div class="mt-form__foot">
		<button class="mt-btn mt-btn--lg" type="submit">Send inquiry<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></button>
		<p class="mt-mono">Typical response: 1 business day</p>
	</div>
</form>
