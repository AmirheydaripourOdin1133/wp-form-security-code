<?php
/**
 * Post comment form integration.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Integrations;

use FormSecurityCode\Admin\Settings;
use FormSecurityCode\Frontend\FieldRenderer;
use FormSecurityCode\Services\CommentPass;
use FormSecurityCode\Services\Validator;

defined( 'ABSPATH' ) || exit;

/**
 * Class CommentForm
 */
class CommentForm {

	/**
	 * Whether captcha markup was already injected this request.
	 *
	 * @var bool
	 */
	private bool $rendered = false;

	/**
	 * Register hooks.
	 */
	public function register(): void {
		if ( ! Settings::is_enabled( 'enable_comments' ) ) {
			return;
		}

		add_filter( 'comment_form_fields', array( $this, 'inject_fields_array' ), 99 );
		add_filter( 'comment_form_field_comment', array( $this, 'append_after_comment' ), 99 );
		add_filter( 'comment_form_submit_field', array( $this, 'inject_before_submit' ), 99, 2 );

		// WP 6.x passes ( $post_id, $commentdata ) — not 5 separate args.
		add_action( 'pre_comment_on_post', array( $this, 'validate_before_save' ), 1, 2 );
	}

	/**
	 * Insert captcha as a dedicated field after the comment textarea.
	 *
	 * @param array<string, string> $fields Comment form fields.
	 * @return array<string, string>
	 */
	public function inject_fields_array( array $fields ): array {
		$markup = $this->markup();
		if ( '' === $markup ) {
			return $fields;
		}

		if ( isset( $fields['fsc_captcha'] ) ) {
			return $fields;
		}

		$new_fields = array();

		foreach ( $fields as $key => $field ) {
			$new_fields[ $key ] = $field;
			if ( 'comment' === $key ) {
				$new_fields['fsc_captcha'] = $markup;
			}
		}

		if ( ! isset( $new_fields['fsc_captcha'] ) ) {
			$new_fields['fsc_captcha'] = $markup;
		}

		return $new_fields;
	}

	/**
	 * Append captcha after comment field HTML.
	 *
	 * @param mixed $field Comment field HTML.
	 */
	public function append_after_comment( $field ): string {
		if ( $this->rendered ) {
			return is_string( $field ) ? $field : '';
		}

		$field = is_string( $field ) ? $field : '';

		return $field . $this->markup();
	}

	/**
	 * Inject captcha markup before submit button HTML.
	 *
	 * @param mixed $submit_field Submit field HTML.
	 * @param mixed $args         Comment form args.
	 */
	public function inject_before_submit( $submit_field, $args = array() ): string {
		$submit_field = is_string( $submit_field ) ? $submit_field : '';

		if ( $this->rendered ) {
			return $submit_field;
		}

		return $this->markup() . $submit_field;
	}

	/**
	 * Server-side validation (backup for bots / no-JS).
	 *
	 * @param mixed $post_id     Post ID.
	 * @param mixed $commentdata Comment data array (WP 6+).
	 */
	public function validate_before_save( $post_id, $commentdata = array() ): void {
		unset( $commentdata );

		if ( ! Settings::is_enabled( 'enable_comments' ) ) {
			return;
		}

		if ( Settings::should_skip_logged_in() ) {
			return;
		}

		$pass = isset( $_POST[ CommentPass::FIELD ] ) // phpcs:ignore WordPress.Security.NonceVerification.Missing
			? sanitize_text_field( wp_unslash( $_POST[ CommentPass::FIELD ] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Missing
			: '';

		if ( '' !== $pass && CommentPass::consume( $pass ) ) {
			return;
		}

		$validator = new Validator();
		$result    = $validator->validate_request();

		if ( ! is_wp_error( $result ) ) {
			return;
		}

		// No-JS fallback only — should not happen when Ajax intercept is active.
		wp_die(
			esc_html( $result->get_error_message() ),
			esc_html__( 'خطای کد امنیتی', 'wp-form-security-code' ),
			array(
				'response'  => 403,
				'back_link' => true,
			)
		);
	}

	/**
	 * Build captcha HTML once per request.
	 */
	private function markup(): string {
		if ( $this->rendered || ! $this->should_render() ) {
			return '';
		}

		$this->rendered = true;

		$renderer = new FieldRenderer();

		return $renderer->render(
			array(
				'context'     => 'comments',
				'extra_class' => 'fsc-field--comments',
			)
		);
	}

	/**
	 * Whether field should render on current page.
	 */
	private function should_render(): bool {
		if ( ! is_singular() && ! is_page() ) {
			return false;
		}

		if ( Settings::should_skip_logged_in() ) {
			return false;
		}

		return Settings::is_enabled( 'enable_comments' );
	}
}
