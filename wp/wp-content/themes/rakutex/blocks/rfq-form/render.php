<?php
/**
 * Block: rakutex/rfq-form
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', __( 'Request a quote', 'rakutex' ) );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Send your tech pack or', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( 'sourcing brief.', 'rakutex' ) );
$lead    = (string) rakutex_attr( $attributes, 'lead', '' );
$gf_id   = (string) rakutex_attr( $attributes, 'gravityFormId', '' );

$email   = (string) rakutex_opt( 'email', 'zakaria@rakutex.com' );
$phone   = (string) rakutex_opt( 'phone', '+880 1676 792044' );
$address = (string) rakutex_opt( 'address', '' );
$hours   = (string) rakutex_opt( 'office_hours', '' );
$map     = (string) rakutex_opt( 'map_embed', '' );

$ref     = isset( $_GET['rt_ref'] ) ? sanitize_text_field( wp_unslash( $_GET['rt_ref'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$err     = isset( $_GET['rt_err'] ) ? sanitize_text_field( wp_unslash( $_GET['rt_err'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$cats    = get_posts( array( 'post_type' => 'rt_category', 'posts_per_page' => 20, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split" style="align-items:start">
		<div class="rt-card rt-card--white" style="padding:32px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $lead ) : ?><p class="rt-lead" style="margin-bottom:12px"><?php echo esc_html( $lead ); ?></p><?php endif; ?>

			<?php if ( $gf_id && shortcode_exists( 'gravityform' ) ) : ?>
				<?php echo do_shortcode( '[gravityform id="' . esc_attr( $gf_id ) . '" title="false" description="false" ajax="true"]' ); ?>
			<?php elseif ( $ref ) : ?>
				<div class="rt-alert" style="background:var(--rt-color-olive-50);border-color:var(--rt-color-olive-500);padding:24px;border-radius:12px">
					<h3 class="rt-h3"><?php printf( esc_html__( 'Inquiry %s received', 'rakutex' ), esc_html( $ref ) ); ?></h3>
					<p><?php esc_html_e( 'Thank you. Our merchandising team will review your brief and respond within 24 business hours.', 'rakutex' ); ?></p>
					<ol style="margin:12px 0 18px;padding-left:20px">
						<li><?php esc_html_e( 'Reference logged and assigned to a senior merchandiser.', 'rakutex' ); ?></li>
						<li><?php esc_html_e( 'Factory capacity and target FOB feasibility check.', 'rakutex' ); ?></li>
						<li><?php esc_html_e( 'Initial response with costing / sample timeline.', 'rakutex' ); ?></li>
					</ol>
					<a class="rt-btn rt-btn--gold" href="<?php echo esc_url( rakutex_whatsapp_url( '', 'Hello Raku Tex, following up on inquiry ' . $ref ) ); ?>" data-rt-event="whatsapp_click"><?php esc_html_e( 'Follow up on WhatsApp →', 'rakutex' ); ?></a>
				</div>
				<script>window.dataLayer = window.dataLayer || []; window.dataLayer.push({ event: 'generate_lead', rfq_ref: <?php echo wp_json_encode( $ref ); ?> });</script>
			<?php else : ?>
				<?php if ( $err ) : ?>
					<p class="rt-alert rt-alert--error"><?php echo esc_html( $err ); ?></p>
				<?php endif; ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" class="rt-stack" style="--rt-stack-gap:22px">
					<input type="hidden" name="action" value="rakutex_submit_rfq">
					<?php wp_nonce_field( 'rakutex_rfq', 'rakutex_rfq_nonce' ); ?>
					<div style="position:absolute;left:-9999px" aria-hidden="true"><label>Website <input type="text" name="rt_hp_website" tabindex="-1" autocomplete="off"></label></div>

					<fieldset style="border:0;padding:0;margin:0" class="rt-stack" >
						<legend class="rt-legend"><?php esc_html_e( '1. About you', 'rakutex' ); ?></legend>
						<div class="rt-form-grid">
							<div class="rt-field"><label class="rt-label" for="rt-name"><?php esc_html_e( 'Full name', 'rakutex' ); ?> <span class="rt-required">*</span></label><input id="rt-name" class="rt-input" type="text" name="name" required></div>
							<div class="rt-field"><label class="rt-label" for="rt-company"><?php esc_html_e( 'Company / Brand', 'rakutex' ); ?> <span class="rt-required">*</span></label><input id="rt-company" class="rt-input" type="text" name="company" required></div>
							<div class="rt-field"><label class="rt-label" for="rt-email"><?php esc_html_e( 'Work email', 'rakutex' ); ?> <span class="rt-required">*</span></label><input id="rt-email" class="rt-input" type="email" name="email" required></div>
							<div class="rt-field"><label class="rt-label" for="rt-phone"><?php esc_html_e( 'Phone / WhatsApp', 'rakutex' ); ?></label><input id="rt-phone" class="rt-input" type="text" name="phone"></div>
							<div class="rt-field"><label class="rt-label" for="rt-country"><?php esc_html_e( 'Country', 'rakutex' ); ?> <span class="rt-required">*</span></label><input id="rt-country" class="rt-input" type="text" name="country" required></div>
							<div class="rt-field"><label class="rt-label" for="rt-btype"><?php esc_html_e( 'Buyer type', 'rakutex' ); ?></label>
								<select id="rt-btype" class="rt-select" name="buyer_type">
									<option value="Brand">Brand</option><option value="Retailer">Retailer</option><option value="Importer">Importer</option><option value="Wholesaler">Wholesaler</option><option value="Other">Other</option>
								</select>
							</div>
						</div>
					</fieldset>

					<fieldset style="border:0;padding:0;margin:0" class="rt-stack">
						<legend class="rt-legend"><?php esc_html_e( '2. Your product', 'rakutex' ); ?></legend>
						<div class="rt-form-grid">
							<div class="rt-field"><label class="rt-label" for="rt-cat"><?php esc_html_e( 'Product category', 'rakutex' ); ?> <span class="rt-required">*</span></label>
								<select id="rt-cat" class="rt-select" name="categories[]" multiple size="4" required>
									<?php if ( $cats ) : foreach ( $cats as $c ) : ?>
										<option value="<?php echo esc_attr( $c->post_title ); ?>"><?php echo esc_html( $c->post_title ); ?></option>
									<?php endforeach; else : ?>
										<option value="Knitwear">Knitwear</option><option value="Woven">Woven</option><option value="Denim">Denim</option><option value="Sweaters">Sweaters</option>
									<?php endif; ?>
								</select>
							</div>
							<div class="rt-stack" style="--rt-stack-gap:12px">
								<div class="rt-field"><label class="rt-label" for="rt-qty"><?php esc_html_e( 'Quantity per style', 'rakutex' ); ?></label><input id="rt-qty" class="rt-input" type="text" name="quantity" placeholder="e.g. 1,500 pcs"></div>
								<div class="rt-field"><label class="rt-label" for="rt-deliv"><?php esc_html_e( 'Target delivery (month)', 'rakutex' ); ?></label><input id="rt-deliv" class="rt-input" type="text" name="delivery" placeholder="e.g. August 2027"></div>
								<div class="rt-field"><label class="rt-label" for="rt-fob"><?php esc_html_e( 'Target FOB price', 'rakutex' ); ?></label><input id="rt-fob" class="rt-input" type="text" name="fob" placeholder="e.g. $6.50 / pc"></div>
							</div>
						</div>
						<div class="rt-field"><label class="rt-label" for="rt-req"><?php esc_html_e( 'Project / tech pack notes', 'rakutex' ); ?> <span class="rt-required">*</span></label><textarea id="rt-req" class="rt-textarea" name="request" rows="4" minlength="20" required placeholder="<?php esc_attr_e( 'Fabric weight, composition, trims, certifications or target markets…', 'rakutex' ); ?>"></textarea></div>
					</fieldset>

					<fieldset style="border:0;padding:0;margin:0" class="rt-stack">
						<legend class="rt-legend"><?php esc_html_e( '3. Tech pack & NDA', 'rakutex' ); ?></legend>
						<div class="rt-field">
							<label class="rt-label" for="rt-files"><?php esc_html_e( 'Upload tech packs / sketches (up to 5 files, max 25 MB each)', 'rakutex' ); ?></label>
							<input id="rt-files" class="rt-drop" type="file" name="techpacks[]" multiple accept=".pdf,.ai,.psd,.xlsx,.xls,.docx,.jpg,.jpeg,.png,.zip">
						</div>
						<label class="rt-check"><input type="checkbox" name="nda" value="1"> <span><?php esc_html_e( 'Request mutual NDA before sharing factory details', 'rakutex' ); ?></span></label>
						<label class="rt-check"><input type="checkbox" name="consent" value="1" required> <span><?php esc_html_e( 'I agree to Raku Tex BD reviewing this inquiry and replying via email or WhatsApp.', 'rakutex' ); ?> <span class="rt-required">*</span></span></label>
					</fieldset>

					<div><button type="submit" class="rt-btn rt-btn--gold"><?php esc_html_e( 'Submit quote request →', 'rakutex' ); ?></button></div>
				</form>
			<?php endif; ?>
		</div>

		<aside class="rt-stack" style="--rt-stack-gap:20px">
			<div class="rt-card rt-card--white">
				<p class="rt-eyebrow"><?php esc_html_e( 'Direct contact', 'rakutex' ); ?></p>
				<h3 class="rt-h4"><?php esc_html_e( 'Dhaka Sourcing Office', 'rakutex' ); ?></h3>
				<?php if ( $address ) : ?><p class="rt-card__text"><?php echo nl2br( esc_html( $address ) ); ?></p><?php endif; ?>
				<?php if ( $hours ) : ?><p class="rt-small" style="color:var(--rt-text-muted)"><?php echo esc_html( $hours ); ?></p><?php endif; ?>
				<div class="rt-stack" style="--rt-stack-gap:8px;margin-top:8px">
					<a href="<?php echo esc_url( 'mailto:' . $email ); ?>" data-rt-event="email_click"><strong><?php echo esc_html( $email ); ?></strong></a>
					<a href="<?php echo esc_url( 'tel:' . $phone ); ?>" data-rt-event="phone_click"><?php echo esc_html( $phone ); ?></a>
				</div>
				<div style="margin-top:12px">
					<a class="rt-btn rt-btn--olive rt-btn--sm" href="<?php echo esc_url( rakutex_whatsapp_url() ); ?>" data-rt-event="whatsapp_click"><?php esc_html_e( 'Message on WhatsApp', 'rakutex' ); ?></a>
				</div>
			</div>
			<?php if ( $map ) : ?>
				<div class="rt-card rt-card--white" style="padding:0;overflow:hidden"><?php echo $map; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitized in settings. ?></div>
			<?php endif; ?>
		</aside>
	</div>
</section>
