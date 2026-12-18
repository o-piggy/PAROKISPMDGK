<?php
/**
 * Migrasi konten situs lama (PHP + file .txt) ke WordPress.
 *
 * Pemakaian (dari Command Prompt / PowerShell):
 *   C:\xampp\php\php.exe migrate.php <folder-wordpress> <folder-situs-lama>
 * Contoh:
 *   C:\xampp\php\php.exe migrate.php C:\xampp\htdocs\ijen "C:\Users\carel\Desktop\OMK IJEN\Gereja"
 *
 * Aman dijalankan berulang: konten yang sudah dipindah (ditandai meta _ijen_source)
 * akan dilewati, bukan digandakan.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit( "Hanya untuk command line.\n" );
}

if ( $argc < 3 ) {
	exit( "Pemakaian: php migrate.php <folder-wordpress> <folder-situs-lama>\n" );
}

$wp_dir  = rtrim( str_replace( '\\', '/', $argv[1] ), '/' );
$src_dir = rtrim( str_replace( '\\', '/', $argv[2] ), '/' );

if ( ! file_exists( $wp_dir . '/wp-load.php' ) ) {
	exit( "wp-load.php tidak ditemukan di $wp_dir\n" );
}
if ( ! is_dir( $src_dir . '/rel_berita' ) ) {
	exit( "Folder situs lama tidak valid: $src_dir\n" );
}

$_SERVER['HTTP_HOST']   = 'localhost';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['SERVER_NAME'] = 'localhost';

require $wp_dir . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/nav-menu.php';

@set_time_limit( 0 );

$GLOBALS['IJM_SRC']   = $src_dir;
$GLOBALS['IJM_STATS'] = array();

/* ------------------------------------------------------------------ */
/* Utilitas                                                            */
/* ------------------------------------------------------------------ */

function ijm_log( $msg ) {
	echo $msg . "\n";
}

function ijm_stat( $key ) {
	$GLOBALS['IJM_STATS'][ $key ] = ( isset( $GLOBALS['IJM_STATS'][ $key ] ) ? $GLOBALS['IJM_STATS'][ $key ] : 0 ) + 1;
}

/** Baca file teks; ubah ke UTF-8 bila perlu. */
function ijm_read( $path ) {
	$text = file_get_contents( $path );
	$text = preg_replace( '/^\xEF\xBB\xBF/', '', $text );
	if ( ! mb_check_encoding( $text, 'UTF-8' ) ) {
		$text = mb_convert_encoding( $text, 'UTF-8', 'Windows-1252' );
	}
	return str_replace( array( "\r\r\n", "\r\n", "\r" ), "\n", $text );
}

/**
 * Pecah file berformat:
 *   [Judul:   ]Isi judul
 *   [Tanggal: ]2025-01-01
 *   [Isi:]
 *   ...isi...
 */
function ijm_parse( $path ) {
	$lines   = explode( "\n", ijm_read( $path ) );
	$headers = array();
	$body    = array();
	$in_body = false;
	foreach ( $lines as $line ) {
		if ( $in_body ) {
			$body[] = $line;
			continue;
		}
		// Toleran terhadap salah ketik "{Judul: ]".
		if ( preg_match( '/^[\[{]([^\]}]*)[\]}](.*)$/', $line, $m ) ) {
			$key = strtolower( trim( rtrim( trim( $m[1] ), ':' ) ) );
			if ( 'isi' === $key ) {
				$in_body = true;
				if ( trim( $m[2] ) !== '' ) {
					$body[] = $m[2];
				}
				continue;
			}
			$headers[ $key ] = trim( $m[2] );
		}
	}
	return array( $headers, trim( implode( "\n", $body ) ) );
}

/** Tanggal dari awalan nama file (YYYYMMDD_...). */
function ijm_date_from_name( $name ) {
	if ( preg_match( '/(\d{4})(\d{2})(\d{2})/', basename( $name ), $m ) && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ) {
		return sprintf( '%s-%s-%s', $m[1], $m[2], $m[3] );
	}
	return current_time( 'Y-m-d' );
}

/** Tanggal posting; tidak boleh di masa depan (agar langsung terbit). */
function ijm_post_date( $ymd ) {
	$today = current_time( 'Y-m-d' );
	if ( $ymd > $today ) {
		$ymd = $today;
	}
	return $ymd . ' 08:00:00';
}

function ijm_allowed_html() {
	$cell = array( 'colspan' => true, 'rowspan' => true );
	return array(
		'p' => array(), 'br' => array(), 'b' => array(), 'strong' => array(), 'i' => array(), 'em' => array(), 'u' => array(),
		'ul' => array(), 'ol' => array(), 'li' => array(), 'hr' => array(), 'pre' => array(), 'blockquote' => array(), 'div' => array(),
		'h2' => array(), 'h3' => array(), 'h4' => array(), 'sup' => array(), 'sub' => array(),
		'a' => array( 'href' => true, 'target' => true, 'rel' => true ),
		'img' => array( 'src' => true, 'alt' => true ),
		'table' => array(), 'thead' => array(), 'tbody' => array(), 'tr' => array(), 'th' => $cell, 'td' => $cell,
		'figure' => array(), 'figcaption' => array(),
	);
}

/** Bersihkan HTML dari konten lama menjadi HTML rapi untuk WordPress. */
function ijm_clean( $html, $autop = true ) {
	// Tag khusus sistem lama: <f1>..</f>, <font1>, <w-Red>, dll.
	$html = preg_replace( '#</?(f-?\d|font\d|f|w-[a-z]+)>#i', '', $html );
	// Salah ketik "<lio", "<lKesempatan".
	$html = preg_replace( '/<li(?=[a-z])/i', '<li>', $html );
	$html = preg_replace( '/<l(?=[A-Z])/', '<li>', $html );
	$html = preg_replace( '#</?(center|font|span)\b[^>]*>#i', '', $html );
	$html = preg_replace( '#<b\b[^>]*>#i', '<strong>', $html );
	$html = preg_replace( '#</b>#i', '</strong>', $html );
	$html = preg_replace( '#<textarea\b[^>]*>#i', '<pre>', $html );
	$html = preg_replace( '#</textarea>#i', '</pre>', $html );
	$html = str_replace( array( '&emsp;', '&ensp;' ), ' ', $html );
	if ( $autop ) {
		$html = wpautop( $html );
	}
	$html = wp_kses( $html, ijm_allowed_html() );
	$html = make_clickable( $html );
	// Rapikan paragraf / div kosong.
	$html = preg_replace( '#<(p|div)>(\s|&nbsp;|<br\s*/?>)*</\1>#i', '', $html );
	$html = preg_replace( "/\n{3,}/", "\n\n", $html );
	return trim( $html );
}

/** Bersihkan halaman PHP lama (hapus kode PHP, style, script). */
function ijm_clean_php_page( $path ) {
	$html = ijm_read( $path );
	$html = preg_replace( '#<\?php.*?(\?>|$)#s', '', $html );
	$html = preg_replace( '#<(style|script)\b.*?</\1>#is', '', $html );
	$html = preg_replace( '#<!--.*?-->#s', '', $html );
	return $html;
}

/** Tebak masa liturgi dari awal teks katekese ("HARI MINGGU ADVEN KETIGA", dll.). */
function ijm_masa_liturgi( $text ) {
	$head = mb_strtoupper( mb_substr( wp_strip_all_tags( $text ), 0, 300 ) );
	$map  = array( 'PRAPASKAH' => 'Prapaskah', 'ADVEN' => 'Adven', 'NATAL' => 'Natal', 'PASKAH' => 'Paskah', 'MINGGU BIASA' => 'Biasa' );
	foreach ( $map as $needle => $masa ) {
		if ( false !== strpos( $head, $needle ) ) {
			return $masa;
		}
	}
	return '';
}

/** Cari post yang sudah dimigrasi dari sumber tertentu. */
function ijm_existing( $source, $post_type = 'any' ) {
	$found = get_posts( array(
		'post_type'      => $post_type,
		'post_status'    => 'any',
		'meta_key'       => '_ijen_source',
		'meta_value'     => $source,
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );
	return $found ? (int) $found[0] : 0;
}

/** Masukkan gambar ke Media Library (sekali saja per file). */
function ijm_image( $abs_path, $parent = 0, $caption = '' ) {
	if ( ! file_exists( $abs_path ) ) {
		return 0;
	}
	$rel = ltrim( str_replace( $GLOBALS['IJM_SRC'], '', str_replace( '\\', '/', $abs_path ) ), '/' );
	$id  = ijm_existing( $rel, 'attachment' );
	if ( $id ) {
		return $id;
	}
	$name   = sanitize_file_name( basename( $abs_path ) );
	$upload = wp_upload_bits( $name, null, file_get_contents( $abs_path ) );
	if ( ! empty( $upload['error'] ) ) {
		ijm_log( '  ! Gagal upload ' . $rel . ': ' . $upload['error'] );
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment( array(
		'post_mime_type' => $type['type'],
		'post_title'     => preg_replace( '/\.[^.]+$/', '', str_replace( '_', ' ', basename( $abs_path ) ) ),
		'post_excerpt'   => $caption,
		'post_status'    => 'inherit',
	), $upload['file'], $parent );
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_ijen_source', $rel );
	ijm_stat( 'gambar' );
	return $id;
}

/** Gambar pendamping: <stem>A.jpg, <stem>B.jpg, ... */
function ijm_sibling_images( $txt_path ) {
	$stem  = preg_replace( '/\.txt$/i', '', $txt_path );
	$found = array();
	foreach ( range( 'A', 'Z' ) as $letter ) {
		foreach ( array( 'jpg', 'jpeg', 'png', 'JPG', 'PNG' ) as $ext ) {
			if ( file_exists( "$stem$letter.$ext" ) ) {
				$found[] = "$stem$letter.$ext";
				break;
			}
		}
	}
	return $found;
}

/**
 * Buat post bila belum ada. Mengembalikan ID (baru atau lama).
 * $update = true: post lama ikut diperbarui (judul/isi) bila berbeda.
 */
function ijm_insert( $postarr, $source, &$created = null, $update = false ) {
	$existing = ijm_existing( $source, $postarr['post_type'] );
	if ( $existing ) {
		$created = false;
		if ( $update ) {
			$old     = get_post( $existing );
			$changes = array( 'ID' => $existing );
			foreach ( array( 'post_title', 'post_content' ) as $field ) {
				if ( isset( $postarr[ $field ] ) && $old->$field !== $postarr[ $field ] ) {
					$changes[ $field ] = $postarr[ $field ];
				}
			}
			if ( count( $changes ) > 1 ) {
				wp_update_post( wp_slash( $changes ) );
				ijm_stat( $postarr['post_type'] . ' (diperbarui)' );
			}
		}
		return $existing;
	}
	$postarr = array_merge( array( 'post_status' => 'publish', 'post_author' => get_current_user_id() ), $postarr );
	$id      = wp_insert_post( wp_slash( $postarr ), true );
	if ( is_wp_error( $id ) ) {
		ijm_log( '  ! Gagal menyimpan ' . $source . ': ' . $id->get_error_message() );
		return 0;
	}
	update_post_meta( $id, '_ijen_source', $source );
	$created = true;
	ijm_stat( $postarr['post_type'] );
	return $id;
}

/** Pasang gambar ke post: gambar pertama = gambar utama, sisanya galeri. */
function ijm_attach_images( $post_id, $files, $gallery_in_content = true ) {
	$ids = array();
	foreach ( $files as $file ) {
		$img = ijm_image( $file, $post_id );
		if ( $img ) {
			$ids[] = $img;
		}
	}
	if ( ! $ids ) {
		return;
	}
	set_post_thumbnail( $post_id, $ids[0] );
	$extra = array_slice( $ids, 1 );
	if ( $gallery_in_content && $extra ) {
		$post = get_post( $post_id );
		wp_update_post( array(
			'ID'           => $post_id,
			'post_content' => $post->post_content . "\n\n[gallery ids=\"" . implode( ',', $extra ) . "\" columns=\"3\" link=\"file\" size=\"medium\"]",
		) );
	}
}

function ijm_term( $name, $taxonomy, $slug = '' ) {
	$term = get_term_by( 'name', $name, $taxonomy );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$res = wp_insert_term( $name, $taxonomy, $slug ? array( 'slug' => $slug ) : array() );
	return is_wp_error( $res ) ? 0 : (int) $res['term_id'];
}

function ijm_page( $title, $slug, $content, $source ) {
	$id = ijm_insert( array(
		'post_type'    => 'page',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => $content,
	), $source, $created );
	ijm_log( ( $created ? '  + ' : '  = ' ) . "Halaman: $title" );
	return $id;
}

/** Ganti src="rel_images/..." di HTML dengan URL Media Library. */
function ijm_replace_images( $html, $base_dir, $post_id ) {
	return preg_replace_callback( '#<img\b[^>]*\bsrc=["\']([^"\']+)["\'][^>]*>#i', function ( $m ) use ( $base_dir, $post_id ) {
		$src = $m[1];
		if ( preg_match( '#^https?://#', $src ) ) {
			return $m[0];
		}
		$path = $base_dir . '/' . ltrim( $src, '/' );
		if ( ! file_exists( $path ) ) {
			$path = $GLOBALS['IJM_SRC'] . '/' . ltrim( $src, '/' );
		}
		if ( preg_match( '/icon_|garis/', $src ) ) {
			return ''; // Ikon dekorasi sistem lama.
		}
		$id = ijm_image( $path, $post_id );
		return $id ? wp_get_attachment_image( $id, 'large' ) : '';
	}, $html );
}

/* ------------------------------------------------------------------ */
/* 0. Persiapan: tema, plugin, pengaturan                              */
/* ------------------------------------------------------------------ */

ijm_log( '== Persiapan ==' );

$admins = get_users( array( 'role' => 'administrator', 'number' => 1 ) );
if ( ! $admins ) {
	exit( "Belum ada user Administrator. Selesaikan instalasi WordPress dulu.\n" );
}
wp_set_current_user( $admins[0]->ID );

// Struktur konten berasal dari plugin "Paroki Ijen – Konten Paroki" (paroki-ijen).
if ( ! function_exists( 'ijen_definisi' ) || ! post_type_exists( 'album' ) ) {
	exit( "Plugin paroki-ijen belum aktif. Aktifkan dulu di Plugin → Plugin Terpasang.\n" );
}
if ( function_exists( 'ijen_data_awal' ) ) {
	ijen_data_awal(); // Pastikan 12 wilayah & jenis katekese ada.
}

// Pindahkan konten contoh bawaan WordPress ke tong sampah (masih bisa dipulihkan).
foreach ( array( array( 'post', array( 'hello-world', 'halo-dunia' ) ), array( 'page', array( 'sample-page', 'contoh-halaman', 'halaman-contoh', 'laman-contoh' ) ) ) as $sample ) {
	foreach ( $sample[1] as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, $sample[0] );
		if ( $p && ! get_post_meta( $p->ID, '_ijen_source', true ) ) {
			wp_trash_post( $p->ID );
			ijm_log( '  Konten contoh "' . $p->post_title . '" dipindah ke tong sampah.' );
		}
	}
}

if ( 'ijen' !== get_stylesheet() ) {
	switch_theme( 'ijen' );
	ijm_log( '  Tema Ijen diaktifkan.' );
}

update_option( 'blogname', 'Paroki SPMdGK Katedral Ijen' );
update_option( 'blogdescription', 'Santa Perawan Maria dari Gunung Karmel · Keuskupan Malang' );
update_option( 'timezone_string', 'Asia/Jakarta' );
update_option( 'date_format', 'j F Y' );
update_option( 'time_format', 'H.i' );
update_option( 'start_of_week', 0 );
update_option( 'default_comment_status', 'closed' );
update_option( 'default_ping_status', 'closed' );
update_option( 'posts_per_page', 12 );

/* ------------------------------------------------------------------ */
/* 1. Berita                                                           */
/* ------------------------------------------------------------------ */

ijm_log( '== Berita ==' );
foreach ( glob( $src_dir . '/rel_berita/*.txt' ) as $file ) {
	list( $h, $body ) = ijm_parse( $file );
	$title = isset( $h['judul'] ) && $h['judul'] ? $h['judul'] : basename( $file, '.txt' );
	$date  = ! empty( $h['tanggal'] ) ? $h['tanggal'] : ijm_date_from_name( $file );
	$id    = ijm_insert( array(
		'post_type'    => 'post',
		'post_title'   => $title,
		'post_content' => ijm_clean( $body ),
		'post_date'    => ijm_post_date( $date ),
	), 'rel_berita/' . basename( $file ), $created );
	if ( $id && $created ) {
		ijm_attach_images( $id, ijm_sibling_images( $file ) );
	}
	ijm_log( ( $created ? '  + ' : '  = ' ) . $title );
}

/* ------------------------------------------------------------------ */
/* 2. Pengumuman / Info Umum (poster + tanggal kadaluarsa)             */
/* ------------------------------------------------------------------ */

ijm_log( '== Pengumuman ==' );
foreach ( glob( $src_dir . '/rel_info_umum/*.txt' ) as $file ) {
	list( $h, $body ) = ijm_parse( $file );
	$title  = ! empty( $h['judul'] ) ? $h['judul'] : basename( $file, '.txt' );
	$expire = ! empty( $h['tanggal kadaluarsa'] ) ? $h['tanggal kadaluarsa'] : '';
	$id     = ijm_insert( array(
		'post_type'    => 'pengumuman',
		'post_title'   => $title,
		'post_content' => ijm_clean( $body ),
		'post_date'    => ijm_post_date( ijm_date_from_name( $file ) ),
	), 'rel_info_umum/' . basename( $file ), $created );
	if ( $id && $created ) {
		update_post_meta( $id, 'tanggal_acara', ijm_date_from_name( $file ) );
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $expire ) ) {
			update_post_meta( $id, 'tanggal_kadaluarsa', $expire );
		}
		ijm_attach_images( $id, ijm_sibling_images( $file ) );
	}
	ijm_log( ( $created ? '  + ' : '  = ' ) . $title );
}

/* ------------------------------------------------------------------ */
/* 3. Warta Paroki mingguan                                            */
/* ------------------------------------------------------------------ */

ijm_log( '== Warta Paroki ==' );
foreach ( glob( $src_dir . '/rel_images/umum_*.txt' ) as $file ) {
	$raw = trim( ijm_read( $file ) );
	if ( stripos( $raw, 'Belum ada Pengumuman' ) === 0 ) {
		continue; // File kosong.
	}
	// Baris kosong ("\r\r\n" di file lama) diabaikan saat membaca kepala warta.
	$lines = array_values( array_filter( explode( "\n", $raw ), function ( $l ) {
		return '' !== trim( $l );
	} ) );
	if ( isset( $lines[0] ) && stripos( $lines[0], 'PENGUMUMAN' ) !== false && strpos( $lines[0], '<' ) === false ) {
		array_shift( $lines );
	}
	$minggu  = '';
	$tanggal = '';
	if ( isset( $lines[0] ) && strpos( $lines[0], '<' ) === false && ! preg_match( '/^\d/', trim( $lines[0] ) ) ) {
		$minggu = trim( array_shift( $lines ) );
	}
	if ( isset( $lines[0] ) && strpos( $lines[0], '<' ) === false && preg_match( '/^\d{1,2}\s+\S+\s+\d{4}$/', trim( $lines[0] ) ) ) {
		$tanggal = mb_convert_case( mb_strtolower( trim( array_shift( $lines ) ) ), MB_CASE_TITLE, 'UTF-8' );
	}
	$date   = ijm_date_from_name( $file );
	$minggu = $minggu ? mb_convert_case( mb_strtolower( $minggu ), MB_CASE_TITLE, 'UTF-8' ) : '';
	$title  = ( $minggu ? $minggu : 'Warta Paroki' ) . ' – ' . ( $tanggal ? $tanggal : date_i18n( 'j F Y', strtotime( $date ) ) );
	$id     = ijm_insert( array(
		'post_type'    => 'warta',
		'post_title'   => $title,
		'post_content' => ijm_clean( implode( "\n", $lines ) ),
		'post_date'    => ijm_post_date( $date ),
	), 'rel_images/' . basename( $file ), $created, true );
	if ( $id ) {
		update_post_meta( $id, 'tanggal_minggu', $date );
		if ( $minggu ) {
			update_post_meta( $id, 'nama_minggu', $minggu );
		} else {
			delete_post_meta( $id, 'nama_minggu' );
		}
	}
	ijm_log( ( $created ? '  + ' : '  = ' ) . $title );
}

/* ------------------------------------------------------------------ */
/* 4. Katekese & Dei Verbum                                            */
/* ------------------------------------------------------------------ */

ijm_log( '== Katekese ==' );
$seri_katekese = ijm_term( 'Mimbar Katekese', 'jenis_katekese', 'mimbar-katekese' );
$seri_dei      = ijm_term( 'Dei Verbum', 'jenis_katekese', 'dei-verbum' );
foreach ( glob( $src_dir . '/rel_dei_katakese/*.txt' ) as $file ) {
	list( $h, $body ) = ijm_parse( $file );
	$title = ! empty( $h['judul'] ) ? $h['judul'] : basename( $file, '.txt' );
	if ( $title === mb_strtoupper( $title ) ) {
		$title = mb_convert_case( mb_strtolower( $title ), MB_CASE_TITLE, 'UTF-8' );
	}
	$date = ! empty( $h['tanggal'] ) ? ijm_date_from_name( $h['tanggal'] ) : ijm_date_from_name( $file );
	// Penanda "[Eksternal File][...buku_dei_verbum.php" → tautan ke halaman buku.
	$body = preg_replace( '/^\[Eksternal File\].*$/m', '<a href="' . esc_url( home_url( '/buku-dei-verbum/' ) ) . '">Baca dokumen lengkap (scan buku KWI) &rarr;</a>', $body );
	$id   = ijm_insert( array(
		'post_type'    => 'katekese',
		'post_title'   => $title,
		'post_content' => ijm_clean( $body ),
		'post_date'    => ijm_post_date( $date ),
	), 'rel_dei_katakese/' . basename( $file ), $created );
	if ( $id && $created ) {
		wp_set_object_terms( $id, array( 0 === strpos( basename( $file ), 'dei_' ) ? $seri_dei : $seri_katekese ), 'jenis_katekese' );
		$masa = ijm_masa_liturgi( $body . ' ' . $title );
		if ( $masa ) {
			update_post_meta( $id, 'masa_liturgi', $masa );
		}
	}
	ijm_log( ( $created ? '  + ' : '  = ' ) . $title );
}

/* ------------------------------------------------------------------ */
/* 5. Galeri: foto dikelompokkan per tanggal + judul menjadi album     */
/* ------------------------------------------------------------------ */

ijm_log( '== Galeri ==' );
$albums = array();
foreach ( glob( $src_dir . '/rel_gallery/*.txt' ) as $file ) {
	list( $h, $body ) = ijm_parse( $file );
	$img = preg_replace( '/\.txt$/', '.jpg', $file );
	if ( ! file_exists( $img ) ) {
		continue;
	}
	$title = ! empty( $h['judul'] ) ? $h['judul'] : basename( $file, '.txt' );
	$date  = ! empty( $h['tgl foto'] ) ? $h['tgl foto'] : ijm_date_from_name( $file );
	$key   = ijm_date_from_name( $file ) . '|' . mb_strtolower( $title );
	if ( ! isset( $albums[ $key ] ) ) {
		$albums[ $key ] = array( 'title' => $title, 'date' => $date, 'texts' => array(), 'photos' => array() );
	}
	$albums[ $key ]['photos'][] = array( $img, wp_strip_all_tags( $body ) );
	if ( $body && ! in_array( $body, $albums[ $key ]['texts'], true ) ) {
		$albums[ $key ]['texts'][] = $body;
	}
}
ksort( $albums );
foreach ( $albums as $key => $album ) {
	// Isi album = keterangan foto pertama; keterangan foto lain jadi caption masing-masing foto.
	$intro = ijm_clean( isset( $album['texts'][0] ) ? $album['texts'][0] : '' );
	$id    = ijm_insert( array(
		'post_type'    => 'album',
		'post_title'   => $album['title'],
		'post_content' => $intro,
		'post_date'    => ijm_post_date( $album['date'] ),
	), 'rel_gallery/' . $key, $created );
	if ( $id ) {
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $album['date'] ) ) {
			update_post_meta( $id, 'tanggal_foto', $album['date'] );
		}
		$ids = array();
		foreach ( $album['photos'] as $photo ) {
			$img = ijm_image( $photo[0], $id, $photo[1] );
			if ( $img ) {
				$ids[] = $img;
			}
		}
		if ( $ids ) {
			if ( ! has_post_thumbnail( $id ) ) {
				set_post_thumbnail( $id, $ids[0] );
			}
			$content = trim( $intro . "\n\n[gallery ids=\"" . implode( ',', $ids ) . "\" columns=\"3\" link=\"file\" size=\"medium\"]" );
			if ( get_post( $id )->post_content !== $content ) {
				wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $content ) ) );
				if ( ! $created ) {
					ijm_stat( 'album (diperbarui)' );
				}
			}
		}
	}
	ijm_log( ( $created ? '  + ' : '  = ' ) . $album['title'] . ' (' . count( $album['photos'] ) . ' foto)' );
}

/* ------------------------------------------------------------------ */
/* 6. Wilayah & Lingkungan                                             */
/* ------------------------------------------------------------------ */

ijm_log( '== Lingkungan ==' );
$lingkungan = array(
	1  => array( 'philipus' => 'St. Philipus', 'fx' => 'St. Fransiskus Xaverius' ),
	2  => array( 'yohanes' => 'St. Yohanes Rasul', 'petrus' => 'St. Petrus', 'stephanus' => 'St. Stephanus' ),
	3  => array( 'albertus' => 'St. Albertus', 'maria' => 'St. Maria' ),
	4  => array( 'theresia' => 'St. Theresia', 'bernadette' => 'St. Bernadette', 'anna' => 'St. Anna', 'ignatius' => 'St. Ignatius' ),
	5  => array( 'regina' => 'St. Regina Caeli', 'yoseph' => 'St. Yoseph', 'sesilia' => 'St. Sesilia', 'vincentius' => 'St. Vincentius de Paul' ),
	6  => array( 'paulus' => 'St. Paulus', 'carolus' => 'St. Carolus Borromeus' ),
	7  => array( 'agustinus' => 'St. Agustinus', 'monica' => 'St. Monica', 'bartolomeus' => 'St. Bartolomeus' ),
	8  => array( 'maria' => 'St. Maria Ratu Rosari', 'fransiskus' => 'St. Fransiskus Asisi', 'lukas' => 'St. Lukas' ),
	9  => array( 'mikael' => 'St. Mikael', 'kristoforus' => 'St. Kristoforus', 'gabriel' => 'St. Gabriel' ),
	10 => array( 'bonifasius' => 'St. Bonifasius', 'maria' => 'St. Maria Magdalena' ),
	11 => array( 'yohanes' => 'St. Yohanes Pembaptis', 'elizabeth' => 'St. Elizabeth' ),
	12 => array( 'bernardus' => 'St. Bernardus', 'clara' => 'St. Clara' ),
);
$placeholder = '<p>Profil lingkungan ini belum dilengkapi. Pengurus lingkungan dapat mengirimkan sejarah, pelindung, dan kegiatan lingkungan kepada Biro Media Komunikasi &amp; IT paroki.</p>';
foreach ( $lingkungan as $wil => $items ) {
	$term_id = ijm_term( 'Wilayah ' . $wil, 'wilayah', 'wilayah-' . $wil );
	$order   = 0;
	foreach ( $items as $key => $name ) {
		$order++;
		$profile = sprintf( '%s/rel_images/wil%02d_%s.php', $src_dir, $wil, $key );
		$content = '';
		if ( file_exists( $profile ) && count( file( $profile ) ) > 10 ) {
			$content = ijm_clean( ijm_clean_php_page( $profile ), false );
			// Judul besar di awal profil sudah ada di judul halaman.
			$content = preg_replace( '#^\s*<strong>\s*LINGKUNGAN[^<]*</strong>\s*(<br\s*/?>\s*)*#i', '', $content );
		}
		$id = ijm_insert( array(
			'post_type'    => 'lingkungan',
			'post_title'   => $name,
			'post_name'    => sanitize_title( $name ),
			'post_content' => $content ? $content : $placeholder,
			'menu_order'   => $wil * 10 + $order,
		), sprintf( 'lingkungan/wil%02d_%s', $wil, $key ), $created );
		if ( $id && $created ) {
			wp_set_object_terms( $id, array( $term_id ), 'wilayah' );
			if ( $content && preg_match( '/pesta pelindung\w*\s+(?:setiap\s+)?(?:tanggal\s+)?(\d{1,2}\s+[A-Za-z]+)/i', wp_strip_all_tags( $content ), $pm ) ) {
				update_post_meta( $id, 'pesta_pelindung', $pm[1] );
			}
			if ( $content ) {
				$with_imgs = ijm_replace_images( $content, $src_dir . '/rel_images', $id );
				if ( $with_imgs !== $content ) {
					wp_update_post( array( 'ID' => $id, 'post_content' => $with_imgs ) );
				}
			}
		}
		ijm_log( ( $created ? '  + ' : '  = ' ) . "Wilayah $wil – $name" . ( $content ? '' : ' (profil kosong)' ) );
	}
}

/* ------------------------------------------------------------------ */
/* 7. Rohaniwan yang berkarya                                          */
/* ------------------------------------------------------------------ */

ijm_log( '== Romo & Rohaniwan ==' );
// nama, jabatan, masa tugas, status, foto.
$romo = array(
	array( 'Mgr. Henricus Pidyarto Gunawan, O.Carm.', 'Uskup Malang', '2016 – sekarang', 'aktif', 'Mgr_Pidyarto1.jpg' ),
	array( 'RD Petrus Prihatin', 'Pastor Paroki', '22 Juni 2025 – sekarang', 'aktif', 'RD_Petrus_P.jpg' ),
	array( 'RD Alphonsus Zeno Kurniawan', 'Pastor Rekan', '', 'aktif', 'RD_Zeno2025.jpg' ),
	array( 'RD Agustinus Devit Setiawan', 'Pastor Rekan', '', 'aktif', 'RD_Devit2026.jpg' ),
	array( 'RD Ignatius Adam Suncoko', 'Pastor Paroki', '18 April 2021 – 22 Juni 2025', 'riwayat', 'RD_Adam.jpg' ),
	array( 'RP Ignatius Joko Purnomo, O.Carm.', 'Pastor Rekan', '', 'riwayat', 'RP_Joko1.jpg' ),
	array( 'RD Emanuel Wahyu Widodo', 'Pastor Paroki', '2016 – 2021', 'riwayat', 'RD_Emil.jpg' ),
	array( 'RD Jemmy Fantaw', 'Pastor Rekan', '', 'riwayat', 'RD_Jemmy.jpg' ),
	array( 'RD Felix Sujatno', 'Pastor Paroki', 'Januari 2005 – 2016', 'riwayat', 'RD_Felix.jpg' ),
	array( 'RD Josephus Cuperano Eko Atmono', 'Pastor Paroki', 'Agustus 1999 – Desember 2004', 'riwayat', 'RD_Eko_Atmono.jpg' ),
);
foreach ( $romo as $i => $r ) {
	$id = ijm_insert( array(
		'post_type'  => 'romo',
		'post_title' => $r[0],
	), 'rohaniwan/' . $r[4], $created );
	if ( $id && $created ) {
		update_post_meta( $id, 'jabatan', $r[1] );
		if ( $r[2] ) {
			update_post_meta( $id, 'masa_tugas', $r[2] );
		}
		update_post_meta( $id, 'status', $r[3] );
		update_post_meta( $id, 'urutan', $i + 1 );
		$img = ijm_image( $src_dir . '/rel_images/rohaniwan/' . $r[4], $id );
		if ( $img ) {
			set_post_thumbnail( $id, $img );
		}
	}
	ijm_log( ( $created ? '  + ' : '  = ' ) . $r[0] );
}

/* ------------------------------------------------------------------ */
/* 7b. Jadwal Misa (dari beranda situs lama)                           */
/* ------------------------------------------------------------------ */

ijm_log( '== Jadwal Misa ==' );
// tempat, jenis, hari, jam, keterangan.
$jadwal = array(
	array( 'Gereja Katedral', 'mingguan', 'Sabtu', '16.30 · 18.30', '' ),
	array( 'Gereja Katedral', 'mingguan', 'Minggu', '05.30 · 07.30 · 16.30 · 18.30', '' ),
	array( 'Kapel Sengkaling', 'mingguan', 'Sabtu', '17.00', '' ),
	array( 'Kapel Landungsari', 'mingguan', 'Sabtu', '18.00', '' ),
	array( 'Gereja Katedral', 'harian', 'Senin – Sabtu', '05.30', '' ),
	array( 'Kapel Novisiat SPM', 'harian', 'Senin – Sabtu', '05.30', '' ),
	array( 'Kapel Sang Timur', 'harian', 'Senin – Sabtu', '05.30', '' ),
);
foreach ( $jadwal as $i => $j ) {
	$id = ijm_insert( array(
		'post_type'  => 'jadwal_misa',
		'post_title' => $j[0],
	), 'jadwal/' . ( $i + 1 ), $created );
	if ( $id && $created ) {
		update_post_meta( $id, 'jenis', $j[1] );
		update_post_meta( $id, 'hari', $j[2] );
		update_post_meta( $id, 'jam', $j[3] );
		if ( $j[4] ) {
			update_post_meta( $id, 'keterangan', $j[4] );
		}
		update_post_meta( $id, 'urutan', $i + 1 );
	}
	ijm_log( ( $created ? '  + ' : '  = ' ) . "{$j[0]} – {$j[2]} {$j[3]}" );
}

/* ------------------------------------------------------------------ */
/* 8. Halaman statis                                                   */
/* ------------------------------------------------------------------ */

ijm_log( '== Halaman ==' );

$front_id = ijm_page( 'Beranda', 'beranda', '', 'page/beranda' );
$berita_id = ijm_page( 'Berita', 'berita', '', 'page/berita' );

// Visi & Misi.
$html = ijm_clean_php_page( $src_dir . '/rel_visi_misi.php' );
$html = preg_replace( '#^.*?Visi Misi\s*(</[^>]+>\s*)*#s', '', $html, 1 );
$visi_id = ijm_page( 'Visi & Misi', 'visi-misi', ijm_clean( $html, false ), 'page/visi-misi' );

// Sejarah: tabel garis waktu diubah menjadi blok berurutan.
$html = ijm_clean_php_page( $src_dir . '/rel_sejarah.php' );
$html = preg_replace( '#</?(table|tbody|tr)\b[^>]*>#i', '', $html );
$html = preg_replace( '#<t[dh]\b[^>]*>#i', '<div>', $html );
$html = preg_replace( '#</t[dh]>#i', '</div>', $html );
$html = preg_replace( '#^.*?Sejarah Gereja\s*(</[^>]+>\s*)*#s', '', $html, 1 );
$sejarah_id = ijm_page( 'Sejarah', 'sejarah', '', 'page/sejarah' );
if ( $sejarah_id && '' === get_post( $sejarah_id )->post_content ) {
	$content = ijm_replace_images( ijm_clean( $html, false ), $src_dir, $sejarah_id );
	wp_update_post( array( 'ID' => $sejarah_id, 'post_content' => $content ) );
}

// BPGDA & DPP.
$html = ijm_clean_php_page( $src_dir . '/rel_bpgda_dpp.php' );
$html = preg_replace( '#^.*?BPGDA dan DPP\s*(</[^>]+>\s*)*#s', '', $html, 1 );
$dpp_id = ijm_page( 'BPGDA & DPP', 'bpgda-dpp', ijm_clean( $html, false ), 'page/bpgda-dpp' );

// Jadwal Misa Malang Raya.
$html = ijm_clean_php_page( $src_dir . '/rel_jadwal_misa.php' );
$html = preg_replace( '#^.*?Jadwal Misa Malang Raya\s*(</[^>]+>\s*)*#s', '', $html, 1 );
$html = str_replace( array( 'lihat jadwal misa', '&swarhk;', '&#10090;&#10006;&#10091;' ), '', $html );
$jadwal_id = ijm_page( 'Jadwal Misa Malang Raya', 'jadwal-misa-malang-raya', ijm_clean( $html, false ), 'page/jadwal-misa' );

// Buku Dei Verbum (KWI) – hasil scan.
$buku_id = ijm_page( 'Buku Dei Verbum (KWI)', 'buku-dei-verbum', '', 'page/buku-dei-verbum' );
if ( $buku_id && '' === get_post( $buku_id )->post_content ) {
	$ids = array();
	foreach ( glob( $src_dir . '/rel_dei_katakese/Dei_Verbum_KWI/*.jpg' ) as $scan ) {
		$img = ijm_image( $scan, $buku_id );
		if ( $img ) {
			$ids[] = $img;
		}
	}
	if ( $ids ) {
		wp_update_post( array(
			'ID'           => $buku_id,
			'post_content' => '<p>Konstitusi Dogmatis tentang Wahyu Ilahi, terbitan Dokumentasi dan Penerangan KWI. Klik halaman untuk memperbesar.</p>' . "\n\n[gallery ids=\"" . implode( ',', $ids ) . '" columns="2" link="file" size="large"]',
		) );
	}
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $front_id );
update_option( 'page_for_posts', $berita_id );

/* ------------------------------------------------------------------ */
/* 9. Logo, foto beranda, Info Paroki                                  */
/* ------------------------------------------------------------------ */

ijm_log( '== Tampilan & Info Paroki ==' );
if ( ! get_theme_mod( 'custom_logo' ) ) {
	$logo = ijm_image( $src_dir . '/rel_images/LogoSMBK2.png' );
	if ( $logo ) {
		set_theme_mod( 'custom_logo', $logo );
	}
}
if ( ! get_theme_mod( 'ijen_hero_image' ) ) {
	$hero = ijm_image( $src_dir . '/rel_images/Gereja_Ijen TampakDepan.jpg' );
	if ( $hero ) {
		set_theme_mod( 'ijen_hero_image', $hero );
	}
}
if ( ! get_theme_mod( 'ijen_banner' ) && file_exists( $src_dir . '/rel_images/adven2026.jpg' ) ) {
	$banner = ijm_image( $src_dir . '/rel_images/adven2026.jpg' );
	if ( $banner ) {
		set_theme_mod( 'ijen_banner', $banner );
	}
}
if ( ! get_theme_mod( 'ijen_info_alamat' ) ) {
	// Alamat sesuai situs lama: perlu dicek ulang oleh sekretariat.
	set_theme_mod( 'ijen_info_alamat', 'Jl. Buring No. 60, Oro-oro Dowo, Kec. Klojen, Kota Malang 65119' );
	ijm_log( '  Alamat diisi (cek di Tampilan → Sesuaikan → Info Paroki).' );
}

/* ------------------------------------------------------------------ */
/* 10. Permalink & menu                                                */
/* ------------------------------------------------------------------ */

ijm_log( '== Permalink & Menu ==' );
global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
$wp_rewrite->flush_rules( false );

$htaccess = ABSPATH . '.htaccess';
if ( ! file_exists( $htaccess ) || false === strpos( file_get_contents( $htaccess ), 'BEGIN WordPress' ) ) {
	$base = trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	$rules = "# BEGIN WordPress\n<IfModule mod_rewrite.c>\nRewriteEngine On\nRewriteBase $base\nRewriteRule ^index\\.php$ - [L]\nRewriteCond %{REQUEST_FILENAME} !-f\nRewriteCond %{REQUEST_FILENAME} !-d\nRewriteRule . {$base}index.php [L]\n</IfModule>\n# END WordPress\n";
	file_put_contents( $htaccess, $rules, FILE_APPEND );
	ijm_log( '  .htaccess dibuat.' );
}

function ijm_menu_item( $menu_id, $title, $args, $parent = 0 ) {
	return wp_update_nav_menu_item( $menu_id, 0, array_merge( array(
		'menu-item-title'     => $title,
		'menu-item-status'    => 'publish',
		'menu-item-parent-id' => $parent,
	), $args ) );
}
function ijm_menu_page( $menu_id, $title, $page_id, $parent = 0 ) {
	return ijm_menu_item( $menu_id, $title, array(
		'menu-item-object-id' => $page_id,
		'menu-item-object'    => 'page',
		'menu-item-type'      => 'post_type',
	), $parent );
}
function ijm_menu_archive( $menu_id, $title, $post_type, $parent = 0 ) {
	return ijm_menu_item( $menu_id, $title, array(
		'menu-item-object' => $post_type,
		'menu-item-type'   => 'post_type_archive',
	), $parent );
}

$locations = get_theme_mod( 'nav_menu_locations', array() );
if ( empty( $locations['utama'] ) ) {
	$menu_id = wp_create_nav_menu( 'Menu Utama' );
	if ( ! is_wp_error( $menu_id ) ) {
		ijm_menu_page( $menu_id, 'Beranda', $front_id );

		$profil = ijm_menu_item( $menu_id, 'Profil', array( 'menu-item-url' => '#', 'menu-item-type' => 'custom' ) );
		ijm_menu_page( $menu_id, 'Sejarah', $sejarah_id, $profil );
		ijm_menu_page( $menu_id, 'Visi & Misi', $visi_id, $profil );
		ijm_menu_page( $menu_id, 'BPGDA & DPP', $dpp_id, $profil );
		ijm_menu_archive( $menu_id, 'Romo & Rohaniwan', 'romo', $profil );
		ijm_menu_archive( $menu_id, 'Wilayah & Lingkungan', 'lingkungan', $profil );

		$kabar = ijm_menu_item( $menu_id, 'Kabar Paroki', array( 'menu-item-url' => '#', 'menu-item-type' => 'custom' ) );
		ijm_menu_archive( $menu_id, 'Pengumuman', 'pengumuman', $kabar );
		ijm_menu_archive( $menu_id, 'Warta Mingguan', 'warta', $kabar );
		ijm_menu_page( $menu_id, 'Berita', $berita_id, $kabar );

		$misa = ijm_menu_archive( $menu_id, 'Jadwal Misa', 'jadwal_misa' );
		ijm_menu_archive( $menu_id, 'Jadwal Misa Paroki Ijen', 'jadwal_misa', $misa );
		ijm_menu_page( $menu_id, 'Jadwal Misa Malang Raya', $jadwal_id, $misa );

		$pewartaan = ijm_menu_item( $menu_id, 'Pewartaan', array( 'menu-item-url' => '#', 'menu-item-type' => 'custom' ) );
		ijm_menu_item( $menu_id, 'Mimbar Katekese', array( 'menu-item-object-id' => $seri_katekese, 'menu-item-object' => 'jenis_katekese', 'menu-item-type' => 'taxonomy' ), $pewartaan );
		ijm_menu_item( $menu_id, 'Dei Verbum', array( 'menu-item-object-id' => $seri_dei, 'menu-item-object' => 'jenis_katekese', 'menu-item-type' => 'taxonomy' ), $pewartaan );
		ijm_menu_page( $menu_id, 'Buku Dei Verbum (KWI)', $buku_id, $pewartaan );

		ijm_menu_archive( $menu_id, 'Galeri', 'album' );

		$locations['utama'] = $menu_id;
		ijm_log( '  Menu Utama dibuat.' );
	}
}
if ( empty( $locations['footer'] ) ) {
	$footer_id = wp_create_nav_menu( 'Menu Footer' );
	if ( ! is_wp_error( $footer_id ) ) {
		ijm_menu_page( $footer_id, 'Sejarah', $sejarah_id );
		ijm_menu_archive( $footer_id, 'Jadwal Misa', 'jadwal_misa' );
		ijm_menu_page( $footer_id, 'Jadwal Misa Malang Raya', $jadwal_id );
		ijm_menu_archive( $footer_id, 'Wilayah & Lingkungan', 'lingkungan' );
		ijm_menu_archive( $footer_id, 'Pengumuman', 'pengumuman' );
		$locations['footer'] = $footer_id;
	}
}
set_theme_mod( 'nav_menu_locations', $locations );

/* ------------------------------------------------------------------ */

ijm_log( "\n== Selesai ==" );
foreach ( $GLOBALS['IJM_STATS'] as $key => $count ) {
	ijm_log( sprintf( '  %-20s %d', false === strpos( $key, 'diperbarui' ) ? $key . ' (baru)' : $key, $count ) );
}
if ( ! extension_loaded( 'gd' ) && ! extension_loaded( 'imagick' ) ) {
	ijm_log( "\nCatatan: ekstensi PHP GD belum aktif, jadi ukuran kecil (thumbnail) foto belum dibuat." );
	ijm_log( 'Aktifkan GD, lalu jalankan plugin "Regenerate Thumbnails".' );
}
