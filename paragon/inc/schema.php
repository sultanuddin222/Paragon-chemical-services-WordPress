<?php
/**
 * Structured data that Yoast does not add on its own:
 * HomeAndConstructionBusiness (all pages), Service and FAQPage (service pages),
 * Product (Durovex and Flexora pages).
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print a JSON-LD block.
 *
 * @param array $data Schema.
 */
function pcs_jsonld( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}

/**
 * The business entity.
 *
 * @return array
 */
function pcs_business_schema() {
	return array(
		'@type'      => 'HomeAndConstructionBusiness',
		'@id'        => home_url( '/#business' ),
		'name'       => 'Paragon Chemical Services',
		'url'        => home_url( '/' ),
		'logo'       => pcs_img_url( 'paragon-chemical-services-logo.png', 'full' ),
		'image'      => pcs_img_url( 'paragon-chemical-services-logo.png', 'full' ),
		'telephone'  => pcs_opt( 'phone1' ),
		'email'      => pcs_opt( 'email' ),
		'address'    => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'G/50, AL HAQ Pride, Saba Akhtar Road, Block 13 D/1, Gulshan-e-Iqbal',
			'addressLocality' => 'Karachi',
			'addressRegion'   => 'Sindh',
			'addressCountry'  => 'PK',
		),
		'areaServed' => array(
			array(
				'@type' => 'City',
				'name'  => 'Karachi',
			),
			array(
				'@type' => 'Country',
				'name'  => 'Pakistan',
			),
		),
		'sameAs'     => array( pcs_opt( 'facebook' ) ),
	);
}

add_action(
	'wp_head',
	function () {
		if ( is_front_page() || is_page( array( 'contact-us', 'about-us' ) ) ) {
			pcs_jsonld( array( '@context' => 'https://schema.org' ) + pcs_business_schema() );
		}

		if ( is_page() ) {
			$p = pcs_current_service_page();
			if ( $p ) {
				$s    = pcs_services()['services'][ $p['si'] ];
				$faqs = pcs_service_faqs( $p );
				pcs_jsonld(
					array(
						'@context'    => 'https://schema.org',
						'@type'       => 'Service',
						'name'        => $p['n'],
						'serviceType' => $p['kw'],
						'description' => $p['lead'],
						'provider'    => array( '@id' => home_url( '/#business' ) ),
						'areaServed'  => array(
							'@type' => 'Country',
							'name'  => 'Pakistan',
						),
						'image'       => pcs_img_url( $p['img'] ),
						'url'         => get_permalink(),
					)
				);
				pcs_jsonld(
					array(
						'@context'   => 'https://schema.org',
						'@type'      => 'FAQPage',
						'mainEntity' => array_map(
							function ( $f ) {
								return array(
									'@type'          => 'Question',
									'name'           => $f['q'],
									'acceptedAnswer' => array(
										'@type' => 'Answer',
										'text'  => $f['a'],
									),
								);
							},
							$faqs
						),
					)
				);
			}
			$product = pcs_product_for_page();
			if ( $product ) {
				pcs_jsonld(
					array(
						'@context'    => 'https://schema.org',
						'@type'       => 'Product',
						'name'        => $product['name'] . ' ' . $product['type'],
						'description' => $product['lead'],
						'image'       => array_map( 'pcs_img_url', wp_list_pluck( $product['imgs'], 'file' ) ),
						'brand'       => array(
							'@type' => 'Brand',
							'name'  => $product['name'],
						),
						'category'    => 'Waterproofing products',
					)
				);
			}
		}
	},
	20
);
