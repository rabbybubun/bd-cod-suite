<?php
/**
 * Plugin Name:       BD COD Suite – Cash on Delivery for Bangladesh
 * Plugin URI:        https://smrabby.com
 * Description:       Complete COD toolkit for Bangladeshi WooCommerce stores: BD mobile validation, 64-district checkout, district delivery charges, fake-order blocker, advance-charge TrxID, courier success ratio and more.
 * Version:           1.0.0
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

define( 'BDCS_VERSION', '1.0.0' );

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
		'max_per_day'     => 3,
		'blacklist'       => '',
		'require_trxid'   => 'no',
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

function bdcs_district_charge_map() {
	$s   = bdcs_settings();
	$map = array();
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

function bdcs_log_block( $phone, $reason ) {
	$log = get_option( 'bdcs_block_log', array() );
	array_unshift( $log, array(
		'time'   => current_time( 'mysql' ),
		'phone'  => bdcs_normalize_phone( $phone ),
		'reason' => $reason,
	) );
	update_option( 'bdcs_block_log', array_slice( $log, 0, 100 ) );
}

/* ---------- Checkout fields ---------- */

add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
	$districts = bdcs_districts();
	$options   = array( '' => __( 'জেলা নির্বাচন করুন', 'bd-cod-suite' ) );
	foreach ( $districts as $d ) {
		$options[ $d ] = $d;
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
	if ( 'yes' === $s['otp_enabled'] ) {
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

function bdcs_validate_order( $phone, $payment_method, $trxid = '', $otp = '' ) {
	$s = bdcs_settings();
	if ( ! bdcs_valid_bd_phone( $phone ) ) {
		return __( 'সঠিক বাংলাদেশি মোবাইল নম্বর দিন (01 দিয়ে শুরু, ১১ ডিজিট)।', 'bd-cod-suite' );
	}
	if ( bdcs_blacklisted( $phone ) ) {
		bdcs_log_block( $phone, 'blacklist' );
		return __( 'দুঃখিত, এই নম্বর থেকে অর্ডার করা যাচ্ছে না। সহায়তার জন্য দোকানে যোগাযোগ করুন।', 'bd-cod-suite' );
	}
	$max = (int) $s['max_per_day'];
	if ( $max > 0 && bdcs_orders_today( $phone ) >= $max ) {
		bdcs_log_block( $phone, 'daily-limit' );
		return __( 'আজ এই নম্বর থেকে সর্বোচ্চ অর্ডার করা হয়ে গেছে। আগামীকাল আবার চেষ্টা করুন।', 'bd-cod-suite' );
	}
	$min_success = (int) $s['min_success'];
	if ( $min_success > 0 ) {
		$ratio = bdcs_courier_success_ratio( $phone );
		if ( null !== $ratio && $ratio < $min_success ) {
			bdcs_log_block( $phone, 'low-success-' . $ratio );
			return __( 'দুঃখিত, এই নম্বরে অর্ডার নেওয়া যাচ্ছে না। অগ্রিম পেমেন্ট করে অর্ডার করুন বা দোকানে যোগাযোগ করুন।', 'bd-cod-suite' );
		}
	}
	if ( 'cod' === $payment_method && 'yes' === $s['require_trxid'] ) {
		$waived = ( 'yes' === $s['whitelist_repeat'] && bdcs_is_repeat_customer( $phone ) );
		if ( ! $waived ) {
			if ( '' === trim( (string) $trxid ) ) {
				return __( 'COD অর্ডারের জন্য ডেলিভারি চার্জ অগ্রিম পাঠিয়ে TrxID দিন।', 'bd-cod-suite' );
			}
			if ( bdcs_trxid_used( $trxid ) ) {
				bdcs_log_block( $phone, 'duplicate-trxid' );
				return __( 'এই TrxID ইতিমধ্যে ব্যবহার করা হয়েছে। সঠিক TrxID দিন।', 'bd-cod-suite' );
			}
		}
	}
	if ( 'yes' === $s['otp_enabled'] ) {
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
	$error  = bdcs_validate_order( $phone, $method, $trxid, $otp );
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
			'required' => false,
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
	$error = bdcs_validate_order( $phone, $method, $trxid );
	if ( '' !== $error ) {
		throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'bdcs_invalid', esc_html( $error ), 400 );
	}
	$order->set_billing_phone( bdcs_normalize_phone( $phone ) );
	if ( '' !== $trxid ) {
		$order->update_meta_data( '_bdcs_trxid', $trxid );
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
	if ( 'yes' !== $s['otp_enabled'] || ! bdcs_valid_bd_phone( $phone ) ) {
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
	if ( 'yes' === $s['otp_enabled'] && function_exists( 'is_checkout' ) && is_checkout() ) {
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
			if ( isset( $map[ $state ] ) ) {
				$cost = $map[ $state ];
			} elseif ( 'Dhaka' === $state ) {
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

/* ---------- Thank-you WhatsApp confirmation ---------- */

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

add_action( 'admin_menu', function () {
	add_options_page(
		__( 'BD COD Suite', 'bd-cod-suite' ),
		__( 'BD COD Suite', 'bd-cod-suite' ),
		'manage_woocommerce',
		'bd-cod-suite',
		'bdcs_settings_page'
	);
} );

add_action( 'admin_init', function () {
	register_setting( 'bdcs', 'bdcs_settings', 'bdcs_sanitize_settings' );
} );

function bdcs_sanitize_settings( $input ) {
	$out = bdcs_settings();
	$out['inside_dhaka']     = isset( $input['inside_dhaka'] ) ? (float) $input['inside_dhaka'] : $out['inside_dhaka'];
	$out['outside_dhaka']    = isset( $input['outside_dhaka'] ) ? (float) $input['outside_dhaka'] : $out['outside_dhaka'];
	$out['district_charges'] = isset( $input['district_charges'] ) ? sanitize_textarea_field( $input['district_charges'] ) : '';
	$out['max_per_day']      = isset( $input['max_per_day'] ) ? absint( $input['max_per_day'] ) : 3;
	$out['blacklist']        = isset( $input['blacklist'] ) ? sanitize_textarea_field( $input['blacklist'] ) : '';
	$out['require_trxid']    = ! empty( $input['require_trxid'] ) ? 'yes' : 'no';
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
					<td><textarea name="bdcs_settings[district_charges]" rows="4" cols="40"><?php echo esc_textarea( $s['district_charges'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'প্রতি লাইনে: District=Charge, যেমন Faridpur=120', 'bd-cod-suite' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'দিনে সর্বোচ্চ অর্ডার (এক নম্বর থেকে)', 'bd-cod-suite' ); ?></th>
					<td><input type="number" name="bdcs_settings[max_per_day]" value="<?php echo esc_attr( $s['max_per_day'] ); ?>">
					<p class="description"><?php esc_html_e( '0 = সীমা নেই', 'bd-cod-suite' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'ব্ল্যাকলিস্ট নম্বর', 'bd-cod-suite' ); ?></th>
					<td><textarea name="bdcs_settings[blacklist]" rows="4" cols="40"><?php echo esc_textarea( $s['blacklist'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'প্রতি লাইনে একটি নম্বর', 'bd-cod-suite' ); ?></p></td></tr>
				<tr><th><?php esc_html_e( 'COD-তে অগ্রিম চার্জের TrxID বাধ্যতামূলক', 'bd-cod-suite' ); ?></th>
					<td><label><input type="checkbox" name="bdcs_settings[require_trxid]" value="1" <?php checked( $s['require_trxid'], 'yes' ); ?>> <?php esc_html_e( 'চালু', 'bd-cod-suite' ); ?></label></td></tr>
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
		<h2><?php esc_html_e( 'ব্লক লগ (সর্বশেষ ২০টি)', 'bd-cod-suite' ); ?></h2>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'সময়', 'bd-cod-suite' ); ?></th><th><?php esc_html_e( 'নম্বর', 'bd-cod-suite' ); ?></th><th><?php esc_html_e( 'কারণ', 'bd-cod-suite' ); ?></th></tr></thead>
			<tbody>
			<?php foreach ( array_slice( get_option( 'bdcs_block_log', array() ), 0, 20 ) as $row ) : ?>
				<tr><td><?php echo esc_html( $row['time'] ); ?></td><td><?php echo esc_html( $row['phone'] ); ?></td><td><?php echo esc_html( $row['reason'] ); ?></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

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
