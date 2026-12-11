(function () {
	'use strict';
	document.addEventListener('DOMContentLoaded', function () {
		var otpField = document.getElementById('bdcs_otp');
		if (!otpField) return;
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'button';
		btn.textContent = 'OTP পাঠান';
		otpField.parentNode.appendChild(btn);
		btn.addEventListener('click', function () {
			var phoneEl = document.getElementById('billing_phone');
			var phone = phoneEl ? phoneEl.value : '';
			btn.disabled = true;
			fetch(bdcsOtp.ajaxurl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: 'action=bdcs_send_otp&_ajax_nonce=' + encodeURIComponent(bdcsOtp.nonce) + '&phone=' + encodeURIComponent(phone)
			}).then(function (r) { return r.json(); }).then(function (res) {
				btn.textContent = res.success ? 'OTP পাঠানো হয়েছে' : 'আবার চেষ্টা করুন';
				btn.disabled = false;
			}).catch(function () { btn.disabled = false; });
		});
	});
})();
