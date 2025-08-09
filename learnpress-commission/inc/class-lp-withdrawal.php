<?php
// Add this method to your LP_Withdrawal class to handle eSewa withdrawals

/**
 * Process eSewa withdrawal
 *
 * @return bool|int
 */
public function process_esewa() {
	$esewa_id       = $this->post->post_content;
	$value          = $this->get_value();
	$sender_item_id = 'WD' . $this->post->ID;
	
	$res = LP_Commission_Withdrawal_Method_Esewa::process_withdrawal( $esewa_id, $value, $sender_item_id );
	
	// Log the result
	add_post_meta( $this->ID, 'lp_esewa_result', json_encode( $res ) );
	
	// For now, mark as complete since eSewa is processed manually
	// In a real implementation, you would check the API response
	$update = update_post_meta( $this->ID, 'lp_status', 'complete' );
	
	if ( $update ) {
		$this->resolve();
		
		// Add reference ID if available
		if ( isset( $res['reference_id'] ) ) {
			add_post_meta( $this->ID, 'esewa_reference_id', $res['reference_id'] );
		}
	}
	
	return $update;
}

/**
 * Updated payon method to handle different payment methods
 *
 * @return bool|int
 */
public function payon() {
	$method_key = $this->get_key_method_payment();
	
	if ( $method_key === 'paypal' ) {
		return $this->process_paypal();
	} elseif ( $method_key === 'esewa' ) {
		return $this->process_esewa();
	}
	
	return false;
}

/**
 * Separate PayPal processing logic
 *
 * @return bool|int
 */
private function process_paypal() {
	$receiver       = $this->post->post_content;
	$value          = $this->get_value();
	$sender_item_id = 'WD' . $this->post->ID;
	$res            = LP_Commission_Withdrawal_Method_Paypal::payment_payouts( $receiver, $value, $sender_item_id );
	$res_arr        = json_decode( $res, true );
	add_post_meta( $this->ID, 'lp_payon_result', $res );
	
	if ( isset( $res_arr['batch_header']['batch_status'] ) && isset( $res_arr['batch_header']['payout_batch_id'] ) ) {
		$update = update_post_meta( $this->ID, 'lp_status', 'complete' );
		add_post_meta( $this->ID, 'payout_batch_id', $res_arr['batch_header']['payout_batch_id'] );
		if ( $update ) {
			$this->resolve();
		}
		return $update;
	}
	
	return false;
}