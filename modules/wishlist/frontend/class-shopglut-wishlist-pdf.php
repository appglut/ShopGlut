<?php
/**
 * A small PDF writer for the wishlist download: A4 pages, Helvetica, text rows. No library needed.
 * Text is written in the Windows-1252 encoding of the standard PDF fonts (characters outside it are
 * transliterated or dropped).
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Wishlist_PDF class.
 */
class ShopGlut_Wishlist_PDF {

	const W      = 595.28;
	const H      = 841.89;
	const MARGIN = 42;

	/**
	 * Content stream of each page.
	 *
	 * @var string[]
	 */
	private $pages = array();

	/**
	 * Current y (from the bottom).
	 *
	 * @var float
	 */
	private $y = 0;

	/**
	 * Table columns: x and width.
	 *
	 * @var array
	 */
	private $cols = array( array( 42, 300 ), array( 350, 95 ), array( 452, 35 ), array( 492, 61 ) );

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->page();
	}

	/**
	 * Start a page.
	 *
	 * @return void
	 */
	private function page() {
		$this->pages[] = '';
		$this->y       = self::H - self::MARGIN;
	}

	/**
	 * Make room for a line, on a new page when needed.
	 *
	 * @param float $height Line height.
	 * @return void
	 */
	private function room( $height ) {
		if ( $this->y - $height < self::MARGIN ) {
			$this->page();
		}
		$this->y -= $height;
	}

	/**
	 * Text in the font encoding, escaped for a PDF string.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	private static function str( $text ) {
		$text = (string) $text;
		if ( function_exists( 'iconv' ) ) {
			$conv = @iconv( 'UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- invalid bytes are dropped.
			$text = false !== $conv ? $conv : $text;
		}
		return str_replace( array( '\\', '(', ')', "\r", "\n" ), array( '\\\\', '\\(', '\\)', ' ', ' ' ), $text );
	}

	/**
	 * Cut text to a width (Helvetica averages about half the font size per character).
	 *
	 * @param string $text  Text.
	 * @param float  $width Width in points.
	 * @param float  $size  Font size.
	 * @return string
	 */
	private static function fit( $text, $width, $size ) {
		$max = max( 3, (int) floor( $width / ( $size * 0.52 ) ) );
		return mb_strlen( $text ) > $max ? mb_substr( $text, 0, $max - 1 ) . '…' : $text;
	}

	/**
	 * Write text at a position.
	 *
	 * @param float  $x    X.
	 * @param string $text Text.
	 * @param float  $size Size.
	 * @param bool   $bold Bold.
	 * @param float  $gray Gray (0 black … 1 white).
	 * @return void
	 */
	private function put( $x, $text, $size, $bold = false, $gray = 0 ) {
		$this->pages[ count( $this->pages ) - 1 ] .= sprintf( "BT %s g /%s %.1F Tf %.2F %.2F Td (%s) Tj ET\n", number_format( $gray, 2, '.', '' ), $bold ? 'F2' : 'F1', $size, $x, $this->y, self::str( $text ) );
	}

	/**
	 * Title line.
	 *
	 * @param string $text Text.
	 * @return void
	 */
	public function title( $text ) {
		$this->room( 20 );
		$this->put( self::MARGIN, self::fit( $text, self::W - 2 * self::MARGIN, 16 ), 16, true );
	}

	/**
	 * Plain line (under the previous row, indented like the first column).
	 *
	 * @param string $text Text.
	 * @param float  $size Size.
	 * @param float  $gray Gray.
	 * @return void
	 */
	public function text( $text, $size = 10, $gray = 0 ) {
		$this->room( $size + 4 );
		$this->put( self::MARGIN, self::fit( $text, self::W - 2 * self::MARGIN, $size ), $size, false, $gray );
	}

	/**
	 * Empty space.
	 *
	 * @param float $height Height.
	 * @return void
	 */
	public function gap( $height ) {
		$this->room( $height );
	}

	/**
	 * Table row.
	 *
	 * @param string[] $cells Cells.
	 * @param bool     $bold  Header / total row.
	 * @return void
	 */
	public function row( $cells, $bold = false ) {
		$this->room( 18 );
		foreach ( array_values( $cells ) as $i => $cell ) {
			if ( isset( $this->cols[ $i ] ) && '' !== (string) $cell ) {
				$this->put( $this->cols[ $i ][0], self::fit( (string) $cell, $this->cols[ $i ][1], 10 ), 10, $bold );
			}
		}
		if ( $bold ) {
			$this->pages[ count( $this->pages ) - 1 ] .= sprintf( "0.8 G 0.5 w %.2F %.2F m %.2F %.2F l S\n", self::MARGIN, $this->y - 5, self::W - self::MARGIN, $this->y - 5 );
		}
	}

	/**
	 * The PDF file.
	 *
	 * @return string
	 */
	public function output() {
		$objects = array(
			1 => '<< /Type /Catalog /Pages 2 0 R >>',
			2 => '',
			3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
			4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
		);
		$kids    = array();
		$n       = 5;
		$total   = count( $this->pages );
		foreach ( $this->pages as $i => $content ) {
			/* translators: 1: page number, 2: number of pages */
			$content .= sprintf( "BT 0.5 g /F1 8 Tf %.2F %.2F Td (%s) Tj ET\n", self::W - self::MARGIN - 40, 24, self::str( sprintf( __( 'Page %1$d of %2$d', 'shopglut' ), $i + 1, $total ) ) );
			$objects[ $n ]     = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ' . self::W . ' ' . self::H . '] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents ' . ( $n + 1 ) . ' 0 R >>';
			$objects[ $n + 1 ] = '<< /Length ' . strlen( $content ) . " >>\nstream\n" . $content . "endstream";
			$kids[]            = $n . ' 0 R';
			$n                += 2;
		}
		$objects[2] = '<< /Type /Pages /Kids [' . implode( ' ', $kids ) . '] /Count ' . $total . ' >>';

		$pdf     = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
		$offsets = array();
		foreach ( $objects as $id => $body ) {
			$offsets[ $id ] = strlen( $pdf );
			$pdf           .= $id . " 0 obj\n" . $body . "\nendobj\n";
		}
		$xref = strlen( $pdf );
		$pdf .= 'xref' . "\n0 " . ( count( $objects ) + 1 ) . "\n0000000000 65535 f \n";
		foreach ( $offsets as $offset ) {
			$pdf .= sprintf( "%010d 00000 n \n", $offset );
		}
		$pdf .= "trailer\n<< /Size " . ( count( $objects ) + 1 ) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF";
		return $pdf;
	}
}
