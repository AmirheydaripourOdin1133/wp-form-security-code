<?php
/**
 * Admin settings template.
 *
 * @package FormSecurityCode
 *
 * @var array<string, mixed> $settings
 * @var bool                 $gd_ok
 */

defined( 'ABSPATH' ) || exit;

use FormSecurityCode\Admin\Settings;
?>
<div class="wrap fsc-admin" dir="rtl">
	<h1><?php esc_html_e( 'کد امنیتی فرم‌ها', 'wp-form-security-code' ); ?></h1>

	<?php if ( ! $gd_ok ) : ?>
		<div class="notice notice-error">
			<p>
				<?php esc_html_e( 'افزونه PHP GD روی سرور فعال نیست. تصویر کد امنیتی بدون GD تولید نمی‌شود.', 'wp-form-security-code' ); ?>
			</p>
		</div>
	<?php endif; ?>

	<p class="fsc-admin__intro">
		<?php esc_html_e( 'کد امنیتی سبک (۵ رقمی، یک‌بارمصرف) را روی فرم‌های انتخاب‌شده فعال کنید.', 'wp-form-security-code' ); ?>
	</p>

	<form method="post" action="options.php" class="fsc-admin__form">
		<?php settings_fields( 'fsc_settings_group' ); ?>
		<input type="hidden" name="<?php echo esc_attr( FSC_OPTION_KEY ); ?>[_posted]" value="1" />

		<table class="form-table" role="presentation">
			<tbody>
				<tr>
					<th scope="row"><?php esc_html_e( 'فرم‌های فعال', 'wp-form-security-code' ); ?></th>
					<td>
						<fieldset>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( FSC_OPTION_KEY ); ?>[enable_login]" value="1" <?php checked( Settings::is_enabled( 'enable_login' ) ); ?> />
								<?php esc_html_e( 'فرم ورود وردپرس (wp-login.php)', 'wp-form-security-code' ); ?>
							</label>
							<br />
							<label>
								<input type="checkbox" name="<?php echo esc_attr( FSC_OPTION_KEY ); ?>[enable_comments]" value="1" <?php checked( Settings::is_enabled( 'enable_comments' ) ); ?> />
								<?php esc_html_e( 'فرم دیدگاه نوشته‌ها', 'wp-form-security-code' ); ?>
							</label>
							<br />
							<label>
								<input type="checkbox" name="<?php echo esc_attr( FSC_OPTION_KEY ); ?>[enable_cf7]" value="1" <?php checked( Settings::is_enabled( 'enable_cf7' ) ); ?> />
								<?php esc_html_e( 'Contact Form 7', 'wp-form-security-code' ); ?>
								<?php if ( ! class_exists( 'WPCF7' ) ) : ?>
									<span class="description">— <?php esc_html_e( 'CF7 نصب نیست', 'wp-form-security-code' ); ?></span>
								<?php endif; ?>
							</label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'کاربران واردشده', 'wp-form-security-code' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( FSC_OPTION_KEY ); ?>[skip_logged_in]" value="1" <?php checked( Settings::is_enabled( 'skip_logged_in' ) ); ?> />
							<?php esc_html_e( 'رد شدن از کد امنیتی برای کاربران واردشده در دیدگاه‌ها', 'wp-form-security-code' ); ?>
						</label>
						<p class="description">
							<?php esc_html_e( 'فرم ورود همیشه کد امنیتی دارد (در صورت فعال بودن).', 'wp-form-security-code' ); ?>
						</p>
					</td>
				</tr>
			</tbody>
		</table>

		<?php submit_button( __( 'ذخیره تنظیمات', 'wp-form-security-code' ) ); ?>
	</form>

	<div class="fsc-admin__notes">
		<h2><?php esc_html_e( 'نکات مهم', 'wp-form-security-code' ); ?></h2>
		<ul>
			<li><?php esc_html_e( 'کد امنیتی یک‌بارمصرف است؛ پس از هر تلاش (موفق یا ناموفق) باید کد جدید وارد شود.', 'wp-form-security-code' ); ?></li>
			<li><?php esc_html_e( 'صفحات دارای فرم را در صورت استفاده از Full Page Cache مستثنی کنید تا تصویر و توکن کپچا کهنه نشود.', 'wp-form-security-code' ); ?></li>
			<li><?php esc_html_e( 'پیش‌نیاز سرور: PHP 8.0+، وردپرس 6.0+، افزونه GD.', 'wp-form-security-code' ); ?></li>
		</ul>
	</div>
</div>
