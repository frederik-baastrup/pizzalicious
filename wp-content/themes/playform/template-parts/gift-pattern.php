<?php
/**
 * Gavesidernes hero-baggrund: svævende linjeikoner (gaver, stjerner, snefnug, juletræ) – samme teknik som
 * Black Friday-mønstret (campaign-pattern.php). Kun pynt: aria-hidden, stopper ved "reducer bevægelse".
 */
defined( 'ABSPATH' ) || exit;
$gift  = '<path d="M4 10h16v10H4z"/><path d="M3 7h18v3H3zM12 7v13"/><path d="M12 7c-1.5-3-5-3.5-5-1.2C7 7 9.5 7 12 7zm0 0c1.5-3 5-3.5 5-1.2C17 7 14.5 7 12 7z"/>';
$star  = '<path d="M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.6 6.6 19.5l1.2-6L3.3 9.3l6.1-.7z"/>';
$snow  = '<path d="M12 2v20M3.3 7l17.4 10M3.3 17L20.7 7"/><path d="M9.5 3.5L12 6l2.5-2.5M9.5 20.5L12 18l2.5 2.5"/>';
$tree  = '<path d="M12 3l-5 7h3l-4 6h12l-4-6h3z"/><path d="M12 16v5"/>';
$bauble = '<circle cx="12" cy="14" r="6.5"/><path d="M10 7.5h4v2h-4zM12 7.5V5"/><path d="M6 13c2 1.5 10 1.5 12 0"/>';
$items = [
	[ $gift, 5, 18, 84, 4, .6, true ], [ $star, 18, 14, 52, 8, .35, false ], [ '−30%', 31, 12, 30, 6, .3, false, true ],
	[ $snow, 56, 14, 72, -6, .28, false ], [ $bauble, 83, 17, 64, -10, .4, true ], [ $tree, 95, 12, 64, -4, .26, false ],
	[ $tree, 7, 55, 72, -3, .5, false ], [ $snow, 19, 54, 52, 12, .3, false ],
	[ $gift, 83, 55, 72, -8, .32, false ], [ $star, 95, 56, 64, 10, .45, true ], [ $snow, 6, 87, 60, -2, .3, false ],
	[ $bauble, 19, 89, 60, 6, .26, false ], [ 'GAVEIDÉER', 81, 82, 28, -5, .6, true, true ], [ $gift, 93, 85, 68, 5, .3, false ],
];
?>
<div class="camp-pat" aria-hidden="true">
	<?php foreach ( $items as $i => $it ) : ?>
		<?php
		[ $svg, $x, $y, $size, $r, $op, $accent ] = $it;
		$chip = ! empty( $it[7] );
		if ( ! $x ) {
			continue;
		}
		$cls = 'fl' . ( $accent ? ' fl--accent' : '' ) . ( $chip ? ' fl--chip' : '' ) . ( in_array( $i, [ 2, 3 ], true ) ? ' fl--wide' : '' );
		$st  = sprintf( 'left:%s%%;top:%s%%;--r:%ddeg;animation-duration:%.1fs;animation-delay:-%.1fs;opacity:%s', $x, $y, $r, 9 + ( $i % 5 ), ( $i * 0.7 ), $op ) . ( $chip ? ';font-size:' . $size . 'px' : '' );
		?>
		<span class="<?php echo esc_attr( $cls ); ?>" style="<?php echo esc_attr( $st ); ?>"><?php echo $chip ? esc_html( $svg ) : '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round">' . $svg . '</svg>'; // phpcs:ignore ?></span>
	<?php endforeach; ?>
</div>
