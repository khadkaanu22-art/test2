<?php
/**
 * Class LP_Commission_Withdrawal_Method_Esewa.
 *
 * @author  ThimPress
 * @package LearnPress/Commission/Classes
 * @version 3.0.0
 */

/**
 * Prevent loading this file directly
 */
defined( 'ABSPATH' ) || exit();

if ( ! class_exists( 'LP_Commission_Withdrawal_Method_Esewa' ) ) {
	/**
	 * Class LP_Commission_Withdrawal_Method_Esewa
	 */
	class LP_Commission_Withdrawal_Method_Esewa {

		/**
		 * Process eSewa withdrawal request
		 *
		 * @param $esewa_id
		 * @param $value
		 * @param $sender_item_id
		 *
		 * @return array
		 */
		public static function process_withdrawal( $esewa_id, $value, $sender_item_id ) {
			// For now, we'll just store the request details
			// In a real implementation, you would integrate with eSewa's API
			
			$result = array(
				'status' => 'pending',
				'message' => __( 'eSewa withdrawal request submitted successfully. Processing manually.', 'learnpress-commission' ),
				'esewa_id' => $esewa_id,
				'amount' => $value,
				'reference_id' => $sender_item_id
			);

			// Log the withdrawal request
			error_log( 'eSewa Withdrawal Request: ' . json_encode( $result ) );

			return $result;
		}

		/**
		 * Get withdrawal form for eSewa.
		 *
		 * @param $total
		 * @param $min
		 * @param $currency
		 *
		 * @return string
		 */
		public static function get_withdrawal_form( $total, $min, $currency ) {
			ob_start();
			learn_press_get_template( 'withdrawals-form-esewa.php', array(
				'total'    => $total,
				'min'      => $min,
				'currency' => $currency,
			), learn_press_template_path() . '/addons/commission/', LP_ADDON_COMMISSION_TEMPLATE );
			$html = ob_get_contents();
			ob_end_clean();

			return $html;
		}

		/**
		 * Validate eSewa ID format
		 *
		 * @param string $esewa_id
		 * @return bool
		 */
		public static function validate_esewa_id( $esewa_id ) {
			// eSewa ID validation - typically 10 digits
			return preg_match( '/^[0-9]{10}$/', $esewa_id );
		}
	}
}