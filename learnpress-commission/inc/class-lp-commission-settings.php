<?php
// Add this to your LP_Commission_Settings class

/**
 * Tab's sections - updated to include eSewa
 */
public function get_sections() {
	$sections = array(
		'general'           => __( 'Settings', 'learnpress-commission' ),
		'manage'            => __( 'Managing', 'learnpress-commission' ),
		'withdrawal_paypal' => __( 'Withdrawal PayPal', 'learnpress-commission' ),
		'withdrawal_esewa'  => __( 'Withdrawal eSewa', 'learnpress-commission' )
	);

	return apply_filters( 'learn_press_settings_sections_' . $this->id, $sections );
}

/**
 * Withdrawal eSewa settings.
 *
 * @return mixed
 */
public function get_settings_withdrawal_esewa() {
	return apply_filters(
		'learn_press_commission_setting_withdrawal_esewa', array(
			array(
				'type'    => 'title',
			),
			array(
				'title'   => __( 'Enable eSewa Withdrawal', 'learnpress-commission' ),
				'desc'    => __( 'Enable/Disable withdrawal via eSewa.', 'learnpress-commission' ),
				'id'      => 'commission_enable_esewa_withdrawal_method',
				'default' => 'no',
				'type'    => 'checkbox'
			),
			array(
				'title'   => __( 'eSewa Instructions', 'learnpress-commission' ),
				'desc'    => __( 'Instructions for users on how to use eSewa withdrawal.', 'learnpress-commission' ),
				'id'      => 'commission_esewa_instructions',
				'default' => __( 'Please enter your valid 10-digit eSewa ID. Withdrawals will be processed manually within 24-48 hours.', 'learnpress-commission' ),
				'type'    => 'textarea',
			),
			array(
				'title'   => __( 'Minimum eSewa Withdrawal', 'learnpress-commission' ),
				'desc'    => __( 'Minimum amount for eSewa withdrawals (leave empty to use global minimum).', 'learnpress-commission' ),
				'id'      => 'commission_esewa_min_withdrawal',
				'default' => '',
				'type'    => 'number',
				'custom_attributes' => array(
					'min' => 0,
					'step' => 'any'
				)
			),
			array(
				'type' => 'sectionend',
			),
		)
	);
}