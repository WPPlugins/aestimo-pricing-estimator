<?php
/**
 * Plugin Name:       Aestimo Pricing Estimator
 * Description:       Add your Aestimo pricing estimator to any page. Prospects answer a few questions about their payroll and bookkeeping and see a monthly price range based on your rates.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Aestimo
 * Author URI:        https://getaestimo.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       aestimo-pricing-estimator
 *
 * @package Aestimo_Pricing_Estimator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AESTIMO_PE_VERSION', '1.0.0' );
define( 'AESTIMO_PE_OPTION', 'aestimo_pe_firm' );
define( 'AESTIMO_PE_SCRIPT', 'https://getaestimo.com/w.js' );
define( 'AESTIMO_PE_DASHBOARD', 'https://getaestimo.com/app/' );

/**
 * Firm codes are the short name shown in the Aestimo dashboard (letters, numbers and dashes).
 *
 * @param mixed $value Raw value.
 * @return string Clean firm code, or an empty string.
 */
function aestimo_pe_clean_firm( $value ) {
	$value = strtolower( trim( (string) $value ) );
	$value = preg_replace( '/[^a-z0-9-]/', '', $value );
	return ( strlen( $value ) >= 3 && strlen( $value ) <= 60 ) ? $value : '';
}

/**
 * The firm code saved in Settings > Aestimo.
 *
 * @return string
 */
function aestimo_pe_default_firm() {
	return aestimo_pe_clean_firm( get_option( AESTIMO_PE_OPTION, '' ) );
}

/**
 * Output for one estimator. Each placement gets its own container and its own copy of the widget
 * script, which reads the firm code and container from attributes added in aestimo_pe_script_tag().
 *
 * @param string $firm Firm code (falls back to the saved setting).
 * @return string HTML.
 */
function aestimo_pe_render( $firm = '' ) {
	static $count = 0;
	$firm = aestimo_pe_clean_firm( $firm );
	if ( '' === $firm ) {
		$firm = aestimo_pe_default_firm();
	}
	if ( '' === $firm ) {
		if ( current_user_can( 'manage_options' ) ) {
			return '<p class="aestimo-pe-notice">' . sprintf(
				/* translators: %s: link to the plugin settings page. */
				esc_html__( 'Aestimo: add your firm code in %s to show your pricing estimator here. (Only site administrators see this message.)', 'aestimo-pricing-estimator' ),
				'<a href="' . esc_url( admin_url( 'options-general.php?page=aestimo-pricing-estimator' ) ) . '">' . esc_html__( 'Settings > Aestimo', 'aestimo-pricing-estimator' ) . '</a>'
			) . '</p>';
		}
		return '';
	}

	++$count;
	$target = 'aestimo-pe-' . $count;
	$handle = 'aestimo-pe-widget-' . $count;

	wp_enqueue_script( $handle, AESTIMO_PE_SCRIPT, array(), null, array( 'in_footer' => true, 'strategy' => 'async' ) ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- hosted service script, always current.
	$GLOBALS['aestimo_pe_tags'][ $handle ] = array(
		'firm'   => $firm,
		'target' => $target,
	);

	return '<div class="aestimo-pe" id="' . esc_attr( $target ) . '"></div>';
}

/**
 * Add the firm code and container to each widget script tag.
 *
 * @param string $tag    Script tag HTML.
 * @param string $handle Script handle.
 * @return string
 */
function aestimo_pe_script_tag( $tag, $handle ) {
	if ( empty( $GLOBALS['aestimo_pe_tags'][ $handle ] ) ) {
		return $tag;
	}
	$data  = $GLOBALS['aestimo_pe_tags'][ $handle ];
	$attrs = ' data-firm="' . esc_attr( $data['firm'] ) . '" data-target="' . esc_attr( $data['target'] ) . '"';
	return preg_replace( '/<script\b/', '<script' . $attrs, $tag, 1 );
}
add_filter( 'script_loader_tag', 'aestimo_pe_script_tag', 10, 2 );

/**
 * Shortcode: [aestimo] or [aestimo firm="your-firm"].
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function aestimo_pe_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'firm' => '' ), $atts, 'aestimo' );
	return aestimo_pe_render( $atts['firm'] );
}

/**
 * Block render callback.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function aestimo_pe_render_block( $attributes ) {
	$firm = isset( $attributes['firm'] ) ? $attributes['firm'] : '';
	$html = aestimo_pe_render( $firm );
	if ( '' === $html ) {
		return '';
	}
	return '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
}

/**
 * Register the shortcode and block.
 */
function aestimo_pe_init() {
	add_shortcode( 'aestimo', 'aestimo_pe_shortcode' );
	register_block_type(
		__DIR__ . '/block',
		array( 'render_callback' => 'aestimo_pe_render_block' )
	);
}
add_action( 'init', 'aestimo_pe_init' );

/**
 * Tell the block editor whether a firm code is saved, so the placeholder can say so.
 */
function aestimo_pe_editor_data() {
	wp_add_inline_script(
		'aestimo-estimator-editor-script',
		'window.aestimoPE = ' . wp_json_encode(
			array(
				'firm'        => aestimo_pe_default_firm(),
				'settingsUrl' => admin_url( 'options-general.php?page=aestimo-pricing-estimator' ),
			)
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'aestimo_pe_editor_data' );

/* ---------- Settings page ---------- */

/**
 * Register the firm code setting.
 */
function aestimo_pe_register_setting() {
	register_setting(
		'aestimo_pe',
		AESTIMO_PE_OPTION,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'aestimo_pe_sanitize_setting',
			'default'           => '',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'aestimo_pe_register_setting' );

/**
 * Validate the firm code typed in the settings page.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function aestimo_pe_sanitize_setting( $value ) {
	$value = trim( (string) $value );
	// Accept the whole embed snippet pasted from the Aestimo dashboard: use its data-firm value.
	if ( preg_match( '/data-firm\s*=\s*["\']([^"\']+)["\']/i', $value, $m ) ) {
		$value = $m[1];
	}
	$value = strtolower( trim( $value ) );
	$clean = preg_match( '/^[a-z0-9-]{3,60}$/', $value ) ? $value : '';
	if ( '' !== $value && '' === $clean ) {
		add_settings_error( AESTIMO_PE_OPTION, 'aestimo_pe_bad_code', __( 'That firm code doesn\'t look right. It uses lowercase letters, numbers and dashes, for example smith-bookkeeping.', 'aestimo-pricing-estimator' ) );
		return aestimo_pe_default_firm();
	}
	return $clean;
}

/**
 * Add Settings > Aestimo.
 */
function aestimo_pe_menu() {
	add_options_page(
		__( 'Aestimo Pricing Estimator', 'aestimo-pricing-estimator' ),
		__( 'Aestimo', 'aestimo-pricing-estimator' ),
		'manage_options',
		'aestimo-pricing-estimator',
		'aestimo_pe_settings_page'
	);
}
add_action( 'admin_menu', 'aestimo_pe_menu' );

/**
 * Settings page.
 */
function aestimo_pe_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$firm = aestimo_pe_default_firm();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Aestimo Pricing Estimator', 'aestimo-pricing-estimator' ); ?></h1>
		<p>
			<?php esc_html_e( 'Show prospects a monthly price range for your payroll and bookkeeping services, based on the rates you set in Aestimo.', 'aestimo-pricing-estimator' ); ?>
		</p>
		<form action="options.php" method="post">
			<?php settings_fields( 'aestimo_pe' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="aestimo_pe_firm"><?php esc_html_e( 'Firm code', 'aestimo-pricing-estimator' ); ?></label></th>
					<td>
						<input name="<?php echo esc_attr( AESTIMO_PE_OPTION ); ?>" id="aestimo_pe_firm" type="text" class="regular-text code" value="<?php echo esc_attr( $firm ); ?>" placeholder="smith-bookkeeping" autocomplete="off" spellcheck="false">
						<p class="description">
							<?php
							printf(
								/* translators: %s: link to the Aestimo dashboard. */
								esc_html__( 'Find it in your %s under "Add it to your website": it is the data-firm value in the embed code.', 'aestimo-pricing-estimator' ),
								'<a href="' . esc_url( AESTIMO_PE_DASHBOARD ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Aestimo dashboard', 'aestimo-pricing-estimator' ) . '</a>'
							);
							?>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( 'Add the estimator to a page', 'aestimo-pricing-estimator' ); ?></h2>
		<ul style="list-style:disc;padding-left:20px">
			<li><?php esc_html_e( 'Block editor: add the "Aestimo Pricing Estimator" block.', 'aestimo-pricing-estimator' ); ?></li>
			<li>
				<?php
				printf(
					/* translators: %s: the shortcode. */
					esc_html__( 'Classic editor, page builders and widgets: paste the shortcode %s.', 'aestimo-pricing-estimator' ),
					'<code>[aestimo]</code>'
				);
				?>
			</li>
		</ul>
		<p>
			<?php
			printf(
				/* translators: 1: Terms link, 2: Privacy link. */
				esc_html__( 'The estimator is provided by the Aestimo service at getaestimo.com and requires an Aestimo account (14-day free trial, then a free plan or paid plans). See the %1$s and %2$s.', 'aestimo-pricing-estimator' ),
				'<a href="https://getaestimo.com/terms" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Terms of Service', 'aestimo-pricing-estimator' ) . '</a>',
				'<a href="https://getaestimo.com/privacy" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Privacy Policy', 'aestimo-pricing-estimator' ) . '</a>'
			);
			?>
		</p>
		<?php if ( '' === $firm ) : ?>
			<p><a class="button button-secondary" href="<?php echo esc_url( AESTIMO_PE_DASHBOARD ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Create a free Aestimo account', 'aestimo-pricing-estimator' ); ?></a></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * "Settings" link on the Plugins screen.
 *
 * @param array $links Existing links.
 * @return array
 */
function aestimo_pe_action_links( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=aestimo-pricing-estimator' ) ) . '">' . esc_html__( 'Settings', 'aestimo-pricing-estimator' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'aestimo_pe_action_links' );

/**
 * Remind administrators to add their firm code (only on the Plugins and Dashboard screens, dismissible).
 */
function aestimo_pe_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) || '' !== aestimo_pe_default_firm() ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'plugins', 'dashboard' ), true ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'Aestimo Pricing Estimator is almost ready.', 'aestimo-pricing-estimator' ),
		esc_url( admin_url( 'options-general.php?page=aestimo-pricing-estimator' ) ),
		esc_html__( 'Add your firm code', 'aestimo-pricing-estimator' )
	);
}
add_action( 'admin_notices', 'aestimo_pe_admin_notice' );
