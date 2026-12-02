<?php
/**
 * Minimal, dependency-free PDF writer for product datasheets.
 *
 * Produces a single-page A4 document from the product's own data, so every
 * product has a real downloadable technical document.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Montfort_PDF {

	/**
	 * Stream a datasheet PDF for a product and exit.
	 *
	 * @param WP_Post $post Product post.
	 */
	public static function datasheet( $post ) {
		$specs    = get_post_meta( $post->ID, '_mt_specs', true );
		$features = get_post_meta( $post->ID, '_mt_features', true );
		$terms    = get_the_terms( $post->ID, 'mt_product_cat' );
		$category = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Industrial equipment';

		$ops = array();
		$y   = 800;

		$ops[] = self::text( 56, $y, 9, mt_config( 'brand.name', 'PIONER' ) . '  /  TECHNICAL DATASHEET', false, '0.42 0.48 0.56' );
		$y    -= 26;
		foreach ( self::wrap( $post->post_title, 30 ) as $line ) {
			$ops[] = self::text( 56, $y, 22, $line, true );
			$y    -= 27;
		}
		$ops[] = self::text( 56, $y, 10, $category, false, '0.20 0.38 1.00' );
		$y    -= 30;
		$ops[] = self::line( 56, $y, 539, $y );
		$y    -= 26;

		foreach ( self::wrap( (string) $post->post_excerpt, 92 ) as $line ) {
			$ops[] = self::text( 56, $y, 10, $line );
			$y    -= 15;
		}
		$y -= 14;

		if ( is_array( $specs ) && $specs ) {
			$ops[] = self::text( 56, $y, 9, 'TECHNICAL SPECIFICATION', true, '0.42 0.48 0.56' );
			$y    -= 18;
			foreach ( $specs as $label => $value ) {
				$ops[] = self::text( 56, $y, 10, (string) $label );
				$ops[] = self::text( 300, $y, 10, (string) $value, true );
				$y    -= 17;
				if ( $y < 300 ) {
					break;
				}
			}
			$y -= 12;
		}

		if ( is_array( $features ) && $features && $y > 240 ) {
			$ops[] = self::text( 56, $y, 9, 'SCOPE INCLUDES', true, '0.42 0.48 0.56' );
			$y    -= 18;
			foreach ( $features as $feature ) {
				foreach ( self::wrap( '• ' . $feature, 88 ) as $line ) {
					$ops[] = self::text( 56, $y, 10, $line );
					$y    -= 15;
				}
				if ( $y < 170 ) {
					break;
				}
			}
		}

		$ops[] = self::line( 56, 132, 539, 132 );
		$ops[] = self::text( 56, 116, 9, 'Generated ' . gmdate( 'Y-m-d' ) . '  ·  Figures are indicative and confirmed at proposal stage.', false, '0.42 0.48 0.56' );
		$ops[] = self::text( 56, 100, 9, mt_config( 'contact.email' ) . '  ·  ' . mt_config( 'contact.phone' ), false, '0.42 0.48 0.56' );

		$pdf = self::build( implode( "\n", $ops ) );

		$filename = sanitize_title( $post->post_title ) . '-datasheet.pdf';

		nocache_headers();
		header( 'Content-Type: application/pdf' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		header( 'Content-Length: ' . strlen( $pdf ) );
		echo $pdf; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}

	private static function text( $x, $y, $size, $text, $bold = false, $gray = '0 0 0' ) {
		$font = $bold ? 'F2' : 'F1';
		return sprintf(
			"BT /%s %d Tf %s rg 1 0 0 1 %d %d Tm (%s) Tj ET",
			$font,
			(int) $size,
			$gray,
			(int) $x,
			(int) $y,
			self::escape( $text )
		);
	}

	private static function line( $x1, $y1, $x2, $y2 ) {
		return sprintf( '0.85 0.87 0.89 RG 0.7 w %d %d m %d %d l S', (int) $x1, (int) $y1, (int) $x2, (int) $y2 );
	}

	private static function escape( $text ) {
		$text = preg_replace( '/[^\x20-\x7E]/u', '', (string) $text );
		return str_replace( array( '\\', '(', ')' ), array( '\\\\', '\\(', '\\)' ), $text );
	}

	private static function wrap( $text, $width ) {
		$text  = preg_replace( '/\s+/', ' ', (string) $text );
		$words = explode( ' ', trim( $text ) );
		$lines = array();
		$line  = '';
		foreach ( $words as $word ) {
			if ( '' === $line ) {
				$line = $word;
			} elseif ( strlen( $line . ' ' . $word ) <= $width ) {
				$line .= ' ' . $word;
			} else {
				$lines[] = $line;
				$line    = $word;
			}
		}
		if ( '' !== $line ) {
			$lines[] = $line;
		}
		return $lines;
	}

	/**
	 * Assemble a valid single-page PDF.
	 */
	private static function build( $stream ) {
		$objects = array();
		$objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
		$objects[2] = '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
		$objects[3] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>';
		$objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
		$objects[5] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
		$objects[6] = "<< /Length " . strlen( $stream ) . " >>\nstream\n" . $stream . "\nendstream";

		$pdf     = "%PDF-1.4\n";
		$offsets = array();
		foreach ( $objects as $number => $body ) {
			$offsets[ $number ] = strlen( $pdf );
			$pdf               .= $number . " 0 obj\n" . $body . "\nendobj\n";
		}

		$xref = strlen( $pdf );
		$pdf .= "xref\n0 " . ( count( $objects ) + 1 ) . "\n";
		$pdf .= "0000000000 65535 f \n";
		foreach ( $offsets as $offset ) {
			$pdf .= sprintf( "%010d 00000 n \n", $offset );
		}
		$pdf .= "trailer\n<< /Size " . ( count( $objects ) + 1 ) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF";

		return $pdf;
	}
}
