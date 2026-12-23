<?php
/**
 * Block: rakutex/rfq-form — matches contact.html (3-section RFQ + 3 right sidebar cards).
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Request a quote', 'rakutex' ) );
$lead    = (string) rakutex_attr( $attributes, 'lead', __( 'Fields marked * are required.', 'rakutex' ) );
$gf_id   = (string) rakutex_attr( $attributes, 'gravityFormId', '' );

$address = (string) rakutex_opt( 'address', "Friends Rangdhanu, House 50 (1st Floor), Road 03, Sector 12, Uttara, Dhaka 1230, Bangladesh" );
$map     = (string) rakutex_opt( 'map_embed', '' );

$ref     = isset( $_GET['rt_ref'] ) ? sanitize_text_field( wp_unslash( $_GET['rt_ref'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$err     = isset( $_GET['rt_err'] ) ? sanitize_text_field( wp_unslash( $_GET['rt_err'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$cats    = get_posts( array( 'post_type' => 'rt_category', 'posts_per_page' => 20, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
$leaders = get_posts( array( 'post_type' => 'rt_leader', 'posts_per_page' => 4, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
$countries = array( 'Japan', 'Korea', 'Hong Kong', 'India', 'Australia', 'United Kingdom', 'France', 'Germany', 'Denmark', 'Netherlands', 'United States', 'Canada', 'Mexico', 'United Arab Emirates', 'Other' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container" style="display:grid;grid-template-columns:minmax(0,1.45fr) minmax(0,1fr);gap:clamp(28px,4vw,48px);align-items:start">
		<div class="rt-card rt-card--white" style="padding:clamp(24px,3.5vw,40px)">
			<div class="rt-stack" style="--rt-stack-gap:6px;margin-bottom:10px">
				<h2 class="rt-h2" style="font-size:clamp(28px,3vw,34px)"><?php echo esc_html( $heading ); ?></h2>
				<?php if ( $lead ) : ?><p class="rt-small" style="margin:0;color:var(--rt-text-muted)"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			</div>

			<?php if ( $gf_id && shortcode_exists( 'gravityform' ) ) : ?>
				<?php echo do_shortcode( '[gravityform id="' . esc_attr( $gf_id ) . '" title="false" description="false" ajax="true"]' ); ?>
			<?php elseif ( $ref ) : ?>
				<div class="rt-alert" style="background:var(--rt-color-olive-50);border-color:var(--rt-color-olive-500);padding:24px;border-radius:12px">
					<h3 class="rt-h3"><?php printf( esc_html__( 'Inquiry %s received', 'rakutex' ), esc_html( $ref ) ); ?></h3>
					<p><?php esc_html_e( 'Thank you. Our CEO and COO review every inquiry personally and reply with costing and a sample plan.', 'rakutex' ); ?></p>
					<ol style="margin:12px 0 18px;padding-left:20px">
						<li><?php esc_html_e( 'Reference logged and assigned to a senior merchandiser.', 'rakutex' ); ?></li>
						<li><?php esc_html_e( 'Factory capacity and target FOB feasibility check.', 'rakutex' ); ?></li>
						<li><?php esc_html_e( 'Initial response with costing & sample timeline.', 'rakutex' ); ?></li>
					</ol>
					<a class="rt-btn rt-btn--gold" href="<?php echo esc_url( rakutex_whatsapp_url( '', 'Hello Raku Tex, following up on inquiry ' . $ref ) ); ?>" data-rt-event="whatsapp_click"><?php esc_html_e( 'Follow up on WhatsApp →', 'rakutex' ); ?></a>
				</div>
				<script>window.dataLayer = window.dataLayer || []; window.dataLayer.push({ event: 'generate_lead', rfq_ref: <?php echo wp_json_encode( $ref ); ?> });</script>
			<?php else : ?>
				<?php if ( $err ) : ?>
					<p class="rt-alert rt-alert--error"><?php echo esc_html( $err ); ?></p>
				<?php endif; ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" class="rt-stack" style="--rt-stack-gap:28px">
					<input type="hidden" name="action" value="rakutex_submit_rfq">
					<?php wp_nonce_field( 'rakutex_rfq', 'rakutex_rfq_nonce' ); ?>
					<div style="position:absolute;left:-9999px" aria-hidden="true"><label>Website <input type="text" name="rt_hp_website" tabindex="-1" autocomplete="off"></label></div>

					<fieldset style="border:0;padding:0;margin:0" class="rt-stack">
						<legend class="rt-legend"><?php esc_html_e( '1 · About you', 'rakutex' ); ?></legend>
						<div class="rt-form-grid">
							<div class="rt-field"><label class="rt-label" for="rt-name"><?php esc_html_e( 'Full name', 'rakutex' ); ?> <span class="rt-required">*</span></label><input id="rt-name" class="rt-input" type="text" name="name" required></div>
							<div class="rt-field"><label class="rt-label" for="rt-company"><?php esc_html_e( 'Company', 'rakutex' ); ?> <span class="rt-required">*</span></label><input id="rt-company" class="rt-input" type="text" name="company" required></div>
							<div class="rt-field"><label class="rt-label" for="rt-email"><?php esc_html_e( 'Work email', 'rakutex' ); ?> <span class="rt-required">*</span></label><input id="rt-email" class="rt-input" type="email" name="email" required></div>
							<div class="rt-field"><label class="rt-label" for="rt-phone"><?php esc_html_e( 'Phone / WhatsApp', 'rakutex' ); ?></label><input id="rt-phone" class="rt-input" type="text" name="phone"></div>
							<div class="rt-field"><label class="rt-label" for="rt-country"><?php esc_html_e( 'Country', 'rakutex' ); ?> <span class="rt-required">*</span></label>
								<select id="rt-country" class="rt-select" name="country" required>
									<option value=""><?php esc_html_e( 'Select your country', 'rakutex' ); ?></option>
									<?php foreach ( $countries as $cn ) : ?><option value="<?php echo esc_attr( $cn ); ?>"><?php echo esc_html( $cn ); ?></option><?php endforeach; ?>
								</select>
							</div>
							<div class="rt-field"><label class="rt-label" for="rt-btype"><?php esc_html_e( 'You are a…', 'rakutex' ); ?></label>
								<select id="rt-btype" class="rt-select" name="buyer_type">
									<option value="Brand">Brand</option><option value="Retailer">Retailer</option><option value="Importer">Importer</option><option value="Wholesaler">Wholesaler</option><option value="Other">Other</option>
								</select>
							</div>
						</div>
					</fieldset>

					<fieldset style="border:0;padding:18px 0 0;border-top:1px solid var(--rt-border);margin:0" class="rt-stack">
						<legend class="rt-legend"><?php esc_html_e( '2 · Your product', 'rakutex' ); ?></legend>
						<div class="rt-field">
							<span class="rt-label"><?php esc_html_e( 'Product categories', 'rakutex' ); ?> <span class="rt-required">*</span> — <?php esc_html_e( 'choose one or more', 'rakutex' ); ?></span>
							<div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:6px">
								<?php if ( $cats ) : foreach ( $cats as $c ) : ?>
									<label style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:999px;border:1px solid var(--rt-border-field);background:var(--rt-surface);cursor:pointer;font-size:14px">
										<input type="checkbox" name="categories[]" value="<?php echo esc_attr( $c->post_title ); ?>">
										<span><?php echo esc_html( $c->post_title ); ?></span>
									</label>
								<?php endforeach; endif; ?>
							</div>
						</div>
						<div class="rt-form-grid">
							<div class="rt-field"><label class="rt-label" for="rt-qty"><?php esc_html_e( 'Quantity per style', 'rakutex' ); ?></label>
								<select id="rt-qty" class="rt-select" name="quantity">
									<option value="">Select</option>
									<option value="Under 1,000 pcs">Under 1,000 pcs</option>
									<option value="1,000 – 5,000 pcs">1,000 – 5,000 pcs</option>
									<option value="5,000 – 20,000 pcs">5,000 – 20,000 pcs</option>
									<option value="20,000+ pcs">20,000+ pcs</option>
									<option value="Not sure yet">Not sure yet</option>
								</select>
							</div>
							<div class="rt-field"><label class="rt-label" for="rt-deliv"><?php esc_html_e( 'Target delivery', 'rakutex' ); ?></label><input id="rt-deliv" class="rt-input" type="text" name="delivery" placeholder="e.g. August 2027"></div>
							<div class="rt-field"><label class="rt-label" for="rt-fob"><?php esc_html_e( 'Target price (FOB)', 'rakutex' ); ?></label><input id="rt-fob" class="rt-input" type="text" name="fob" placeholder="e.g. $6.50 / pc"></div>
						</div>
						<div class="rt-field"><label class="rt-label" for="rt-req"><?php esc_html_e( 'Describe your request', 'rakutex' ); ?> <span class="rt-required">*</span></label><textarea id="rt-req" class="rt-textarea" name="request" rows="4" minlength="20" required placeholder="<?php esc_attr_e( 'Fabric weight, composition, trims, certifications or target markets…', 'rakutex' ); ?>"></textarea></div>
					</fieldset>

					<fieldset style="border:0;padding:18px 0 0;border-top:1px solid var(--rt-border);margin:0" class="rt-stack">
						<legend class="rt-legend"><?php esc_html_e( '3 · Tech pack & files', 'rakutex' ); ?></legend>
						<div class="rt-field">
							<label class="rt-label" for="rt-files"><?php esc_html_e( 'Drop your tech pack here, or browse files', 'rakutex' ); ?></label>
							<input id="rt-files" class="rt-drop" type="file" name="techpacks[]" multiple accept=".pdf,.ai,.psd,.xlsx,.xls,.docx,.jpg,.jpeg,.png,.zip">
							<span class="rt-help"><?php esc_html_e( 'PDF, AI, PSD, XLSX, DOCX, JPG, PNG or ZIP · up to 5 files · 25 MB each', 'rakutex' ); ?></span>
						</div>
						<label class="rt-check"><input type="checkbox" name="nda" value="1"> <span><?php esc_html_e( 'Please send me an NDA before I share full designs.', 'rakutex' ); ?></span></label>
						<label class="rt-check"><input type="checkbox" name="consent" value="1" required> <span><?php esc_html_e( 'I agree that Raku Tex BD. may use these details to respond to my inquiry, as described in the privacy policy.', 'rakutex' ); ?> <span class="rt-required">*</span></span></label>
					</fieldset>

					<div class="rt-row" style="align-items:center;gap:18px">
						<button type="submit" class="rt-btn rt-btn--gold"><?php esc_html_e( 'Send inquiry →', 'rakutex' ); ?></button>
						<a href="<?php echo esc_url( rakutex_whatsapp_url() ); ?>" style="font-size:14px;font-weight:700" data-rt-event="whatsapp_click"><?php esc_html_e( 'Prefer chat? WhatsApp us instead', 'rakutex' ); ?></a>
					</div>
				</form>
			<?php endif; ?>
		</div>

		<aside class="rt-stack" style="--rt-stack-gap:20px">
			<div class="rt-card rt-card--white" style="padding:28px;gap:18px">
				<p class="rt-eyebrow" style="margin:0"><?php esc_html_e( 'Talk to us directly', 'rakutex' ); ?></p>
				<?php foreach ( $leaders as $idx => $l ) :
					$role  = (string) rakutex_meta( $l->ID, 'role', '' );
					$email = (string) rakutex_meta( $l->ID, 'email', '' );
					$wa    = (string) rakutex_meta( $l->ID, 'whatsapp', '' );
					$phone = (string) rakutex_meta( $l->ID, 'phone', '' );
					?>
					<div class="rt-stack" style="--rt-stack-gap:4px;<?php echo $idx > 0 ? 'padding-top:16px;border-top:1px solid var(--rt-border);' : ''; ?>">
						<strong style="font-size:17px"><?php echo esc_html( $l->post_title ); ?></strong>
						<?php if ( $role ) : ?><span class="rt-small" style="color:var(--rt-text-muted)"><?php echo esc_html( $role ); ?></span><?php endif; ?>
						<?php if ( $wa ) : ?><a href="<?php echo esc_url( rakutex_whatsapp_url( $wa ) ); ?>" style="font-size:14px;font-weight:700" data-rt-event="whatsapp_click"><?php echo esc_html( 'WhatsApp ' . $wa ); ?></a><?php endif; ?>
						<?php if ( $phone && $phone !== $wa ) : ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/\s+/', '', $phone ) ); ?>" style="font-size:14px;color:var(--rt-text-muted)" data-rt-event="phone_click"><?php echo esc_html( $phone ); ?></a><?php endif; ?>
						<?php if ( $email ) : ?><a href="<?php echo esc_url( 'mailto:' . $email ); ?>" style="font-size:14px" data-rt-event="email_click"><?php echo esc_html( $email ); ?></a><?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="rt-card rt-card--white" style="padding:0;overflow:hidden;gap:0">
				<?php if ( $map ) : ?>
					<div><?php echo $map; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php else : ?>
					<div style="aspect-ratio:16/9;background:var(--rt-surface-tint);border-bottom:1px solid var(--rt-border);display:flex;align-items:center;justify-content:center;color:var(--rt-text-subtle);font-size:13px">
						<?php esc_html_e( 'Google Map embed (set in Raku Tex → Company settings)', 'rakutex' ); ?>
					</div>
				<?php endif; ?>
				<div style="padding:22px 24px" class="rt-stack">
					<p class="rt-eyebrow" style="margin:0"><?php esc_html_e( 'Head office', 'rakutex' ); ?></p>
					<p style="margin:0;font-size:14px;line-height:1.6;color:var(--rt-text-muted)"><?php echo nl2br( esc_html( $address ) ); ?></p>
				</div>
			</div>

			<div class="rt-card rt-card--brand" style="padding:24px;gap:8px">
				<strong style="font-size:16px;color:#fff"><?php esc_html_e( 'Your designs stay confidential', 'rakutex' ); ?></strong>
				<p style="margin:0;font-size:14px;line-height:1.6;color:var(--rt-text-on-brand-muted)"><?php esc_html_e( 'Files go only to our team and the factory selected for your order. NDA available on request.', 'rakutex' ); ?></p>
			</div>
		</aside>
	</div>
</section>
