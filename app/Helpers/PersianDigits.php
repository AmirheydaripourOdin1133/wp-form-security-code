<?php
/**
 * Persian digit conversion helpers.
 *
 * @package FormSecurityCode
 */

namespace FormSecurityCode\Helpers;

defined( 'ABSPATH' ) || exit;

/**
 * Class PersianDigits
 */
class PersianDigits {

	/**
	 * Convert Persian/Arabic digits to ASCII.
	 *
	 * @param string $value Input string.
	 */
	public static function to_ascii( string $value ): string {
		$map = array(
			'۰' => '0',
			'۱' => '1',
			'۲' => '2',
			'۳' => '3',
			'۴' => '4',
			'۵' => '5',
			'۶' => '6',
			'۷' => '7',
			'۸' => '8',
			'۹' => '9',
			'٠' => '0',
			'١' => '1',
			'٢' => '2',
			'٣' => '3',
			'٤' => '4',
			'٥' => '5',
			'٦' => '6',
			'٧' => '7',
			'٨' => '8',
			'٩' => '9',
		);

		return strtr( $value, $map );
	}
}
