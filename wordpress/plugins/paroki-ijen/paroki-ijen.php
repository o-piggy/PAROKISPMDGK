<?php
/**
 * Plugin Name: Paroki Ijen – Konten Paroki
 * Description: Jenis konten, kolom isian, dan peran pengguna untuk website Paroki Santa Perawan Maria dari Gunung Karmel (Katedral Ijen) Malang. Dibuat sebagai plugin agar konten tetap aman walaupun tema diganti.
 * Version: 0.1.0
 * Author: Biro Media Komunikasi & IT Paroki Ijen
 * Text Domain: paroki-ijen
 * Requires PHP: 8.0
 */

defined( 'ABSPATH' ) || exit;

define( 'IJEN_VERSION', '0.1.0' );

/* -------------------------------------------------------------------------
 * 1. Definisi jenis konten & kolom isian
 *    'data' = true  → hanya Editor & Administrator yang boleh mengubah
 *                     (data resmi paroki: romo, jadwal misa, lingkungan).
 * ---------------------------------------------------------------------- */
function ijen_definisi() {
	return array(
		'pengumuman' => array(
			'nama'   => 'Pengumuman',
			'satu'   => 'Pengumuman',
			'slug'   => 'pengumuman',
			'icon'   => 'dashicons-megaphone',
			'data'   => false,
			'fitur'  => array( 'title', 'editor', 'thumbnail', 'author', 'excerpt', 'revisions' ),
			'kolom'  => array(
				'tanggal_acara'      => array( 'label' => 'Tanggal acara', 'type' => 'date' ),
				'jam_acara'          => array( 'label' => 'Jam acara', 'type' => 'text', 'placeholder' => 'contoh: 08.00 – 12.00 WIB' ),
				'lokasi'             => array( 'label' => 'Lokasi', 'type' => 'text', 'placeholder' => 'contoh: Aula Gereja Katedral' ),
				'tanggal_kadaluarsa' => array( 'label' => 'Tampil di beranda sampai', 'type' => 'date', 'help' => 'Setelah tanggal ini pengumuman otomatis hilang dari beranda (tetap ada di arsip). Kosongkan = tampil terus.' ),
			),
		),
		'warta' => array(
			'nama'   => 'Warta Mingguan',
			'satu'   => 'Warta Mingguan',
			'slug'   => 'warta',
			'icon'   => 'dashicons-media-document',
			'data'   => false,
			'fitur'  => array( 'title', 'editor', 'author', 'revisions' ),
			'kolom'  => array(
				'tanggal_minggu' => array( 'label' => 'Tanggal Minggu', 'type' => 'date' ),
				'nama_minggu'    => array( 'label' => 'Minggu liturgi', 'type' => 'text', 'placeholder' => 'contoh: Minggu Prapaskah ke-3' ),
			),
		),
		'katekese' => array(
			'nama'   => 'Katekese',
			'satu'   => 'Katekese',
			'slug'   => 'katekese',
			'icon'   => 'dashicons-book-alt',
			'data'   => false,
			'fitur'  => array( 'title', 'editor', 'thumbnail', 'author', 'excerpt', 'revisions' ),
			'kolom'  => array(
				'masa_liturgi' => array( 'label' => 'Masa liturgi', 'type' => 'select', 'options' => array( '', 'Adven', 'Natal', 'Biasa', 'Prapaskah', 'Paskah' ) ),
			),
		),
		'album' => array(
			'nama'   => 'Galeri',
			'satu'   => 'Album Foto',
			'slug'   => 'galeri',
			'icon'   => 'dashicons-format-gallery',
			'data'   => false,
			'fitur'  => array( 'title', 'editor', 'thumbnail', 'author' ),
			'kolom'  => array(
				'tanggal_foto' => array( 'label' => 'Tanggal foto', 'type' => 'date' ),
			),
		),
		'romo' => array(
			'nama'   => 'Romo & Rohaniwan',
			'satu'   => 'Romo / Rohaniwan',
			'slug'   => 'romo',
			'icon'   => 'dashicons-groups',
			'data'   => true,
			'fitur'  => array( 'title', 'editor', 'thumbnail' ),
			'kolom'  => array(
				'jabatan'    => array( 'label' => 'Jabatan', 'type' => 'text', 'placeholder' => 'contoh: Romo Paroki / Pastor Rekan / Uskup' ),
				'masa_tugas' => array( 'label' => 'Masa tugas', 'type' => 'text', 'placeholder' => 'contoh: 22 Juni 2025 – sekarang' ),
				'status'     => array( 'label' => 'Status', 'type' => 'select', 'options' => array( 'aktif' => 'Sedang berkarya', 'riwayat' => 'Riwayat (pernah berkarya)' ) ),
				'urutan'     => array( 'label' => 'Urutan tampil', 'type' => 'number', 'help' => 'Angka kecil tampil lebih dulu.' ),
			),
		),
		'jadwal_misa' => array(
			'nama'   => 'Jadwal Misa',
			'satu'   => 'Jadwal Misa',
			'slug'   => 'jadwal-misa',
			'icon'   => 'dashicons-clock',
			'data'   => true,
			'fitur'  => array( 'title' ),
			'judul'  => 'Nama tempat (contoh: Gereja Katedral, Kapel Sengkaling)',
			'kolom'  => array(
				'jenis'      => array( 'label' => 'Jenis misa', 'type' => 'select', 'options' => array( 'mingguan' => 'Misa Mingguan', 'harian' => 'Misa Harian', 'khusus' => 'Misa Khusus' ) ),
				'hari'       => array( 'label' => 'Hari', 'type' => 'text', 'placeholder' => 'contoh: Sabtu / Minggu / Senin – Jumat' ),
				'jam'        => array( 'label' => 'Jam', 'type' => 'text', 'placeholder' => 'contoh: 05.30, 07.30, 16.30' ),
				'keterangan' => array( 'label' => 'Keterangan', 'type' => 'text', 'placeholder' => 'contoh: Bahasa Jawa setiap Minggu ke-2' ),
				'urutan'     => array( 'label' => 'Urutan tampil', 'type' => 'number' ),
			),
		),
		'lingkungan' => array(
			'nama'   => 'Lingkungan',
			'satu'   => 'Lingkungan',
			'slug'   => 'lingkungan',
			'icon'   => 'dashicons-location-alt',
			'data'   => true,
			'fitur'  => array( 'title', 'editor', 'thumbnail', 'revisions' ),
			'judul'  => 'Nama lingkungan (contoh: St. Philipus)',
			'kolom'  => array(
				'pesta_pelindung' => array( 'label' => 'Tanggal pesta pelindung', 'type' => 'text', 'placeholder' => 'contoh: 3 Mei' ),
				'ketua'           => array( 'label' => 'Ketua lingkungan', 'type' => 'text' ),
				'jumlah_kk'       => array( 'label' => 'Jumlah KK', 'type' => 'number' ),
			),
		),
	);
}

/* -------------------------------------------------------------------------
 * 2. Registrasi jenis konten, taksonomi, dan meta
 * ---------------------------------------------------------------------- */
add_action( 'init', 'ijen_register' );
function ijen_register() {
	foreach ( ijen_definisi() as $type => $d ) {
		$args = array(
			'labels'        => array(
				'name'               => $d['nama'],
				'singular_name'      => $d['satu'],
				'menu_name'          => $d['nama'],
				'add_new'            => 'Tambah Baru',
				'add_new_item'       => 'Tambah ' . $d['satu'],
				'edit_item'          => 'Ubah ' . $d['satu'],
				'new_item'           => $d['satu'] . ' Baru',
				'view_item'          => 'Lihat ' . $d['satu'],
				'search_items'       => 'Cari ' . $d['nama'],
				'not_found'          => 'Belum ada ' . strtolower( $d['satu'] ),
				'not_found_in_trash' => 'Tidak ada di tong sampah',
				'all_items'          => 'Semua ' . $d['nama'],
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => true,
			'menu_icon'     => $d['icon'],
			'menu_position' => 5,
			'rewrite'       => array( 'slug' => $d['slug'], 'with_front' => false ),
			'supports'      => array_merge( $d['fitur'], array( 'custom-fields' ) ),
		);
		if ( $d['data'] ) {
			// Kapabilitas terpisah: edit_ijen_datas, publish_ijen_datas, dst.
			$args['capability_type'] = array( 'ijen_data', 'ijen_datas' );
			$args['map_meta_cap']    = true;
		}
		register_post_type( $type, $args );

		foreach ( $d['kolom'] as $key => $f ) {
			register_post_meta( $type, $key, array(
				'type'              => 'number' === $f['type'] ? 'integer' : 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'number' === $f['type'] ? 'absint' : 'sanitize_text_field',
				'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			) );
		}
	}

	register_taxonomy( 'wilayah', array( 'lingkungan' ), array(
		'labels'            => array(
			'name'          => 'Wilayah',
			'singular_name' => 'Wilayah',
			'add_new_item'  => 'Tambah Wilayah',
			'all_items'     => 'Semua Wilayah',
		),
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'wilayah', 'with_front' => false ),
		'capabilities'      => array(
			'manage_terms' => 'edit_ijen_datas',
			'edit_terms'   => 'edit_ijen_datas',
			'delete_terms' => 'edit_ijen_datas',
			'assign_terms' => 'edit_ijen_datas',
		),
	) );

	register_taxonomy( 'jenis_katekese', array( 'katekese' ), array(
		'labels'            => array( 'name' => 'Jenis Katekese', 'singular_name' => 'Jenis Katekese' ),
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'jenis-katekese', 'with_front' => false ),
	) );
}

/* -------------------------------------------------------------------------
 * 3. Kotak isian di layar edit (bisa dipakai di editor blok maupun klasik)
 * ---------------------------------------------------------------------- */
add_action( 'add_meta_boxes', function () {
	foreach ( ijen_definisi() as $type => $d ) {
		if ( $d['kolom'] ) {
			add_meta_box( 'ijen_kolom', 'Keterangan ' . $d['satu'], 'ijen_render_box', $type, 'normal', 'high', array( 'type' => $type ) );
		}
	}
} );

function ijen_render_box( $post, $box ) {
	$d = ijen_definisi()[ $box['args']['type'] ];
	wp_nonce_field( 'ijen_simpan', 'ijen_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( $d['kolom'] as $key => $f ) {
		$val = get_post_meta( $post->ID, $key, true );
		$id  = 'ijen_' . $key;
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . '</label></th><td>';
		if ( 'select' === $f['type'] ) {
			echo '<select id="' . esc_attr( $id ) . '" name="ijen[' . esc_attr( $key ) . ']">';
			foreach ( $f['options'] as $k => $label ) {
				$opt = is_int( $k ) ? $label : $k;
				echo '<option value="' . esc_attr( $opt ) . '"' . selected( $val, $opt, false ) . '>' . esc_html( '' === $label ? '— pilih —' : $label ) . '</option>';
			}
			echo '</select>';
		} else {
			printf(
				'<input type="%s" id="%s" name="ijen[%s]" value="%s" class="regular-text" placeholder="%s"%s>',
				esc_attr( $f['type'] ),
				esc_attr( $id ),
				esc_attr( $key ),
				esc_attr( $val ),
				esc_attr( $f['placeholder'] ?? '' ),
				'number' === $f['type'] ? ' min="0" step="1" style="width:8em"' : ''
			);
		}
		if ( ! empty( $f['help'] ) ) {
			echo '<p class="description">' . esc_html( $f['help'] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( ! isset( $_POST['ijen_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ijen_nonce'] ), 'ijen_simpan' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$defs = ijen_definisi();
	if ( empty( $defs[ $post->post_type ] ) ) {
		return;
	}
	$input = isset( $_POST['ijen'] ) && is_array( $_POST['ijen'] ) ? wp_unslash( $_POST['ijen'] ) : array();
	foreach ( $defs[ $post->post_type ]['kolom'] as $key => $f ) {
		$v = isset( $input[ $key ] ) ? sanitize_text_field( $input[ $key ] ) : '';
		if ( 'date' === $f['type'] && '' !== $v && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ) {
			$v = '';
		}
		if ( 'number' === $f['type'] ) {
			$v = '' === $v ? '' : absint( $v );
		}
		if ( '' === $v ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $v );
		}
	}
}, 10, 2 );

// Petunjuk judul yang ramah untuk jadwal & lingkungan.
add_filter( 'enter_title_here', function ( $text, $post ) {
	$d = ijen_definisi()[ $post->post_type ] ?? null;
	return $d['judul'] ?? $text;
}, 10, 2 );

/* -------------------------------------------------------------------------
 * 4. Pengumuman: kadaluarsa
 * ---------------------------------------------------------------------- */

/** Ambil pengumuman yang masih aktif (belum kadaluarsa), terbaru dulu. */
function ijen_pengumuman_aktif( $jumlah = 6 ) {
	$hari_ini = wp_date( 'Y-m-d' );
	return get_posts( array(
		'post_type'      => 'pengumuman',
		'posts_per_page' => $jumlah,
		'meta_query'     => array(
			'relation' => 'OR',
			array( 'key' => 'tanggal_kadaluarsa', 'compare' => 'NOT EXISTS' ),
			array( 'key' => 'tanggal_kadaluarsa', 'value' => $hari_ini, 'compare' => '>=', 'type' => 'DATE' ),
		),
	) );
}

/** Shortcode [pengumuman_aktif jumlah="6"] untuk dipasang di beranda. */
add_shortcode( 'pengumuman_aktif', function ( $atts ) {
	$atts  = shortcode_atts( array( 'jumlah' => 6 ), $atts );
	$items = ijen_pengumuman_aktif( (int) $atts['jumlah'] );
	if ( ! $items ) {
		return '<p class="ijen-kosong">Belum ada pengumuman.</p>';
	}
	$out = '<ul class="ijen-pengumuman">';
	foreach ( $items as $p ) {
		$tgl  = get_post_meta( $p->ID, 'tanggal_acara', true );
		$out .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">';
		if ( has_post_thumbnail( $p ) ) {
			$out .= get_the_post_thumbnail( $p, 'medium' );
		}
		$out .= '<strong>' . esc_html( get_the_title( $p ) ) . '</strong>';
		if ( $tgl ) {
			$out .= '<span>' . esc_html( wp_date( 'j F Y', strtotime( $tgl ) ) ) . '</span>';
		}
		$out .= '</a></li>';
	}
	return $out . '</ul>';
} );

/* -------------------------------------------------------------------------
 * 5. Kolom tambahan di daftar admin
 * ---------------------------------------------------------------------- */
$ijen_kolom_admin = array(
	'pengumuman'  => array( 'tanggal_acara' => 'Tanggal acara', 'tanggal_kadaluarsa' => 'Status' ),
	'warta'       => array( 'tanggal_minggu' => 'Tanggal Minggu', 'nama_minggu' => 'Minggu liturgi' ),
	'romo'        => array( 'jabatan' => 'Jabatan', 'status' => 'Status' ),
	'jadwal_misa' => array( 'jenis' => 'Jenis', 'hari' => 'Hari', 'jam' => 'Jam' ),
	'lingkungan'  => array( 'ketua' => 'Ketua', 'pesta_pelindung' => 'Pesta pelindung' ),
);
foreach ( $ijen_kolom_admin as $type => $cols ) {
	add_filter( "manage_{$type}_posts_columns", function ( $c ) use ( $cols ) {
		$date = $c['date'] ?? null;
		unset( $c['date'] );
		$c = array_merge( $c, $cols );
		if ( $date ) {
			$c['date'] = $date;
		}
		return $c;
	} );
	add_action( "manage_{$type}_posts_custom_column", function ( $col, $post_id ) use ( $type ) {
		$v = get_post_meta( $post_id, $col, true );
		if ( 'pengumuman' === $type && 'tanggal_kadaluarsa' === $col ) {
			if ( ! $v ) {
				echo '<span style="color:#2271b1">Tampil terus</span>';
			} elseif ( $v < wp_date( 'Y-m-d' ) ) {
				echo '<span style="color:#b32d2e">Kadaluarsa (' . esc_html( wp_date( 'j M Y', strtotime( $v ) ) ) . ')</span>';
			} else {
				echo '<span style="color:#008a20">Aktif s.d. ' . esc_html( wp_date( 'j M Y', strtotime( $v ) ) ) . '</span>';
			}
			return;
		}
		if ( $v && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ) {
			$v = wp_date( 'j F Y', strtotime( $v ) );
		}
		$labels = array( 'aktif' => 'Sedang berkarya', 'riwayat' => 'Riwayat', 'mingguan' => 'Mingguan', 'harian' => 'Harian', 'khusus' => 'Khusus' );
		echo esc_html( $labels[ $v ] ?? ( '' === $v ? '—' : $v ) );
	}, 10, 2 );
}

// Urutkan jadwal misa & romo berdasarkan kolom "urutan" di admin dan situs.
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! in_array( $q->get( 'post_type' ), array( 'jadwal_misa', 'romo' ), true ) || $q->get( 'orderby' ) ) {
		return;
	}
	$q->set( 'meta_key', 'urutan' );
	$q->set( 'orderby', array( 'meta_value_num' => 'ASC', 'title' => 'ASC' ) );
	$q->set( 'meta_query', array( 'relation' => 'OR', array( 'key' => 'urutan', 'compare' => 'EXISTS' ), array( 'key' => 'urutan', 'compare' => 'NOT EXISTS' ) ) );
} );

/* -------------------------------------------------------------------------
 * 6. Peran pengguna (dijalankan saat plugin diaktifkan / versi berubah)
 * ---------------------------------------------------------------------- */
function ijen_setup_peran() {
	$data_caps = array(
		'edit_ijen_datas', 'edit_others_ijen_datas', 'publish_ijen_datas', 'read_private_ijen_datas',
		'delete_ijen_datas', 'delete_others_ijen_datas', 'delete_published_ijen_datas', 'delete_private_ijen_datas',
		'edit_published_ijen_datas', 'edit_private_ijen_datas',
	);
	foreach ( array( 'administrator', 'editor' ) as $r ) {
		$role = get_role( $r );
		if ( $role ) {
			foreach ( $data_caps as $cap ) {
				$role->add_cap( $cap );
			}
		}
	}
	// Kontributor lingkungan boleh mengunggah foto untuk tulisannya.
	if ( $c = get_role( 'contributor' ) ) {
		$c->add_cap( 'upload_files' );
	}

	// Nama peran dalam bahasa yang dipahami pengurus.
	$nama = array(
		'administrator' => 'Administrator (Tim IT)',
		'editor'        => 'Editor (Komsos)',
		'author'        => 'Penulis (Bidang/Seksi)',
		'contributor'   => 'Kontributor (Lingkungan)',
		'subscriber'    => 'Pelanggan',
	);
	$roles = get_option( wp_roles()->role_key );
	foreach ( $nama as $r => $label ) {
		if ( isset( $roles[ $r ] ) ) {
			$roles[ $r ]['name'] = $label;
		}
	}
	update_option( wp_roles()->role_key, $roles );
}

/* -------------------------------------------------------------------------
 * 7. Data awal: 12 wilayah & jenis katekese
 * ---------------------------------------------------------------------- */
function ijen_data_awal() {
	for ( $i = 1; $i <= 12; $i++ ) {
		if ( ! term_exists( "Wilayah $i", 'wilayah' ) ) {
			wp_insert_term( "Wilayah $i", 'wilayah', array( 'slug' => "wilayah-$i" ) );
		}
	}
	foreach ( array( 'Mimbar Katekese' => 'mimbar-katekese', 'Dei Verbum' => 'dei-verbum' ) as $n => $s ) {
		if ( ! term_exists( $n, 'jenis_katekese' ) ) {
			wp_insert_term( $n, 'jenis_katekese', array( 'slug' => $s ) );
		}
	}
	$cat = get_category_by_slug( 'uncategorized' ) ?: get_category_by_slug( 'tak-berkategori' );
	if ( $cat ) {
		wp_update_term( $cat->term_id, 'category', array( 'name' => 'Berita Paroki', 'slug' => 'berita' ) );
	}
}

register_activation_hook( __FILE__, function () {
	ijen_register();
	ijen_setup_peran();
	ijen_data_awal();
	update_option( 'ijen_version', IJEN_VERSION );
	flush_rewrite_rules();
} );

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

// Jalankan ulang setup bila versi plugin berubah (tanpa perlu nonaktif/aktif).
add_action( 'init', function () {
	if ( get_option( 'ijen_version' ) !== IJEN_VERSION ) {
		ijen_setup_peran();
		ijen_data_awal();
		update_option( 'ijen_version', IJEN_VERSION );
		flush_rewrite_rules();
	}
}, 20 );

// "Pos" bawaan WordPress ditampilkan sebagai "Berita".
add_action( 'init', function () {
	$o = get_post_type_object( 'post' );
	if ( ! $o ) {
		return;
	}
	$l = $o->labels;
	$l->name = $l->menu_name = $l->all_items = 'Berita';
	$l->singular_name = 'Berita';
	$l->add_new_item  = 'Tambah Berita';
	$l->edit_item     = 'Ubah Berita';
	$l->search_items  = 'Cari Berita';
	$l->not_found     = 'Belum ada berita';
} );
