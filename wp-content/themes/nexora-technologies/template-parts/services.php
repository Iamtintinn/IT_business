<?php
/**
 * Our Services carousel section.
 *
 * @package Nexora_Technologies
 */

defined( 'ABSPATH' ) || exit;

$services      = nexora_services_defaults();
$service_items = isset( $services['services'] ) && is_array( $services['services'] ) ? array_values( $services['services'] ) : array();
$service_total = count( $service_items );

if ( 0 === $service_total ) {
	return;
}

$left_index  = ( $service_total - 1 ) % $service_total;
$right_index = 1 % $service_total;
?>
<section class="nx-services" id="services" aria-labelledby="nx-services-title">
	<div class="nx-services__inner">
		<header class="nx-services__header" data-nx-reveal>
			<p class="nx-services__eyebrow"><?php echo esc_html( $services['eyebrow'] ); ?></p>
			<h2 id="nx-services-title" class="nx-services__title">
				<?php echo nexora_highlight_services_title( $services['title'], $services['highlight'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the helper. ?>
			</h2>
			<p class="nx-services__description"><?php echo esc_html( $services['description'] ); ?></p>
		</header>

		<div class="nx-services__carousel" data-nx-services data-nx-services-autoplay="true" data-nx-reveal>
			<div class="nx-services__grid">
				<div class="nx-services__visual">
					<div class="nx-services__image-stage" data-nx-services-stage>
						<span class="nx-services__visual-badge" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" focusable="false">
								<path d="M12 3v4M12 17v4M3 12h4M17 12h4M5.6 5.6l2.8 2.8M15.6 15.6l2.8 2.8M18.4 5.6l-2.8 2.8M8.4 15.6l-2.8 2.8"></path>
							</svg>
							<?php esc_html_e( 'What we do', 'nexora-technologies' ); ?>
						</span>
						<?php foreach ( $service_items as $index => $service ) : ?>
							<?php
							$position = 'is-hidden';

							if ( 0 === $index ) {
								$position = 'is-active';
							} elseif ( $index === $left_index ) {
								$position = 'is-left';
							} elseif ( $index === $right_index ) {
								$position = 'is-right';
							}

							$local_image = nexora_service_local_image( $service['image'] );

							if ( '' !== $local_image ) {
								$image_src    = $local_image;
								$image_srcset = '';
							} else {
								$fallback     = isset( $service['image_fallback'] ) ? $service['image_fallback'] : '';
								$image_src    = nexora_service_image_url( $fallback, 1200 );
								$image_srcset = implode(
									', ',
									array(
										nexora_service_image_url( $fallback, 800 ) . ' 800w',
										$image_src . ' 1200w',
										nexora_service_image_url( $fallback, 1600 ) . ' 1600w',
									)
								);
							}

							$image_alt = isset( $service['image_alt'] ) ? $service['image_alt'] : $service['title'];
							?>
							<img
								class="nx-services__image <?php echo esc_attr( $position ); ?>"
								data-nx-service-image
								data-index="<?php echo esc_attr( (string) $index ); ?>"
								src="<?php echo esc_url( $image_src ); ?>"
								<?php if ( '' !== $image_srcset ) : ?>
								srcset="<?php echo esc_attr( $image_srcset ); ?>"
								sizes="(max-width: 600px) 92vw, (max-width: 960px) 84vw, 48vw"
								<?php endif; ?>
								alt="<?php echo esc_attr( $image_alt ); ?>"
								width="1200"
								height="900"
								loading="lazy"
								decoding="async"
								aria-hidden="<?php echo 0 === $index ? 'false' : 'true'; ?>"
							>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="nx-services__content">
					<div class="nx-services__panels">
						<?php foreach ( $service_items as $index => $service ) : ?>
							<?php
							$is_active    = 0 === $index;
							$service_num  = isset( $service['number'] ) ? $service['number'] : str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT );
							$service_tags = isset( $service['tags'] ) && is_array( $service['tags'] ) ? $service['tags'] : array();
							?>
							<article
								class="nx-services__panel<?php echo $is_active ? ' is-active' : ''; ?>"
								data-nx-service-panel
								data-index="<?php echo esc_attr( (string) $index ); ?>"
								role="group"
								aria-roledescription="slide"
								aria-label="<?php echo esc_attr( sprintf( __( 'Service %1$s of %2$s', 'nexora-technologies' ), $service_num, str_pad( (string) $service_total, 2, '0', STR_PAD_LEFT ) ) ); ?>"
								aria-hidden="<?php echo $is_active ? 'false' : 'true'; ?>"
							>
								<span class="nx-services__number"><?php echo esc_html( $service_num ); ?></span>
								<h3 class="nx-services__service-title"><?php echo esc_html( $service['title'] ); ?></h3>
								<p class="nx-services__service-text"><?php echo esc_html( $service['text'] ); ?></p>
								<?php if ( ! empty( $service_tags ) ) : ?>
									<ul class="nx-services__tags">
										<?php foreach ( $service_tags as $service_tag ) : ?>
											<li class="nx-services__tag"><?php echo esc_html( $service_tag ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>

					<div class="nx-services__controls">
						<button type="button" class="nx-services__arrow" data-nx-services-prev aria-label="<?php esc_attr_e( 'Previous service', 'nexora-technologies' ); ?>">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M19 12H5"></path>
								<path d="m11 18-6-6 6-6"></path>
							</svg>
						</button>
						<button type="button" class="nx-services__arrow" data-nx-services-next aria-label="<?php esc_attr_e( 'Next service', 'nexora-technologies' ); ?>">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M5 12h14"></path>
								<path d="m13 6 6 6-6 6"></path>
							</svg>
						</button>
						<span class="nx-services__counter" data-nx-services-counter aria-hidden="true">
							<?php echo esc_html( sprintf( '%02d / %02d', 1, $service_total ) ); ?>
						</span>

						<div class="nx-services__dots" data-nx-services-dots>
							<?php foreach ( $service_items as $index => $service ) : ?>
								<button
									type="button"
									class="nx-services__dot<?php echo 0 === $index ? ' is-active' : ''; ?>"
									data-nx-services-dot="<?php echo esc_attr( (string) $index ); ?>"
									aria-label="<?php echo esc_attr( sprintf( __( 'Show service: %s', 'nexora-technologies' ), $service['title'] ) ); ?>"
									<?php echo 0 === $index ? 'aria-current="true"' : ''; ?>
								></button>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
