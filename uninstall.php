<?php
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
delete_option( 'bdcs_settings' );
delete_option( 'bdcs_block_log' );
