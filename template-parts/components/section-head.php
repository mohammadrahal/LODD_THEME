<?php
/**
 * Section header row: title in the start half, lead in the end half.
 *
 * @package Lodd
 *
 * @var array $args {
 *     @type string          $id      Heading id attribute.
 *     @type string          $title   Heading text.
 *     @type string|string[] $intro   Lead paragraph(s).
 *     @type bool            $dark    Light text on a dark band.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lodd_head = wp_parse_args(
	$args,
	array(
		'id'    => '',
		'title' => '',
		'intro' => array(),
		'dark'  => false,
	)
);
?>
<div class="grid grid-cols-1 gap-4 lg:grid-cols-2 lodd-section-head<?php echo $lodd_head['dark'] ? ' lodd-section-head--dark' : ''; ?>" data-lodd-reveal>
	<div>
		<h2 id="<?php echo esc_attr( $lodd_head['id'] ); ?>" class="lodd-section-title mb-0">
			<?php echo esc_html( $lodd_head['title'] ); ?>
		</h2>
	</div>
	<div>
		<div class="lodd-section-lead">
			<?php foreach ( (array) $lodd_head['intro'] as $lodd_paragraph ) : ?>
				<p><?php echo esc_html( $lodd_paragraph ); ?></p>
			<?php endforeach; ?>
		</div>
	</div>
</div>
