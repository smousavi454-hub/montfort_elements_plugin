<?php
/**
 * Contact and newsletter form handling.
 *
 * Forms post to admin-post.php and are validated server-side, so they work
 * without JavaScript and always return a real result to the visitor.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Montfort_Forms {

	private static $instance = null;

	/** @var array|null Errors and submitted values for the current request. */
	public static $contact_state = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function init() {
		add_action( 'admin_post_nopriv_mt_contact', array( $this, 'handle_contact' ) );
		add_action( 'admin_post_mt_contact', array( $this, 'handle_contact' ) );
		add_action( 'admin_post_nopriv_mt_subscribe', array( $this, 'handle_subscribe' ) );
		add_action( 'admin_post_mt_subscribe', array( $this, 'handle_subscribe' ) );
	}

	/* ---------------------------------------------------------------------
	 * Contact form
	 * ------------------------------------------------------------------- */

	/**
	 * Errors and old values after a failed submission.
	 *
	 * @return array{errors:array,values:array}
	 */
	public static function state() {
		if ( null !== self::$contact_state ) {
			return self::$contact_state;
		}

		$empty = array( 'errors' => array(), 'values' => array() );

		if ( ! isset( $_GET['mt_err'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return $empty;
		}

		$key    = 'mt_contact_' . md5( self::client_key() );
		$stored = get_transient( $key );
		delete_transient( $key );

		return is_array( $stored ) ? wp_parse_args( $stored, $empty ) : $empty;
	}

	public function handle_contact() {
		$nonce = isset( $_POST['mt_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['mt_nonce'] ) ) : '';
		$back  = $this->referer();

		if ( ! wp_verify_nonce( $nonce, 'mt_contact' ) ) {
			$this->fail( array( 'form' => 'نشست شما منقضی شده است. لطفاً فرم را دوباره ارسال کنید.' ), $back );
		}

		// Honeypot: real visitors never fill this field.
		if ( ! empty( $_POST['mt_website'] ) ) {
			wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact-form' );
			exit;
		}

		if ( ! $this->throttle_ok() ) {
			$this->fail( array( 'form' => 'تعداد پیام‌های ارسالی از این اتصال زیاد است. لطفاً چند دقیقه دیگر دوباره تلاش کنید.' ), $back );
		}

		$values = $this->submitted_values();

		$errors = array();
		if ( mb_strlen( $values['name'] ) < 2 ) {
			$errors['name'] = 'لطفاً نام خود را وارد کنید.';
		}
		if ( ! is_email( $values['email'] ) ) {
			$errors['email'] = 'لطفاً یک ایمیل معتبر وارد کنید.';
		}
		if ( mb_strlen( $values['message'] ) < 20 ) {
			$errors['message'] = 'لطفاً درخواست خود را در حداقل ۲۰ نویسه توضیح دهید.';
		}
		if ( empty( $_POST['consent'] ) ) {
			$errors['consent'] = 'برای ادامه، پذیرش اطلاعیه حریم خصوصی لازم است.';
		}

		if ( $errors ) {
			$this->fail( $errors, $back, $values );
		}

		$subject = $values['subject'] ? $values['subject'] : 'درخواست از وب‌سایت';

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'mt_inquiry',
				'post_status'  => 'publish',
				'post_title'   => $values['name'] . ' — ' . $subject,
				'post_content' => $values['message'],
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			$this->fail( array( 'form' => 'پیام ذخیره نشد. لطفاً مستقیماً برای ما ایمیل بفرستید.' ), $back, $values );
		}

		foreach ( array( 'name', 'company', 'email', 'phone', 'subject', 'type' ) as $key ) {
			update_post_meta( $post_id, '_mt_' . $key, $values[ $key ] );
		}
		update_post_meta( $post_id, '_mt_client', sanitize_text_field( $this->client_key() ) );

		$admin = get_option( 'admin_email' );
		if ( $admin ) {
			wp_mail(
				$admin,
				sprintf( '[%s] درخواست جدید: %s', mt_config( 'brand.name', 'Website' ), $subject ),
				sprintf(
					"فرستنده: %s <%s>\nشرکت: %s\nتلفن: %s\nنوع: %s\n\n%s",
					$values['name'],
					$values['email'],
					$values['company'],
					$values['phone'],
					$values['type'],
					$values['message']
				)
			);
		}

		wp_safe_redirect( add_query_arg( 'sent', '1', $back ) . '#contact-form' );
		exit;
	}

	/* ---------------------------------------------------------------------
	 * Newsletter
	 * ------------------------------------------------------------------- */

	public function handle_subscribe() {
		$back  = $this->referer();
		$nonce = isset( $_POST['mt_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['mt_nonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce, 'mt_subscribe' ) ) {
			wp_safe_redirect( add_query_arg( 'sub', 'err', $back ) . '#newsletter' );
			exit;
		}

		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

		if ( ! is_email( $email ) ) {
			wp_safe_redirect( add_query_arg( 'sub', 'err', $back ) . '#newsletter' );
			exit;
		}

		$existing = get_posts(
			array(
				'post_type'      => 'mt_subscriber',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_query'     => array(
					array(
						'key'   => '_mt_email',
						'value' => $email,
					),
				),
			)
		);

		if ( ! $existing ) {
			$id = wp_insert_post(
				array(
					'post_type'   => 'mt_subscriber',
					'post_status' => 'publish',
					'post_title'  => $email,
				),
				true
			);
			if ( ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_mt_email', $email );
			}
		}

		wp_safe_redirect( add_query_arg( 'sub', 'ok', $back ) . '#newsletter' );
		exit;
	}

	/* ---------------------------------------------------------------------
	 * Helpers
	 * ------------------------------------------------------------------- */

	private function submitted_values() {
		return array(
			'name'    => $this->field( 'name' ),
			'company' => $this->field( 'company' ),
			'email'   => $this->field( 'email' ),
			'phone'   => $this->field( 'phone' ),
			'subject' => $this->field( 'subject' ),
			'type'    => $this->field( 'type' ),
			'message' => $this->textarea( 'message' ),
		);
	}

	private function field( $key ) {
		$value = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		return sanitize_text_field( $value );
	}

	private function textarea( $key ) {
		$value = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		return sanitize_textarea_field( $value );
	}

	private function referer() {
		$ref = wp_get_referer();
		return $ref ? $ref : mt_page_url( 'contact' );
	}

	private static function client_key() {
		$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$ua  = isset( $_SERVER['HTTP_USER_AGENT'] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 40 ) : '';
		return $ip . '|' . $ua;
	}

	private function throttle_ok() {
		$key   = 'mt_throttle_' . md5( self::client_key() );
		$count = (int) get_transient( $key );
		if ( $count >= 6 ) {
			return false;
		}
		set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );
		return true;
	}

	private function fail( $errors, $back, $values = null ) {
		if ( null === $values ) {
			$values = $this->submitted_values();
		}

		set_transient(
			'mt_contact_' . md5( self::client_key() ),
			array(
				'errors' => $errors,
				'values' => $values,
			),
			10 * MINUTE_IN_SECONDS
		);

		wp_safe_redirect( add_query_arg( 'mt_err', '1', $back ) . '#contact-form' );
		exit;
	}
}
