<?php
/**
 * Product Tabs admin: the saved tab screen and the "Tabs" panel of a product.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

/**
 * ShopGlut_Product_Tabs_Admin class.
 */
class ShopGlut_Product_Tabs_Admin {

	/**
	 * Module.
	 *
	 * @var ShopGlut_Module_Product_Tabs
	 */
	private $module;

	public function __construct( $module ) {
		$this->module = $module;
		$type         = ShopGlut_Module_Product_Tabs::POST_TYPE;
		add_action( 'add_meta_boxes_' . $type, array( $this, 'meta_boxes' ) );
		add_action( 'save_post_' . $type, array( $this, 'save_tab' ) );
		ShopGlut_Product_Rules::duplicable( $type, ShopGlut_Module_Product_Tabs::META );
		add_filter( 'woocommerce_product_data_tabs', array( $this, 'product_tab' ) );
		add_action( 'woocommerce_product_data_panels', array( $this, 'product_panel' ) );
		add_action( 'woocommerce_admin_process_product_object', array( $this, 'save_product' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
		add_filter( 'manage_' . $type . '_posts_columns', array( $this, 'columns' ) );
		add_action( 'manage_' . $type . '_posts_custom_column', array( $this, 'column' ), 10, 2 );
	}

	public function columns( $cols ) {
		$cols['sg_nick'] = __( 'Admin name', 'shopglut' );
		$cols['sg_pos']  = __( 'Position', 'shopglut' );
		return $cols;
	}

	public function column( $col, $id ) {
		$data = ShopGlut_Module_Product_Tabs::tab_data( $id );
		if ( 'sg_nick' === $col ) {
			echo esc_html( $data['nickname'] );
		} elseif ( 'sg_pos' === $col ) {
			echo (int) $data['priority'];
		}
	}

	/** Visual editor and drag ordering in the product's Tabs panel. */
	public function assets() {
		$screen = get_current_screen();
		if ( $screen && 'product' === $screen->id ) {
			wp_enqueue_editor();
			wp_enqueue_script( 'sg-product-tabs-admin', plugins_url( 'assets/admin.js', __DIR__ ), array( 'jquery', 'jquery-ui-sortable' ), SHOPGLUT_VERSION, true );
		}
		if ( $screen && ( 'product' === $screen->id || ShopGlut_Module_Product_Tabs::POST_TYPE === $screen->id ) ) {
			wp_enqueue_script( 'sg-product-tabs-editor', plugins_url( 'assets/editor.js', __DIR__ ), array( 'jquery' ), SHOPGLUT_VERSION, true );
			wp_localize_script( 'sg-product-tabs-editor', 'sgTabsEditor', array( 'button' => __( 'Insert sample table', 'shopglut' ), 'size' => __( 'Size', 'shopglut' ), 'chest' => __( 'Chest (cm)', 'shopglut' ), 'waist' => __( 'Waist (cm)', 'shopglut' ) ) );
		}
	}

	public function meta_boxes( $post ) {
		add_meta_box( 'sgpt_options', __( 'Place and products', 'shopglut' ), array( $this, 'options_box' ), $post->post_type, 'normal', 'high' );
	}

	public function options_box( $post ) {
		$data = ShopGlut_Module_Product_Tabs::tab_data( $post->ID );
		wp_nonce_field( 'sgpt_save', 'sgpt_nonce' );
		echo '<p><label><strong>' . esc_html__( 'Position', 'shopglut' ) . '</strong> <input type="number" min="0" max="999" name="sgpt[priority]" value="' . (int) $data['priority'] . '" class="small-text"></label> <span class="description">' . esc_html__( 'Description is 10, Additional information 20, Reviews 30. Lower comes first.', 'shopglut' ) . '</span></p>';
		echo '<datalist id="sgpt-icons">';
		foreach ( array( 'info', 'car', 'cart', 'tag', 'star-filled', 'heart', 'format-chat', 'media-document', 'download', 'location', 'email', 'phone', 'shield', 'yes-alt', 'warning', 'clock', 'calendar', 'admin-tools', 'awards', 'groups', 'video-alt3', 'format-gallery', 'editor-help', 'art', 'lightbulb', 'products', 'money-alt', 'tickets-alt', 'translation', 'universal-access' ) as $icon ) {
			echo '<option value="dashicons-' . esc_attr( $icon ) . '">';
		}
		echo '</datalist>';
		echo '<p><label><strong>' . esc_html__( 'Icon before the name', 'shopglut' ) . '</strong> <input type="text" name="sgpt[icon]" list="sgpt-icons" value="' . esc_attr( $data['icon'] ) . '" class="regular-text"></label> <span class="description">' . esc_html__( 'An emoji such as 🚚, or pick or type an icon name such as dashicons-car. Optional.', 'shopglut' ) . '</span></p>';
		echo '<p><label><strong>' . esc_html__( 'Admin name', 'shopglut' ) . '</strong> <input type="text" name="sgpt[nickname]" value="' . esc_attr( $data['nickname'] ) . '"></label> <span class="description">' . esc_html__( 'Only you see it, in lists and pickers. Empty: the title.', 'shopglut' ) . '</span></p>';
		echo '<p><label><strong>' . esc_html__( 'Quick place', 'shopglut' ) . '</strong> <select name="sgpt[place]">';
		foreach ( ShopGlut_Module_Product_Tabs::places() as $key => $info ) {
			echo '<option value="' . esc_attr( $key ) . '" ' . selected( $data['place'], $key, false ) . '>' . esc_html( $info[0] ) . '</option>';
		}
		echo '</select></label> <span class="description">' . esc_html__( 'A quick place replaces the position number.', 'shopglut' ) . '</span></p>';
		echo '<p><button type="button" class="button sgpt-sample-table" data-target="content">' . esc_html__( 'Insert sample table', 'shopglut' ) . '</button></p>';
		ShopGlut_Product_Rules::fields( $data, 'sgpt', __( 'tab', 'shopglut' ) );
		$select = static function ( $key, $label, $options ) use ( $data ) {
			echo '<p><label><strong>' . esc_html( $label ) . '</strong> <select name="sgpt[' . esc_attr( $key ) . ']">';
			foreach ( $options as $value => $name ) {
				echo '<option value="' . esc_attr( $value ) . '" ' . selected( $data[ $key ], $value, false ) . '>' . esc_html( $name ) . '</option>';
			}
			echo '</select></label></p>';
		};
		$select( 'match', __( 'With several choices above', 'shopglut' ), array( 'any' => __( 'Any one is enough', 'shopglut' ), 'all' => __( 'Every group must match (category and tag, ...)', 'shopglut' ) ) );
		$select( 'visitors', __( 'Visitors', 'shopglut' ), array( 'everyone' => __( 'Everyone', 'shopglut' ), 'users' => __( 'Signed in', 'shopglut' ), 'guests' => __( 'Not signed in', 'shopglut' ) ) );
		echo '<p><strong>' . esc_html__( 'Only these roles (none ticked = all)', 'shopglut' ) . '</strong><br>';
		$roles = array( 'guest' => __( 'Not signed in', 'shopglut' ) ) + array_map( 'translate_user_role', wp_roles()->get_names() );
		foreach ( $roles as $key => $name ) {
			echo '<label style="margin-right:14px"><input type="checkbox" name="sgpt[roles][]" value="' . esc_attr( $key ) . '" ' . checked( in_array( $key, $data['roles'], true ), true, false ) . '> ' . esc_html( $name ) . '</label>';
		}
		echo '</p>';
		$select( 'type', __( 'Tab shows', 'shopglut' ), array( 'content' => __( 'The content', 'shopglut' ), 'latest' => __( 'The content and the latest products', 'shopglut' ), 'related' => __( 'The content and related products', 'shopglut' ) ) );
		echo '<p><label>' . esc_html__( 'Number of products', 'shopglut' ) . ' <input type="number" min="1" max="24" name="sgpt[limit]" value="' . (int) $data['limit'] . '" class="small-text"></label></p>';
		echo '<p><label><strong>' . esc_html__( 'Name shown on the tab', 'shopglut' ) . '</strong> <input type="text" name="sgpt[label]" value="' . esc_attr( $data['label'] ) . '"></label> <span class="description">' . esc_html__( 'Empty: the title above. Use it when the title is only for you.', 'shopglut' ) . '</span></p>';
		echo '<p><label><strong>' . esc_html__( 'Link name', 'shopglut' ) . '</strong> <input type="text" name="sgpt[slug]" value="' . esc_attr( $data['slug'] ) . '"></label> <span class="description">' . esc_html__( 'The tab opens from a link ending in #tab-link-name.', 'shopglut' ) . '</span></p>';
		echo '<p class="description">' . sprintf( /* translators: %s: shortcode. */ esc_html__( 'Show this content elsewhere with %s', 'shopglut' ), '<code>[shopglut_tab id="' . (int) $post->ID . '"]</code>' ) . '</p>';
	}

	public function save_tab( $post_id ) {
		if ( ! isset( $_POST['sgpt_nonce'], $_POST['sgpt'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sgpt_nonce'] ), 'sgpt_save' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$raw = (array) wp_unslash( $_POST['sgpt'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- clean_data() sanitizes every value.
		$data = ShopGlut_Module_Product_Tabs::clean_data( $raw );
		update_post_meta( $post_id, ShopGlut_Module_Product_Tabs::META, wp_slash( $data ) );
		ShopGlut_Module_Product_Tabs::register_string( '' !== $data['label'] ? $data['label'] : get_the_title( $post_id ), 'tab-' . $post_id );
	}

	public function product_tab( $tabs ) {
		$tabs['sgpt'] = array( 'label' => __( 'Tabs', 'shopglut' ), 'target' => 'sgpt_product_data', 'class' => array(), 'priority' => 66 );
		return $tabs;
	}

	/** One editable own tab. */
	private function row( $i, $tab ) {
		$name = 'sgpt_own[' . $i . ']';
		return '<div class="sgpt-row" style="border:1px solid #dcdcde;margin:8px 12px;padding:8px;background:#fff">'
			. '<p style="margin:0 0 6px;padding:0;display:flex;gap:6px;align-items:center"><span class="dashicons dashicons-menu sgpt-handle" style="cursor:move" title="' . esc_attr__( 'Drag to reorder', 'shopglut' ) . '"></span><input type="text" style="float:none;flex:1" name="' . esc_attr( $name ) . '[title]" value="' . esc_attr( $tab['title'] ) . '" placeholder="' . esc_attr__( 'Tab name', 'shopglut' ) . '">'
			. '<input type="number" min="0" max="999" style="float:none;width:80px" name="' . esc_attr( $name ) . '[priority]" value="' . (int) $tab['priority'] . '" title="' . esc_attr__( 'Position', 'shopglut' ) . '">'
			. '<button type="button" class="button" onclick="this.closest(\'.sgpt-row\').remove()">' . esc_html__( 'Remove', 'shopglut' ) . '</button></p>'
			. '<textarea class="sgpt-editor" id="sgpt-own-' . esc_attr( $i ) . '" style="float:none;width:100%;margin:0" rows="4" name="' . esc_attr( $name ) . '[content]" placeholder="' . esc_attr__( 'Content: text, HTML or shortcodes', 'shopglut' ) . '">' . esc_textarea( $tab['content'] ) . '</textarea></div>';
	}

	public function product_panel() {
		global $post;
		$product = wc_get_product( $post->ID );
		if ( ! $product ) {
			return;
		}
		$picked = array_map( 'intval', array_filter( (array) $product->get_meta( '_sg_product_tab_ids' ) ) );
		$hidden = array_filter( (array) $product->get_meta( '_sg_hidden_tabs' ) );
		$saved  = ShopGlut_Product_Rules::published( ShopGlut_Module_Product_Tabs::POST_TYPE );
		echo '<div id="sgpt_product_data" class="panel woocommerce_options_panel hidden">';
		echo '<input type="hidden" name="sgpt_panel" value="1"><p><strong>' . esc_html__( 'Tabs of this product only', 'shopglut' ) . '</strong></p><div id="sgpt-rows">';
		foreach ( ShopGlut_Module_Product_Tabs::own_tabs( $product ) as $i => $tab ) {
			echo $this->row( $i, $tab ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- row() escapes.
		}
		echo '</div><p><button type="button" class="button" onclick="var t=document.getElementById(\'sgpt-template\').innerHTML.split(\'__i__\').join(\'n\'+Date.now());document.getElementById(\'sgpt-rows\').insertAdjacentHTML(\'beforeend\',t)">' . esc_html__( 'Add a tab', 'shopglut' ) . '</button></p>';
		echo '<script type="text/template" id="sgpt-template">' . $this->row( '__i__', array( 'title' => '', 'content' => '', 'priority' => 45 ) ) . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		$box = static function ( $legend, $name, $options, $checked ) {
			echo '<fieldset class="form-field"><legend>' . esc_html( $legend ) . '</legend><span style="display:block">';
			foreach ( $options as $value => $label ) {
				echo '<label style="float:none;width:auto;margin:0;display:block"><input type="checkbox" name="' . esc_attr( $name ) . '[]" value="' . esc_attr( $value ) . '" ' . checked( in_array( $value, $checked, true ), true, false ) . '> ' . esc_html( $label ) . '</label>';
			}
			echo '</span></fieldset>';
		};
		if ( $saved ) {
			$names = array();
			foreach ( $saved as $item ) {
				$names[ $item->ID ] = ShopGlut_Module_Product_Tabs::admin_name( $item->ID );
			}
			$box( __( 'Add saved tabs', 'shopglut' ), 'sgpt_ids', $names, $picked );
		}
		$hide = array(
			'description'            => __( 'Description', 'shopglut' ),
			'additional_information' => __( 'Additional information', 'shopglut' ),
			'reviews'                => __( 'Reviews', 'shopglut' ),
		);
		foreach ( $saved as $item ) {
			$hide[ 'saved_' . $item->ID ] = ShopGlut_Module_Product_Tabs::admin_name( $item->ID );
		}
		$box( __( 'Hide on this product', 'shopglut' ), 'sgpt_hide', $hide, $hidden );
		if ( $saved ) {
			$overrides = (array) $product->get_meta( '_sg_tab_overrides' );
			echo '<div style="padding:0 12px"><p><strong>' . esc_html__( 'Different content of a saved tab, for this product only', 'shopglut' ) . '</strong></p>';
			foreach ( $saved as $item ) {
				$value = (string) ( $overrides[ $item->ID ] ?? '' );
				echo '<details' . ( '' !== $value ? ' open' : '' ) . '><summary>' . esc_html( get_the_title( $item ) ) . '</summary><textarea class="sgpt-editor" id="sgpt-over-' . (int) $item->ID . '" rows="4" style="float:none;width:100%" name="sgpt_over[' . (int) $item->ID . ']" placeholder="' . esc_attr__( 'Empty: the saved content', 'shopglut' ) . '">' . esc_textarea( $value ) . '</textarea></details>';
			}
			echo '</div>';
		}
		/** Extra fields of the product's Tabs panel. */
		do_action( 'shopglut_product_tabs_panel', $product );
		echo '</div>';
	}

	/**
	 * Save the product's tabs (nonce checked by WooCommerce's product save).
	 *
	 * @param WC_Product $product Product.
	 */
	public function save_product( $product ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( ! isset( $_POST['sgpt_panel'] ) ) {
			return;
		}
		$own = array();
		foreach ( isset( $_POST['sgpt_own'] ) ? (array) wp_unslash( $_POST['sgpt_own'] ) : array() as $tab ) {
			$title   = sanitize_text_field( (string) ( $tab['title'] ?? '' ) );
			$content = (string) ( $tab['content'] ?? '' );
			if ( ! current_user_can( 'unfiltered_html' ) ) {
				$content = wp_kses( $content, ShopGlut_Product_Rules::allowed_html() );
			}
			if ( '' !== $title || '' !== trim( $content ) ) {
				$own[] = array( 'title' => $title, 'content' => $content, 'priority' => min( 999, absint( $tab['priority'] ?? 45 ) ) );
			}
		}
		$product->update_meta_data( '_sg_product_tabs', $own );
		$overrides = array();
		foreach ( isset( $_POST['sgpt_over'] ) ? (array) wp_unslash( $_POST['sgpt_over'] ) : array() as $id => $content ) {
			$content = (string) $content;
			if ( ! current_user_can( 'unfiltered_html' ) ) {
				$content = wp_kses( $content, ShopGlut_Product_Rules::allowed_html() );
			}
			if ( '' !== trim( $content ) ) {
				$overrides[ absint( $id ) ] = $content;
			}
		}
		$product->update_meta_data( '_sg_tab_overrides', $overrides );
		// The older single tab is now part of the list above.
		$product->delete_meta_data( '_sg_tab_title' );
		$product->delete_meta_data( '_sg_tab_content' );
		$product->update_meta_data( '_sg_product_tab_ids', ShopGlut_Product_Rules::ids( isset( $_POST['sgpt_ids'] ) ? wp_unslash( $_POST['sgpt_ids'] ) : array() ) );
		$product->update_meta_data( '_sg_hidden_tabs', array_values( array_map( 'sanitize_key', isset( $_POST['sgpt_hide'] ) ? (array) wp_unslash( $_POST['sgpt_hide'] ) : array() ) ) );
		// phpcs:enable
	}
}
