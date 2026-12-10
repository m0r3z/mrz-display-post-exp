<?php
/**
 * Enregistre le Custom Post Type des blocs d'affichage.
 */

namespace Mrzdpe;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class CPT {

	public function register() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_filter( 'manage_' . MRZDPE_CPT . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . MRZDPE_CPT . '_posts_custom_column', array( $this, 'column_content' ), 10, 2 );
	}

	public function register_post_type() {
		$labels = array(
			'name'               => _x( 'MRZ Display Post', 'post type general name', 'mrz-display-post-exp' ),
			'singular_name'      => _x( 'Item', 'post type singular name', 'mrz-display-post-exp' ),
			'menu_name'          => _x( 'MRZ Display Post', 'admin menu', 'mrz-display-post-exp' ),
			'name_admin_bar'     => _x( 'Item', 'add new on admin bar', 'mrz-display-post-exp' ),
			'add_new'            => __( 'Add new item', 'mrz-display-post-exp' ),
			'add_new_item'       => __( 'Add new item', 'mrz-display-post-exp' ),
			'new_item'           => __( 'New item', 'mrz-display-post-exp' ),
			'edit_item'          => __( 'Edit item', 'mrz-display-post-exp' ),
			'view_item'          => __( 'View item', 'mrz-display-post-exp' ),
			'all_items'          => __( 'All items', 'mrz-display-post-exp' ),
			'search_items'       => __( 'Search items', 'mrz-display-post-exp' ),
			'not_found'          => __( 'No items found.', 'mrz-display-post-exp' ),
			'not_found_in_trash' => __( 'No items found in Trash.', 'mrz-display-post-exp' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_in_admin_bar'  => false,
			'show_in_rest'       => false,
			'menu_icon'          => $this->get_menu_icon(),
			'menu_position'      => 90,
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
			'hierarchical'       => false,
			'supports'           => array( 'title' ),
			'has_archive'        => false,
			'rewrite'            => false,
			'query_var'          => false,
		);

		register_post_type( MRZDPE_CPT, $args );
	}

	/**
	 * Icône SVG du menu en data URI : WordPress la recolore selon le schéma admin.
	 * Gris par défaut dans le fichier encodé, pour éviter un flash noir au chargement.
	 */
	private function get_menu_icon() {
		$svg = file_get_contents( MRZDPE_DIR . 'assets/menu-icon.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- fichier local du plugin.
		if ( ! $svg ) {
			return 'none';
		}
		$svg = str_replace( 'fill="black"', 'fill="#a7aaad"', $svg );
		return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- format attendu par menu_icon.
	}

	public function columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['mrzdpe_shortcode'] = __( 'Shortcode', 'mrz-display-post-exp' );
			}
		}
		return $new;
	}

	public function column_content( $column, $post_id ) {
		if ( 'mrzdpe_shortcode' !== $column ) {
			return;
		}
		printf(
			'<code>[mrzdpe id="%d"]</code>',
			(int) $post_id
		);
	}
}
