<?php
// Add this method to your LP_Request_Withdrawal class

/**
 * Get withdrawal gateway payment methods.
 *
 * @return array
 */
public static function get_withdrawal_methods() {
	$methods = array(
		'paypal' => __( 'PayPal', 'learnpress-commission' ),
		'esewa'  => __( 'eSewa', 'learnpress-commission' )
	);

	return apply_filters( 'lp_commission_withdrawal_methods', $methods );
}

/**
 * Handle withdrawal request - updated to support eSewa
 */
private function handle_withdrawal_request() {
	$nonce     = $_POST['_wpnonce'];
	$post_data = $_POST;

	$profile = LP_Profile::instance();

	$verify = wp_verify_nonce( $nonce, self::$key_action );
	if ( ! $verify ) {
		return array(
			'return' => false,
			'msg'    => __( 'Verify nonce is wrong!', 'learnpress-commission' ),
			'code'   => 'NONCE_INVALID',
			'old'    => $post_data,
		);
	}

	$cuser = wp_get_current_user();
	$code  = $_POST['lp_withdrawals_secret_code'] ? $_POST['lp_withdrawals_secret_code'] : '';
	if ( ! self::check_user_pass( $cuser->user_login, $code ) ) {
		return array(
			'return' => false,
			'msg'    => __( 'Verify password is wrong!', 'learnpress-commission' ),
			'code'   => 'PASS_INVALID',
			'old'    => $post_data,
		);
	}

	$method_key = isset( $_POST['lp_payment_method'] ) && $_POST['lp_payment_method'] ? $_POST['lp_payment_method'] : '';
	if ( ! $method_key || empty( $method_key ) ) {
		return array(
			'return' => false,
			'msg'    => __( 'Please choose a payment method!', 'learnpress-commission' ),
			'code'   => 'CHOOSE_METHOD',
			'old'    => $post_data,
		);
	}

	// Handle different withdrawal methods
	$withdrawal_identifier = '';
	if ( $method_key === 'paypal' ) {
		$withdrawal_identifier = $_POST['lp_withdrawals_email'] ? $_POST['lp_withdrawals_email'] : '';
		if ( ! $withdrawal_identifier || empty( $withdrawal_identifier ) ) {
			return array(
				'return' => false,
				'msg'    => __( 'Please enter a PayPal email account!', 'learnpress-commission' ),
				'code'   => 'ENTER_PAYPAL_EMAIL_ACCOUNT',
				'old'    => $post_data,
			);
		}
	} elseif ( $method_key === 'esewa' ) {
		$withdrawal_identifier = $_POST['lp_withdrawals_esewa_id'] ? $_POST['lp_withdrawals_esewa_id'] : '';
		if ( ! $withdrawal_identifier || empty( $withdrawal_identifier ) ) {
			return array(
				'return' => false,
				'msg'    => __( 'Please enter your eSewa ID!', 'learnpress-commission' ),
				'code'   => 'ENTER_ESEWA_ID',
				'old'    => $post_data,
			);
		}
		
		// Validate eSewa ID format
		if ( ! LP_Commission_Withdrawal_Method_Esewa::validate_esewa_id( $withdrawal_identifier ) ) {
			return array(
				'return' => false,
				'msg'    => __( 'Please enter a valid 10-digit eSewa ID!', 'learnpress-commission' ),
				'code'   => 'INVALID_ESEWA_ID',
				'old'    => $post_data,
			);
		}
	}

	if ( ! $profile->is_current_user() ) {
		return array(
			'return' => false,
			'msg'    => __( 'Something went wrong!', 'learnpress-commission' ),
			'code'   => 'USER_NOT_MATCH',
			'old'    => $post_data,
		);
	}

	$current_user             = learn_press_get_current_user();
	$value_commission_request = ! empty( $_POST['lp_withdrawals'] ) ? floatval( $_POST['lp_withdrawals'] ) : 0;
	$current_commission       = lp_commission_get_total_commission( $current_user->get_id() );

	if ( $value_commission_request > $current_commission ) {
		return array(
			'return' => false,
			'msg'    => __( 'You do not have enough money to withdraw!', 'learnpress-commission' ),
			'code'   => 'NOT_ENOUGH_MONEY',
			'old'    => $post_data,
		);
	}

	if ( $value_commission_request <= 0 ) {
		return array(
			'return' => false,
			'msg'    => __( 'The amount can not be zero!', 'learnpress-commission' ),
			'code'   => 'MONEY_ZERO',
			'old'    => $post_data,
		);
	}

	$min = LPC()->get_commission_min();
	if ( $value_commission_request < $min ) {
		return array(
			'return' => false,
			'msg'    => __( 'The amount is too small!', 'learnpress-commission' ),
			'code'   => 'TOO_SMALL',
			'old'    => $post_data,
		);
	}

	$all_method = self::get_withdrawal_methods();
	$method     = array(
		$method_key => $all_method[ $method_key ]
	);

	$new_withdrawal_id = $this->new_withdrawal( $withdrawal_identifier, $value_commission_request, $method );
	if ( is_wp_error( $new_withdrawal_id ) ) {
		return array(
			'return' => false,
			'msg'    => __( 'Create the withdrawal request failed!', 'learnpress-commission' ),
			'code'   => 'CREATE_WITHDRAWAL_ERROR',
			'old'    => $post_data,
		);
	}

	/**
	 * No any error. Subtract commission right here.
	 */
	$update = lp_commission_subtract_commission( $current_user->get_id(), $value_commission_request );
	if ( ! $update ) {
		return array(
			'return' => false,
			'msg'    => __( 'Something went wrong!', 'learnpress-commission' ),
			'code'   => 'ERROR_UPDATE',
			'old'    => $post_data,
		);
	}

	return array(
		'return' => true,
		'msg'    => __( 'Withdrawal request is successful!', 'learnpress-commission' ),
	);
}