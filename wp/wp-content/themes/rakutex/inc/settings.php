<?php
/**
 * Native WordPress Company Settings page ("Raku Tex → Company settings").
 * Replaces ACF Pro Options Page so all global brand settings are 100% editable in WP Admin.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

const RAKUTEX_OPTION_KEY = 'rakutex_company_settings';

/**
 * Default company settings.
 *
 * @return array
 */
function rakutex_default_settings(): array {
	return array(
		'address'          => "Friends Rangdhanu, House 50 (1st Floor)\nRoad 03, Sector 12, Uttara, Dhaka 1230, Bangladesh",
		'email'            => 'zakaria@rakutex.com',
		'secondary_email'  => 'mejbah@rakutex.com',
		'phone'            => '+880 1676 792044',
		'whatsapp'         => '+8801676792044',
		'whatsapp_message' => 'Hello Raku Tex, I’d like to discuss an order.',
		'office_hours'     => 'Sun – Thu · 9:00 AM – 6:00 PM (BST / UTC+6)',
		'map_embed'        => '',
		'footer_tagline'   => 'A Bangladesh sourcing and buying house serving brands, retailers and importers across Asia, Europe and the USA.',
		'footer_note'      => 'Partner factory details are shared with buyers on request, under NDA.',
		'ga4_id'           => '',
		'stats'            => array(
			array( 'value' => '20+', 'label' => 'Years leadership experience', 'verified' => 1 ),
			array( 'value' => '100+', 'label' => 'Compliant partner factories', 'verified' => 1 ),
			array( 'value' => '13', 'label' => 'Buyer markets served', 'verified' => 1 ),
			array( 'value' => '17', 'label' => 'Compliance standards audited', 'verified' => 1 ),
		),
		'brands'           => array(
			array( 'name' => 'FILA', 'approved' => 1 ),
			array( 'name' => 'Kappa', 'approved' => 1 ),
			array( 'name' => 'Reebok', 'approved' => 1 ),
			array( 'name' => 'Marie Claire', 'approved' => 1 ),
			array( 'name' => 'Babydoll', 'approved' => 1 ),
			array( 'name' => 'Gerry', 'approved' => 1 ),
			array( 'name' => 'Starter', 'approved' => 1 ),
			array( 'name' => 'Amusa', 'approved' => 1 ),
		),
		'social'           => array(),
	);
}

/**
 * Retrieve all company settings merged with defaults.
 *
 * @return array
 */
function rakutex_get_settings(): array {
	$saved = get_option( RAKUTEX_OPTION_KEY, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, rakutex_default_settings() );
}

add_action(
	'admin_menu',
	function () {
		add_menu_page(
			__( 'Company settings', 'rakutex' ),
			__( 'Raku Tex', 'rakutex' ),
			'edit_pages',
			'rakutex-company',
			'rakutex_render_settings_page',
			'dashicons-store',
			2
		);
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'rakutex_company_group',
			RAKUTEX_OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'rakutex_sanitize_settings',
			)
		);
	}
);

/**
 * Sanitize Company Settings payload.
 *
 * @param mixed $input Raw POST input.
 * @return array
 */
function rakutex_sanitize_settings( $input ): array {
	$input = is_array( $input ) ? $input : array();
	$clean = array(
		'address'          => sanitize_textarea_field( $input['address'] ?? '' ),
		'email'            => sanitize_email( $input['email'] ?? '' ),
		'secondary_email'  => sanitize_email( $input['secondary_email'] ?? '' ),
		'phone'            => sanitize_text_field( $input['phone'] ?? '' ),
		'whatsapp'         => sanitize_text_field( $input['whatsapp'] ?? '' ),
		'whatsapp_message' => sanitize_text_field( $input['whatsapp_message'] ?? '' ),
		'office_hours'     => sanitize_text_field( $input['office_hours'] ?? '' ),
		'map_embed'        => wp_kses(
			$input['map_embed'] ?? '',
			array(
				'iframe' => array(
					'src'             => true,
					'width'           => true,
					'height'          => true,
					'style'           => true,
					'allowfullscreen' => true,
					'loading'         => true,
					'referrerpolicy'  => true,
					'title'           => true,
				),
			)
		),
		'footer_tagline'   => sanitize_textarea_field( $input['footer_tagline'] ?? '' ),
		'footer_note'      => sanitize_text_field( $input['footer_note'] ?? '' ),
		'ga4_id'           => sanitize_text_field( $input['ga4_id'] ?? '' ),
		'stats'            => array(),
		'brands'           => array(),
		'social'           => array(),
	);

	if ( ! empty( $input['stats'] ) && is_array( $input['stats'] ) ) {
		foreach ( $input['stats'] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$val = sanitize_text_field( $row['value'] ?? '' );
			$lbl = sanitize_text_field( $row['label'] ?? '' );
			if ( '' === $val && '' === $lbl ) {
				continue;
			}
			$clean['stats'][] = array(
				'value'    => $val,
				'label'    => $lbl,
				'verified' => ! empty( $row['verified'] ) ? 1 : 0,
			);
		}
	}

	if ( ! empty( $input['brands'] ) && is_array( $input['brands'] ) ) {
		foreach ( $input['brands'] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$name = sanitize_text_field( $row['name'] ?? '' );
			if ( '' === $name ) {
				continue;
			}
			$clean['brands'][] = array(
				'name'     => $name,
				'approved' => ! empty( $row['approved'] ) ? 1 : 0,
			);
		}
	}

	if ( ! empty( $input['social'] ) && is_array( $input['social'] ) ) {
		foreach ( $input['social'] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$network = sanitize_text_field( $row['network'] ?? '' );
			$url     = esc_url_raw( $row['url'] ?? '' );
			if ( '' === $network && '' === $url ) {
				continue;
			}
			$clean['social'][] = array(
				'network' => $network,
				'url'     => $url,
			);
		}
	}

	return $clean;
}

/**
 * Render the Company Settings admin page.
 */
function rakutex_render_settings_page(): void {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$s = rakutex_get_settings();
	$k = RAKUTEX_OPTION_KEY;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Raku Tex BD — Company Settings', 'rakutex' ); ?></h1>
		<p class="description"><?php esc_html_e( 'Update global contact info, verified headline stats, approved brand names, and footer copy. Changes apply site-wide immediately.', 'rakutex' ); ?></p>

		<form method="post" action="options.php">
			<?php settings_fields( 'rakutex_company_group' ); ?>

			<h2 class="title"><?php esc_html_e( 'Office & Contact', 'rakutex' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="rt-address"><?php esc_html_e( 'Office Address', 'rakutex' ); ?></label></th>
					<td><textarea id="rt-address" name="<?php echo esc_attr( $k ); ?>[address]" rows="3" class="large-text"><?php echo esc_textarea( $s['address'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="rt-email"><?php esc_html_e( 'Primary Email', 'rakutex' ); ?></label></th>
					<td><input id="rt-email" type="email" name="<?php echo esc_attr( $k ); ?>[email]" value="<?php echo esc_attr( $s['email'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="rt-email2"><?php esc_html_e( 'Secondary Notification Email', 'rakutex' ); ?></label></th>
					<td><input id="rt-email2" type="email" name="<?php echo esc_attr( $k ); ?>[secondary_email]" value="<?php echo esc_attr( $s['secondary_email'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="rt-phone"><?php esc_html_e( 'Phone Number', 'rakutex' ); ?></label></th>
					<td><input id="rt-phone" type="text" name="<?php echo esc_attr( $k ); ?>[phone]" value="<?php echo esc_attr( $s['phone'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="rt-wa"><?php esc_html_e( 'WhatsApp Number (E.164)', 'rakutex' ); ?></label></th>
					<td><input id="rt-wa" type="text" name="<?php echo esc_attr( $k ); ?>[whatsapp]" value="<?php echo esc_attr( $s['whatsapp'] ); ?>" class="regular-text" placeholder="+8801676792044"></td>
				</tr>
				<tr>
					<th scope="row"><label for="rt-wa-msg"><?php esc_html_e( 'Default WhatsApp Message', 'rakutex' ); ?></label></th>
					<td><input id="rt-wa-msg" type="text" name="<?php echo esc_attr( $k ); ?>[whatsapp_message]" value="<?php echo esc_attr( $s['whatsapp_message'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="rt-hours"><?php esc_html_e( 'Office Hours', 'rakutex' ); ?></label></th>
					<td><input id="rt-hours" type="text" name="<?php echo esc_attr( $k ); ?>[office_hours]" value="<?php echo esc_attr( $s['office_hours'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="rt-map"><?php esc_html_e( 'Google Map Embed (iframe)', 'rakutex' ); ?></label></th>
					<td><textarea id="rt-map" name="<?php echo esc_attr( $k ); ?>[map_embed]" rows="3" class="large-text code"><?php echo esc_textarea( $s['map_embed'] ); ?></textarea></td>
				</tr>
			</table>

			<h2 class="title"><?php esc_html_e( 'Verified Stats (Proof Strip)', 'rakutex' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Only rows ticked "Verified by client" render on the front end.', 'rakutex' ); ?></p>
			<table class="widefat striped" id="rt-stats-table" style="max-width:760px;margin:12px 0">
				<thead><tr><th><?php esc_html_e( 'Value', 'rakutex' ); ?></th><th><?php esc_html_e( 'Label', 'rakutex' ); ?></th><th><?php esc_html_e( 'Verified', 'rakutex' ); ?></th><th></th></tr></thead>
				<tbody>
					<?php foreach ( $s['stats'] as $i => $row ) : ?>
						<tr>
							<td><input type="text" name="<?php echo esc_attr( $k ); ?>[stats][<?php echo (int) $i; ?>][value]" value="<?php echo esc_attr( $row['value'] ?? '' ); ?>" class="small-text" style="width:110px"></td>
							<td><input type="text" name="<?php echo esc_attr( $k ); ?>[stats][<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( $row['label'] ?? '' ); ?>" class="regular-text"></td>
							<td><label><input type="checkbox" name="<?php echo esc_attr( $k ); ?>[stats][<?php echo (int) $i; ?>][verified]" value="1" <?php checked( ! empty( $row['verified'] ) ); ?>> <?php esc_html_e( 'Verified', 'rakutex' ); ?></label></td>
							<td><button type="button" class="button rt-remove-row"><?php esc_html_e( 'Remove', 'rakutex' ); ?></button></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p><button type="button" class="button" id="rt-add-stat"><?php esc_html_e( '+ Add stat', 'rakutex' ); ?></button></p>

			<h2 class="title"><?php esc_html_e( 'Approved Brands Strip', 'rakutex' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Only rows ticked "Approved" render in the brand strip.', 'rakutex' ); ?></p>
			<table class="widefat striped" id="rt-brands-table" style="max-width:620px;margin:12px 0">
				<thead><tr><th><?php esc_html_e( 'Brand Name', 'rakutex' ); ?></th><th><?php esc_html_e( 'Approved', 'rakutex' ); ?></th><th></th></tr></thead>
				<tbody>
					<?php foreach ( $s['brands'] as $i => $row ) : ?>
						<tr>
							<td><input type="text" name="<?php echo esc_attr( $k ); ?>[brands][<?php echo (int) $i; ?>][name]" value="<?php echo esc_attr( $row['name'] ?? '' ); ?>" class="regular-text"></td>
							<td><label><input type="checkbox" name="<?php echo esc_attr( $k ); ?>[brands][<?php echo (int) $i; ?>][approved]" value="1" <?php checked( ! empty( $row['approved'] ) ); ?>> <?php esc_html_e( 'Approved', 'rakutex' ); ?></label></td>
							<td><button type="button" class="button rt-remove-row"><?php esc_html_e( 'Remove', 'rakutex' ); ?></button></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p><button type="button" class="button" id="rt-add-brand"><?php esc_html_e( '+ Add brand', 'rakutex' ); ?></button></p>

			<h2 class="title"><?php esc_html_e( 'Footer, Social & Analytics', 'rakutex' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="rt-ft-tag"><?php esc_html_e( 'Footer Tagline', 'rakutex' ); ?></label></th>
					<td><textarea id="rt-ft-tag" name="<?php echo esc_attr( $k ); ?>[footer_tagline]" rows="2" class="large-text"><?php echo esc_textarea( $s['footer_tagline'] ); ?></textarea></td>
				</tr>
				<tr>
					<th scope="row"><label for="rt-ft-note"><?php esc_html_e( 'Footer NDA Note', 'rakutex' ); ?></label></th>
					<td><input id="rt-ft-note" type="text" name="<?php echo esc_attr( $k ); ?>[footer_note]" value="<?php echo esc_attr( $s['footer_note'] ); ?>" class="large-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="rt-ga4"><?php esc_html_e( 'GA4 Measurement ID', 'rakutex' ); ?></label></th>
					<td><input id="rt-ga4" type="text" name="<?php echo esc_attr( $k ); ?>[ga4_id]" value="<?php echo esc_attr( $s['ga4_id'] ); ?>" class="regular-text" placeholder="G-XXXXXXXXXX"></td>
				</tr>
			</table>

			<table class="widefat striped" id="rt-social-table" style="max-width:680px;margin:12px 0">
				<thead><tr><th><?php esc_html_e( 'Network', 'rakutex' ); ?></th><th><?php esc_html_e( 'URL', 'rakutex' ); ?></th><th></th></tr></thead>
				<tbody>
					<?php foreach ( $s['social'] as $i => $row ) : ?>
						<tr>
							<td><input type="text" name="<?php echo esc_attr( $k ); ?>[social][<?php echo (int) $i; ?>][network]" value="<?php echo esc_attr( $row['network'] ?? '' ); ?>" class="regular-text" placeholder="LinkedIn"></td>
							<td><input type="url" name="<?php echo esc_attr( $k ); ?>[social][<?php echo (int) $i; ?>][url]" value="<?php echo esc_attr( $row['url'] ?? '' ); ?>" class="regular-text" placeholder="https://..."></td>
							<td><button type="button" class="button rt-remove-row"><?php esc_html_e( 'Remove', 'rakutex' ); ?></button></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p><button type="button" class="button" id="rt-add-social"><?php esc_html_e( '+ Add social link', 'rakutex' ); ?></button></p>

			<?php submit_button(); ?>
		</form>
	</div>
	<script>
	(function(){
		var k = <?php echo wp_json_encode( $k ); ?>;
		document.addEventListener('click', function(e){
			if (e.target && e.target.classList.contains('rt-remove-row')) {
				var tr = e.target.closest('tr');
				if (tr) tr.remove();
			}
		});
		function addRow(tableId, htmlFn) {
			var tbody = document.querySelector('#' + tableId + ' tbody');
			if (!tbody) return;
			var idx = Date.now() + Math.floor(Math.random() * 1000);
			var tr = document.createElement('tr');
			tr.innerHTML = htmlFn(idx);
			tbody.appendChild(tr);
		}
		var addStat = document.getElementById('rt-add-stat');
		if (addStat) addStat.addEventListener('click', function(){
			addRow('rt-stats-table', function(i){
				return '<td><input type="text" name="'+k+'[stats]['+i+'][value]" class="small-text" style="width:110px"></td>'
					+ '<td><input type="text" name="'+k+'[stats]['+i+'][label]" class="regular-text"></td>'
					+ '<td><label><input type="checkbox" name="'+k+'[stats]['+i+'][verified]" value="1"> Verified</label></td>'
					+ '<td><button type="button" class="button rt-remove-row">Remove</button></td>';
			});
		});
		var addBrand = document.getElementById('rt-add-brand');
		if (addBrand) addBrand.addEventListener('click', function(){
			addRow('rt-brands-table', function(i){
				return '<td><input type="text" name="'+k+'[brands]['+i+'][name]" class="regular-text"></td>'
					+ '<td><label><input type="checkbox" name="'+k+'[brands]['+i+'][approved]" value="1"> Approved</label></td>'
					+ '<td><button type="button" class="button rt-remove-row">Remove</button></td>';
			});
		});
		var addSocial = document.getElementById('rt-add-social');
		if (addSocial) addSocial.addEventListener('click', function(){
			addRow('rt-social-table', function(i){
				return '<td><input type="text" name="'+k+'[social]['+i+'][network]" class="regular-text" placeholder="LinkedIn"></td>'
					+ '<td><input type="url" name="'+k+'[social]['+i+'][url]" class="regular-text" placeholder="https://..."></td>'
					+ '<td><button type="button" class="button rt-remove-row">Remove</button></td>';
			});
		});
	})();
	</script>
	<?php
}
