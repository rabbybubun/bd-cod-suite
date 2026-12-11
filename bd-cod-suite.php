<?php
/**
 * Plugin Name:       BD COD Suite – Cash on Delivery for Bangladesh
 * Plugin URI:        https://bdplugins.smrabby.com
 * Description:       Complete COD toolkit for Bangladeshi WooCommerce stores: BD mobile validation, 64-district checkout, district delivery charges, fake-order blocker, advance-charge TrxID, courier success ratio and more.
 * Version:           1.4.3
 * Author:            Md. Rabby Islam
 * Author URI:        https://smrabby.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bd-cod-suite
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 */

defined( 'ABSPATH' ) || exit;

define( 'BDCS_VERSION', '1.4.3' );

/* ---------- Helpers ---------- */

function bdcs_districts() {
	return array(
		'Bagerhat','Bandarban','Barguna','Barishal','Bhola','Bogura','Brahmanbaria','Chandpur','Chattogram','Chuadanga',
		'Cox\'s Bazar','Cumilla','Dhaka','Dinajpur','Faridpur','Feni','Gaibandha','Gazipur','Gopalganj','Habiganj',
		'Jamalpur','Jashore','Jhalokati','Jhenaidah','Joypurhat','Khagrachhari','Khulna','Kishoreganj','Kurigram','Kushtia',
		'Lakshmipur','Lalmonirhat','Madaripur','Magura','Manikganj','Meherpur','Moulvibazar','Munshiganj','Mymensingh','Naogaon',
		'Narail','Narayanganj','Narsingdi','Natore','Netrokona','Nilphamari','Noakhali','Pabna','Panchagarh','Patuakhali',
		'Pirojpur','Rajbari','Rajshahi','Rangamati','Rangpur','Satkhira','Shariatpur','Sherpur','Sirajganj','Sunamganj',
		'Sylhet','Tangail','Thakurgaon','Chapainawabganj',
	);
}

function bdcs_districts_bn() {
	return array(
		'Bagerhat' => 'বাগেরহাট', 'Bandarban' => 'বান্দরবান', 'Barguna' => 'বরগুনা', 'Barishal' => 'বরিশাল', 'Bhola' => 'ভোলা',
		'Bogura' => 'বগুড়া', 'Brahmanbaria' => 'ব্রাহ্মণবাড়িয়া', 'Chandpur' => 'চাঁদপুর', 'Chattogram' => 'চট্টগ্রাম', 'Chuadanga' => 'চুয়াডাঙ্গা',
		'Cox\'s Bazar' => 'কক্সবাজার', 'Cumilla' => 'কুমিল্লা', 'Dhaka' => 'ঢাকা', 'Dinajpur' => 'দিনাজপুর', 'Faridpur' => 'ফরিদপুর',
		'Feni' => 'ফেনী', 'Gaibandha' => 'গাইবান্ধা', 'Gazipur' => 'গাজীপুর', 'Gopalganj' => 'গোপালগঞ্জ', 'Habiganj' => 'হবিগঞ্জ',
		'Jamalpur' => 'জামালপুর', 'Jashore' => 'যশোর', 'Jhalokati' => 'ঝালকাঠি', 'Jhenaidah' => 'ঝিনাইদহ', 'Joypurhat' => 'জয়পুরহাট',
		'Khagrachhari' => 'খাগড়াছড়ি', 'Khulna' => 'খুলনা', 'Kishoreganj' => 'কিশোরগঞ্জ', 'Kurigram' => 'কুড়িগ্রাম', 'Kushtia' => 'কুষ্টিয়া',
		'Lakshmipur' => 'লক্ষ্মীপুর', 'Lalmonirhat' => 'লালমনিরহাট', 'Madaripur' => 'মাদারীপুর', 'Magura' => 'মাগুরা', 'Manikganj' => 'মানিকগঞ্জ',
		'Meherpur' => 'মেহেরপুর', 'Moulvibazar' => 'মৌলভীবাজার', 'Munshiganj' => 'মুন্সীগঞ্জ', 'Mymensingh' => 'ময়মনসিংহ', 'Naogaon' => 'নওগাঁ',
		'Narail' => 'নড়াইল', 'Narayanganj' => 'নারায়ণগঞ্জ', 'Narsingdi' => 'নরসিংদী', 'Natore' => 'নাটোর', 'Netrokona' => 'নেত্রকোনা',
		'Nilphamari' => 'নীলফামারী', 'Noakhali' => 'নোয়াখালী', 'Pabna' => 'পাবনা', 'Panchagarh' => 'পঞ্চগড়', 'Patuakhali' => 'পটুয়াখালী',
		'Pirojpur' => 'পিরোজপুর', 'Rajbari' => 'রাজবাড়ী', 'Rajshahi' => 'রাজশাহী', 'Rangamati' => 'রাঙ্গামাটি', 'Rangpur' => 'রংপুর',
		'Satkhira' => 'সাতক্ষীরা', 'Shariatpur' => 'শরীয়তপুর', 'Sherpur' => 'শেরপুর', 'Sirajganj' => 'সিরাজগঞ্জ', 'Sunamganj' => 'সুনামগঞ্জ',
		'Sylhet' => 'সিলেট', 'Tangail' => 'টাঙ্গাইল', 'Thakurgaon' => 'ঠাকুরগাঁও', 'Chapainawabganj' => 'চাঁপাইনবাবগঞ্জ', 'Nawabganj' => 'নবাবগঞ্জ',
	);
}

function bdcs_normalize_phone( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	if ( 0 === strpos( $digits, '880' ) ) {
		$digits = substr( $digits, 3 );
	}
	if ( 10 === strlen( $digits ) && '1' === $digits[0] ) {
		$digits = '0' . $digits;
	}
	return $digits;
}

function bdcs_valid_bd_phone( $phone ) {
	return (bool) preg_match( '/^01[3-9]\d{8}$/', bdcs_normalize_phone( $phone ) );
}

function bdcs_settings() {
	$defaults = array(
		'inside_dhaka'    => 80,
		'outside_dhaka'   => 150,
		'district_charges'=> '',
		'district_charges_list' => array(),
		'max_per_day'     => 3,
		'blacklist'       => '',
		'require_trxid'   => 'no',
		'advance_enabled' => 'no',
		'advance_type'    => 'delivery',
		'advance_fixed'   => 0,
		'whitelist_repeat'=> 'yes',
		'steadfast_key'   => '',
		'steadfast_secret'=> '',
		'min_success'     => 0,
		'otp_enabled'     => 'no',
		'sms_api_url'     => '',
		'sms_api_key'     => '',
		'whatsapp_number' => '',
	);
	return wp_parse_args( get_option( 'bdcs_settings', array() ), $defaults );
}

function bdcs_resolve_district( $state ) {
	$state = trim( (string) $state );
	if ( '' === $state ) {
		return $state;
	}
	$candidates = array( $state );
	if ( function_exists( 'WC' ) && WC() && WC()->countries ) {
		$bd_states = WC()->countries->get_states( 'BD' );
		if ( is_array( $bd_states ) ) {
			$keys = array( $state, str_replace( 'BD-', '', $state ), 'BD-' . ltrim( $state, 'BD-' ) );
			foreach ( $keys as $k ) {
				if ( isset( $bd_states[ $k ] ) ) {
					$candidates[] = $bd_states[ $k ];
				}
			}
		}
	}
	$bn = function_exists( 'bdcs_districts_bn' ) ? bdcs_districts_bn() : array();
	$bn_reverse = array_flip( $bn );
	$bn_reverse['মুন্সিগঞ্জ'] = 'Munshiganj';
	$bn_reverse['রাঙামাটি'] = 'Rangamati';
	foreach ( $candidates as $cand ) {
		$clean = trim( preg_replace( '/\s*\([^)]*\)\s*$/u', '', (string) $cand ) );
		if ( isset( $bn[ $clean ] ) ) {
			return $clean;
		}
		if ( isset( $bn_reverse[ $clean ] ) ) {
			return $bn_reverse[ $clean ];
		}
		if ( isset( $bn_reverse[ $cand ] ) ) {
			return $bn_reverse[ $cand ];
		}
	}
	return $candidates[ count( $candidates ) - 1 ];
}

function bdcs_advance_required() {
	$s = bdcs_settings();
	return 'yes' === $s['require_trxid'] || 'yes' === $s['advance_enabled'];
}

function bdcs_advance_amount_for( $shipping_total, $order_total ) {
	$s = bdcs_settings();
	if ( 'yes' !== $s['advance_enabled'] ) {
		return 0.0;
	}
	$amount = ( 'fixed' === $s['advance_type'] ) ? (float) $s['advance_fixed'] : (float) $shipping_total;
	return max( 0.0, min( $amount, (float) $order_total ) );
}

function bdcs_otp_active() {
	$s = bdcs_settings();
	return 'yes' === $s['otp_enabled'] && ! empty( $s['sms_api_url'] ) && ! empty( $s['sms_api_key'] );
}

function bdcs_district_charge_map() {
	$s   = bdcs_settings();
	$map = array();
	if ( ! empty( $s['district_charges_list'] ) && is_array( $s['district_charges_list'] ) ) {
		foreach ( $s['district_charges_list'] as $d => $c ) {
			$map[ $d ] = (float) $c;
		}
		return $map;
	}
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $s['district_charges'] ) as $line ) {
		if ( false !== strpos( $line, '=' ) ) {
			list( $d, $c ) = array_map( 'trim', explode( '=', $line, 2 ) );
			if ( '' !== $d ) {
				$map[ $d ] = (float) $c;
			}
		}
	}
	return $map;
}

function bdcs_blacklisted( $phone ) {
	$s    = bdcs_settings();
	$norm = bdcs_normalize_phone( $phone );
	foreach ( preg_split( '/\r\n|\r|\n|,/', (string) $s['blacklist'] ) as $line ) {
		if ( bdcs_normalize_phone( trim( $line ) ) === $norm && '' !== $norm ) {
			return true;
		}
	}
	return false;
}

function bdcs_orders_today( $phone ) {
	$norm  = bdcs_normalize_phone( $phone );
	$today = current_time( 'Y-m-d' );
	$count = 0;
	$orders = wc_get_orders( array(
		'limit'        => 50,
		'date_created' => $today,
		'status'       => array( 'pending', 'processing', 'on-hold', 'completed' ),
	) );
	foreach ( $orders as $order ) {
		if ( bdcs_normalize_phone( $order->get_billing_phone() ) === $norm ) {
			$count++;
		}
	}
	return $count;
}

function bdcs_is_repeat_customer( $phone ) {
	$norm = bdcs_normalize_phone( $phone );
	$orders = wc_get_orders( array(
		'limit'  => 20,
		'status' => array( 'completed' ),
	) );
	foreach ( $orders as $order ) {
		if ( bdcs_normalize_phone( $order->get_billing_phone() ) === $norm ) {
			return true;
		}
	}
	return false;
}

function bdcs_trxid_used( $trxid, $exclude_order_id = 0 ) {
	global $wpdb;
	$trxid = sanitize_text_field( $trxid );
	if ( '' === $trxid ) {
		return false;
	}
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- meta lookup for duplicate TrxID guard.
	$found = $wpdb->get_var( $wpdb->prepare(
		"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_bdcs_trxid' AND meta_value = %s AND post_id != %d LIMIT 1",
		$trxid,
		(int) $exclude_order_id
	) );
	if ( $found ) {
		return true;
	}
	// HPOS fallback.
	if ( class_exists( 'Automattic\WooCommerce\Internal\DataStores\Orders\CustomOrdersTableController' ) ) {
		$orders = wc_get_orders( array( 'limit' => 5, 'meta_key' => '_bdcs_trxid', 'meta_value' => $trxid ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		foreach ( $orders as $o ) {
			if ( (int) $o->get_id() !== (int) $exclude_order_id ) {
				return true;
			}
		}
	}
	return false;
}

function bdcs_courier_success_ratio( $phone ) {
	$s = bdcs_settings();
	if ( empty( $s['steadfast_key'] ) || empty( $s['steadfast_secret'] ) ) {
		return null;
	}
	$norm = bdcs_normalize_phone( $phone );
	$cached = get_transient( 'bdcs_ratio_' . $norm );
	if ( false !== $cached ) {
		return $cached;
	}
	$response = wp_remote_get(
		'https://portal.packzy.com/api/v1/fraud_check/' . rawurlencode( $norm ),
		array(
			'timeout' => 10,
			'headers' => array(
				'Api-Key'    => $s['steadfast_key'],
				'Secret-Key' => $s['steadfast_secret'],
			),
		)
	);
	if ( is_wp_error( $response ) ) {
		return null;
	}
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	$ratio = null;
	if ( isset( $body['total_delivered'], $body['total_cancelled'] ) ) {
		$total = (int) $body['total_delivered'] + (int) $body['total_cancelled'];
		$ratio = $total > 0 ? round( ( (int) $body['total_delivered'] / $total ) * 100 ) : null;
	} elseif ( isset( $body['success_ratio'] ) ) {
		$ratio = (int) $body['success_ratio'];
	}
	if ( null !== $ratio ) {
		set_transient( 'bdcs_ratio_' . $norm, $ratio, HOUR_IN_SECONDS );
	}
	return $ratio;
}

function bdcs_log_block( $phone, $reason, $email = '' ) {
	$log = get_option( 'bdcs_block_log', array() );
	array_unshift( $log, array(
		'time'   => current_time( 'mysql' ),
		'phone'  => bdcs_normalize_phone( $phone ),
		'email'  => sanitize_email( $email ),
		'reason' => $reason,
	) );
	update_option( 'bdcs_block_log', array_slice( $log, 0, 100 ) );
}

function bdcs_unblocked() {
	$u = get_option( 'bdcs_unblocked', array() );
	return array(
		'phones' => isset( $u['phones'] ) && is_array( $u['phones'] ) ? $u['phones'] : array(),
		'emails' => isset( $u['emails'] ) && is_array( $u['emails'] ) ? $u['emails'] : array(),
	);
}

function bdcs_is_unblocked( $phone, $email = '' ) {
	$u = bdcs_unblocked();
	if ( in_array( bdcs_normalize_phone( $phone ), $u['phones'], true ) ) {
		return true;
	}
	if ( $email && in_array( strtolower( sanitize_email( $email ) ), $u['emails'], true ) ) {
		return true;
	}
	return false;
}

/* ---------- Checkout fields ---------- */

add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
	$districts = bdcs_districts();
	$bn_names  = bdcs_districts_bn();
	$options   = array( '' => __( 'জেলা নির্বাচন করুন', 'bd-cod-suite' ) );
	foreach ( $districts as $d ) {
		$options[ $d ] = isset( $bn_names[ $d ] ) ? $d . ' (' . $bn_names[ $d ] . ')' : $d;
	}
	$fields['billing']['billing_state'] = array(
		'type'     => 'select',
		'label'    => __( 'জেলা (District)', 'bd-cod-suite' ),
		'required' => true,
		'options'  => $options,
		'priority' => 70,
	);
	$fields['billing']['billing_area'] = array(
		'type'     => 'text',
		'label'    => __( 'উপজেলা / এলাকা (Upazila / Area)', 'bd-cod-suite' ),
		'required' => true,
		'priority' => 75,
	);
	$fields['billing']['billing_phone']['label'] = __( 'মোবাইল নম্বর (01XXXXXXXXX)', 'bd-cod-suite' );

	$s = bdcs_settings();
	if ( 'yes' === $s['require_trxid'] ) {
		$fields['billing']['bdcs_trxid'] = array(
			'type'     => 'text',
			'label'    => __( 'অগ্রিম ডেলিভারি চার্জের TrxID (COD অর্ডারের জন্য)', 'bd-cod-suite' ),
			'required' => false,
			'priority' => 120,
		);
	}
	if ( bdcs_otp_active() ) {
		$fields['billing']['bdcs_otp'] = array(
			'type'     => 'text',
			'label'    => __( 'OTP কোড (SMS-এ পাঠানো হয়েছে)', 'bd-cod-suite' ),
			'required' => false,
			'priority' => 125,
		);
	}
	return $fields;
} );

add_action( 'woocommerce_checkout_update_order_meta', function ( $order_id ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce checkout nonce already verified.
	if ( isset( $_POST['billing_area'] ) ) {
		update_post_meta( $order_id, '_billing_area', sanitize_text_field( wp_unslash( $_POST['billing_area'] ) ) );
	}
	if ( isset( $_POST['bdcs_trxid'] ) && '' !== $_POST['bdcs_trxid'] ) {
		update_post_meta( $order_id, '_bdcs_trxid', sanitize_text_field( wp_unslash( $_POST['bdcs_trxid'] ) ) );
	}
	$bdcs_order = wc_get_order( $order_id );
	if ( $bdcs_order && 'cod' === $bdcs_order->get_payment_method() ) {
		$adv = bdcs_advance_amount_for( $bdcs_order->get_shipping_total(), $bdcs_order->get_total() );
		if ( $adv > 0 ) {
			$bdcs_order->update_meta_data( '_bdcs_advance_amount', $adv );
			$bdcs_order->update_meta_data( '_bdcs_advance_due', max( 0, $bdcs_order->get_total() - $adv ) );
			$bdcs_order->save();
		}
	}
	if ( isset( $_POST['billing_phone'] ) ) {
		$order = wc_get_order( $order_id );
		if ( $order ) {
			$order->set_billing_phone( bdcs_normalize_phone( sanitize_text_field( wp_unslash( $_POST['billing_phone'] ) ) ) );
			$ratio = bdcs_courier_success_ratio( $order->get_billing_phone() );
			if ( null !== $ratio ) {
				$order->update_meta_data( '_bdcs_success_ratio', $ratio );
			}
			$order->save();
		}
	}
	// phpcs:enable
} );

/* ---------- Validation (classic + block checkout) ---------- */

function bdcs_validate_order( $phone, $payment_method, $trxid = '', $otp = '', $email = '' ) {
	$s = bdcs_settings();
	if ( ! bdcs_valid_bd_phone( $phone ) ) {
		return __( 'সঠিক বাংলাদেশি মোবাইল নম্বর দিন (01 দিয়ে শুরু, ১১ ডিজিট)।', 'bd-cod-suite' );
	}
	$unblocked = bdcs_is_unblocked( $phone, $email );
	if ( ! $unblocked && bdcs_blacklisted( $phone ) ) {
		bdcs_log_block( $phone, 'blacklist', $email );
		return __( 'দুঃখিত, এই নম্বর থেকে অর্ডার করা যাচ্ছে না। সহায়তার জন্য দোকানে যোগাযোগ করুন।', 'bd-cod-suite' );
	}
	$max = (int) $s['max_per_day'];
	if ( ! $unblocked && $max > 0 && bdcs_orders_today( $phone ) >= $max ) {
		bdcs_log_block( $phone, 'daily-limit', $email );
		return __( 'আজ এই নম্বর থেকে সর্বোচ্চ অর্ডার করা হয়ে গেছে। আগামীকাল আবার চেষ্টা করুন।', 'bd-cod-suite' );
	}
	$min_success = (int) $s['min_success'];
	if ( ! $unblocked && $min_success > 0 ) {
		$ratio = bdcs_courier_success_ratio( $phone );
		if ( null !== $ratio && $ratio < $min_success ) {
			bdcs_log_block( $phone, 'low-success-' . $ratio, $email );
			return __( 'দুঃখিত, এই নম্বরে অর্ডার নেওয়া যাচ্ছে না। অগ্রিম পেমেন্ট করে অর্ডার করুন বা দোকানে যোগাযোগ করুন।', 'bd-cod-suite' );
		}
	}
	if ( 'cod' === $payment_method && bdcs_advance_required() ) {
		$waived = ( 'yes' === $s['whitelist_repeat'] && bdcs_is_repeat_customer( $phone ) );
		if ( ! $waived ) {
			if ( '' === trim( (string) $trxid ) ) {
				return __( 'COD অর্ডারের জন্য ডেলিভারি চার্জ অগ্রিম পাঠিয়ে TrxID দিন।', 'bd-cod-suite' );
			}
			if ( bdcs_trxid_used( $trxid ) ) {
				bdcs_log_block( $phone, 'duplicate-trxid', $email );
				return __( 'এই TrxID ইতিমধ্যে ব্যবহার করা হয়েছে। সঠিক TrxID দিন।', 'bd-cod-suite' );
			}
		}
	}
	if ( bdcs_otp_active() ) {
		$expected = get_transient( 'bdcs_otp_' . bdcs_normalize_phone( $phone ) );
		if ( ! $expected || (string) $otp !== (string) $expected ) {
			return __( 'OTP কোড সঠিক নয়। SMS-এ পাঠানো কোডটি দিন।', 'bd-cod-suite' );
		}
	}
	return '';
}

add_action( 'woocommerce_checkout_process', function () {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce checkout nonce already verified.
	$phone  = isset( $_POST['billing_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_phone'] ) ) : '';
	$method = isset( $_POST['payment_method'] ) ? sanitize_text_field( wp_unslash( $_POST['payment_method'] ) ) : '';
	$trxid  = isset( $_POST['bdcs_trxid'] ) ? sanitize_text_field( wp_unslash( $_POST['bdcs_trxid'] ) ) : '';
	$otp    = isset( $_POST['bdcs_otp'] ) ? sanitize_text_field( wp_unslash( $_POST['bdcs_otp'] ) ) : '';
	$email  = isset( $_POST['billing_email'] ) ? sanitize_email( wp_unslash( $_POST['billing_email'] ) ) : '';
	$error  = bdcs_validate_order( $phone, $method, $trxid, $otp, $email );
	if ( '' !== $error ) {
		wc_add_notice( $error, 'error' );
	}
	// phpcs:enable
} );

// Block checkout: register additional fields + validate via Store API.
add_action( 'woocommerce_init', function () {
	if ( function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		woocommerce_register_additional_checkout_field( array(
			'id'       => 'bd-cod-suite/area',
			'label'    => __( 'উপজেলা / এলাকা', 'bd-cod-suite' ),
			'location' => 'address',
			'type'     => 'text',
			'required' => true,
		) );
		woocommerce_register_additional_checkout_field( array(
			'id'       => 'bd-cod-suite/trxid',
			'label'    => __( 'অগ্রিম ডেলিভারি চার্জের TrxID (COD)', 'bd-cod-suite' ),
			'location' => 'order',
			'type'     => 'text',
			'required' => bdcs_advance_required(),
		) );
	}
} );

add_action( 'woocommerce_store_api_checkout_update_order_from_request', function ( $order, $request ) {
	$phone  = $order->get_billing_phone();
	$method = $order->get_payment_method();
	$trxid  = '';
	$extra  = $request->get_param( 'additional_fields' );
	if ( is_array( $extra ) && ! empty( $extra['bd-cod-suite/trxid'] ) ) {
		$trxid = sanitize_text_field( $extra['bd-cod-suite/trxid'] );
	}
	$otp = '';
	if ( is_array( $extra ) && ! empty( $extra['bd-cod-suite/otp'] ) ) {
		$otp = sanitize_text_field( $extra['bd-cod-suite/otp'] );
	}
	$error = bdcs_validate_order( $phone, $method, $trxid, $otp, $order->get_billing_email() );
	if ( '' !== $error ) {
		throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'bdcs_invalid', esc_html( $error ), 400 );
	}
	$order->set_billing_phone( bdcs_normalize_phone( $phone ) );
	$resolved_state = bdcs_resolve_district( $order->get_billing_state() );
	if ( '' !== $resolved_state ) {
		$order->set_billing_state( $resolved_state );
		if ( '' !== $order->get_shipping_state() ) {
			$order->set_shipping_state( bdcs_resolve_district( $order->get_shipping_state() ) );
		}
	}
	if ( '' !== $trxid ) {
		$order->update_meta_data( '_bdcs_trxid', $trxid );
	}
	if ( 'cod' === $order->get_payment_method() ) {
		$adv = bdcs_advance_amount_for( $order->get_shipping_total(), $order->get_total() );
		if ( $adv > 0 ) {
			$order->update_meta_data( '_bdcs_advance_amount', $adv );
			$order->update_meta_data( '_bdcs_advance_due', max( 0, $order->get_total() - $adv ) );
		}
	}
	if ( is_array( $extra ) && ! empty( $extra['bd-cod-suite/area'] ) ) {
		$order->update_meta_data( '_billing_area', sanitize_text_field( $extra['bd-cod-suite/area'] ) );
	}
	$order->save();
}, 10, 2 );

/* ---------- OTP send endpoint ---------- */

add_action( 'wp_ajax_bdcs_send_otp', 'bdcs_send_otp' );
add_action( 'wp_ajax_nopriv_bdcs_send_otp', 'bdcs_send_otp' );
function bdcs_send_otp() {
	check_ajax_referer( 'bdcs_otp' );
	$s = bdcs_settings();
	$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	if ( ! bdcs_otp_active() || ! bdcs_valid_bd_phone( $phone ) ) {
		wp_send_json_error( array( 'message' => __( 'সঠিক মোবাইল নম্বর দিন।', 'bd-cod-suite' ) ) );
	}
	$norm = bdcs_normalize_phone( $phone );
	$code = (string) wp_rand( 100000, 999999 );
	set_transient( 'bdcs_otp_' . $norm, $code, 10 * MINUTE_IN_SECONDS );
	if ( ! empty( $s['sms_api_url'] ) ) {
		$url = str_replace( array( '{phone}', '{code}', '{key}' ), array( $norm, $code, $s['sms_api_key'] ), $s['sms_api_url'] );
		wp_remote_get( $url, array( 'timeout' => 10 ) );
	}
	wp_send_json_success( array( 'message' => __( 'OTP পাঠানো হয়েছে।', 'bd-cod-suite' ) ) );
}

add_action( 'wp_enqueue_scripts', function () {
	$s = bdcs_settings();
	if ( bdcs_otp_active() && function_exists( 'is_checkout' ) && is_checkout() ) {
		wp_enqueue_script( 'bdcs-otp', plugins_url( 'assets/otp.js', __FILE__ ), array(), BDCS_VERSION, true );
		wp_localize_script( 'bdcs-otp', 'bdcsOtp', array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'bdcs_otp' ),
		) );
	}
} );

/* ---------- Shipping method ---------- */

add_filter( 'woocommerce_shipping_methods', function ( $methods ) {
	$methods['bdcs_delivery'] = 'BDCS_Shipping_Method';
	return $methods;
} );

add_action( 'woocommerce_shipping_init', function () {
	if ( class_exists( 'BDCS_Shipping_Method' ) ) {
		return;
	}
	class BDCS_Shipping_Method extends WC_Shipping_Method {
		public function __construct( $instance_id = 0 ) {
			$this->id                 = 'bdcs_delivery';
			$this->instance_id        = absint( $instance_id );
			$this->method_title       = __( 'BD COD Delivery', 'bd-cod-suite' );
			$this->method_description = __( 'ঢাকার ভিতরে/বাইরে ও জেলাভিত্তিক ডেলিভারি চার্জ।', 'bd-cod-suite' );
			$this->supports           = array( 'shipping-zones', 'instance-settings' );
			$this->init();
		}
		public function init() {
			$this->init_form_fields();
			$this->init_settings();
			$this->title = $this->get_option( 'title', __( 'ডেলিভারি চার্জ', 'bd-cod-suite' ) );
			add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
		}
		public function init_form_fields() {
			$this->instance_form_fields = array(
				'title' => array(
					'title'   => __( 'শিরোনাম', 'bd-cod-suite' ),
					'type'    => 'text',
					'default' => __( 'ডেলিভারি চার্জ', 'bd-cod-suite' ),
				),
			);
		}
		public function calculate_shipping( $package = array() ) {
			$s        = bdcs_settings();
			$state    = isset( $package['destination']['state'] ) ? $package['destination']['state'] : '';
			$map      = bdcs_district_charge_map();
			$district = bdcs_resolve_district( $state );
			if ( isset( $map[ $district ] ) ) {
				$cost = $map[ $district ];
			} elseif ( isset( $map[ $state ] ) ) {
				$cost = $map[ $state ];
			} elseif ( 'Dhaka' === $district || 'Dhaka' === $state ) {
				$cost = (float) $s['inside_dhaka'];
			} else {
				$cost = (float) $s['outside_dhaka'];
			}
			$this->add_rate( array(
				'id'    => $this->get_rate_id(),
				'label' => $this->title,
				'cost'  => $cost,
			) );
		}
	}
} );

add_action( 'admin_notices', function () {
	$s = bdcs_settings();
	if ( 'yes' === $s['otp_enabled'] && ! bdcs_otp_active() && current_user_can( 'manage_woocommerce' ) ) {
		echo '<div class="notice notice-warning"><p><strong>BD COD Suite:</strong> ' . esc_html__( 'OTP চালু আছে কিন্তু SMS API সেট করা নেই — OTP যাচাই বন্ধ রাখা হয়েছে যাতে অর্ডার আটকে না যায়। SMS API URL ও Key দিন, অথবা OTP বন্ধ করুন।', 'bd-cod-suite' ) . '</p></div>';
	}
} );

/* ---------- Thank-you WhatsApp confirmation ---------- */

add_action( 'woocommerce_thankyou', function ( $order_id ) {
	$bdcs_o = wc_get_order( $order_id );
	if ( $bdcs_o ) {
		$adv = $bdcs_o->get_meta( '_bdcs_advance_amount' );
		if ( '' !== $adv && null !== $adv ) {
			echo '<p style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px 14px;">' . esc_html__( 'অগ্রিম পেমেন্ট:', 'bd-cod-suite' ) . ' <strong>' . wp_kses_post( wc_price( (float) $adv ) ) . '</strong> · ' . esc_html__( 'ডেলিভারির সময় বাকি দিতে হবে:', 'bd-cod-suite' ) . ' <strong>' . wp_kses_post( wc_price( (float) $bdcs_o->get_meta( '_bdcs_advance_due' ) ) ) . '</strong></p>';
		}
	}
}, 5 );

add_action( 'woocommerce_review_order_before_payment', function () {
	$s = bdcs_settings();
	if ( 'yes' !== $s['advance_enabled'] || ! WC()->cart ) {
		return;
	}
	$adv = bdcs_advance_amount_for( WC()->cart->get_shipping_total(), WC()->cart->get_total( 'edit' ) );
	if ( $adv > 0 ) {
		echo '<p style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px 14px;">' . esc_html__( 'COD অর্ডারের জন্য অগ্রিম পেমেন্ট:', 'bd-cod-suite' ) . ' <strong>' . wp_kses_post( wc_price( $adv ) ) . '</strong> ' . esc_html__( '— Send Money করে TrxID দিন। বাকি টাকা ডেলিভারির সময় দিলেই হবে।', 'bd-cod-suite' ) . '</p>';
	}
} );

add_action( 'woocommerce_thankyou', function ( $order_id ) {
	$s = bdcs_settings();
	if ( empty( $s['whatsapp_number'] ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	$text = sprintf(
		/* translators: %s: order number */
		__( 'আমার অর্ডার নম্বর %s — অর্ডারটি কনফার্ম করতে চাই।', 'bd-cod-suite' ),
		$order->get_order_number()
	);
	$url = 'https://wa.me/' . preg_replace( '/\D+/', '', $s['whatsapp_number'] ) . '?text=' . rawurlencode( $text );
	echo '<p><a class="button" target="_blank" rel="noopener" href="' . esc_url( $url ) . '">' . esc_html__( 'WhatsApp-এ অর্ডার কনফার্ম করুন', 'bd-cod-suite' ) . '</a></p>';
} );

/* ---------- Admin ---------- */


/* ---------- BD Plugins shared admin menu ---------- */
if ( ! function_exists( 'bdplugins_register_parent_menu' ) ) {
	function bdplugins_register_parent_menu() {
		if ( isset( $GLOBALS['admin_page_hooks']['bd-cod-suite'] ) ) {
			return;
		}
		add_menu_page(
			__( 'BD Plugins', 'bd-cod-suite' ),
			__( 'BD Plugins', 'bd-cod-suite' ),
			'manage_woocommerce',
			'bd-cod-suite',
			'bdplugins_overview_page',
			'dashicons-store',
			56
		);
		add_submenu_page(
			'bd-cod-suite',
			__( 'Overview', 'bd-cod-suite' ),
			__( 'Overview', 'bd-cod-suite' ),
			'manage_woocommerce',
			'bd-cod-suite',
			'bdplugins_overview_page'
		);
	}
	function bdplugins_overview_page() {
		$plugins = array(
			array( 'slug' => 'bd-cod-suite', 'file' => 'bd-cod-suite/bd-cod-suite.php', 'name' => 'BD COD Suite', 'desc' => __( 'COD অর্ডার সুরক্ষা, জেলাভিত্তিক ডেলিভারি চার্জ, ফেক অর্ডার ব্লক।', 'bd-cod-suite' ), 'url' => admin_url( 'admin.php?page=bd-cod-suite' ) ),
			array( 'slug' => 'bd-payment-gateway', 'file' => 'bd-payment-gateway/bd-payment-gateway.php', 'name' => 'BD Payment Gateway', 'desc' => __( 'bKash ও Nagad Send Money পেমেন্ট, TrxID যাচাই।', 'bd-cod-suite' ), 'url' => admin_url( 'admin.php?page=bd-payment-gateway' ) ),
			array( 'slug' => 'bd-bangla-invoice', 'file' => 'bd-bangla-invoice/bd-bangla-invoice.php', 'name' => 'BD Bangla Invoice', 'desc' => __( 'বাংলা PDF ইনভয়েস, পেমেন্ট মেথড ও স্বাক্ষর।', 'bd-cod-suite' ), 'url' => admin_url( 'admin.php?page=bd-bangla-invoice' ) ),
		);
		echo '<div class="wrap"><h1>' . esc_html__( 'BD Plugins', 'bd-cod-suite' ) . '</h1>';
		echo '<p>' . esc_html__( 'বাংলাদেশি WooCommerce স্টোরের জন্য তৈরি প্লাগিন স্যুট — Md. Rabby Islam', 'bd-cod-suite' ) . '</p>';
		$bdp_lang = get_option( 'bdplugins_lang', 'bn' );
		$bdp_nonce = wp_create_nonce( 'bdplugins_lang' );
		echo '<p style="margin:10px 0 2px;">' . esc_html__( 'ভাষা / Language:', 'bd-cod-suite' ) . ' ';
		foreach ( array( 'bn' => 'বাংলা', 'en' => 'English' ) as $lc => $ll ) {
			$style = ( $bdp_lang === $lc ) ? 'background:#122e5e;color:#fff;border-color:#122e5e;' : '';
			echo '<a class="button button-small" style="' . esc_attr( $style ) . '" href="' . esc_url( admin_url( 'admin-post.php?action=bdplugins_set_lang&lang=' . $lc . '&_wpnonce=' . $bdp_nonce ) ) . '">' . esc_html( $ll ) . '</a> ';
		}
		echo '</p>';
		if ( function_exists( 'bdcs_settings' ) && function_exists( 'wc_get_orders' ) ) {
			$today = current_time( 'Y-m-d' );
			$orders_today = wc_get_orders( array( 'limit' => -1, 'date_created' => $today, 'status' => array( 'pending', 'processing', 'on-hold', 'completed' ), 'return' => 'ids' ) );
			$cod_today = 0; $advance_today = 0.0;
			foreach ( $orders_today as $oid ) {
				$o = wc_get_order( $oid );
				if ( $o && 'cod' === $o->get_payment_method() ) { $cod_today++; }
				if ( $o ) { $advance_today += (float) $o->get_meta( '_bdcs_advance_amount' ); }
			}
			$blocked_total = count( (array) get_option( 'bdcs_block_log', array() ) );
			$stats = array(
				array( __( 'আজকের অর্ডার', 'bd-cod-suite' ), count( $orders_today ) ),
				array( __( 'আজকের COD অর্ডার', 'bd-cod-suite' ), $cod_today ),
				array( __( 'আজকের অগ্রিম সংগ্রহ', 'bd-cod-suite' ), '৳' . number_format_i18n( $advance_today ) ),
				array( __( 'ব্লক হওয়া অর্ডার (মোট)', 'bd-cod-suite' ), $blocked_total ),
			);
			echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;max-width:1000px;margin-top:14px;">';
			foreach ( $stats as $st ) {
				echo '<div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:14px 16px;box-shadow:0 4px 16px rgba(15,23,42,.06);"><div style="font-size:24px;font-weight:800;color:#122e5e;">' . esc_html( $st[1] ) . '</div><div style="color:#64748b;font-size:13px;margin-top:2px;">' . esc_html( $st[0] ) . '</div></div>';
			}
			echo '</div>';
		}
		echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;max-width:1000px;margin-top:16px;">';
		$bdp_logos = array(
			'bd-cod-suite' => '<svg width="44" height="44" viewBox="0 0 48 48"><rect width="48" height="48" rx="11" fill="#16a34a"/><path d="M24 8l12 4v10c0 8-5 14-12 18C17 36 12 30 12 22V12z" fill="#fff" opacity=".22"/><path d="M18 24l4.5 4.5L31 19" stroke="#fff" stroke-width="3.4" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>',
			'bd-payment-gateway' => '<svg width="44" height="44" viewBox="0 0 48 48"><rect width="48" height="48" rx="11" fill="#122e5e"/><rect x="9" y="14" width="30" height="21" rx="4" fill="#fff" opacity=".22"/><rect x="9" y="18" width="30" height="5" fill="#fff"/><circle cx="15" cy="29" r="2.4" fill="#fff"/><rect x="20" y="27.4" width="10" height="3.2" rx="1.6" fill="#fff"/></svg>',
			'bd-bangla-invoice' => '<svg width="44" height="44" viewBox="0 0 48 48"><rect width="48" height="48" rx="11" fill="#ea580c"/><path d="M15 8h13l7 7v25H15z" fill="#fff" opacity=".22"/><path d="M28 8v7h7" fill="#fff" opacity=".5"/><text x="24" y="33" font-size="16" font-weight="700" fill="#fff" text-anchor="middle">৳</text></svg>',
		);
		foreach ( $plugins as $p ) {
			$active  = is_plugin_active( $p['file'] );
			$installed = file_exists( WP_PLUGIN_DIR . '/' . $p['file'] );
			$data    = $installed ? get_plugin_data( WP_PLUGIN_DIR . '/' . $p['file'] ) : array( 'Version' => '' );
			echo '<div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:18px;box-shadow:0 4px 16px rgba(15,23,42,.06);">';
			echo '<div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">' . ( isset( $bdp_logos[ $p['slug'] ] ) ? wp_kses_post( $bdp_logos[ $p['slug'] ] ) : '' ) . '<h2 style="margin:0;">' . esc_html( $p['name'] ) . '</h2></div>';
			echo '<p style="color:#475569;">' . esc_html( $p['desc'] ) . '</p>';
			echo '<p>' . ( $active ? '<span style="color:#16a34a;font-weight:600;">● ' . esc_html__( 'Active', 'bd-cod-suite' ) . '</span> · v' . esc_html( $data['Version'] ) : ( $installed ? '<span style="color:#d97706;font-weight:600;">● ' . esc_html__( 'Installed, Inactive', 'bd-cod-suite' ) . '</span> · v' . esc_html( $data['Version'] ) : '<span style="color:#94a3b8;">○ ' . esc_html__( 'Not installed', 'bd-cod-suite' ) . '</span>' ) ) . '</p>';
			if ( $active ) {
				echo '<a class="button button-primary" href="' . esc_url( $p['url'] ) . '">' . esc_html__( 'সেটিংস', 'bd-cod-suite' ) . '</a>';
			} elseif ( $installed ) {
				$activate_url = wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . $p['file'] ), 'activate-plugin_' . $p['file'] );
				echo '<a class="button button-primary" href="' . esc_url( $activate_url ) . '">' . esc_html__( 'Activate করুন', 'bd-cod-suite' ) . '</a>';
			} else {
				$install_url = admin_url( 'plugin-install.php?s=' . $p['slug'] . '&tab=search&type=term' );
				echo '<a class="button button-primary" href="' . esc_url( $install_url ) . '">' . esc_html__( 'Install করুন', 'bd-cod-suite' ) . '</a> ';
				echo '<a class="button" target="_blank" rel="noopener" href="https://smrabby.com">' . esc_html__( 'ডাউনলোড', 'bd-cod-suite' ) . '</a>';
			}
			echo '</div>';
		}
		echo '</div>';
		$blocked = count( get_option( 'bdcs_block_log', array() ) );
		echo '<style>.bdp-card{border-radius:14px;padding:22px;box-shadow:0 4px 18px rgba(15,23,42,.07);height:100%;box-sizing:border-box}.bdp-card h2{margin:0 0 10px;font-size:19px;display:flex;align-items:center;gap:8px}.bdp-chip{display:inline-block;background:#eff6ff;color:#122e5e;border:1px solid #dbeafe;border-radius:999px;padding:4px 12px;font-size:12.5px;font-weight:600;margin:0 6px 6px 0}.bdp-check{list-style:none;padding:0;margin:10px 0}.bdp-check li{padding:5px 0 5px 26px;position:relative;color:#334155}.bdp-check li:before{content:"✓";position:absolute;left:0;color:#16a34a;font-weight:700}.bdp-stat{text-align:center;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 4px}.bdp-stat b{display:block;font-size:20px;color:#122e5e}.bdp-stat span{font-size:11.5px;color:#64748b}</style>';
		echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;max-width:1000px;margin-top:16px;align-items:stretch;">';
		// Support card
		echo '<div class="bdp-card" style="background:linear-gradient(135deg,#122e5e,#1d4ed8);color:#fff;">';
		echo '<h2 style="color:#fff;"><span class="dashicons dashicons-format-chat" style="font-size:22px;width:22px;height:22px;"></span>' . esc_html__( 'সাপোর্ট দরকার?', 'bd-cod-suite' ) . '</h2>';
		echo '<p style="color:#dbeafe;line-height:1.6;">' . esc_html__( 'সেটআপ, কাস্টমাইজেশন বা কোনো সমস্যায় সরাসরি যোগাযোগ করুন — বাংলায় সাপোর্ট পাবেন।', 'bd-cod-suite' ) . '</p>';
		echo '<p><a class="button" style="background:#25d366;border-color:#25d366;color:#fff;font-weight:700;padding:6px 18px;border-radius:8px;" target="_blank" rel="noopener" href="https://wa.me/8801306968286?text=' . rawurlencode( 'আসসালামু আলাইকুম, BD Plugins নিয়ে সাপোর্ট দরকার।' ) . '">💬 ' . esc_html__( 'WhatsApp-এ মেসেজ করুন', 'bd-cod-suite' ) . '</a></p>';
		echo '<p style="color:#dbeafe;margin:0;">✉ ' . esc_html__( 'ইমেইল:', 'bd-cod-suite' ) . ' <a style="color:#fff;font-weight:600;" href="mailto:rabbyislam.tech@gmail.com">rabbyislam.tech@gmail.com</a></p>';
		echo '<p style="color:#bfdbfe;font-size:12.5px;margin-top:12px;">' . esc_html__( 'সাধারণত একই দিনে উত্তর পাবেন (সকাল ৯টা – রাত ১০টা)।', 'bd-cod-suite' ) . '</p>';
		echo '</div>';
		// Services card
		echo '<div class="bdp-card" style="background:#fff;border:1px solid #e2e8f0;">';
		echo '<h2 style="color:#122e5e;"><span class="dashicons dashicons-admin-site" style="font-size:22px;width:22px;height:22px;color:#16a34a;"></span>' . esc_html__( 'আমাদের সার্ভিস', 'bd-cod-suite' ) . '</h2>';
		echo '<p style="color:#475569;line-height:1.6;">' . esc_html__( 'Faridpur Web Host — ওয়েবসাইট ডিজাইন ও ডেভেলপমেন্ট, WooCommerce স্টোর, হোস্টিং ও মাসিক মেইনটেন্যান্স।', 'bd-cod-suite' ) . '</p>';
		echo '<ul class="bdp-check">';
		echo '<li>' . esc_html__( 'ব্যবসায়িক ওয়েবসাইট ও অনলাইন শপ তৈরি', 'bd-cod-suite' ) . '</li>';
		echo '<li>' . esc_html__( 'হোস্টিং: ৳১,৫৯৯/বছর থেকে (ফ্রি SSL ও মাইগ্রেশন)', 'bd-cod-suite' ) . '</li>';
		echo '<li>' . esc_html__( 'মেইনটেন্যান্স ও স্পিড অপ্টিমাইজেশন', 'bd-cod-suite' ) . '</li>';
		echo '</ul>';
		echo '<p style="margin:12px 0 0;"><a class="button button-primary" style="border-radius:8px;padding:4px 16px;" target="_blank" rel="noopener" href="https://smrabby.com/services/">' . esc_html__( 'সার্ভিস ও প্রাইস দেখুন', 'bd-cod-suite' ) . '</a> <a class="button" style="border-radius:8px;padding:4px 16px;" target="_blank" rel="noopener" href="https://faridpurwebhost.com">Faridpur Web Host</a></p>';
		echo '</div>';
		// About / stats card
		echo '<div class="bdp-card" style="background:#fff;border:1px solid #e2e8f0;">';
		echo '<div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;"><div style="width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#122e5e,#16a34a);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:19px;">RI</div><div><h2 style="color:#122e5e;margin:0;">Md. Rabby Islam</h2><span style="color:#64748b;font-size:12.5px;">' . esc_html__( 'ওয়েব ডেভেলপার ও উদ্যোক্তা, ফরিদপুর', 'bd-cod-suite' ) . '</span></div></div>';
		echo '<p style="color:#475569;line-height:1.6;">' . esc_html__( 'বাংলাদেশি ছোট ব্যবসা ও অনলাইন শপের জন্য ব্যবহারিক টুল তৈরি করেন।', 'bd-cod-suite' ) . '</p>';
		echo '<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin:12px 0;">';
		echo '<div class="bdp-stat"><b>৭+</b><span>' . esc_html__( 'বছরের অভিজ্ঞতা', 'bd-cod-suite' ) . '</span></div>';
		echo '<div class="bdp-stat"><b>২৫০+</b><span>' . esc_html__( 'প্রজেক্ট', 'bd-cod-suite' ) . '</span></div>';
		echo '<div class="bdp-stat"><b>১২০+</b><span>' . esc_html__( 'ক্লায়েন্ট', 'bd-cod-suite' ) . '</span></div>';
		echo '</div>';
		echo '<p><span class="bdp-chip">🛡 ' . esc_html__( 'ব্লক হওয়া অর্ডার:', 'bd-cod-suite' ) . ' ' . esc_html( $blocked ) . '</span></p>';
		echo '<p style="margin:6px 0 0;"><a class="button" style="border-radius:8px;padding:4px 16px;" target="_blank" rel="noopener" href="https://smrabby.com">' . esc_html__( 'smrabby.com দেখুন', 'bd-cod-suite' ) . '</a></p>';
		echo '</div>';
		echo '</div>';
		echo '<p style="color:#94a3b8;margin-top:18px;">BD Plugins © ' . esc_html( gmdate( 'Y' ) ) . ' Md. Rabby Islam · <a href="https://smrabby.com" target="_blank" rel="noopener">smrabby.com</a></p>';
		echo '</div>';
	}
}

add_action( 'admin_menu', function () {
	bdplugins_register_parent_menu();
	add_submenu_page(
		'bd-cod-suite',
		__( 'BD COD Suite', 'bd-cod-suite' ),
		__( 'BD COD Suite', 'bd-cod-suite' ),
		'manage_woocommerce',
		'bd-cod-suite',
		'bdcs_settings_page'
	);
	add_submenu_page(
		'bd-cod-suite',
		__( 'ব্লক লগ', 'bd-cod-suite' ),
		__( '↳ ব্লক লগ', 'bd-cod-suite' ),
		'manage_woocommerce',
		'bd-cod-suite-block-log',
		'bdcs_block_log_page'
	);
} );

add_action( 'admin_init', function () {
	register_setting( 'bdcs', 'bdcs_settings', 'bdcs_sanitize_settings' );
} );

function bdcs_sanitize_settings( $input ) {
	$out = bdcs_settings();
	$out['inside_dhaka']     = isset( $input['inside_dhaka'] ) ? (float) $input['inside_dhaka'] : $out['inside_dhaka'];
	$out['outside_dhaka']    = isset( $input['outside_dhaka'] ) ? (float) $input['outside_dhaka'] : $out['outside_dhaka'];
	$list = array();
	if ( isset( $input['district_rows'] ) && is_array( $input['district_rows'] ) ) {
		$valid = bdcs_districts();
		$bn_map = array_flip( bdcs_districts_bn() );
		foreach ( $input['district_rows'] as $row ) {
			$d = isset( $row['district'] ) ? sanitize_text_field( $row['district'] ) : '';
			if ( isset( $bn_map[ $d ] ) ) {
				$d = $bn_map[ $d ];
			}
			$c = isset( $row['charge'] ) ? (float) $row['charge'] : 0;
			if ( in_array( $d, $valid, true ) && $c >= 0 ) {
				$list[ $d ] = $c;
			}
		}
	}
	if ( empty( $list ) && ! empty( $input['district_charges_list'] ) && is_array( $input['district_charges_list'] ) ) {
		$valid = bdcs_districts();
		foreach ( $input['district_charges_list'] as $d => $c ) {
			$d = sanitize_text_field( (string) $d );
			if ( in_array( $d, $valid, true ) ) {
				$list[ $d ] = (float) $c;
			}
		}
	}
	$out['district_charges_list'] = $list;
	$lines = array();
	foreach ( $list as $d => $c ) {
		$lines[] = $d . '=' . $c;
	}
	$out['district_charges'] = implode( "\n", $lines );
	$out['max_per_day']      = isset( $input['max_per_day'] ) ? absint( $input['max_per_day'] ) : 3;
	$out['blacklist']        = isset( $input['blacklist'] ) ? sanitize_textarea_field( $input['blacklist'] ) : '';
	$out['require_trxid']    = ! empty( $input['require_trxid'] ) ? 'yes' : 'no';
	$out['advance_enabled']  = ! empty( $input['advance_enabled'] ) ? 'yes' : 'no';
	$out['advance_type']     = isset( $input['advance_type'] ) && 'fixed' === $input['advance_type'] ? 'fixed' : 'delivery';
	$out['advance_fixed']    = isset( $input['advance_fixed'] ) ? max( 0, (float) $input['advance_fixed'] ) : 0;
	$out['whitelist_repeat'] = ! empty( $input['whitelist_repeat'] ) ? 'yes' : 'no';
	$out['steadfast_key']    = isset( $input['steadfast_key'] ) ? sanitize_text_field( $input['steadfast_key'] ) : '';
	$out['steadfast_secret'] = isset( $input['steadfast_secret'] ) ? sanitize_text_field( $input['steadfast_secret'] ) : '';
	$out['min_success']      = isset( $input['min_success'] ) ? absint( $input['min_success'] ) : 0;
	$out['otp_enabled']      = ! empty( $input['otp_enabled'] ) ? 'yes' : 'no';
	$out['sms_api_url']      = isset( $input['sms_api_url'] ) ? esc_url_raw( $input['sms_api_url'] ) : '';
	$out['sms_api_key']      = isset( $input['sms_api_key'] ) ? sanitize_text_field( $input['sms_api_key'] ) : '';
	$out['whatsapp_number']  = isset( $input['whatsapp_number'] ) ? sanitize_text_field( $input['whatsapp_number'] ) : '';
	return $out;
}

function bdcs_settings_page() {
	$s = bdcs_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'BD COD Suite সেটিংস', 'bd-cod-suite' ); ?></h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'bdcs' ); ?>
			<table class="form-table">
				<tr><th><?php esc_html_e( 'ঢাকার ভিতরে চার্জ (৳)', 'bd-cod-suite' ); ?></th>
					<td><input type="number" step="1" name="bdcs_settings[inside_dhaka]" value="<?php echo esc_attr( $s['inside_dhaka'] ); ?>"></td></tr>
				<tr><th><?php esc_html_e( 'ঢাকার বাইরে চার্জ (৳)', 'bd-cod-suite' ); ?></th>
					<td><input type="number" step="1" name="bdcs_settings[outside_dhaka]" value="<?php echo esc_attr( $s['outside_dhaka'] ); ?>"></td></tr>
				<tr><th><?php esc_html_e( 'জেলাভিত্তিক চার্জ (ঐচ্ছিক)', 'bd-cod-suite' ); ?></th>
					<td>
					<?php $bdcs_map = bdcs_district_charge_map(); ?>
					<style>
					#bdcs-district-table th,#bdcs-district-table td{padding:12px 14px;vertical-align:middle}
					#bdcs-district-table .bdcs-charge-input{width:120px}
					.bdcs-combo{position:relative;max-width:340px}
					.bdcs-combo input{width:100%;padding-right:28px}
					.bdcs-combo:after{content:"▾";position:absolute;right:10px;top:50%;transform:translateY(-50%);color:#64748b;pointer-events:none}
					.bdcs-combo-list{position:absolute;z-index:999;left:0;right:0;top:calc(100% + 4px);background:#fff;border:1px solid #cbd5e1;border-radius:8px;box-shadow:0 10px 28px rgba(15,23,42,.16);max-height:240px;overflow:auto;display:none}
					.bdcs-combo-list.open{display:block}
					.bdcs-combo-item{padding:8px 12px;cursor:pointer;font-size:14px}
					.bdcs-combo-item:hover,.bdcs-combo-item.active{background:#eff6ff}
					.bdcs-combo-empty{padding:10px 12px;color:#94a3b8;font-size:13px}
					</style>
					<table class="widefat striped" id="bdcs-district-table" style="max-width:640px">
						<thead><tr>
							<th><?php esc_html_e( 'জেলা (খুঁজে নির্বাচন করুন)', 'bd-cod-suite' ); ?></th>
							<th style="width:140px"><?php esc_html_e( 'চার্জ (৳)', 'bd-cod-suite' ); ?></th>
							<th style="width:170px"><?php esc_html_e( 'অ্যাকশন', 'bd-cod-suite' ); ?></th>
						</tr></thead>
						<tbody id="bdcs-district-rows">
						<?php $bdcs_i = 0; foreach ( $bdcs_map as $bdcs_d => $bdcs_c ) : ?>
							<tr class="bdcs-district-row">
								<td><div class="bdcs-combo"><input type="text" class="bdcs-district-input" name="bdcs_settings[district_rows][<?php echo (int) $bdcs_i; ?>][district]" value="<?php echo esc_attr( $bdcs_d ); ?>" readonly autocomplete="off"><div class="bdcs-combo-list"></div></div></td>
								<td><input type="number" step="1" min="0" class="bdcs-charge-input" name="bdcs_settings[district_rows][<?php echo (int) $bdcs_i; ?>][charge]" value="<?php echo esc_attr( $bdcs_c ); ?>" readonly></td>
								<td>
									<button type="button" class="button bdcs-edit-btn"><?php esc_html_e( 'Edit', 'bd-cod-suite' ); ?></button>
									<button type="button" class="button bdcs-delete-btn"><?php esc_html_e( 'Delete', 'bd-cod-suite' ); ?></button>
								</td>
							</tr>
						<?php $bdcs_i++; endforeach; ?>
						</tbody>
					</table>
					<p><button type="button" class="button button-secondary" id="bdcs-add-district">+ <?php esc_html_e( 'জেলা যোগ করুন', 'bd-cod-suite' ); ?></button></p>
					<p class="description"><?php esc_html_e( 'জেলার নাম টাইপ করে খুঁজুন, চার্জ বসান। Edit চাপলে সারি সম্পাদনা করা যাবে, Delete চাপলে মুছে যাবে। তালিকায় না থাকা জেলায় ঢাকার বাইরের চার্জ প্রযোজ্য হবে।', 'bd-cod-suite' ); ?></p>
					<script>
					(function(){
						var DISTRICTS=<?php echo wp_json_encode( bdcs_districts() ); ?>;
						var DISTRICTS_BN=<?php echo wp_json_encode( bdcs_districts_bn() ); ?>;
						var tbody=document.getElementById('bdcs-district-rows');
						var idx=<?php echo (int) $bdcs_i; ?>;
						function comboHtml(i,val,ro){
							return '<div class="bdcs-combo"><input type="text" class="bdcs-district-input" name="bdcs_settings[district_rows]['+i+'][district]" value="'+(val||'')+'" '+(ro?'readonly':'')+' autocomplete="off" placeholder="<?php echo esc_js( __( 'জেলা খুঁজুন…', 'bd-cod-suite' ) ); ?>"><div class="bdcs-combo-list"></div></div>';
						}
						function rowHtml(i){
							return '<td>'+comboHtml(i,'',false)+'</td>'+
							'<td><input type="number" step="1" min="0" class="bdcs-charge-input" name="bdcs_settings[district_rows]['+i+'][charge]" value=""></td>'+
							'<td><button type="button" class="button bdcs-edit-btn"><?php echo esc_js( __( 'Edit', 'bd-cod-suite' ) ); ?></button> <button type="button" class="button bdcs-delete-btn"><?php echo esc_js( __( 'Delete', 'bd-cod-suite' ) ); ?></button></td>';
						}
						function closeAll(except){ tbody.querySelectorAll('.bdcs-combo-list').forEach(function(l){ if(l!==except) l.classList.remove('open'); }); }
						function renderList(input){
							var list=input.parentNode.querySelector('.bdcs-combo-list');
							var q=input.value.trim().toLowerCase();
							var hits=DISTRICTS.filter(function(d){ var bn=DISTRICTS_BN[d]||''; return d.toLowerCase().indexOf(q)>-1 || bn.indexOf(q)>-1; });
							list.innerHTML = hits.length ? hits.map(function(d){ var bn=DISTRICTS_BN[d]||''; return '<div class="bdcs-combo-item" data-v="'+d.replace(/"/g,'&quot;')+'">'+d+(bn?' <span style="color:#64748b">('+bn+')</span>':'')+'</div>'; }).join('') : '<div class="bdcs-combo-empty"><?php echo esc_js( __( 'কোনো জেলা মেলেনি', 'bd-cod-suite' ) ); ?></div>';
							list.classList.add('open'); closeAll(list);
						}
						tbody.addEventListener('focusin',function(e){ if(e.target.classList.contains('bdcs-district-input') && !e.target.readOnly) renderList(e.target); });
						tbody.addEventListener('input',function(e){ if(e.target.classList.contains('bdcs-district-input')) renderList(e.target); });
						tbody.addEventListener('mousedown',function(e){
							if(e.target.classList.contains('bdcs-combo-item')){
								var combo=e.target.closest('.bdcs-combo'); var inp=combo.querySelector('input');
								inp.value=e.target.getAttribute('data-v'); combo.querySelector('.bdcs-combo-list').classList.remove('open');
								var tr=e.target.closest('tr'); var ch=tr.querySelector('.bdcs-charge-input'); if(ch) ch.focus();
							}
						});
						document.addEventListener('click',function(e){ if(!e.target.closest('.bdcs-combo')) closeAll(null); });
						document.getElementById('bdcs-add-district').addEventListener('click',function(){
							var tr=document.createElement('tr'); tr.className='bdcs-district-row'; tr.innerHTML=rowHtml(idx++);
							tbody.appendChild(tr); tr.querySelector('.bdcs-district-input').focus();
						});
						tbody.addEventListener('click',function(e){
							var tr=e.target.closest('tr'); if(!tr) return;
							if(e.target.classList.contains('bdcs-delete-btn')){ tr.remove(); }
							if(e.target.classList.contains('bdcs-edit-btn')){
								tr.querySelectorAll('input').forEach(function(inp){ inp.removeAttribute('readonly'); });
								tr.querySelector('.bdcs-district-input').focus();
							}
						});
					})();
					</script>
					</td></tr>
				<tr><th><?php esc_html_e( 'দিনে সর্বোচ্চ অর্ডার (এক নম্বর থেকে)', 'bd-cod-suite' ); ?></th>
					<td><input type="number" name="bdcs_settings[max_per_day]" value="<?php echo esc_attr( $s['max_per_day'] ); ?>">
					<p class="description"><?php esc_html_e( '0 = সীমা নেই', 'bd-cod-suite' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'ব্ল্যাকলিস্ট নম্বর', 'bd-cod-suite' ); ?></th>
					<td><textarea name="bdcs_settings[blacklist]" rows="4" cols="40"><?php echo esc_textarea( $s['blacklist'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'প্রতি লাইনে একটি নম্বর', 'bd-cod-suite' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'COD-তে অগ্রিম চার্জের TrxID বাধ্যতামূলক', 'bd-cod-suite' ); ?></th>
					<td><label><input type="checkbox" name="bdcs_settings[require_trxid]" value="1" <?php checked( $s['require_trxid'], 'yes' ); ?>> <?php esc_html_e( 'চালু', 'bd-cod-suite' ); ?></label></td></tr>
				<tr><th><?php esc_html_e( 'অগ্রিম পেমেন্ট (Partial Advance)', 'bd-cod-suite' ); ?></th>
					<td><label><input type="checkbox" name="bdcs_settings[advance_enabled]" value="1" <?php checked( $s['advance_enabled'], 'yes' ); ?>> <?php esc_html_e( 'চালু — COD অর্ডারে অগ্রিম নিন, বাকি ডেলিভারিতে', 'bd-cod-suite' ); ?></label>
					<p><select name="bdcs_settings[advance_type]"><option value="delivery" <?php selected( $s['advance_type'], 'delivery' ); ?>><?php esc_html_e( 'ডেলিভারি চার্জের সমান', 'bd-cod-suite' ); ?></option><option value="fixed" <?php selected( $s['advance_type'], 'fixed' ); ?>><?php esc_html_e( 'নির্দিষ্ট পরিমাণ', 'bd-cod-suite' ); ?></option></select>
					<input type="number" min="0" step="1" name="bdcs_settings[advance_fixed]" value="<?php echo esc_attr( $s['advance_fixed'] ); ?>" style="width:110px"> <?php esc_html_e( 'টাকা (নির্দিষ্ট হলে)', 'bd-cod-suite' ); ?></p>
					<p class="description"><?php esc_html_e( 'অগ্রিম চালু থাকলে TrxID বাধ্যতামূলক হবে এবং অর্ডারে অগ্রিম ও বাকি পরিমাণ দেখাবে।', 'bd-cod-suite' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'রিপিট কাস্টমারের জন্য TrxID ছাড়', 'bd-cod-suite' ); ?></th>
					<td><label><input type="checkbox" name="bdcs_settings[whitelist_repeat]" value="1" <?php checked( $s['whitelist_repeat'], 'yes' ); ?>> <?php esc_html_e( 'আগে সফল ডেলিভারি পেলে ছাড়', 'bd-cod-suite' ); ?></label></td></tr>
				<tr><th><?php esc_html_e( 'Steadfast API Key', 'bd-cod-suite' ); ?></th>
					<td><input type="text" name="bdcs_settings[steadfast_key]" value="<?php echo esc_attr( $s['steadfast_key'] ); ?>" class="regular-text"></td></tr>
				<tr><th><?php esc_html_e( 'Steadfast Secret Key', 'bd-cod-suite' ); ?></th>
					<td><input type="password" name="bdcs_settings[steadfast_secret]" value="<?php echo esc_attr( $s['steadfast_secret'] ); ?>" class="regular-text"></td></tr>
				<tr><th><?php esc_html_e( 'সর্বনিম্ন সাকসেস রেশিও (%)', 'bd-cod-suite' ); ?></th>
					<td><input type="number" name="bdcs_settings[min_success]" value="<?php echo esc_attr( $s['min_success'] ); ?>">
					<p class="description"><?php esc_html_e( 'এর কম হলে অর্ডার ব্লক। 0 = বন্ধ', 'bd-cod-suite' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'OTP যাচাই', 'bd-cod-suite' ); ?></th>
					<td><label><input type="checkbox" name="bdcs_settings[otp_enabled]" value="1" <?php checked( $s['otp_enabled'], 'yes' ); ?>> <?php esc_html_e( 'চালু (নিজের SMS API লাগবে)', 'bd-cod-suite' ); ?></label></td></tr>
				<tr><th><?php esc_html_e( 'SMS API URL', 'bd-cod-suite' ); ?></th>
					<td><input type="url" name="bdcs_settings[sms_api_url]" value="<?php echo esc_attr( $s['sms_api_url'] ); ?>" class="large-text">
					<p class="description"><?php esc_html_e( 'প্লেসহোল্ডার: {phone} {code} {key}', 'bd-cod-suite' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'SMS API Key', 'bd-cod-suite' ); ?></th>
					<td><input type="password" name="bdcs_settings[sms_api_key]" value="<?php echo esc_attr( $s['sms_api_key'] ); ?>" class="regular-text"></td></tr>
				<tr><th><?php esc_html_e( 'WhatsApp নম্বর (কনফার্মেশন)', 'bd-cod-suite' ); ?></th>
					<td><input type="text" name="bdcs_settings[whatsapp_number]" value="<?php echo esc_attr( $s['whatsapp_number'] ); ?>" placeholder="8801XXXXXXXXX"></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<?php bdcs_export_import_box(); ?>
		<p><a href="<?php echo esc_url( admin_url( 'admin.php?page=bd-cod-suite-block-log' ) ); ?>"><?php esc_html_e( 'ব্লক লগ দেখুন →', 'bd-cod-suite' ); ?></a></p>
	</div>
	<?php
}

function bdcs_block_log_page() {
	if ( isset( $_POST['bdcs_clear_log'] ) && check_admin_referer( 'bdcs_clear_log' ) ) {
		update_option( 'bdcs_block_log', array() );
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'ব্লক লগ মুছে ফেলা হয়েছে।', 'bd-cod-suite' ) . '</p></div>';
	}
	if ( isset( $_POST['bdcs_log_action'] ) && check_admin_referer( 'bdcs_log_action' ) ) {
		$idx    = isset( $_POST['bdcs_log_index'] ) ? absint( $_POST['bdcs_log_index'] ) : -1;
		$action = sanitize_text_field( wp_unslash( $_POST['bdcs_log_action'] ) );
		$log    = get_option( 'bdcs_block_log', array() );
		if ( isset( $log[ $idx ] ) ) {
			$row = $log[ $idx ];
			if ( 'unblock' === $action ) {
				$u = bdcs_unblocked();
				if ( ! empty( $row['phone'] ) && ! in_array( $row['phone'], $u['phones'], true ) ) {
					$u['phones'][] = $row['phone'];
				}
				if ( ! empty( $row['email'] ) && ! in_array( strtolower( $row['email'] ), $u['emails'], true ) ) {
					$u['emails'][] = strtolower( $row['email'] );
				}
				update_option( 'bdcs_unblocked', $u );
				unset( $log[ $idx ] );
				update_option( 'bdcs_block_log', array_values( $log ) );
				echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'আনব্লক করা হয়েছে — এই নম্বর/ইমেইল থেকে এখন অর্ডার করা যাবে।', 'bd-cod-suite' ) . '</p></div>';
			} elseif ( 'delete' === $action ) {
				unset( $log[ $idx ] );
				update_option( 'bdcs_block_log', array_values( $log ) );
				echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'রেকর্ডটি মুছে ফেলা হয়েছে।', 'bd-cod-suite' ) . '</p></div>';
			}
		}
	}
	if ( isset( $_POST['bdcs_reblock'] ) && check_admin_referer( 'bdcs_reblock' ) ) {
		$type  = sanitize_text_field( wp_unslash( $_POST['bdcs_reblock_type'] ) );
		$value = sanitize_text_field( wp_unslash( $_POST['bdcs_reblock'] ) );
		$u     = bdcs_unblocked();
		if ( 'phone' === $type ) {
			$u['phones'] = array_values( array_diff( $u['phones'], array( $value ) ) );
		} else {
			$u['emails'] = array_values( array_diff( $u['emails'], array( $value ) ) );
		}
		update_option( 'bdcs_unblocked', $u );
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'আবার ব্লক তালিকায় ফেরত পাঠানো হয়েছে।', 'bd-cod-suite' ) . '</p></div>';
	}
	$log       = get_option( 'bdcs_block_log', array() );
	$unblocked = bdcs_unblocked();
	$csv_url   = wp_nonce_url( admin_url( 'admin-post.php?action=bdcs_download_log_csv' ), 'bdcs_csv' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'ব্লক লগ', 'bd-cod-suite' ); ?></h1>
		<p><?php esc_html_e( 'যেসব অর্ডার ব্লক হয়েছে (ব্ল্যাকলিস্ট, দিনের সীমা, কম সাকসেস রেশিও) তার সর্বশেষ ১০০টি রেকর্ড। আনব্লক করলে ওই নম্বর/ইমেইল থেকে আবার অর্ডার করা যাবে।', 'bd-cod-suite' ); ?></p>
		<p><a class="button button-primary" href="<?php echo esc_url( $csv_url ); ?>"><?php esc_html_e( 'CSV ডাউনলোড করুন', 'bd-cod-suite' ); ?></a></p>
		<?php if ( empty( $log ) ) : ?>
			<p><?php esc_html_e( 'এখনো কোনো অর্ডার ব্লক হয়নি।', 'bd-cod-suite' ); ?></p>
		<?php else : ?>
		<table class="widefat striped" style="max-width:1000px">
			<thead><tr><th style="padding:12px 14px"><?php esc_html_e( 'সময়', 'bd-cod-suite' ); ?></th><th style="padding:12px 14px"><?php esc_html_e( 'নম্বর', 'bd-cod-suite' ); ?></th><th style="padding:12px 14px"><?php esc_html_e( 'ইমেইল', 'bd-cod-suite' ); ?></th><th style="padding:12px 14px"><?php esc_html_e( 'কারণ', 'bd-cod-suite' ); ?></th><th style="padding:12px 14px"><?php esc_html_e( 'অ্যাকশন', 'bd-cod-suite' ); ?></th></tr></thead>
			<tbody>
			<?php foreach ( $log as $i => $row ) : ?>
				<tr>
					<td style="padding:10px 14px"><?php echo esc_html( $row['time'] ); ?></td>
					<td style="padding:10px 14px"><?php echo esc_html( $row['phone'] ); ?></td>
					<td style="padding:10px 14px"><?php echo esc_html( isset( $row['email'] ) ? $row['email'] : '' ); ?></td>
					<td style="padding:10px 14px"><?php echo esc_html( $row['reason'] ); ?></td>
					<td style="padding:10px 14px">
						<form method="post" style="display:inline">
							<?php wp_nonce_field( 'bdcs_log_action' ); ?>
							<input type="hidden" name="bdcs_log_index" value="<?php echo (int) $i; ?>">
							<button type="submit" name="bdcs_log_action" value="unblock" class="button button-small"><?php esc_html_e( 'আনব্লক', 'bd-cod-suite' ); ?></button>
							<button type="submit" name="bdcs_log_action" value="delete" class="button button-small" onclick="return confirm('<?php echo esc_js( __( 'এই রেকর্ড মুছে ফেলবেন?', 'bd-cod-suite' ) ); ?>');"><?php esc_html_e( 'মুছুন', 'bd-cod-suite' ); ?></button>
						</form>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<form method="post" style="margin-top:16px" onsubmit="return confirm('<?php echo esc_js( __( 'সব ব্লক লগ মুছে ফেলবেন?', 'bd-cod-suite' ) ); ?>');">
			<?php wp_nonce_field( 'bdcs_clear_log' ); ?>
			<button type="submit" name="bdcs_clear_log" value="1" class="button"><?php esc_html_e( 'সব লগ মুছুন', 'bd-cod-suite' ); ?></button>
		</form>
		<?php endif; ?>
		<h2 style="margin-top:28px"><?php esc_html_e( 'আনব্লক করা নম্বর / ইমেইল', 'bd-cod-suite' ); ?></h2>
		<?php if ( empty( $unblocked['phones'] ) && empty( $unblocked['emails'] ) ) : ?>
			<p><?php esc_html_e( 'কোনো নম্বর বা ইমেইল আনব্লক করা নেই।', 'bd-cod-suite' ); ?></p>
		<?php else : ?>
		<table class="widefat striped" style="max-width:700px">
			<thead><tr><th style="padding:12px 14px"><?php esc_html_e( 'ধরন', 'bd-cod-suite' ); ?></th><th style="padding:12px 14px"><?php esc_html_e( 'নম্বর / ইমেইল', 'bd-cod-suite' ); ?></th><th style="padding:12px 14px"><?php esc_html_e( 'অ্যাকশন', 'bd-cod-suite' ); ?></th></tr></thead>
			<tbody>
			<?php foreach ( $unblocked['phones'] as $p ) : ?>
				<tr><td style="padding:10px 14px"><?php esc_html_e( 'নম্বর', 'bd-cod-suite' ); ?></td><td style="padding:10px 14px"><?php echo esc_html( $p ); ?></td>
				<td style="padding:10px 14px"><form method="post" style="display:inline"><?php wp_nonce_field( 'bdcs_reblock' ); ?><input type="hidden" name="bdcs_reblock_type" value="phone"><button type="submit" name="bdcs_reblock" value="<?php echo esc_attr( $p ); ?>" class="button button-small"><?php esc_html_e( 'আবার ব্লক করুন', 'bd-cod-suite' ); ?></button></form></td></tr>
			<?php endforeach; ?>
			<?php foreach ( $unblocked['emails'] as $e ) : ?>
				<tr><td style="padding:10px 14px"><?php esc_html_e( 'ইমেইল', 'bd-cod-suite' ); ?></td><td style="padding:10px 14px"><?php echo esc_html( $e ); ?></td>
				<td style="padding:10px 14px"><form method="post" style="display:inline"><?php wp_nonce_field( 'bdcs_reblock' ); ?><input type="hidden" name="bdcs_reblock_type" value="email"><button type="submit" name="bdcs_reblock" value="<?php echo esc_attr( $e ); ?>" class="button button-small"><?php esc_html_e( 'আবার ব্লক করুন', 'bd-cod-suite' ); ?></button></form></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php endif; ?>
	</div>
	<?php
}


function bdcs_csv_line( $fields ) {
	$line = array();
	foreach ( $fields as $f ) {
		$line[] = '"' . str_replace( '"', '""', (string) $f ) . '"';
	}
	return implode( ',', $line ) . "\r\n";
}

add_action( 'admin_post_bdcs_download_log_csv', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'bdcs_csv' ) ) {
		wp_die( esc_html__( 'অনুমতি নেই।', 'bd-cod-suite' ) );
	}
	$log = get_option( 'bdcs_block_log', array() );
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=bd-cod-suite-block-log-' . gmdate( 'Y-m-d' ) . '.csv' );
	$csv = "\xEF\xBB\xBF" . bdcs_csv_line( array( 'Time', 'Phone', 'Email', 'Reason' ) );
	foreach ( $log as $row ) {
		$csv .= bdcs_csv_line( array( $row['time'], $row['phone'], isset( $row['email'] ) ? $row['email'] : '', $row['reason'] ) );
	}
	echo $csv; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSV download body.
	exit;
} );

add_action( 'woocommerce_init', function () {
	if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		return;
	}
	foreach ( bdcs_custom_checkout_fields() as $cf ) {
		$type = in_array( $cf['type'], array( 'text', 'select', 'checkbox' ), true ) ? $cf['type'] : 'text';
		$args = array(
			'id'       => 'bd-cod-suite/custom-' . $cf['key'],
			'label'    => $cf['label'],
			'location' => 'order',
			'type'     => $type,
			'required' => ! empty( $cf['required'] ),
		);
		if ( 'select' === $type ) {
			$opts = array();
			foreach ( array_filter( array_map( 'trim', explode( ',', (string) $cf['options'] ) ) ) as $o ) {
				$opts[] = array( 'value' => $o, 'label' => $o );
			}
			$args['options'] = $opts;
		}
		woocommerce_register_additional_checkout_field( $args );
	}
	if ( bdcs_otp_active() ) {
		woocommerce_register_additional_checkout_field( array(
			'id'       => 'bd-cod-suite/otp',
			'label'    => __( 'OTP কোড (SMS-এ পাঠানো হয়েছে)', 'bd-cod-suite' ),
			'location' => 'order',
			'type'     => 'text',
			'required' => true,
		) );
	}
} );

add_action( 'woocommerce_store_api_checkout_update_order_from_request', function ( $order, $request ) {
	$additional = $request->get_param( 'additional_fields' );
	if ( ! is_array( $additional ) ) {
		return;
	}
	foreach ( bdcs_custom_checkout_fields() as $cf ) {
		$fid = 'bd-cod-suite/custom-' . $cf['key'];
		if ( isset( $additional[ $fid ] ) ) {
			$order->update_meta_data( '_bdcs_custom_' . $cf['key'], sanitize_text_field( $additional[ $fid ] ) );
		}
	}
}, 10, 2 );

add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	$adv = $order->get_meta( '_bdcs_advance_amount' );
	if ( '' !== $adv && null !== $adv ) {
		$due = $order->get_meta( '_bdcs_advance_due' );
		echo '<p style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 12px;"><strong>' . esc_html__( 'অগ্রিম পেমেন্ট (COD):', 'bd-cod-suite' ) . '</strong> ' . wp_kses_post( wc_price( (float) $adv ) ) . ' · <strong>' . esc_html__( 'ডেলিভারিতে বাকি:', 'bd-cod-suite' ) . '</strong> ' . wp_kses_post( wc_price( (float) $due ) ) . '</p>';
	}
} , 15 );

add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	$area  = $order->get_meta( '_billing_area' );
	$trxid = $order->get_meta( '_bdcs_trxid' );
	$ratio = $order->get_meta( '_bdcs_success_ratio' );
	echo '<p><strong>' . esc_html__( 'জেলা:', 'bd-cod-suite' ) . '</strong> ' . esc_html( $order->get_billing_state() );
	if ( $area ) {
		echo '<br><strong>' . esc_html__( 'উপজেলা/এলাকা:', 'bd-cod-suite' ) . '</strong> ' . esc_html( $area );
	}
	if ( $trxid ) {
		echo '<br><strong>' . esc_html__( 'অগ্রিম চার্জ TrxID:', 'bd-cod-suite' ) . '</strong> ' . esc_html( $trxid );
	}
	if ( '' !== $ratio && null !== $ratio ) {
		echo '<br><strong>' . esc_html__( 'কুরিয়ার সাকসেস রেশিও:', 'bd-cod-suite' ) . '</strong> ' . esc_html( $ratio ) . '%';
	}
	echo '</p>';
} );

/* ---------- Checkout Editor ---------- */

function bdcs_checkout_managed_fields() {
	return array(
		'billing_first_name' => __( 'নামের প্রথম অংশ', 'bd-cod-suite' ),
		'billing_last_name'  => __( 'নামের শেষ অংশ', 'bd-cod-suite' ),
		'billing_phone'      => __( 'মোবাইল নম্বর', 'bd-cod-suite' ),
		'billing_email'      => __( 'ইমেইল', 'bd-cod-suite' ),
		'billing_state'      => __( 'জেলা', 'bd-cod-suite' ),
		'billing_area'       => __( 'উপজেলা / এলাকা', 'bd-cod-suite' ),
		'billing_address_1'  => __( 'ঠিকানা', 'bd-cod-suite' ),
		'billing_address_2'  => __( 'ঠিকানা ২ (ঐচ্ছিক)', 'bd-cod-suite' ),
		'billing_company'    => __( 'কোম্পানি', 'bd-cod-suite' ),
		'billing_postcode'   => __( 'পোস্ট কোড', 'bd-cod-suite' ),
		'billing_country'    => __( 'দেশ', 'bd-cod-suite' ),
		'order_comments'     => __( 'অর্ডার নোট', 'bd-cod-suite' ),
	);
}

function bdcs_checkout_config() {
	$cfg = get_option( 'bdcs_checkout_fields', array() );
	return is_array( $cfg ) ? $cfg : array();
}

add_filter( 'woocommerce_states', function ( $states ) {
	if ( isset( $states['BD'] ) && is_array( $states['BD'] ) && function_exists( 'bdcs_districts_bn' ) ) {
		$bn = bdcs_districts_bn();
		$bn_reverse = array_flip( $bn );
		$bn_reverse['মুন্সিগঞ্জ'] = 'Munshiganj';
		$bn_reverse['রাঙামাটি'] = 'Rangamati';
		foreach ( $states['BD'] as $code => $name ) {
			$en = isset( $bn_reverse[ $name ] ) ? $bn_reverse[ $name ] : $name;
			if ( isset( $bn[ $en ] ) ) {
				$states['BD'][ $code ] = $en . ' (' . $bn[ $en ] . ')';
			}
		}
	}
	return $states;
}, 9999 );

function bdcs_custom_checkout_fields() {
	$list = get_option( 'bdcs_custom_fields', array() );
	return is_array( $list ) ? $list : array();
}

add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
	$cfg = bdcs_checkout_config();
	$sections = array( 'billing', 'order' );
	foreach ( $cfg as $key => $c ) {
		$section = ( 'order_comments' === $key ) ? 'order' : 'billing';
		if ( empty( $c['show'] ) ) {
			if ( 'billing_country' === $key ) {
				$fields['billing']['billing_country'] = array( 'type' => 'hidden', 'default' => 'BD', 'required' => false, 'priority' => 999 );
			} else {
				unset( $fields[ $section ][ $key ] );
			}
			continue;
		}
		if ( ! isset( $fields[ $section ][ $key ] ) ) {
			continue;
		}
		if ( ! empty( $c['label'] ) ) {
			$fields[ $section ][ $key ]['label'] = $c['label'];
		}
		$fields[ $section ][ $key ]['required'] = ! empty( $c['required'] );
		if ( isset( $c['order'] ) ) {
			$fields[ $section ][ $key ]['priority'] = 100 + ( (int) $c['order'] * 10 );
		}
		if ( isset( $c['width'] ) ) {
			$fields[ $section ][ $key ]['class'] = array( 'half' === $c['width'] ? 'form-row-first' : 'form-row-wide' );
		}
	}
	foreach ( bdcs_custom_checkout_fields() as $cf ) {
		if ( empty( $cf['key'] ) || empty( $cf['label'] ) ) {
			continue;
		}
		$field = array(
			'type'     => $cf['type'],
			'label'    => $cf['label'],
			'required' => ! empty( $cf['required'] ),
			'priority' => 500,
			'class'    => array( 'form-row-wide' ),
		);
		if ( 'select' === $cf['type'] ) {
			$opts = array( '' => __( 'নির্বাচন করুন', 'bd-cod-suite' ) );
			foreach ( array_filter( array_map( 'trim', explode( ',', (string) $cf['options'] ) ) ) as $o ) {
				$opts[ $o ] = $o;
			}
			$field['options'] = $opts;
		}
		if ( 'checkbox' === $cf['type'] ) {
			$field['label'] = $cf['label'];
		}
		$fields['billing'][ 'bdcs_custom_' . $cf['key'] ] = $field;
	}
	return $fields;
}, 9999 );

add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce checkout nonce already verified.
	foreach ( bdcs_custom_checkout_fields() as $cf ) {
		$key = 'bdcs_custom_' . $cf['key'];
		if ( isset( $_POST[ $key ] ) ) {
			$order->update_meta_data( '_' . $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	// phpcs:enable
} );

add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	foreach ( bdcs_custom_checkout_fields() as $cf ) {
		$val = $order->get_meta( '_bdcs_custom_' . $cf['key'] );
		if ( '' !== $val && null !== $val ) {
			echo '<p><strong>' . esc_html( $cf['label'] ) . ':</strong> ' . esc_html( $val ) . '</p>';
		}
	}
}, 20 );

add_action( 'admin_menu', function () {
	add_submenu_page(
		'bd-cod-suite',
		__( 'Checkout Editor', 'bd-cod-suite' ),
		__( '↳ Checkout Editor', 'bd-cod-suite' ),
		'manage_woocommerce',
		'bd-cod-suite-checkout-editor',
		'bdcs_checkout_editor_page'
	);
} );

function bdcs_checkout_editor_page() {
	if ( isset( $_POST['bdcs_ce_save'] ) && check_admin_referer( 'bdcs_ce' ) ) {
		$cfg = array();
		if ( isset( $_POST['bdcs_fields'] ) && is_array( $_POST['bdcs_fields'] ) ) {
			foreach ( wp_unslash( $_POST['bdcs_fields'] ) as $key => $row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
				$cfg[ sanitize_key( $key ) ] = array(
					'show'     => ! empty( $row['show'] ),
					'required' => ! empty( $row['required'] ),
					'label'    => isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '',
					'width'    => isset( $row['width'] ) && 'half' === $row['width'] ? 'half' : 'full',
					'order'    => isset( $row['order'] ) ? absint( $row['order'] ) : 0,
				);
			}
		}
		update_option( 'bdcs_checkout_fields', $cfg );
		$custom = array();
		if ( isset( $_POST['bdcs_custom'] ) && is_array( $_POST['bdcs_custom'] ) ) {
			foreach ( wp_unslash( $_POST['bdcs_custom'] ) as $row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
				$label = isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';
				if ( '' === $label ) {
					continue;
				}
				$custom[] = array(
					'key'      => sanitize_title( $label ),
					'label'    => $label,
					'type'     => isset( $row['type'] ) && in_array( $row['type'], array( 'text', 'select', 'textarea', 'checkbox' ), true ) ? $row['type'] : 'text',
					'options'  => isset( $row['options'] ) ? sanitize_text_field( $row['options'] ) : '',
					'required' => ! empty( $row['required'] ),
				);
			}
		}
		update_option( 'bdcs_custom_fields', $custom );
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Checkout সেটিংস সেভ হয়েছে — চেকআউট পেজে প্রয়োগ হয়েছে।', 'bd-cod-suite' ) . '</p></div>';
	}
	if ( isset( $_POST['bdcs_ce_preset'] ) && check_admin_referer( 'bdcs_ce' ) ) {
		$preset = sanitize_text_field( wp_unslash( $_POST['bdcs_ce_preset'] ) );
		if ( 'simple' === $preset ) {
			$hide = array( 'billing_last_name', 'billing_address_2', 'billing_company', 'billing_postcode', 'billing_country', 'order_comments' );
			$cfg  = array();
			$i    = 0;
			foreach ( bdcs_checkout_managed_fields() as $key => $label ) {
				$cfg[ $key ] = array(
					'show'     => ! in_array( $key, $hide, true ),
					'required' => 'billing_email' !== $key,
					'label'    => '',
					'width'    => 'full',
					'order'    => $i++,
				);
			}
			update_option( 'bdcs_checkout_fields', $cfg );
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'BD Simple Checkout প্রিসেট প্রয়োগ হয়েছে।', 'bd-cod-suite' ) . '</p></div>';
		} elseif ( 'reset' === $preset ) {
			delete_option( 'bdcs_checkout_fields' );
			delete_option( 'bdcs_custom_fields' );
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'ডিফল্ট চেকআউটে ফেরত পাঠানো হয়েছে।', 'bd-cod-suite' ) . '</p></div>';
		}
	}
	$cfg     = bdcs_checkout_config();
	$custom  = bdcs_custom_checkout_fields();
	$managed = bdcs_checkout_managed_fields();
	$rows    = array();
	$i       = 0;
	foreach ( $managed as $key => $label ) {
		$c = isset( $cfg[ $key ] ) ? $cfg[ $key ] : array( 'show' => true, 'required' => true, 'label' => '', 'width' => 'full', 'order' => $i );
		$rows[ $key ] = array( 'label' => $label, 'cfg' => $c );
		$i++;
	}
	uasort( $rows, function ( $a, $b ) { return (int) $a['cfg']['order'] <=> (int) $b['cfg']['order']; } );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Checkout Editor', 'bd-cod-suite' ); ?></h1>
		<p><?php esc_html_e( 'WooCommerce চেকআউট পেজের ফিল্ড সাজান: কোনটা দেখাবে, কোনটা বাধ্যতামূলক, লেবেল ও ক্রম — সব এখান থেকে।', 'bd-cod-suite' ); ?></p>
		<div class="notice notice-info inline"><p><?php esc_html_e( 'নোট: কাস্টম ফিল্ড ব্লক চেকআউটেও দেখায়। তবে ব্লক চেকআউটের মূল ফিল্ড (নাম, দেশ, পোস্ট কোড ইত্যাদি) WooCommerce-এর Checkout ব্লক সেটিংস থেকে নিয়ন্ত্রিত হয় — এই এডিটর ক্লাসিক চেকআউটে পুরোপুরি কাজ করে।', 'bd-cod-suite' ); ?></p></div>
		<form method="post" style="margin-bottom:14px;">
			<?php wp_nonce_field( 'bdcs_ce' ); ?>
			<button type="submit" name="bdcs_ce_preset" value="simple" class="button button-primary"><?php esc_html_e( 'BD Simple Checkout প্রিসেট', 'bd-cod-suite' ); ?></button>
			<button type="submit" name="bdcs_ce_preset" value="reset" class="button" onclick="return confirm('<?php echo esc_js( __( 'ডিফল্টে ফেরত যাবেন?', 'bd-cod-suite' ) ); ?>');"><?php esc_html_e( 'ডিফল্টে ফেরত যান', 'bd-cod-suite' ); ?></button>
		</form>
		<form method="post">
			<?php wp_nonce_field( 'bdcs_ce' ); ?>
			<table class="widefat striped" id="bdcs-ce-table" style="max-width:1000px">
				<thead><tr>
					<th style="padding:12px 14px"><?php esc_html_e( 'ফিল্ড', 'bd-cod-suite' ); ?></th>
					<th style="padding:12px 14px"><?php esc_html_e( 'দেখান', 'bd-cod-suite' ); ?></th>
					<th style="padding:12px 14px"><?php esc_html_e( 'বাধ্যতামূলক', 'bd-cod-suite' ); ?></th>
					<th style="padding:12px 14px"><?php esc_html_e( 'কাস্টম লেবেল (খালি = ডিফল্ট)', 'bd-cod-suite' ); ?></th>
					<th style="padding:12px 14px"><?php esc_html_e( 'প্রস্থ', 'bd-cod-suite' ); ?></th>
					<th style="padding:12px 14px"><?php esc_html_e( 'ক্রম', 'bd-cod-suite' ); ?></th>
				</tr></thead>
				<tbody>
				<?php $ord = 0; foreach ( $rows as $key => $r ) : $c = $r['cfg']; ?>
					<tr class="bdcs-ce-row">
						<td style="padding:10px 14px"><strong><?php echo esc_html( $r['label'] ); ?></strong><br><code><?php echo esc_html( $key ); ?></code></td>
						<td style="padding:10px 14px"><input type="checkbox" name="bdcs_fields[<?php echo esc_attr( $key ); ?>][show]" value="1" <?php checked( ! empty( $c['show'] ) ); ?>></td>
						<td style="padding:10px 14px"><input type="checkbox" name="bdcs_fields[<?php echo esc_attr( $key ); ?>][required]" value="1" <?php checked( ! empty( $c['required'] ) ); ?>></td>
						<td style="padding:10px 14px"><input type="text" name="bdcs_fields[<?php echo esc_attr( $key ); ?>][label]" value="<?php echo esc_attr( $c['label'] ); ?>" placeholder="<?php echo esc_attr( $r['label'] ); ?>"></td>
						<td style="padding:10px 14px"><select name="bdcs_fields[<?php echo esc_attr( $key ); ?>][width]"><option value="full" <?php selected( $c['width'], 'full' ); ?>><?php esc_html_e( 'Full', 'bd-cod-suite' ); ?></option><option value="half" <?php selected( $c['width'], 'half' ); ?>><?php esc_html_e( 'Half', 'bd-cod-suite' ); ?></option></select></td>
						<td style="padding:10px 14px"><input type="hidden" class="bdcs-ce-order" name="bdcs_fields[<?php echo esc_attr( $key ); ?>][order]" value="<?php echo (int) $ord; ?>"><button type="button" class="button button-small bdcs-up">↑</button> <button type="button" class="button button-small bdcs-down">↓</button></td>
					</tr>
				<?php $ord++; endforeach; ?>
				</tbody>
			</table>
			<h2 style="margin-top:26px"><?php esc_html_e( 'কাস্টম ফিল্ড', 'bd-cod-suite' ); ?></h2>
			<div id="bdcs-custom-fields">
			<?php foreach ( $custom as $ci => $cf ) : ?>
				<div class="bdcs-custom-field" style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:14px;margin-bottom:12px;max-width:820px;">
					<p><label><?php esc_html_e( 'লেবেল', 'bd-cod-suite' ); ?> <input type="text" name="bdcs_custom[<?php echo (int) $ci; ?>][label]" value="<?php echo esc_attr( $cf['label'] ); ?>" class="regular-text"></label>
					<label><?php esc_html_e( 'ধরন', 'bd-cod-suite' ); ?> <select name="bdcs_custom[<?php echo (int) $ci; ?>][type]"><?php foreach ( array( 'text', 'select', 'textarea', 'checkbox' ) as $t ) : ?><option value="<?php echo esc_attr( $t ); ?>" <?php selected( $cf['type'], $t ); ?>><?php echo esc_html( $t ); ?></option><?php endforeach; ?></select></label></p>
					<p><label><?php esc_html_e( 'Dropdown অপশন (কমা দিয়ে, শুধু select-এর জন্য)', 'bd-cod-suite' ); ?> <input type="text" name="bdcs_custom[<?php echo (int) $ci; ?>][options]" value="<?php echo esc_attr( $cf['options'] ); ?>" class="regular-text"></label>
					<label><input type="checkbox" name="bdcs_custom[<?php echo (int) $ci; ?>][required]" value="1" <?php checked( ! empty( $cf['required'] ) ); ?>> <?php esc_html_e( 'বাধ্যতামূলক', 'bd-cod-suite' ); ?></label></p>
					<p style="margin:0;"><button type="button" class="button bdcs-cf-delete"><?php esc_html_e( 'Delete', 'bd-cod-suite' ); ?></button></p>
				</div>
			<?php endforeach; ?>
			</div>
			<p><button type="button" class="button button-secondary" id="bdcs-add-field">+ <?php esc_html_e( 'কাস্টম ফিল্ড যোগ করুন', 'bd-cod-suite' ); ?></button></p>
			<?php submit_button( __( 'সেভ করুন', 'bd-cod-suite' ), 'primary', 'bdcs_ce_save' ); ?>
		</form>
	</div>
	<script>
	(function(){
		var tbody=document.querySelector('#bdcs-ce-table tbody');
		function renumber(){ tbody.querySelectorAll('.bdcs-ce-order').forEach(function(inp,i){ inp.value=i; }); }
		tbody.addEventListener('click',function(e){
			var tr=e.target.closest('tr'); if(!tr) return;
			if(e.target.classList.contains('bdcs-up') && tr.previousElementSibling){ tbody.insertBefore(tr,tr.previousElementSibling); renumber(); }
			if(e.target.classList.contains('bdcs-down') && tr.nextElementSibling){ tbody.insertBefore(tr.nextElementSibling,tr); renumber(); }
		});
		var wrap=document.getElementById('bdcs-custom-fields');
		var idx=<?php echo (int) count( $custom ); ?>;
		document.getElementById('bdcs-add-field').addEventListener('click',function(){
			var d=document.createElement('div'); d.className='bdcs-custom-field';
			d.style.cssText='background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:14px;margin-bottom:12px;max-width:820px;';
			d.innerHTML='<p><label><?php echo esc_js( __( 'লেবেল', 'bd-cod-suite' ) ); ?> <input type="text" name="bdcs_custom['+idx+'][label]" class="regular-text" placeholder="<?php echo esc_js( __( 'যেমন: ডেলিভারির সময়', 'bd-cod-suite' ) ); ?>"></label> <label><?php echo esc_js( __( 'ধরন', 'bd-cod-suite' ) ); ?> <select name="bdcs_custom['+idx+'][type]"><option value="text">text</option><option value="select">select</option><option value="textarea">textarea</option><option value="checkbox">checkbox</option></select></label></p><p><label><?php echo esc_js( __( 'Dropdown অপশন (কমা দিয়ে)', 'bd-cod-suite' ) ); ?> <input type="text" name="bdcs_custom['+idx+'][options]" class="regular-text"></label> <label><input type="checkbox" name="bdcs_custom['+idx+'][required]" value="1"> <?php echo esc_js( __( 'বাধ্যতামূলক', 'bd-cod-suite' ) ); ?></label></p><p style="margin:0;"><button type="button" class="button bdcs-cf-delete">Delete</button></p>';
			idx++; wrap.appendChild(d); d.querySelector('input[type=text]').focus();
		});
		wrap.addEventListener('click',function(e){ if(e.target.classList.contains('bdcs-cf-delete')) e.target.closest('.bdcs-custom-field').remove(); });
	})();
	</script>
	<?php
}

/* ---------- EN/BN language toggle ---------- */
function bdcs_en_map() {
	return array(
		'Activate করুন' => 'Activate',
		'Active' => 'Active',
		'BD COD Delivery' => 'BD COD Delivery',
		'BD COD Suite' => 'BD COD Suite',
		'BD Plugins' => 'BD Plugins',
		'BD Simple Checkout প্রিসেট প্রয়োগ হয়েছে।' => 'BD Simple Checkout preset applied.',
		'COD অর্ডার সুরক্ষা, জেলাভিত্তিক ডেলিভারি চার্জ, ফেক অর্ডার ব্লক।' => 'COD order protection, district delivery charges, fake-order blocking.',
		'COD অর্ডারের জন্য অগ্রিম পেমেন্ট:' => 'Advance payment for COD order:',
		'COD অর্ডারের জন্য ডেলিভারি চার্জ অগ্রিম পাঠিয়ে TrxID দিন।' => 'Please send the delivery charge in advance and provide the TrxID for COD orders.',
		'Checkout Editor' => 'Checkout Editor',
		'Checkout সেটিংস সেভ হয়েছে — চেকআউট পেজে প্রয়োগ হয়েছে।' => 'Checkout settings saved and applied.',
		'Delete' => 'Delete',
		'Dropdown অপশন (কমা দিয়ে)' => 'Dropdown options (comma separated)',
		'Edit' => 'Edit',
		'Faridpur Web Host — ওয়েবসাইট ডিজাইন ও ডেভেলপমেন্ট, WooCommerce স্টোর, হোস্টিং ও মাসিক মেইনটেন্যান্স।' => 'Faridpur Web Host — website design & development, WooCommerce stores, hosting and monthly maintenance.',
		'Install করুন' => 'Install',
		'Installed, Inactive' => 'Installed, Inactive',
		'Not installed' => 'Not installed',
		'OTP কোড (SMS-এ পাঠানো হয়েছে)' => 'OTP code (sent by SMS)',
		'OTP কোড সঠিক নয়। SMS-এ পাঠানো কোডটি দিন।' => 'Incorrect OTP code. Enter the code sent by SMS.',
		'OTP চালু আছে কিন্তু SMS API সেট করা নেই — OTP যাচাই বন্ধ রাখা হয়েছে যাতে অর্ডার আটকে না যায়। SMS API URL ও Key দিন, অথবা OTP বন্ধ করুন।' => 'OTP is enabled but the SMS API is not configured — OTP verification is paused so orders are not blocked. Add the SMS API URL and Key, or turn OTP off.',
		'OTP পাঠানো হয়েছে।' => 'OTP sent.',
		'Overview' => 'Overview',
		'WhatsApp-এ অর্ডার কনফার্ম করুন' => 'Confirm order on WhatsApp',
		'WhatsApp-এ মেসেজ করুন' => 'Message on WhatsApp',
		'bKash ও Nagad Send Money পেমেন্ট, TrxID যাচাই।' => 'bKash & Nagad Send Money payments with TrxID verification.',
		'smrabby.com দেখুন' => 'Visit smrabby.com',
		'অগ্রিম চার্জ TrxID:' => 'Advance charge TrxID:',
		'অগ্রিম ডেলিভারি চার্জের TrxID (COD অর্ডারের জন্য)' => 'Advance delivery charge TrxID (for COD orders)',
		'অগ্রিম ডেলিভারি চার্জের TrxID (COD)' => 'Advance delivery charge TrxID (COD)',
		'অগ্রিম পেমেন্ট (COD):' => 'Advance payment (COD):',
		'অগ্রিম পেমেন্ট (Partial Advance)' => 'Advance payment (Partial Advance)',
		'অগ্রিম পেমেন্ট:' => 'Advance payment:',
		'অনুমতি নেই।' => 'Permission denied.',
		'অর্ডার নোট' => 'Order notes',
		'অ্যাকশন' => 'Action',
		'আগে সফল ডেলিভারি পেলে ছাড়' => 'Waive for customers with a successful delivery history',
		'আজ এই নম্বর থেকে সর্বোচ্চ অর্ডার করা হয়ে গেছে। আগামীকাল আবার চেষ্টা করুন।' => 'Maximum orders from this number reached today. Please try again tomorrow.',
		'আনব্লক' => 'Unblock',
		'আনব্লক করা নম্বর / ইমেইল' => 'Unblocked numbers / emails',
		'আনব্লক করা হয়েছে — এই নম্বর/ইমেইল থেকে এখন অর্ডার করা যাবে।' => 'Unblocked — orders from this number/email are allowed again.',
		'আবার ব্লক করুন' => 'Block again',
		'আবার ব্লক তালিকায় ফেরত পাঠানো হয়েছে।' => 'Moved back to the block list.',
		'আমাদের সার্ভিস' => 'Our services',
		'আমার অর্ডার নম্বর %s — অর্ডারটি কনফার্ম করতে চাই।' => 'My order number is %s — I would like to confirm my order.',
		'ইমেইল' => 'Email',
		'ইমেইল:' => 'Email:',
		'উপজেলা / এলাকা' => 'Upazila / Area',
		'উপজেলা / এলাকা (Upazila / Area)' => 'Upazila / Area',
		'উপজেলা/এলাকা:' => 'Upazila/Area:',
		'এই TrxID ইতিমধ্যে ব্যবহার করা হয়েছে। সঠিক TrxID দিন।' => 'This TrxID has already been used. Please enter a valid TrxID.',
		'এই রেকর্ড মুছে ফেলবেন?' => 'Delete this record?',
		'এখনো কোনো অর্ডার ব্লক হয়নি।' => 'No orders have been blocked yet.',
		'এর কম হলে অর্ডার ব্লক। 0 = বন্ধ' => 'Block orders below this. 0 = off',
		'ওয়েব ডেভেলপার ও উদ্যোক্তা, ফরিদপুর' => 'Web developer & entrepreneur, Faridpur',
		'কারণ' => 'Reason',
		'কাস্টম ফিল্ড' => 'Custom fields',
		'কাস্টম ফিল্ড যোগ করুন' => 'Add custom field',
		'কাস্টম লেবেল (খালি = ডিফল্ট)' => 'Custom label (empty = default)',
		'কুরিয়ার সাকসেস রেশিও:' => 'Courier success ratio:',
		'কোনো জেলা মেলেনি' => 'No district found',
		'কোনো নম্বর বা ইমেইল আনব্লক করা নেই।' => 'No numbers or emails are unblocked.',
		'কোম্পানি' => 'Company',
		'ক্রম' => 'Order',
		'ক্লায়েন্ট' => 'Clients',
		'চার্জ (৳)' => 'Charge (৳)',
		'চালু' => 'Enable',
		'চালু (নিজের SMS API লাগবে)' => 'Enable (requires your own SMS API)',
		'চালু — COD অর্ডারে অগ্রিম নিন, বাকি ডেলিভারিতে' => 'Enable — take an advance on COD orders, rest on delivery',
		'জেলা' => 'District',
		'জেলা (District)' => 'District',
		'জেলা (খুঁজে নির্বাচন করুন)' => 'District (search & select)',
		'জেলা খুঁজুন…' => 'Search district…',
		'জেলা নির্বাচন করুন' => 'Select district',
		'জেলা যোগ করুন' => 'Add district',
		'জেলা:' => 'District:',
		'জেলাভিত্তিক চার্জ (ঐচ্ছিক)' => 'District charges (optional)',
		'জেলার নাম টাইপ করে খুঁজুন, চার্জ বসান। Edit চাপলে সারি সম্পাদনা করা যাবে, Delete চাপলে মুছে যাবে। তালিকায় না থাকা জেলায় ঢাকার বাইরের চার্জ প্রযোজ্য হবে।' => 'Type a district name to search and set its charge. Edit changes a row, Delete removes it. Districts not listed use the outside-Dhaka charge.',
		'টাকা (নির্দিষ্ট হলে)' => 'Taka (if fixed)',
		'ঠিকানা' => 'Address',
		'ঠিকানা ২ (ঐচ্ছিক)' => 'Address 2 (optional)',
		'ডাউনলোড' => 'Download',
		'ডিফল্ট চেকআউটে ফেরত পাঠানো হয়েছে।' => 'Restored to the default checkout.',
		'ডিফল্টে ফেরত যান' => 'Reset to default',
		'ডিফল্টে ফেরত যাবেন?' => 'Reset to default?',
		'ডেলিভারি চার্জ' => 'Delivery charge',
		'ডেলিভারি চার্জের সমান' => 'Equal to delivery charge',
		'ডেলিভারিতে বাকি:' => 'Due on delivery:',
		'ডেলিভারির সময় বাকি দিতে হবে:' => 'Due at delivery time:',
		'ঢাকার বাইরে চার্জ (৳)' => 'Outside Dhaka charge (৳)',
		'ঢাকার ভিতরে চার্জ (৳)' => 'Inside Dhaka charge (৳)',
		'ঢাকার ভিতরে/বাইরে ও জেলাভিত্তিক ডেলিভারি চার্জ।' => 'Inside/outside Dhaka and district-based delivery charges.',
		'দিনে সর্বোচ্চ অর্ডার (এক নম্বর থেকে)' => 'Max orders per day (per number)',
		'দুঃখিত, এই নম্বর থেকে অর্ডার করা যাচ্ছে না। সহায়তার জন্য দোকানে যোগাযোগ করুন।' => 'Sorry, orders cannot be placed from this number. Please contact the store for help.',
		'দুঃখিত, এই নম্বরে অর্ডার নেওয়া যাচ্ছে না। অগ্রিম পেমেন্ট করে অর্ডার করুন বা দোকানে যোগাযোগ করুন।' => 'Sorry, orders are not accepted from this number. Please pay in advance or contact the store.',
		'দেখান' => 'Show',
		'দেশ' => 'Country',
		'ধরন' => 'Type',
		'নম্বর' => 'Number',
		'নম্বর / ইমেইল' => 'Number / Email',
		'নামের প্রথম অংশ' => 'First name',
		'নামের শেষ অংশ' => 'Last name',
		'নির্দিষ্ট পরিমাণ' => 'Fixed amount',
		'নির্বাচন করুন' => 'Select',
		'নোট: কাস্টম ফিল্ড ব্লক চেকআউটেও দেখায়। তবে ব্লক চেকআউটের মূল ফিল্ড (নাম, দেশ, পোস্ট কোড ইত্যাদি) WooCommerce-এর Checkout ব্লক সেটিংস থেকে নিয়ন্ত্রিত হয় — এই এডিটর ক্লাসিক চেকআউটে পুরোপুরি কাজ করে।' => 'Note: custom fields also appear on block checkout. Core block-checkout fields (name, country, postcode) are controlled by the WooCommerce Checkout block settings — this editor fully controls classic checkout.',
		'পোস্ট কোড' => 'Postcode',
		'প্রজেক্ট' => 'Projects',
		'প্রতি লাইনে একটি নম্বর' => 'One number per line',
		'প্রস্থ' => 'Width',
		'প্লেসহোল্ডার: {phone} {code} {key}' => 'Placeholders: {phone} {code} {key}',
		'ফিল্ড' => 'Field',
		'বছরের অভিজ্ঞতা' => 'Years of experience',
		'বাংলা PDF ইনভয়েস, পেমেন্ট মেথড ও স্বাক্ষর।' => 'Bangla PDF invoices, payment methods and signature.',
		'বাংলাদেশি WooCommerce স্টোরের জন্য তৈরি প্লাগিন স্যুট — Md. Rabby Islam' => 'Plugin suite for Bangladeshi WooCommerce stores — Md. Rabby Islam',
		'বাংলাদেশি ছোট ব্যবসা ও অনলাইন শপের জন্য ব্যবহারিক টুল তৈরি করেন।' => 'Builds practical tools for Bangladeshi small businesses and online shops.',
		'বাধ্যতামূলক' => 'Required',
		'ব্যবসায়িক ওয়েবসাইট ও অনলাইন শপ তৈরি' => 'Business websites & online shops',
		'ব্লক লগ' => 'Block Log',
		'ব্লক লগ দেখুন →' => 'View block log →',
		'ব্লক লগ মুছে ফেলা হয়েছে।' => 'Block log cleared.',
		'ব্লক হওয়া অর্ডার:' => 'Blocked orders:',
		'ব্ল্যাকলিস্ট নম্বর' => 'Blacklisted numbers',
		'মুছুন' => 'Delete',
		'মেইনটেন্যান্স ও স্পিড অপ্টিমাইজেশন' => 'Maintenance & speed optimization',
		'মোবাইল নম্বর' => 'Mobile number',
		'মোবাইল নম্বর (01XXXXXXXXX)' => 'Mobile number (01XXXXXXXXX)',
		'যেমন: ডেলিভারির সময়' => 'e.g. Delivery time',
		'যেসব অর্ডার ব্লক হয়েছে (ব্ল্যাকলিস্ট, দিনের সীমা, কম সাকসেস রেশিও) তার সর্বশেষ ১০০টি রেকর্ড। আনব্লক করলে ওই নম্বর/ইমেইল থেকে আবার অর্ডার করা যাবে।' => 'Latest 100 blocked orders (blacklist, daily limit, low success ratio). Unblocking lets that number/email order again.',
		'রিপিট কাস্টমারের জন্য TrxID ছাড়' => 'Waive TrxID for repeat customers',
		'রেকর্ডটি মুছে ফেলা হয়েছে।' => 'Record deleted.',
		'লেবেল' => 'Label',
		'শিরোনাম' => 'Title',
		'সঠিক বাংলাদেশি মোবাইল নম্বর দিন (01 দিয়ে শুরু, ১১ ডিজিট)।' => 'Enter a valid Bangladeshi mobile number (starts with 01, 11 digits).',
		'সঠিক মোবাইল নম্বর দিন।' => 'Enter a valid mobile number.',
		'সব ব্লক লগ মুছে ফেলবেন?' => 'Clear the whole block log?',
		'সব লগ মুছুন' => 'Clear all logs',
		'সময়' => 'Time',
		'সর্বনিম্ন সাকসেস রেশিও (%)' => 'Minimum success ratio (%)',
		'সাধারণত একই দিনে উত্তর পাবেন (সকাল ৯টা – রাত ১০টা)।' => 'Usually replies the same day (9 AM – 10 PM).',
		'সাপোর্ট দরকার?' => 'Need support?',
		'সার্ভিস ও প্রাইস দেখুন' => 'See services & prices',
		'সেটআপ, কাস্টমাইজেশন বা কোনো সমস্যায় সরাসরি যোগাযোগ করুন — বাংলায় সাপোর্ট পাবেন।' => 'Contact directly for setup, customization or any issue — support in Bangla.',
		'সেটিংস' => 'Settings',
		'সেভ করুন' => 'Save',
		'হোস্টিং: ৳১,৫৯৯/বছর থেকে (ফ্রি SSL ও মাইগ্রেশন)' => 'Hosting from ৳1,599/year (free SSL & migration)',
		'— Send Money করে TrxID দিন। বাকি টাকা ডেলিভারির সময় দিলেই হবে।' => '— send money and provide the TrxID. Pay the rest on delivery.',
		'↳ Checkout Editor' => '↳ Checkout Editor',
		'↳ ব্লক লগ' => '↳ Block Log',
		'ভাষা / Language:' => 'Language:',
		'সেটিংস এক্সপোর্ট / ইমপোর্ট' => 'Settings export / import',
		'এক সাইটের সেটিংস অন্য সাইটে নিতে JSON ফাইল ডাউনলোড করে সেখানে ইমপোর্ট করুন।' => 'Download the JSON file to move settings to another site, then import it there.',
		'সেটিংস ডাউনলোড (JSON)' => 'Download settings (JSON)',
		'ইমপোর্ট করুন' => 'Import',
		'আজকের অর্ডার' => 'Orders today',
		'আজকের COD অর্ডার' => 'COD orders today',
		'আজকের অগ্রিম সংগ্রহ' => 'Advance collected today',
		'ব্লক হওয়া অর্ডার (মোট)' => 'Blocked orders (total)',
		'BD Simple Checkout প্রিসেট' => 'BD Simple Checkout preset',
		'WooCommerce চেকআউট পেজের ফিল্ড সাজান: কোনটা দেখাবে, কোনটা বাধ্যতামূলক, লেবেল ও ক্রম — সব এখান থেকে।' => 'Arrange WooCommerce checkout fields: visibility, required, labels and order — all from here.',
		'অগ্রিম চালু থাকলে TrxID বাধ্যতামূলক হবে এবং অর্ডারে অগ্রিম ও বাকি পরিমাণ দেখাবে।' => 'With advance enabled, TrxID becomes required and the order shows advance and due amounts.',
		'Dropdown অপশন (কমা দিয়ে, শুধু select-এর জন্য)' => 'Dropdown options (comma separated, select only)',
		'CSV ডাউনলোড' => 'Download CSV',
		'0 = সীমা নেই' => '0 = no limit',
		'BD COD Suite সেটিংস' => 'BD COD Suite Settings',
		'COD-তে অগ্রিম চার্জের TrxID বাধ্যতামূলক' => 'Require advance-charge TrxID for COD',
		'CSV ডাউনলোড করুন' => 'Download CSV',
		'Full' => 'Full',
		'Half' => 'Half',
		'OTP যাচাই' => 'OTP verification',
		'SMS API Key' => 'SMS API Key',
		'SMS API URL' => 'SMS API URL',
		'Steadfast API Key' => 'Steadfast API Key',
		'Steadfast Secret Key' => 'Steadfast Secret Key',
		'WhatsApp নম্বর (কনফার্মেশন)' => 'WhatsApp number (confirmation)',
	);
}
add_filter( 'gettext', function ( $translation, $text, $domain ) {
	if ( in_array( $domain, array( 'bd-cod-suite', 'bd-cod-suite' ), true ) && 'en' === get_option( 'bdplugins_lang', 'bn' ) ) {
		$map = bdcs_en_map();
		if ( isset( $map[ $text ] ) ) { return $map[ $text ]; }
	}
	return $translation;
}, 10, 3 );

add_action( 'admin_post_bdplugins_set_lang', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'bdplugins_lang' ) ) {
		wp_die( esc_html__( 'অনুমতি নেই।', 'bd-cod-suite' ) );
	}
	$lang = isset( $_GET['lang'] ) && 'en' === $_GET['lang'] ? 'en' : 'bn';
	update_option( 'bdplugins_lang', $lang );
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=bd-plugins' ) );
	exit;
} );

/* ---------- Settings export / import ---------- */
add_action( 'admin_post_bdcs_export_settings', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'bdcs_export' ) ) {
		wp_die( esc_html__( 'অনুমতি নেই।', 'bd-cod-suite' ) );
	}
	$data = array( 'plugin' => 'bd-cod-suite', 'exported' => current_time( 'mysql' ), 'options' => array() );
	foreach ( array( 'bdcs_settings', 'bdcs_checkout_fields', 'bdcs_custom_fields' ) as $key ) {
		$data['options'][ $key ] = get_option( $key );
	}
	header( 'Content-Type: application/json' );
	header( 'Content-Disposition: attachment; filename="bd-cod-suite-settings.json"' );
	echo wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );
	exit;
} );

add_action( 'admin_post_bdcs_import_settings', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'bdcs_import' ) ) {
		wp_die( esc_html__( 'অনুমতি নেই।', 'bd-cod-suite' ) );
	}
	$back = wp_get_referer() ? wp_get_referer() : admin_url();
	// phpcs:disable WordPress.Security.ValidatedSanitizedInput -- uploaded JSON settings file, validated below.
	if ( empty( $_FILES['bdcs_import_file']['tmp_name'] ) ) {
		wp_safe_redirect( add_query_arg( 'bdcs_import', 'nofile', $back ) );
		exit;
	}
	$raw = file_get_contents( sanitize_text_field( wp_unslash( $_FILES['bdcs_import_file']['tmp_name'] ) ) );
	// phpcs:enable
	$data = json_decode( $raw, true );
	if ( ! is_array( $data ) || empty( $data['options'] ) || ( $data['plugin'] ?? '' ) !== 'bd-cod-suite' ) {
		wp_safe_redirect( add_query_arg( 'bdcs_import', 'invalid', $back ) );
		exit;
	}
	foreach ( $data['options'] as $key => $value ) {
		update_option( sanitize_key( $key ), $value );
	}
	wp_safe_redirect( add_query_arg( 'bdcs_import', 'done', $back ) );
	exit;
} );

function bdcs_export_import_box() {
	?>
	<div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:18px;margin-top:22px;max-width:820px;">
		<h2 style="margin-top:0;"><?php esc_html_e( 'সেটিংস এক্সপোর্ট / ইমপোর্ট', 'bd-cod-suite' ); ?></h2>
		<p><?php esc_html_e( 'এক সাইটের সেটিংস অন্য সাইটে নিতে JSON ফাইল ডাউনলোড করে সেখানে ইমপোর্ট করুন।', 'bd-cod-suite' ); ?></p>
		<p><a class="button" href="<?php echo esc_url( admin_url( 'admin-post.php?action=bdcs_export_settings&_wpnonce=' . wp_create_nonce( 'bdcs_export' ) ) ); ?>"><?php esc_html_e( 'সেটিংস ডাউনলোড (JSON)', 'bd-cod-suite' ); ?></a></p>
		<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="bdcs_import_settings">
			<?php wp_nonce_field( 'bdcs_import' ); ?>
			<input type="file" name="bdcs_import_file" accept=".json,application/json" required>
			<button type="submit" class="button button-primary"><?php esc_html_e( 'ইমপোর্ট করুন', 'bd-cod-suite' ); ?></button>
		</form>
	</div>
	<?php
}
