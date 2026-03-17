<?php
/**
 * ACF Setup for SHEngitech Theme
 *
 * @package SHEngitech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Register ACF options page for footer
 */
function shengitech_register_acf_options() {
	if ( function_exists( 'acf_add_options_page' ) ) {
		// Register footer options page
		acf_add_options_page(
			array(
				'page_title' => 'Footer Settings',
				'menu_title' => 'Footer Settings',
				'menu_slug'  => 'footer-settings',
				'capability' => 'edit_posts',
				'icon_url'   => 'dashicons-format-list-details',
				'position'   => 90,
			)
		);
	}
}
add_action( 'acf/init', 'shengitech_register_acf_options' );

/**
 * Register ACF Field Groups for Footer Settings
 */
function shengitech_register_acf_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group(
			array(
				'key'                   => 'group_footer_settings',
				'title'                 => 'Footer Settings',
				'fields'                => array(
					array(
						'key'           => 'field_footer_logo',
						'label'         => 'Footer Logo',
						'name'          => 'footer_logo',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
					),
					array(
						'key'           => 'field_footer_logo_url',
						'label'         => 'Footer Logo Link URL',
						'name'          => 'footer_logo_url',
						'type'          => 'url',
					),
					array(
						'key'           => 'field_social_links',
						'label'         => 'Social Links',
						'name'          => 'social_links',
						'type'          => 'repeater',
						'sub_fields'    => array(
							array(
								'key'           => 'field_social_icon',
								'label'         => 'Social Icon',
								'name'          => 'social_icon',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'thumbnail',
							),
							array(
								'key'   => 'field_social_url',
								'label' => 'Social Profile URL',
								'name'  => 'social_url',
								'type'  => 'url',
							),
							array(
								'key'   => 'field_social_label',
								'label' => 'Social Label (for alt text)',
								'name'  => 'social_label',
								'type'  => 'text',
							),
						),
					),
					array(
						'key'        => 'field_contact_section',
						'label'      => 'Contact Details',
						'name'       => 'contact_details',
						'type'       => 'group',
						'sub_fields' => array(
							array(
								'key'           => 'field_contact_phone_icon',
								'label'         => 'Phone Icon',
								'name'          => 'phone_icon',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'thumbnail',
							),
							array(
								'key'           => 'field_contact_phone_numbers',
								'label'         => 'Phone Numbers',
								'name'          => 'phone_numbers',
								'type'          => 'repeater',
								'sub_fields'    => array(
									array(
										'key'   => 'field_phone_number',
										'label' => 'Phone Number',
										'name'  => 'phone_number',
										'type'  => 'text',
									),
								),
							),
							array(
								'key'           => 'field_contact_email_icon',
								'label'         => 'Email Icon',
								'name'          => 'email_icon',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'thumbnail',
							),
							array(
								'key'   => 'field_contact_email',
								'label' => 'Email Address',
								'name'  => 'email',
								'type'  => 'email',
							),
							array(
								'key'           => 'field_contact_address_icon',
								'label'         => 'Address Icon',
								'name'          => 'address_icon',
								'type'          => 'image',
								'return_format' => 'array',
								'preview_size'  => 'thumbnail',
							),
							array(
								'key'   => 'field_contact_address',
								'label' => 'Physical Address',
								'name'  => 'address',
								'type'  => 'textarea',
							),
						),
					),
					array(
						'key'   => 'field_copyright_text',
						'label' => 'Copyright Text',
						'name'  => 'copyright_text',
						'type'  => 'text',
						'default_value' => '&copy; ' . gmdate( 'Y' ) . ' All Rights Reserved | SH Engitech',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'footer-settings',
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
			)
		);

		/**
		 * Header Settings Field Group
		 */
		acf_add_local_field_group(
			array(
				'key'                   => 'group_header_settings',
				'title'                 => 'Header Settings',
				'fields'                => array(
					array(
						'key'   => 'field_header_cta_url',
						'label' => 'Header CTA Button URL',
						'name'  => 'header_cta_url',
						'type'  => 'link',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'footer-settings',
						),
					),
				),
				'menu_order'            => 1,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
			)
		);

		/**
		 * Inner Banner & Common Green Section Settings
		 */
		acf_add_local_field_group(
			array(
				'key'                   => 'group_page_sections',
				'title'                 => 'Page Sections Settings',
				'fields'                => array(
					// Inner Banner Section
					array(
						'key'            => 'field_inner_banner_enable',
						'label'          => 'Enable Inner Banner Section',
						'name'           => 'inner_banner_enable',
						'type'           => 'true_false',
						'default_value'  => 1,
						'ui'             => 1,
					),
					array(
						'key'           => 'field_inner_banner_image',
						'label'         => 'Inner Banner Background Image',
						'name'          => 'inner_banner_image',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'medium',
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_inner_banner_enable',
									'operator' => '==',
									'value'    => 1,
								),
							),
						),
					),
					array(
						'key'             => 'field_inner_banner_title',
						'label'           => 'Inner Banner Title',
						'name'            => 'inner_banner_title',
						'type'            => 'text',
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_inner_banner_enable',
									'operator' => '==',
									'value'    => 1,
								),
							),
						),
					),
					// Common Green Section
					array(
						'key'            => 'field_green_section_enable',
						'label'          => 'Display Green Content Section on this Page',
						'name'           => 'green_section_enable',
						'type'           => 'true_false',
						'default_value'  => 0,
						'ui'             => 1,
						'instructions'   => 'Enable this to show the green content section on this specific page. (Currently limited to 2 pages)',
					),
					array(
						'key'             => 'field_green_section_title',
						'label'           => 'Green Section Title',
						'name'            => 'green_section_title',
						'type'            => 'text',
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_green_section_enable',
									'operator' => '==',
									'value'    => 1,
								),
							),
						),
					),
					array(
						'key'             => 'field_green_section_content',
						'label'           => 'Green Section Content',
						'name'            => 'green_section_content',
						'type'            => 'wysiwyg',
						'tabs'            => 'all',
						'toolbar'         => 'full',
						'media_upload'    => 1,
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_green_section_enable',
									'operator' => '==',
									'value'    => 1,
								),
							),
						),
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'page',
						),
					),
				),
				'menu_order'            => 2,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
			)
		);
	}
}
add_action( 'acf/init', 'shengitech_register_acf_fields' );
