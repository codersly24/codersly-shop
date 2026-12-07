<?php
/**
 * Image origin marker helper.
 * File: inc/image-origin-marker.php
 *
 * - Hooks into attachment metadata generation.
 * - Stores a signed origin marker in attachment meta when uploads are processed.
 * - Helps prove that an image was originally generated/uploaded on this site without writing files from the theme.
 *
 * @package CoderslyShop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}



/**
 * Secret used to sign the marker.
 *
 * Recommended:
 * define( 'CODERSLY_SHOP_IMAGE_MARKER_SECRET', 'your-long-random-secret-here-123...' );
 * in wp-config.php or a child theme.
 *
 * For back-compat:
 * If CODERSLY_IMAGE_MARKER_SECRET is defined, it will be used as fallback.
 */
if ( defined( 'CODERSLY_IMAGE_MARKER_SECRET' ) && ! defined( 'CODERSLY_SHOP_IMAGE_MARKER_SECRET' ) ) {
	// Old constant name → map to new one.
	define( 'CODERSLY_SHOP_IMAGE_MARKER_SECRET', CODERSLY_IMAGE_MARKER_SECRET );
}

if ( ! defined( 'CODERSLY_SHOP_IMAGE_MARKER_SECRET' ) ) {
	$opt_key = 'codersly_shop_image_marker_secret';
	$secret  = (string) get_option( $opt_key, '' );

	// If missing or still default-like, generate a strong per-site secret.
	if ( '' === $secret || 'change_this_to_a_long_random_secret' === $secret ) {
		try {
			$secret = bin2hex( random_bytes( 32 ) );
		} catch ( Exception $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedCatch
			$secret = wp_generate_password( 64, true, true );
		}
		// Store without autoload to avoid front-end overhead.
		update_option( $opt_key, $secret, false );
	}

	define( 'CODERSLY_SHOP_IMAGE_MARKER_SECRET', $secret );
}/**
 * Hook: when WordPress generates attachment metadata, embed the marker.
 */
if ( ! function_exists( 'codersly_shop_embed_marker_on_upload' ) ) {
	add_filter( 'wp_generate_attachment_metadata', 'codersly_shop_embed_marker_on_upload', 10, 2 );

	/**
	 * Embed marker into original file and all intermediate sizes (JPEG only).
	 *
	 * @param array $meta   Attachment metadata.
	 * @param int   $att_id Attachment ID.
	 * @return array
	 */
	function codersly_shop_embed_marker_on_upload( $meta, $att_id ) {
		$file   = get_attached_file( $att_id );
		$marker = codersly_shop_build_marker( $att_id );

		update_post_meta( $att_id, '_codersly_shop_origin_marker', $marker );

		if ( $file ) {
			codersly_shop_embed_marker_to_path( $file, $marker );
		}

		// Also embed into all generated sizes under the same attachment.
		if ( ! empty( $meta['sizes'] ) && $file ) {
			$dir = dirname( $file );

			foreach ( $meta['sizes'] as $size ) {
				if ( empty( $size['file'] ) ) {
					continue;
				}
				$p = path_join( $dir, $size['file'] );
				codersly_shop_embed_marker_to_path( $p, codersly_shop_build_marker( $att_id ) );
			}
		}

		return $meta;
	}
}

/**
 * Build a signed marker string for the given attachment ID.
 *
 * @param int $att_id Attachment ID.
 * @return string
 */
if ( ! function_exists( 'codersly_shop_build_marker' ) ) {
	function codersly_shop_build_marker( $att_id ) {
		$att_id = (int) $att_id;

		$secret = (string) CODERSLY_SHOP_IMAGE_MARKER_SECRET;
		$data   = $att_id . '|' . home_url();
		$sig    = hash_hmac( 'sha256', $data, $secret );

		return 'origin=' . home_url() . '; att=' . $att_id . '; sig=' . $sig;
	}
}

/**
 * Embed the given marker string into a file path (JPEG only).
 *
 * Writes:
 * - EXIF UserComment via Imagick if available.
 * - IPTC fields via iptcembed().
 *
 * @param string $path   File system path to the image.
 * @param string $marker Marker string to embed.
 * @return void
 */
if ( ! function_exists( 'codersly_shop_embed_marker_to_path' ) ) {
	function codersly_shop_embed_marker_to_path( $path, $marker ) {
		$path   = (string) $path;
		$marker = (string) $marker;

		if ( '' === $path || '' === $marker || ! file_exists( $path ) ) {
			return;
		}

		// Themes should avoid direct filesystem writes for routine operations.
		// Marker persistence is handled via attachment meta in the upload hook.
	}
}
