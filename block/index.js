/**
 * Aestimo Pricing Estimator block (editor). No build step: uses the WordPress globals directly.
 * The estimator itself renders on the published page; the editor shows a labelled placeholder.
 */
( function ( blocks, element, blockEditor, components, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var settings = window.aestimoPE || { firm: '', settingsUrl: '' };

	blocks.registerBlockType( 'aestimo/estimator', {
		edit: function ( props ) {
			var firm = props.attributes.firm || settings.firm;
			var blockProps = useBlockProps( {
				style: {
					border: '1px solid #dde2e8',
					borderTop: '4px solid #2f6f5e',
					borderRadius: '10px',
					padding: '20px',
					background: '#fff',
					maxWidth: '560px',
					fontFamily: 'system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif',
					fontSize: '14px',
					lineHeight: '1.5',
					color: '#172033',
				},
			} );
			return el(
				'div',
				blockProps,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Estimator', 'aestimo-pricing-estimator' ) },
						el( TextControl, {
							label: __( 'Firm code (optional)', 'aestimo-pricing-estimator' ),
							help: __( 'Leave blank to use the code saved in Settings > Aestimo.', 'aestimo-pricing-estimator' ),
							value: props.attributes.firm,
							onChange: function ( v ) {
								props.setAttributes( { firm: ( v || '' ).toLowerCase().replace( /[^a-z0-9-]/g, '' ) } );
							},
						} )
					)
				),
				el( 'strong', { style: { display: 'block', fontSize: '16px', marginBottom: '6px' } }, __( 'Aestimo Pricing Estimator', 'aestimo-pricing-estimator' ) ),
				firm
					? el( 'p', { style: { margin: 0, color: '#5b6578', fontSize: '14px' } }, __( 'Your estimator for', 'aestimo-pricing-estimator' ) + ' "' + firm + '" ' + __( 'appears here on the published page.', 'aestimo-pricing-estimator' ) )
					: el(
							'p',
							{ style: { margin: 0, color: '#9a5b12', fontSize: '14px' } },
							__( 'Add your firm code in Settings > Aestimo, or in this block\'s settings, to show your estimator.', 'aestimo-pricing-estimator' )
					  )
			);
		},
		save: function () {
			return null; // rendered by PHP
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
