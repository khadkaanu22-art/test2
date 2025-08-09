<?php
// Replace the withdrawal methods section in your withdrawals.php template with this:

if ( $total < $min ) { ?>
    <div><?php _e( 'You have not enough money to withdraw', 'learnpress-commission' ); ?></div>
<?php } else { ?>
    <?php 
    $available_methods = array();
    
    // Check if PayPal is enabled
    if( LearnPress::instance()->settings()->get( 'commission_enable_paypal_withdrawal_method' ) === 'yes') {
        $available_methods[] = 'paypal';
    }
    
    // Check if eSewa is enabled
    if( LearnPress::instance()->settings()->get( 'commission_enable_esewa_withdrawal_method' ) === 'yes') {
        $available_methods[] = 'esewa';
    }
    
    if( !empty($available_methods) ) : ?>
        <?php foreach ( $withdrawal_methods as $method_key => $method_title ) { ?>
            <?php if( in_array($method_key, $available_methods) ) : ?>
                <a class="lp-commission__button" href="javascript: showWithdrawalForm('<?php echo esc_attr( $method_key ); ?>');"><?php echo esc_html( $method_title ); ?></a>
            <?php endif; ?>
        <?php } ?>
    <?php else : ?>
        <div><?php _e( 'No withdrawal methods are currently available. Please contact administrator.', 'learnpress-commission' ); ?></div>
    <?php endif; ?>
    
    <?php foreach ( $withdrawal_methods as $method_key => $method_title ) { ?>
        <?php if( in_array($method_key, $available_methods) ) : ?>
            <?php $html = LP_RW()->get_withdrawal_form( $method_key, $total, $min, $currency ); ?>
            <div class="withdrawal_form_wraper <?php echo $method_key; ?>" style="display: none;">
                <?php echo $html; ?>
            </div>
        <?php endif; ?>
    <?php } ?>
<?php } ?>