<?php
/**
 * Contact details in Appearance > Customize.
 *
 * @package Paragon
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	function ( $wp_customize ) {
		$wp_customize->add_section(
			'pcs_contact',
			array(
				'title'    => __( 'Paragon contact details', 'paragon' ),
				'priority' => 30,
			)
		);
		$fields = array(
			'whatsapp'      => array( __( 'WhatsApp number, digits with country code (923132012042)', 'paragon' ), '923132012042' ),
			'whatsapp_show' => array( __( 'WhatsApp number as shown on buttons', 'paragon' ), '0313-2012042' ),
			'phone1'        => array( __( 'Main phone', 'paragon' ), '+92 313 2012042' ),
			'phone2'        => array( __( 'Second phone', 'paragon' ), '+92 336 5202062' ),
			'email'         => array( __( 'Email', 'paragon' ), 'info@paragonchemicalservices.pk' ),
			'address'       => array( __( 'Office address', 'paragon' ), '' ),
			'facebook'      => array( __( 'Facebook page URL', 'paragon' ), '' ),
			'maps'          => array( __( 'Google Maps link', 'paragon' ), '' ),
			'blog_url'      => array( __( 'Blog link in the menu (the separate blog at /blogs/)', 'paragon' ), '' ),
		);
		foreach ( $fields as $key => $f ) {
			$wp_customize->add_setting(
				'pcs_' . $key,
				array(
					'default'           => '',
					'sanitize_callback' => in_array( $key, array( 'facebook', 'maps', 'blog_url' ), true ) ? 'esc_url_raw' : 'sanitize_text_field',
				)
			);
			$wp_customize->add_control(
				'pcs_' . $key,
				array(
					'label'       => $f[0],
					'section'     => 'pcs_contact',
					'type'        => 'text',
					'input_attrs' => array( 'placeholder' => $f[1] ? $f[1] : pcs_opt( $key ) ),
				)
			);
		}
	}
);
