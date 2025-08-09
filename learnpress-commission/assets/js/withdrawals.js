jQuery(document).ready(function ($) {
	var $lp_withdrawals = $('#lp_withdrawals');
	var $lp_withdrawals_esewa = $('#lp_withdrawals_esewa');
	var $lp_all = $('#lp_all');
	var $lp_all_esewa = $('#lp_all_esewa');

	// Handle PayPal withdrawal amount
	$lp_all.on('click', function (e) {
		var $this = $(this);
		var is_check = $this.attr('checked');
		if (is_check !== undefined && is_check === 'checked') {
			var all_money = $lp_withdrawals.data('all');
			$lp_withdrawals.val(all_money);
		}
	});

	$lp_withdrawals.on('change', function (e) {
		var $this = $(this);
		var all_money = $this.data('all');
		var current_money = $this.val();
		if (current_money < all_money) {
			$lp_all.attr('checked', false);
			return;
		}
		$lp_all.attr('checked', true);
	});

	// Handle eSewa withdrawal amount
	$lp_all_esewa.on('click', function (e) {
		var $this = $(this);
		var is_check = $this.attr('checked');
		if (is_check !== undefined && is_check === 'checked') {
			var all_money = $lp_withdrawals_esewa.data('all');
			$lp_withdrawals_esewa.val(all_money);
		}
	});

	$lp_withdrawals_esewa.on('change', function (e) {
		var $this = $(this);
		var all_money = $this.data('all');
		var current_money = $this.val();
		if (current_money < all_money) {
			$lp_all_esewa.attr('checked', false);
			return;
		}
		$lp_all_esewa.attr('checked', true);
	});

	$('.lp_payment_method').on('change', function (e) {
		var $this = $(this);

		var method = $this.val();
		if (method === 'online') {
			$('.lp_gateways_online').show();
		} else {
			$('.lp_gateways_online').hide();
		}
	});

	// eSewa ID validation
	$('#lp_withdrawals_esewa_id').on('input', function() {
		var esewa_id = $(this).val();
		var is_valid = /^[0-9]{10}$/.test(esewa_id);
		
		if (esewa_id.length > 0 && !is_valid) {
			$(this).css('border-color', '#ff0000');
			$(this).next('small').css('color', '#ff0000').text('Please enter a valid 10-digit eSewa ID');
		} else {
			$(this).css('border-color', '');
			$(this).next('small').css('color', '').text('Enter your 10-digit eSewa ID');
		}
	});
});

function showWithdrawalForm(key){
	jQuery('.withdrawal_form_wraper').hide();
	jQuery('.withdrawal_form_wraper.'+key).show();
}