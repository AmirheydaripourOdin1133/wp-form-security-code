<?php
/**
 * Captcha field template.
 *
 * @package FormSecurityCode
 *
 * @var array<string, mixed> $args
 * @var string               $captcha_token
 * @var string               $captcha_url
 * @var string               $input_id
 * @var string               $token_id
 * @var string               $img_id
 * @var string               $btn_id
 */

defined( 'ABSPATH' ) || exit;

$context     = isset( $args['context'] ) ? (string) $args['context'] : 'default';
$extra_class = isset( $args['extra_class'] ) ? (string) $args['extra_class'] : '';
$classes     = trim( 'fsc-field fsc-field--' . sanitize_html_class( $context ) . ' ' . $extra_class );
?>
<div class="<?php echo esc_attr( $classes ); ?>" data-fsc-captcha dir="rtl">
	<label class="fsc-label" for="<?php echo esc_attr( $input_id ); ?>">
		<?php echo esc_html( (string) $args['label'] ); ?>
	</label>
	<div class="fsc-captcha-field">
		<input
			type="text"
			class="fsc-captcha-field__input"
			id="<?php echo esc_attr( $input_id ); ?>"
			name="<?php echo esc_attr( (string) $args['input_name'] ); ?>"
			inputmode="numeric"
			autocomplete="off"
			autocapitalize="off"
			autocorrect="off"
			spellcheck="false"
			required
			placeholder="<?php echo esc_attr( (string) $args['placeholder'] ); ?>"
		/>
		<button
			type="button"
			class="fsc-captcha-field__media"
			id="<?php echo esc_attr( $btn_id ); ?>"
			data-fsc-refresh
			aria-label="<?php esc_attr_e( 'تازه‌سازی کد امنیتی', 'wp-form-security-code' ); ?>"
		>
			<img
				src="<?php echo esc_url( $captcha_url ); ?>"
				alt=""
				class="fsc-captcha-field__img"
				id="<?php echo esc_attr( $img_id ); ?>"
				data-fsc-img
				width="100"
				height="38"
				decoding="async"
			/>
		</button>
	</div>
	<input
		type="hidden"
		name="<?php echo esc_attr( (string) $args['token_name'] ); ?>"
		id="<?php echo esc_attr( $token_id ); ?>"
		data-fsc-token
		value="<?php echo esc_attr( $captcha_token ); ?>"
	/>
</div>
