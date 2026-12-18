<?php
/**
 * Plugin Name: Ijen – Keamanan Login Admin
 * Description: Pengamanan standar login admin: batas percobaan login, pesan galat umum, XML-RPC mati, cegah enumerasi pengguna, editor file mati, kata sandi minimal 12 karakter.
 * Version: 1.0.0
 *
 * File ini adalah "must-use plugin": selalu aktif dan tidak bisa dimatikan dari admin.
 */

defined( 'ABSPATH' ) || exit;

// Pengaturan (bisa diubah sesuai kebutuhan).
const IJEN_LOGIN_MAKS_GAGAL   = 5;                      // percobaan gagal sebelum dikunci
const IJEN_LOGIN_JENDELA      = 15 * MINUTE_IN_SECONDS; // rentang waktu penghitungan
const IJEN_LOGIN_KUNCI        = 30 * MINUTE_IN_SECONDS; // lama terkunci
const IJEN_SANDI_MIN          = 12;                     // panjang minimal kata sandi

/* -------------------------------------------------------------------------
 * 1. Matikan editor tema/plugin di admin (Tampilan → Editor Berkas Tema).
 *    Kalau akun admin dibobol, penyerang tidak bisa langsung menyisipkan kode.
 * ---------------------------------------------------------------------- */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

/* -------------------------------------------------------------------------
 * 2. Batasi percobaan login per alamat IP.
 * ---------------------------------------------------------------------- */
function ijen_login_ip() {
	// Sengaja hanya REMOTE_ADDR: header X-Forwarded-For bisa dipalsukan.
	return isset( $_SERVER['REMOTE_ADDR'] ) ? preg_replace( '/[^0-9a-fA-F:.]/', '', wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
}

function ijen_login_kunci_key() {
	return 'ijen_login_kunci_' . md5( ijen_login_ip() );
}

function ijen_login_gagal_key() {
	return 'ijen_login_gagal_' . md5( ijen_login_ip() );
}

// Tolak login bila IP sedang dikunci. Dijalankan paling akhir (prioritas 100)
// supaya tidak tertimpa pemeriksaan sandi bawaan WordPress (prioritas 20).
add_filter( 'authenticate', function ( $user ) {
	$sampai = get_transient( ijen_login_kunci_key() );
	if ( $sampai ) {
		$menit = max( 1, (int) ceil( ( $sampai - time() ) / MINUTE_IN_SECONDS ) );
		return new WP_Error(
			'ijen_terkunci',
			sprintf( '<strong>Galat:</strong> Terlalu banyak percobaan login gagal. Coba lagi dalam %d menit.', $menit )
		);
	}
	return $user;
}, 100 );

// Samarkan pesan galat agar tidak membocorkan apakah nama pengguna ada.
add_filter( 'authenticate', function ( $user ) {
	if ( is_wp_error( $user ) ) {
		$umum = array( 'invalid_username', 'invalid_email', 'incorrect_password' );
		if ( array_intersect( $user->get_error_codes(), $umum ) ) {
			return new WP_Error( 'ijen_login_gagal', '<strong>Galat:</strong> Nama pengguna atau kata sandi salah.' );
		}
	}
	return $user;
}, 99 );

// Hitung kegagalan; kunci bila melewati batas.
add_action( 'wp_login_failed', function ( $username, $error = null ) {
	if ( $error instanceof WP_Error && in_array( 'ijen_terkunci', $error->get_error_codes(), true ) ) {
		return; // sudah terkunci, jangan perpanjang
	}
	if ( $error instanceof WP_Error && array_intersect( $error->get_error_codes(), array( 'empty_username', 'empty_password' ) ) ) {
		return; // formulir kosong tidak dihitung
	}
	$gagal = (int) get_transient( ijen_login_gagal_key() ) + 1;
	if ( $gagal >= IJEN_LOGIN_MAKS_GAGAL ) {
		set_transient( ijen_login_kunci_key(), time() + IJEN_LOGIN_KUNCI, IJEN_LOGIN_KUNCI );
		delete_transient( ijen_login_gagal_key() );
		return;
	}
	set_transient( ijen_login_gagal_key(), $gagal, IJEN_LOGIN_JENDELA );
}, 10, 2 );

// Login berhasil → hapus hitungan.
add_action( 'wp_login', function () {
	delete_transient( ijen_login_gagal_key() );
} );

/* -------------------------------------------------------------------------
 * 3. Matikan XML-RPC (jalur favorit serangan tebak sandi massal).
 * ---------------------------------------------------------------------- */
if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
	status_header( 403 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	exit( 'XML-RPC dinonaktifkan.' );
}
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
add_filter( 'wp_headers', function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );

/* -------------------------------------------------------------------------
 * 4. Cegah pengunjung mengetahui nama pengguna (enumerasi).
 * ---------------------------------------------------------------------- */
// ?author=1 → /author/admin/ membocorkan nama login.
add_action( 'template_redirect', function () {
	if ( ! is_user_logged_in() && ( isset( $_GET['author'] ) || is_author() ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 ); // sebelum redirect_canonical yang akan mengalihkan ke /author/<nama>/

// REST API /wp/v2/users hanya untuk pengguna yang login.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );

// Peta situs tidak memuat daftar penulis.
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

/* -------------------------------------------------------------------------
 * 5. Kata sandi minimal 12 karakter (profil, tambah pengguna, reset sandi).
 * ---------------------------------------------------------------------- */
function ijen_cek_sandi( $errors, $pass ) {
	if ( '' !== $pass && strlen( $pass ) < IJEN_SANDI_MIN ) {
		$errors->add( 'ijen_sandi_pendek', sprintf( '<strong>Galat:</strong> Kata sandi minimal %d karakter.', IJEN_SANDI_MIN ) );
	}
}

add_action( 'user_profile_update_errors', function ( $errors ) {
	$pass = isset( $_POST['pass1'] ) ? (string) wp_unslash( $_POST['pass1'] ) : '';
	ijen_cek_sandi( $errors, $pass );
} );

add_action( 'validate_password_reset', function ( $errors ) {
	$pass = isset( $_POST['pass1'] ) ? (string) wp_unslash( $_POST['pass1'] ) : '';
	ijen_cek_sandi( $errors, $pass );
} );

/* -------------------------------------------------------------------------
 * 6. Lain-lain.
 * ---------------------------------------------------------------------- */
// Sembunyikan versi WordPress dari kode halaman.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// "Ingat saya" berlaku 7 hari (bawaan 14 hari).
add_filter( 'auth_cookie_expiration', function ( $detik, $user_id, $ingat ) {
	return $ingat ? 7 * DAY_IN_SECONDS : $detik;
}, 10, 3 );
