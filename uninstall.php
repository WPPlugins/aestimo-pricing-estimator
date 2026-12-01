<?php
/**
 * Remove the plugin's saved setting when it is deleted.
 *
 * @package Aestimo_Pricing_Estimator
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'aestimo_pe_firm' );
