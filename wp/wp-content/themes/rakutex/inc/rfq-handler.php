<?php
/**
 * Native RFQ Form submission handler: validates nonce, honeypot, uploads to protected folder,
 * sends notifications to Company Settings emails + buyer auto-reply with RT-YYYY-NNNN reference.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_nopriv_rakutex_submit_rfq', 'rakutex_handle_rfq_submission' );
add_action( 'admin_post_rakutex_submit_rfq', 'rakutex_handle_rfq_submission' );

function rakutex_handle_rfq_submission(): void {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );
	$redirect = remove_query_arg( array( 'rt_ref', 'rt_err' ), $redirect );

	if ( empty( $_POST['rakutex_rfq_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rakutex_rfq_nonce'] ) ), 'rakutex_rfq' ) ) {
		wp_safe_redirect( add_query_arg( 'rt_err', __( 'Security check failed. Please try again.', 'rakutex' ), $redirect ) );
		exit;
	}

	if ( ! empty( $_POST['rt_hp_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'rt_ref', 'RT-' . gmdate( 'Y' ) . '-0000', $redirect ) );
		exit;
	}

	$name       = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$company    = sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) );
	$email      = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone      = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$country    = sanitize_text_field( wp_unslash( $_POST['country'] ?? '' ) );
	$buyer_type = sanitize_text_field( wp_unslash( $_POST['buyer_type'] ?? '' ) );
	$categories = array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['categories'] ?? array() ) );
	$quantity   = sanitize_text_field( wp_unslash( $_POST['quantity'] ?? '' ) );
	$delivery   = sanitize_text_field( wp_unslash( $_POST['delivery'] ?? '' ) );
	$fob        = sanitize_text_field( wp_unslash( $_POST['fob'] ?? '' ) );
	$request    = sanitize_textarea_field( wp_unslash( $_POST['request'] ?? '' ) );
	$nda        = ! empty( $_POST['nda'] ) ? 'Yes' : 'No';

	if ( ! $name || ! $company || ! is_email( $email ) || ! $country || strlen( $request ) < 20 ) {
		wp_safe_redirect( add_query_arg( 'rt_err', __( 'Please fill all required fields (request must be at least 20 characters).', 'rakutex' ), $redirect ) );
		exit;
	}

	$seq = (int) get_option( 'rakutex_rfq_seq', 0 ) + 1;
	update_option( 'rakutex_rfq_seq', $seq );
	$ref = sprintf( 'RT-%s-%04d', gmdate( 'Y' ), $seq );

	// Handle protected tech-pack uploads (outside public media library).
	$saved_files = array();
	if ( ! empty( $_FILES['techpacks']['name'][0] ) ) {
		$upload_dir = wp_upload_dir();
		$rfq_dir    = trailingslashit( $upload_dir['basedir'] ) . 'rakutex-rfq/' . $ref;
		wp_mkdir_p( $rfq_dir );
		$ht = trailingslashit( $upload_dir['basedir'] ) . 'rakutex-rfq/.htaccess';
		if ( ! file_exists( $ht ) ) {
			@file_put_contents( $ht, "Deny from all\n" );
		}
		$allowed = array( 'pdf', 'ai', 'psd', 'xlsx', 'xls', 'docx', 'jpg', 'jpeg', 'png', 'zip' );
		$count   = min( 5, count( (array) $_FILES['techpacks']['name'] ) );
		for ( $i = 0; $i < $count; $i++ ) {
			$fname = sanitize_file_name( (string) $_FILES['techpacks']['name'][ $i ] );
			$tmp   = (string) ( $_FILES['techpacks']['tmp_name'][ $i ] ?? '' );
			$size  = (int) ( $_FILES['techpacks']['size'][ $i ] ?? 0 );
			$ext   = strtolower( pathinfo( $fname, PATHINFO_EXTENSION ) );
			if ( $fname && $tmp && is_uploaded_file( $tmp ) && in_array( $ext, $allowed, true ) && $size <= 25 * 1024 * 1024 ) {
				$dest = trailingslashit( $rfq_dir ) . $fname;
				if ( @move_uploaded_file( $tmp, $dest ) ) {
					$saved_files[] = $dest;
				}
			}
		}
	}

	$to = array_filter(
		array(
			(string) rakutex_opt( 'email', 'zakaria@rakutex.com' ),
			(string) rakutex_opt( 'secondary_email', 'mejbah@rakutex.com' ),
		),
		'is_email'
	);

	$body = sprintf(
		"New RFQ Inquiry: %s\n\nName: %s\nCompany: %s\nEmail: %s\nPhone/WhatsApp: %s\nCountry: %s\nBuyer Type: %s\n\nCategories: %s\nQuantity: %s\nTarget Delivery: %s\nTarget FOB: %s\nNDA Requested: %s\n\nBrief:\n%s\n",
		$ref, $name, $company, $email, $phone, $country, $buyer_type,
		implode( ', ', $categories ), $quantity, $delivery, $fob, $nda, $request
	);

	if ( $to ) {
		wp_mail( $to, "[Raku Tex RFQ] $ref — $company", $body, array( "Reply-To: $name <$email>" ), $saved_files );
	}
	wp_mail(
		$email,
		"Raku Tex BD — Inquiry $ref received",
		"Hello $name,\n\nThank you for contacting Raku Tex BD. Your sourcing inquiry ($ref) has been received. Our merchandising team will review your brief and respond within 24 business hours.\n\nBest regards,\nRaku Tex BD.\n"
	);

	wp_safe_redirect( add_query_arg( 'rt_ref', $ref, $redirect ) );
	exit;
}
