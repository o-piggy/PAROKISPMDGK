<?php
/**
 * Tema Ijen – fungsi tema.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IJEN_THEME_VERSION', '1.0.0' );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 120,
		'width'       => 120,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	add_image_size( 'ijen-card', 640, 420, true );
	add_image_size( 'ijen-poster', 600, 850, false );
	add_image_size( 'ijen-portrait', 400, 500, true );

	register_nav_menus( array(
		'utama'  => 'Menu Utama (atas)',
		'footer' => 'Menu Footer',
	) );

	add_editor_style( 'assets/css/editor.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'ijen', get_stylesheet_uri(), array(), IJEN_THEME_VERSION );
	wp_enqueue_script( 'ijen-nav', get_template_directory_uri() . '/assets/js/nav.js', array(), IJEN_THEME_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

/* --- Customizer: foto & teks hero beranda --- */
add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'ijen_beranda', array(
		'title'    => 'Beranda',
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'ijen_hero_image', array( 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'ijen_hero_image', array(
		'label'     => 'Foto besar di beranda',
		'section'   => 'ijen_beranda',
		'mime_type' => 'image',
	) ) );

	$wp_customize->add_setting( 'ijen_hero_kecil', array(
		'default'           => 'Katedral Ijen · Keuskupan Malang',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'ijen_hero_kecil', array(
		'label'   => 'Teks kecil di atas judul',
		'section' => 'ijen_beranda',
	) );

	$wp_customize->add_setting( 'ijen_hero_judul', array(
		'default'           => 'Paroki Santa Perawan Maria dari Gunung Karmel',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'ijen_hero_judul', array(
		'label'   => 'Judul besar',
		'section' => 'ijen_beranda',
	) );

	$wp_customize->add_setting( 'ijen_hero_teks', array(
		'default'           => 'Persekutuan umat beriman yang disinari terang Kitab Suci, menjadi garam dan terang bagi sesama.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'ijen_hero_teks', array(
		'label'   => 'Kalimat sambutan',
		'section' => 'ijen_beranda',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'ijen_banner', array( 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'ijen_banner', array(
		'label'       => 'Banner masa liturgi (opsional)',
		'description' => 'mis. poster Adven / Prapaskah. Tampil di bawah jadwal Misa.',
		'section'     => 'ijen_beranda',
		'mime_type'   => 'image',
	) ) );

	$wp_customize->add_setting( 'ijen_catatan_misa', array( 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'ijen_catatan_misa', array(
		'label'       => 'Catatan jadwal Misa (opsional)',
		'description' => 'mis. perubahan jadwal saat Hari Raya. Tampil di bawah jadwal.',
		'section'     => 'ijen_beranda',
		'type'        => 'textarea',
	) );

	/* Info Paroki: alamat & kontak (footer). */
	$wp_customize->add_section( 'ijen_info', array(
		'title'       => 'Info Paroki (alamat & kontak)',
		'description' => 'Tampil di bagian bawah setiap halaman. Jadwal Misa diatur di menu "Jadwal Misa".',
		'priority'    => 31,
	) );
	foreach ( ijen_info_fields() as $key => $field ) {
		$is_url = in_array( $key, array( 'peta_url', 'instagram', 'youtube', 'facebook' ), true );
		$wp_customize->add_setting( 'ijen_info_' . $key, array(
			'sanitize_callback' => $is_url ? 'esc_url_raw' : ( 'textarea' === $field[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
		) );
		$wp_customize->add_control( 'ijen_info_' . $key, array(
			'label'   => $field[0],
			'section' => 'ijen_info',
			'type'    => $is_url ? 'url' : $field[1],
		) );
	}
} );

/** Kolom Info Paroki: kunci => array( label, tipe ). */
function ijen_info_fields() {
	return array(
		'alamat'     => array( 'Alamat', 'text' ),
		'telepon'    => array( 'Telepon sekretariat', 'text' ),
		'whatsapp'   => array( 'WhatsApp sekretariat', 'text' ),
		'email'      => array( 'Email', 'text' ),
		'jam_kantor' => array( 'Jam pelayanan sekretariat (satu baris satu jadwal)', 'textarea' ),
		'peta_url'   => array( 'Link Google Maps', 'url' ),
		'instagram'  => array( 'Instagram (URL)', 'url' ),
		'youtube'    => array( 'YouTube (URL)', 'url' ),
		'facebook'   => array( 'Facebook (URL)', 'url' ),
	);
}

/**
 * Jadwal Misa dari plugin Paroki Ijen, dikelompokkan per jenis.
 * Mengembalikan array( 'mingguan' => [post, ...], 'harian' => [...], 'khusus' => [...] ).
 */
function ijen_jadwal_misa() {
	if ( ! post_type_exists( 'jadwal_misa' ) ) {
		return array();
	}
	$posts = get_posts( array(
		'post_type'      => 'jadwal_misa',
		'posts_per_page' => 100,
		'meta_query'     => array(
			'relation'   => 'OR',
			'urutan_ada' => array( 'key' => 'urutan', 'compare' => 'EXISTS', 'type' => 'NUMERIC' ),
			array( 'key' => 'urutan', 'compare' => 'NOT EXISTS' ),
		),
		'orderby'        => array( 'urutan_ada' => 'ASC', 'title' => 'ASC' ),
	) );
	$groups = array( 'mingguan' => array(), 'harian' => array(), 'khusus' => array() );
	foreach ( $posts as $p ) {
		$jenis = get_post_meta( $p->ID, 'jenis', true );
		$groups[ isset( $groups[ $jenis ] ) ? $jenis : 'khusus' ][] = $p;
	}
	return array_filter( $groups );
}

/** Label jenis Misa. */
function ijen_jenis_misa_label( $jenis ) {
	$map = array( 'mingguan' => 'Misa Mingguan', 'harian' => 'Misa Harian', 'khusus' => 'Misa Khusus' );
	return isset( $map[ $jenis ] ) ? $map[ $jenis ] : 'Misa';
}

/** Romo dengan status tertentu ("aktif" / "riwayat"), urut kolom "urutan". */
function ijen_romo( $status = 'aktif' ) {
	if ( ! post_type_exists( 'romo' ) ) {
		return array();
	}
	return get_posts( array(
		'post_type'      => 'romo',
		'posts_per_page' => 50,
		'meta_query'     => array(
			'relation' => 'AND',
			array( 'key' => 'status', 'value' => $status ),
			array(
				'relation'   => 'OR',
				'urutan_ada' => array( 'key' => 'urutan', 'compare' => 'EXISTS', 'type' => 'NUMERIC' ),
				array( 'key' => 'urutan', 'compare' => 'NOT EXISTS' ),
			),
		),
		'orderby'        => array( 'urutan_ada' => 'ASC', 'title' => 'ASC' ),
	) );
}

/** Tanggal Y-m-d → "9 November 2025". */
function ijen_format_tgl( $ymd ) {
	return $ymd ? wp_date( 'j F Y', strtotime( $ymd . ' 12:00:00' ) ) : '';
}

/** URL foto hero (dari Customizer, atau foto bawaan tema). */
function ijen_hero_url() {
	$id = get_theme_mod( 'ijen_hero_image' );
	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, 'full' );
		if ( $src ) {
			return $src;
		}
	}
	return get_template_directory_uri() . '/assets/img/gereja-ijen.jpg';
}

/** Tanggal format Indonesia. */
function ijen_tanggal( $post = null ) {
	return get_the_date( 'j F Y', $post );
}

/** Label jenis konten untuk badge kartu. */
function ijen_type_label( $post = null ) {
	$type = get_post_type( $post );
	$map  = array(
		'post'       => 'Berita',
		'pengumuman' => 'Pengumuman',
		'warta'      => 'Warta Paroki',
		'katekese'    => 'Katekese',
		'album'       => 'Galeri',
		'lingkungan'  => 'Lingkungan',
		'romo'        => 'Romo & Rohaniwan',
		'jadwal_misa' => 'Jadwal Misa',
		'page'        => 'Halaman',
	);
	return isset( $map[ $type ] ) ? $map[ $type ] : '';
}

/** Fallback menu bila admin belum membuat menu. */
function ijen_menu_fallback() {
	$items = array(
		home_url( '/' )                       => 'Beranda',
		get_post_type_archive_link( 'pengumuman' ) => 'Pengumuman',
		get_post_type_archive_link( 'warta' )      => 'Warta Paroki',
		get_post_type_archive_link( 'katekese' )   => 'Katekese',
		get_post_type_archive_link( 'jadwal_misa' ) => 'Jadwal Misa',
		get_post_type_archive_link( 'album' )      => 'Galeri',
		get_post_type_archive_link( 'lingkungan' ) => 'Lingkungan',
	);
	echo '<ul class="menu">';
	foreach ( $items as $url => $label ) {
		if ( $url ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
		}
	}
	echo '</ul>';
}

/** Judul arsip tanpa awalan "Arsip:". */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/** Ringkasan lebih pendek. */
add_filter( 'excerpt_length', function () {
	return 24;
} );
add_filter( 'excerpt_more', function () {
	return '…';
} );

/** Ambil satu nilai Info Paroki (Customizer). */
function ijen_t_info( $key ) {
	return (string) get_theme_mod( 'ijen_info_' . $key, '' );
}

/** Teks multi-baris → array baris tidak kosong. */
function ijen_t_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/** Pengumuman di arsip & pencarian: tampilkan yang masih berlaku dulu. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'album' ) ) {
		$q->set( 'posts_per_page', 12 );
	}
	if ( $q->is_post_type_archive( 'jadwal_misa' ) || $q->is_post_type_archive( 'romo' ) ) {
		$q->set( 'posts_per_page', -1 );
	}
} );

/** Matikan komentar (tidak dipakai, mengurangi spam). */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
