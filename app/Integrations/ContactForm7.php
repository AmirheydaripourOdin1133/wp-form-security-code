<?php
/**
 * Contact Form 7 integration.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Integrations;

use FormSecurityCode\Admin\Settings;
use FormSecurityCode\Frontend\FieldRenderer;
use FormSecurityCode\Services\Validator;

defined( 'ABSPATH' ) || exit;

/**
 * Class ContactForm7
 */
class ContactForm7 {

	/**
	 * Register hooks when CF7 is available.
	 */
	public function register(): void {
		if ( ! Settings::is_enabled( 'enable_cf7' ) ) {
			return;
		}

		if ( ! class_exists( 'WPCF7' ) ) {
			return;
		}

		add_filter( 'wpcf7_form_elements', array( $this, 'inject_field' ), 10, 1 );
		add_filter( 'wpcf7_validate', array( $this, 'validate' ), 20, 2 );
	}

	/**
	 * Inject captcha before the form closing area (after form elements).
	 *
	 * @param string $elements Form elements HTML.
	 */
	public function inject_field( string $elements ): string {
		$renderer = new FieldRenderer();
		$field    = $renderer->render(
			array(
				'context'     => 'cf7',
				'extra_class' => 'fsc-field--cf7',
			)
		);

		return $elements . $field;
	}

	/**
	 * Validate captcha on CF7 submission.
	 *
	 * @param mixed $result Validation result.
	 * @param mixed $tags   Form tags.
	 * @return mixed
	 */
	public function validate( $result, $tags ) {
		if ( ! is_object( $result ) || ! method_exists( $result, 'invalidate' ) ) {
			return $result;
		}

		$validator = new Validator();
		$check     = $validator->validate_request();

		if ( ! is_wp_error( $check ) ) {
			return $result;
		}

		$result->invalidate( Validator::FIELD_CODE, $check->get_error_message() );

		return $result;
	}
}
