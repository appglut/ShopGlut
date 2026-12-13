<?php
/**
 * What shoppers search for: words and counts only, nothing about who searched.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Search_Report class.
 */
class ShopGlut_Search_Report {

	// The name Pro used before the report became free, so earlier counts are kept.
	const LOG = 'shopglut_pro_search_log';

	/** Count a search. A word typed letter by letter replaces the shorter start counted a moment before. */
	public static function log( $term, $found ) {
		$term = mb_substr( mb_strtolower( $term ), 0, 60 );
		$log  = (array) get_option( self::LOG, array() );
		foreach ( $log as $old => $row ) {
			$old = (string) $old;
			if ( $old !== $term && 1 === (int) $row['count'] && time() - $row['last'] < 10 && 0 === strpos( $term, $old ) ) {
				unset( $log[ $old ] );
			}
		}
		$row = $log[ $term ] ?? array( 'count' => 0, 'found' => 0 );
		++$row['count'];
		$row['found'] = (int) $found;
		$row['last']  = time();
		$log[ $term ] = $row;
		if ( count( $log ) > 500 ) {
			uasort( $log, static function ( $a, $b ) { return $b['last'] <=> $a['last']; } );
			$log = array_slice( $log, 0, 400, true );
		}
		update_option( self::LOG, $log, false );
	}

	/** A CSV cell that a spreadsheet will not run as a formula. */
	public static function cell( $text ) {
		return preg_match( '/^[=+\-@\t\r]/', (string) $text ) ? "'" . $text : (string) $text;
	}

	public static function export() {
		if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'sg_search_report' ) ) {
			wp_die( '', 403 );
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=searches.csv' );
		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'search', 'times', 'results', 'last' ), ',', '"', '' );
		foreach ( (array) get_option( self::LOG, array() ) as $term => $row ) {
			fputcsv( $out, array( self::cell( $term ), (int) $row['count'], (int) $row['found'], gmdate( 'Y-m-d H:i', (int) $row['last'] ) ), ',', '"', '' );
		}
		exit;
	}

	public static function page( $engine ) {
		if ( isset( $_POST['sg_do'] ) && current_user_can( 'manage_woocommerce' ) && check_admin_referer( 'sg_search_report' ) ) {
			if ( 'clear' === $_POST['sg_do'] ) {
				delete_option( self::LOG );
			} else {
				ShopGlut_Search_Engine::reset();
				$engine->build_batch();
			}
		}
		$log = (array) get_option( self::LOG, array() );
		uasort( $log, static function ( $a, $b ) { return $b['count'] <=> $a['count']; } );
		echo '<div class="wrap"><h1>' . esc_html__( 'What shoppers search for', 'shopglut' ) . '</h1><p class="description">' . esc_html__( 'The live box searches while people type, so some entries may be unfinished words.', 'shopglut' ) . '</p>';
		foreach ( array( __( 'Searches that found nothing', 'shopglut' ) => array_filter( $log, static function ( $r ) { return ! $r['found']; } ), __( 'Most searched', 'shopglut' ) => $log ) as $title => $rows ) {
			echo '<h2>' . esc_html( $title ) . '</h2><table class="widefat striped" style="max-width:640px"><thead><tr><th>' . esc_html__( 'Search', 'shopglut' ) . '</th><th>' . esc_html__( 'Times', 'shopglut' ) . '</th><th>' . esc_html__( 'Results', 'shopglut' ) . '</th></tr></thead><tbody>';
			foreach ( array_slice( $rows, 0, 40, true ) as $term => $row ) {
				echo '<tr><td>' . esc_html( $term ) . '</td><td>' . (int) $row['count'] . '</td><td>' . (int) $row['found'] . '</td></tr>';
			}
			echo '</tbody></table>';
		}
		echo '<p><a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=sg_search_csv' ), 'sg_search_report' ) ) . '">' . esc_html__( 'Download CSV', 'shopglut' ) . '</a></p><form method="post">';
		wp_nonce_field( 'sg_search_report' );
		$state = $engine->state();
		echo '<p><button class="button" name="sg_do" value="clear">' . esc_html__( 'Clear the report', 'shopglut' ) . '</button> <button class="button" name="sg_do" value="index">' . esc_html__( 'Rebuild the search index', 'shopglut' ) . '</button> <span class="description">' . esc_html( $state['done'] ? __( 'Index is up to date.', 'shopglut' ) : __( 'Index is being built in the background.', 'shopglut' ) ) . '</span></p></form></div>';
	}
}
