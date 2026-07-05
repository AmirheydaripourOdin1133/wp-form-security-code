<?php
/**
 * WordPress login form integration.
 *
 * Captcha applies only to native wp-login.php — not Digits or other frontend login UIs.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Integrations;

use FormSecurityCode\Admin\Settings;
use FormSecurityCode\Frontend\Assets;
use FormSecurityCode\Frontend\FieldRenderer;
use FormSecurityCode\Services\Validator;
use WP_Error;
use WP_User;

defined( 'ABSPATH' ) || exit;

/**
 * Class LoginForm
 */
class LoginForm {

	/**
	 * Register hooks.
	 */
	public function register(): void {
		if ( ! Settings::is_enabled( 'enable_login' ) ) {
			return;
		}

		add_action( 'login_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'login_form', array( $this, 'render_field' ) );
		add_filter( 'authenticate', array( $this, 'validate' ), 30, 3 );
	}

	/**
	 * Enqueue assets on login screen.
	 */
	public function enqueue(): void {
		if ( ! LoginExclusions::should_show_captcha() ) {
			return;
		}

		Assets::enqueue();
	}

	/**
	 * Print captcha field on login form.
	 */
	public function render_field(): void {
		if ( ! LoginExclusions::should_show_captcha() ) {
			return;
		}

		$renderer = new FieldRenderer();
		$renderer->print(
			array(
				'context'     => 'login',
				'extra_class' => 'fsc-field--login',
			)
		);
	}

	/**
	 * Validate captcha during authentication.
	 *
	 * @param null|WP_User|WP_Error $user     User or error.
	 * @param string                $username Username.
	 * @param string                $password Password.
	 * @return null|WP_User|WP_Error
	 */
	public function validate( $user, string $username, string $password ) {
		if ( '' === $username && '' === $password ) {
			return $user;
		}

		if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
			return $user;
		}

		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return $user;
		}

		if ( LoginExclusions::should_skip_validation() ) {
			return $user;
		}

		// Another plugin form without our fields — do not block.
		if ( empty( $_POST[ Validator::FIELD_CODE ] ) && empty( $_POST[ Validator::FIELD_TOKEN ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return $user;
		}

		$validator = new Validator();
		$result    = $validator->validate_request();

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return $user;
	}
}
