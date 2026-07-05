<?php
/**
 * Captcha field HTML renderer.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Frontend;

use FormSecurityCode\Ajax\CaptchaHandler;
use FormSecurityCode\Services\CaptchaService;
use FormSecurityCode\Services\Validator;

defined( 'ABSPATH' ) || exit;

/**
 * Class FieldRenderer
 */
class FieldRenderer {

	/**
	 * Instance counter for unique element IDs.
	 *
	 * @var int
	 */
	private static int $instance = 0;

	/**
	 * Render captcha field markup.
	 *
	 * @param array<string, mixed> $args Optional args.
	 */
	public function render( array $args = array() ): string {
		Assets::enqueue();

		++self::$instance;
		$id_suffix = (string) self::$instance;

		$service = new CaptchaService();
		$captcha = $service->create();

		$captcha_token = $captcha['token'];
		$captcha_url   = CaptchaHandler::image_url( $captcha_token );

		$defaults = array(
			'context'     => 'default',
			'label'       => __( 'کد امنیتی', 'wp-form-security-code' ),
			'placeholder' => __( 'کد امنیتی نمایش داده شده را وارد کنید.', 'wp-form-security-code' ),
			'input_name'  => Validator::FIELD_CODE,
			'token_name'  => Validator::FIELD_TOKEN,
			'extra_class' => '',
		);

		$args = wp_parse_args( $args, $defaults );

		$input_id = 'fsc-captcha-' . $id_suffix;
		$token_id = 'fsc-captcha-token-' . $id_suffix;
		$img_id   = 'fsc-captcha-img-' . $id_suffix;
		$btn_id   = 'fsc-captcha-refresh-' . $id_suffix;

		ob_start();
		include FSC_PLUGIN_DIR . 'templates/field.php';
		return (string) ob_get_clean();
	}

	/**
	 * Echo captcha field.
	 *
	 * @param array<string, mixed> $args Optional args.
	 */
	public function print( array $args = array() ): void {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in template.
		echo $this->render( $args );
	}
}
