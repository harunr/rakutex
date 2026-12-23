<?php
/**
 * Native WordPress Meta Boxes for rt_category, rt_leader, and rt_certification.
 * Provides full WP Dashboard editability (including repeaters and gallery) without ACF Pro.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_enqueue_scripts',
	function ( string $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && in_array( $screen->post_type, array( 'rt_category', 'rt_leader', 'rt_certification' ), true ) ) {
			wp_enqueue_media();
		}
	}
);

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box(
			'rt_category_details',
			__( 'Category Details, Specs & Checkpoints', 'rakutex' ),
			'rakutex_render_category_metabox',
			'rt_category',
			'normal',
			'high'
		);
		add_meta_box(
			'rt_leader_details',
			__( 'Leader Profile & Contact', 'rakutex' ),
			'rakutex_render_leader_metabox',
			'rt_leader',
			'normal',
			'high'
		);
		add_meta_box(
			'rt_cert_details',
			__( 'Certification Details', 'rakutex' ),
			'rakutex_render_cert_metabox',
			'rt_certification',
			'normal',
			'high'
		);
	}
);

/**
 * Product Category Meta Box.
 *
 * @param WP_Post $post Current post.
 */
function rakutex_render_category_metabox( WP_Post $post ): void {
	wp_nonce_field( 'rakutex_save_cpt_meta', 'rakutex_cpt_nonce' );
	$icon          = (string) rakutex_meta( $post->ID, 'icon', 'knit' );
	$summary       = (string) rakutex_meta( $post->ID, 'summary', '' );
	$fabrics       = (string) rakutex_meta( $post->ID, 'typical_fabrics', '' );
	$product_types = (array) rakutex_meta( $post->ID, 'product_types', array() );
	$spec_rows     = (array) rakutex_meta( $post->ID, 'spec_rows', array() );
	$checkpoints   = (array) rakutex_meta( $post->ID, 'checkpoints', array() );
	$gallery_ids   = (array) rakutex_meta( $post->ID, 'gallery', array() );
	$related_ids   = array_map( 'intval', (array) rakutex_meta( $post->ID, 'related', array() ) );
	$icons         = rakutex_available_icons();
	$all_cats      = get_posts(
		array(
			'post_type'      => 'rt_category',
			'posts_per_page' => 50,
			'exclude'        => array( $post->ID ),
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
		)
	);
	?>
	<table class="form-table">
		<tr>
			<th><label for="rt_icon"><?php esc_html_e( 'Category Icon', 'rakutex' ); ?></label></th>
			<td>
				<select id="rt_icon" name="rt_meta[icon]">
					<?php foreach ( $icons as $ic ) : ?>
						<option value="<?php echo esc_attr( $ic ); ?>" <?php selected( $icon, $ic ); ?>><?php echo esc_html( $ic ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="rt_summary"><?php esc_html_e( 'Short Summary (Card)', 'rakutex' ); ?></label></th>
			<td><textarea id="rt_summary" name="rt_meta[summary]" rows="2" class="large-text"><?php echo esc_textarea( $summary ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="rt_fabrics"><?php esc_html_e( 'Typical Fabrics (Products page)', 'rakutex' ); ?></label></th>
			<td><input id="rt_fabrics" type="text" name="rt_meta[typical_fabrics]" value="<?php echo esc_attr( $fabrics ); ?>" class="large-text" placeholder="e.g. single jersey, piqué, rib, interlock, slub"></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Product Types (What we make)', 'rakutex' ); ?></th>
			<td>
				<table class="widefat striped" id="rt-types-table">
					<thead><tr><th><?php esc_html_e( 'Type Name', 'rakutex' ); ?></th><th><?php esc_html_e( 'Note / Fabric', 'rakutex' ); ?></th><th></th></tr></thead>
					<tbody>
						<?php foreach ( $product_types as $i => $row ) : ?>
							<tr>
								<td><input type="text" name="rt_meta[product_types][<?php echo (int) $i; ?>][name]" value="<?php echo esc_attr( $row['name'] ?? '' ); ?>" class="regular-text"></td>
								<td><input type="text" name="rt_meta[product_types][<?php echo (int) $i; ?>][note]" value="<?php echo esc_attr( $row['note'] ?? '' ); ?>" class="regular-text"></td>
								<td><button type="button" class="button rt-del-row">×</button></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p><button type="button" class="button rt-add-meta-row" data-target="rt-types-table" data-tpl="type"><?php esc_html_e( '+ Add product type', 'rakutex' ); ?></button></p>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Capabilities / Spec Rows', 'rakutex' ); ?></th>
			<td>
				<table class="widefat striped" id="rt-specs-table">
					<thead><tr><th><?php esc_html_e( 'Label', 'rakutex' ); ?></th><th><?php esc_html_e( 'Value', 'rakutex' ); ?></th><th></th></tr></thead>
					<tbody>
						<?php foreach ( $spec_rows as $i => $row ) : ?>
							<tr>
								<td><input type="text" name="rt_meta[spec_rows][<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( $row['label'] ?? '' ); ?>" class="regular-text"></td>
								<td><input type="text" name="rt_meta[spec_rows][<?php echo (int) $i; ?>][value]" value="<?php echo esc_attr( $row['value'] ?? '' ); ?>" class="large-text"></td>
								<td><button type="button" class="button rt-del-row">×</button></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p><button type="button" class="button rt-add-meta-row" data-target="rt-specs-table" data-tpl="spec"><?php esc_html_e( '+ Add spec row', 'rakutex' ); ?></button></p>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Quality Checkpoints', 'rakutex' ); ?></th>
			<td>
				<table class="widefat striped" id="rt-checks-table">
					<thead><tr><th><?php esc_html_e( 'Checkpoint Title', 'rakutex' ); ?></th><th><?php esc_html_e( 'Description', 'rakutex' ); ?></th><th></th></tr></thead>
					<tbody>
						<?php foreach ( $checkpoints as $i => $row ) : ?>
							<tr>
								<td><input type="text" name="rt_meta[checkpoints][<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( $row['title'] ?? '' ); ?>" class="regular-text"></td>
								<td><input type="text" name="rt_meta[checkpoints][<?php echo (int) $i; ?>][text]" value="<?php echo esc_attr( $row['text'] ?? '' ); ?>" class="large-text"></td>
								<td><button type="button" class="button rt-del-row">×</button></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<p><button type="button" class="button rt-add-meta-row" data-target="rt-checks-table" data-tpl="check"><?php esc_html_e( '+ Add checkpoint', 'rakutex' ); ?></button></p>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Gallery Photos (up to 4)', 'rakutex' ); ?></th>
			<td>
				<input type="hidden" id="rt_gallery_ids" name="rt_meta[gallery_csv]" value="<?php echo esc_attr( implode( ',', array_map( 'intval', $gallery_ids ) ) ); ?>">
				<div id="rt_gallery_preview" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px">
					<?php foreach ( $gallery_ids as $gid ) : ?>
						<?php $thumb = wp_get_attachment_image( (int) $gid, 'thumbnail' ); ?>
						<?php if ( $thumb ) : ?><div style="border:1px solid #ddd;padding:2px"><?php echo $thumb; ?></div><?php endif; ?>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button" id="rt_pick_gallery"><?php esc_html_e( 'Select Gallery Images', 'rakutex' ); ?></button>
				<button type="button" class="button" id="rt_clear_gallery"><?php esc_html_e( 'Clear', 'rakutex' ); ?></button>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Related Categories (up to 3)', 'rakutex' ); ?></th>
			<td>
				<?php foreach ( $all_cats as $cat ) : ?>
					<label style="display:inline-block;margin-right:14px">
						<input type="checkbox" name="rt_meta[related][]" value="<?php echo (int) $cat->ID; ?>" <?php checked( in_array( (int) $cat->ID, $related_ids, true ) ); ?>>
						<?php echo esc_html( $cat->post_title ); ?>
					</label>
				<?php endforeach; ?>
			</td>
		</tr>
	</table>
	<script>
	(function(){
		document.addEventListener('click', function(e){
			if (e.target && e.target.classList.contains('rt-del-row')) {
				var tr = e.target.closest('tr'); if (tr) tr.remove();
			}
			if (e.target && e.target.classList.contains('rt-add-meta-row')) {
				var t = e.target.getAttribute('data-target'), tpl = e.target.getAttribute('data-tpl');
				var tbody = document.querySelector('#' + t + ' tbody'); if (!tbody) return;
				var i = Date.now() + Math.floor(Math.random() * 999);
				var tr = document.createElement('tr');
				if (tpl === 'type') {
					tr.innerHTML = '<td><input type="text" name="rt_meta[product_types]['+i+'][name]" class="regular-text"></td><td><input type="text" name="rt_meta[product_types]['+i+'][note]" class="regular-text"></td><td><button type="button" class="button rt-del-row">×</button></td>';
				} else if (tpl === 'spec') {
					tr.innerHTML = '<td><input type="text" name="rt_meta[spec_rows]['+i+'][label]" class="regular-text"></td><td><input type="text" name="rt_meta[spec_rows]['+i+'][value]" class="large-text"></td><td><button type="button" class="button rt-del-row">×</button></td>';
				} else {
					tr.innerHTML = '<td><input type="text" name="rt_meta[checkpoints]['+i+'][title]" class="regular-text"></td><td><input type="text" name="rt_meta[checkpoints]['+i+'][text]" class="large-text"></td><td><button type="button" class="button rt-del-row">×</button></td>';
				}
				tbody.appendChild(tr);
			}
		});
		var pickBtn = document.getElementById('rt_pick_gallery');
		if (pickBtn && typeof wp !== 'undefined' && wp.media) {
			pickBtn.addEventListener('click', function(e){
				e.preventDefault();
				var frame = wp.media({ title: 'Select Category Gallery (max 4)', multiple: true, library: { type: 'image' } });
				frame.on('select', function(){
					var sel = frame.state().get('selection').toJSON().slice(0, 4);
					document.getElementById('rt_gallery_ids').value = sel.map(function(a){ return a.id; }).join(',');
					var prev = document.getElementById('rt_gallery_preview'); prev.innerHTML = '';
					sel.forEach(function(a){
						var img = document.createElement('img');
						img.src = (a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url);
						img.style.width = '72px'; img.style.height = '72px'; img.style.objectFit = 'cover';
						prev.appendChild(img);
					});
				});
				frame.open();
			});
		}
		var clrBtn = document.getElementById('rt_clear_gallery');
		if (clrBtn) clrBtn.addEventListener('click', function(){
			document.getElementById('rt_gallery_ids').value = '';
			document.getElementById('rt_gallery_preview').innerHTML = '';
		});
	})();
	</script>
	<?php
}

/**
 * Leader Meta Box.
 *
 * @param WP_Post $post Current post.
 */
function rakutex_render_leader_metabox( WP_Post $post ): void {
	wp_nonce_field( 'rakutex_save_cpt_meta', 'rakutex_cpt_nonce' );
	$photo_id = (int) rakutex_meta( $post->ID, 'photo', 0 );
	$role     = (string) rakutex_meta( $post->ID, 'role', '' );
	$name_ja  = (string) rakutex_meta( $post->ID, 'name_ja', '' );
	$bio      = (string) rakutex_meta( $post->ID, 'bio', '' );
	$career   = (string) rakutex_meta( $post->ID, 'career', '' );
	$email    = (string) rakutex_meta( $post->ID, 'email', '' );
	$phone    = (string) rakutex_meta( $post->ID, 'phone', '' );
	$whatsapp = (string) rakutex_meta( $post->ID, 'whatsapp', '' );
	?>
	<table class="form-table">
		<tr>
			<th><?php esc_html_e( 'Portrait Photo (4:5)', 'rakutex' ); ?></th>
			<td>
				<input type="hidden" id="rt_leader_photo" name="rt_meta[photo]" value="<?php echo (int) $photo_id; ?>">
				<div id="rt_leader_photo_preview" style="margin-bottom:8px">
					<?php if ( $photo_id ) { echo wp_get_attachment_image( $photo_id, 'thumbnail' ); } ?>
				</div>
				<button type="button" class="button" id="rt_pick_leader_photo"><?php esc_html_e( 'Select Photo', 'rakutex' ); ?></button>
				<button type="button" class="button" id="rt_clear_leader_photo"><?php esc_html_e( 'Remove', 'rakutex' ); ?></button>
			</td>
		</tr>
		<tr><th><label for="rt_l_role"><?php esc_html_e( 'Role / Title', 'rakutex' ); ?></label></th><td><input id="rt_l_role" type="text" name="rt_meta[role]" value="<?php echo esc_attr( $role ); ?>" class="regular-text" placeholder="CEO & Co-Founder"></td></tr>
		<tr><th><label for="rt_l_ja"><?php esc_html_e( 'Japanese Name (optional)', 'rakutex' ); ?></label></th><td><input id="rt_l_ja" type="text" name="rt_meta[name_ja]" value="<?php echo esc_attr( $name_ja ); ?>" class="regular-text"></td></tr>
		<tr><th><label for="rt_l_career"><?php esc_html_e( 'Prior Career / Experience', 'rakutex' ); ?></label></th><td><input id="rt_l_career" type="text" name="rt_meta[career]" value="<?php echo esc_attr( $career ); ?>" class="large-text"></td></tr>
		<tr><th><label for="rt_l_bio"><?php esc_html_e( 'Biography', 'rakutex' ); ?></label></th><td><textarea id="rt_l_bio" name="rt_meta[bio]" rows="4" class="large-text"><?php echo esc_textarea( $bio ); ?></textarea></td></tr>
		<tr><th><label for="rt_l_email"><?php esc_html_e( 'Email', 'rakutex' ); ?></label></th><td><input id="rt_l_email" type="email" name="rt_meta[email]" value="<?php echo esc_attr( $email ); ?>" class="regular-text"></td></tr>
		<tr><th><label for="rt_l_phone"><?php esc_html_e( 'Phone', 'rakutex' ); ?></label></th><td><input id="rt_l_phone" type="text" name="rt_meta[phone]" value="<?php echo esc_attr( $phone ); ?>" class="regular-text"></td></tr>
		<tr><th><label for="rt_l_wa"><?php esc_html_e( 'WhatsApp', 'rakutex' ); ?></label></th><td><input id="rt_l_wa" type="text" name="rt_meta[whatsapp]" value="<?php echo esc_attr( $whatsapp ); ?>" class="regular-text"></td></tr>
	</table>
	<script>
	(function(){
		var btn = document.getElementById('rt_pick_leader_photo');
		if (btn && typeof wp !== 'undefined' && wp.media) {
			btn.addEventListener('click', function(e){
				e.preventDefault();
				var frame = wp.media({ title: 'Select Leader Portrait', multiple: false, library: { type: 'image' } });
				frame.on('select', function(){
					var a = frame.state().get('selection').first().toJSON();
					document.getElementById('rt_leader_photo').value = a.id;
					var prev = document.getElementById('rt_leader_photo_preview');
					prev.innerHTML = '<img src="'+(a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url)+'" style="width:96px;height:120px;object-fit:cover">';
				});
				frame.open();
			});
		}
		var clr = document.getElementById('rt_clear_leader_photo');
		if (clr) clr.addEventListener('click', function(){
			document.getElementById('rt_leader_photo').value = '';
			document.getElementById('rt_leader_photo_preview').innerHTML = '';
		});
	})();
	</script>
	<?php
}

/**
 * Certification Meta Box.
 *
 * @param WP_Post $post Current post.
 */
function rakutex_render_cert_metabox( WP_Post $post ): void {
	wp_nonce_field( 'rakutex_save_cpt_meta', 'rakutex_cpt_nonce' );
	$group = (string) rakutex_meta( $post->ID, 'group', 'Materials' );
	$desc  = (string) rakutex_meta( $post->ID, 'description', '' );
	$groups = array( 'Materials', 'Social', 'Environment', 'Safety', 'Quality & security' );
	?>
	<table class="form-table">
		<tr>
			<th><label for="rt_cert_group"><?php esc_html_e( 'Standard Group', 'rakutex' ); ?></label></th>
			<td>
				<select id="rt_cert_group" name="rt_meta[group]">
					<?php foreach ( $groups as $g ) : ?>
						<option value="<?php echo esc_attr( $g ); ?>" <?php selected( $group, $g ); ?>><?php echo esc_html( $g ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="rt_cert_desc"><?php esc_html_e( 'Description', 'rakutex' ); ?></label></th>
			<td><textarea id="rt_cert_desc" name="rt_meta[description]" rows="3" class="large-text"><?php echo esc_textarea( $desc ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

add_action(
	'save_post',
	function ( int $post_id ) {
		if ( empty( $_POST['rakutex_cpt_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rakutex_cpt_nonce'] ) ), 'rakutex_save_cpt_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$post_type = get_post_type( $post_id );
		if ( ! in_array( $post_type, array( 'rt_category', 'rt_leader', 'rt_certification' ), true ) ) {
			return;
		}
		$raw = isset( $_POST['rt_meta'] ) && is_array( $_POST['rt_meta'] ) ? wp_unslash( $_POST['rt_meta'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		if ( 'rt_category' === $post_type ) {
			update_post_meta( $post_id, 'icon', sanitize_key( $raw['icon'] ?? 'knit' ) );
			update_post_meta( $post_id, 'summary', sanitize_textarea_field( $raw['summary'] ?? '' ) );
			update_post_meta( $post_id, 'typical_fabrics', sanitize_text_field( $raw['typical_fabrics'] ?? '' ) );

			$types = array();
			foreach ( (array) ( $raw['product_types'] ?? array() ) as $r ) {
				if ( is_array( $r ) && ! empty( $r['name'] ) ) {
					$types[] = array(
						'name' => sanitize_text_field( $r['name'] ),
						'note' => sanitize_text_field( $r['note'] ?? '' ),
					);
				}
			}
			update_post_meta( $post_id, 'product_types', $types );

			$specs = array();
			foreach ( (array) ( $raw['spec_rows'] ?? array() ) as $r ) {
				if ( is_array( $r ) && ! empty( $r['label'] ) ) {
					$specs[] = array(
						'label' => sanitize_text_field( $r['label'] ),
						'value' => sanitize_text_field( $r['value'] ?? '' ),
					);
				}
			}
			update_post_meta( $post_id, 'spec_rows', $specs );

			$checks = array();
			foreach ( (array) ( $raw['checkpoints'] ?? array() ) as $r ) {
				if ( is_array( $r ) && ! empty( $r['title'] ) ) {
					$checks[] = array(
						'title' => sanitize_text_field( $r['title'] ),
						'text'  => sanitize_text_field( $r['text'] ?? '' ),
					);
				}
			}
			update_post_meta( $post_id, 'checkpoints', $checks );

			$gal = array_values( array_filter( array_map( 'intval', explode( ',', (string) ( $raw['gallery_csv'] ?? '' ) ) ) ) );
			update_post_meta( $post_id, 'gallery', array_slice( $gal, 0, 4 ) );

			$rel = array_values( array_filter( array_map( 'intval', (array) ( $raw['related'] ?? array() ) ) ) );
			update_post_meta( $post_id, 'related', array_slice( $rel, 0, 3 ) );
		} elseif ( 'rt_leader' === $post_type ) {
			update_post_meta( $post_id, 'photo', (int) ( $raw['photo'] ?? 0 ) );
			update_post_meta( $post_id, 'role', sanitize_text_field( $raw['role'] ?? '' ) );
			update_post_meta( $post_id, 'name_ja', sanitize_text_field( $raw['name_ja'] ?? '' ) );
			update_post_meta( $post_id, 'career', sanitize_text_field( $raw['career'] ?? '' ) );
			update_post_meta( $post_id, 'bio', sanitize_textarea_field( $raw['bio'] ?? '' ) );
			update_post_meta( $post_id, 'email', sanitize_email( $raw['email'] ?? '' ) );
			update_post_meta( $post_id, 'phone', sanitize_text_field( $raw['phone'] ?? '' ) );
			update_post_meta( $post_id, 'whatsapp', sanitize_text_field( $raw['whatsapp'] ?? '' ) );
		} elseif ( 'rt_certification' === $post_type ) {
			update_post_meta( $post_id, 'group', sanitize_text_field( $raw['group'] ?? 'Materials' ) );
			update_post_meta( $post_id, 'description', sanitize_textarea_field( $raw['description'] ?? '' ) );
		}
	}
);
