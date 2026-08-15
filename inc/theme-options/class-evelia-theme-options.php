<?php
/**
 * Evelia Theme Options admin screen.
 *
 * Architecture note (see MIGRATION_PLAN.md, Phase 5): this is a plain
 * server-rendered `wp-admin` page, not the WordPress Customizer. All
 * tab panels are rendered once by PHP; a small vanilla-JS file only
 * toggles `display` between tabs and lazy-initializes the drag-reorder
 * widget for the Homepage Sections tab. There is no client-side
 * framework, no virtual DOM, and no Customizer `postMessage` live
 * preview channel - which is exactly what keeps a settings screen with
 * hundreds of fields instant instead of freezing.
 *
 * @package Evelia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Evelia_Theme_Options
 */
class Evelia_Theme_Options {

	const OPTION_KEY = 'evelia_theme_options';
	const NONCE_ACTION = 'evelia_save_theme_options';
	const CAPABILITY = 'manage_options';

	/**
	 * Boot hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_post_evelia_save_theme_options', array( __CLASS__, 'handle_save' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
	}

	/**
	 * Register the top-level admin menu + submenu pages.
	 */
	public static function register_menu() {
		$hook = add_menu_page(
			__( 'Evelia Theme Options', 'evelia' ),
			__( 'Evelia', 'evelia' ),
			self::CAPABILITY,
			'evelia-theme-options',
			array( __CLASS__, 'render_page' ),
			'dashicons-store',
			58
		);

		add_submenu_page(
			'evelia-theme-options',
			__( 'Theme Options', 'evelia' ),
			__( 'Theme Options', 'evelia' ),
			self::CAPABILITY,
			'evelia-theme-options',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Only load the (fairly small) admin CSS/JS on our own screen.
	 *
	 * @param string $hook Current admin page hook suffix.
	 */
	public static function enqueue_admin_assets( $hook ) {
		if ( false === strpos( (string) $hook, 'evelia-theme-options' ) ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'evelia-admin-theme-options', EVELIA_URI . '/assets/css/admin-theme-options.css', array( 'wp-color-picker' ), EVELIA_VERSION );
		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_script( 'jquery-ui-sortable' );
		wp_enqueue_script( 'evelia-admin-theme-options', EVELIA_URI . '/assets/js/admin-theme-options.js', array( 'jquery', 'wp-color-picker', 'jquery-ui-sortable' ), EVELIA_VERSION, true );
	}

	/**
	 * Handle the settings form submission.
	 */
	public static function handle_save() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'You do not have permission to change theme settings.', 'evelia' ) );
		}

		if ( ! isset( $_POST['evelia_options_nonce'] ) || ! evelia_verify_admin_nonce( wp_unslash( $_POST['evelia_options_nonce'] ), self::NONCE_ACTION ) ) {
			wp_die( esc_html__( 'Security check failed. Please reload the page and try again.', 'evelia' ) );
		}

		$raw   = isset( $_POST['evelia_options'] ) ? wp_unslash( $_POST['evelia_options'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized field-by-field below via schema.
		$clean = evelia_options_sanitize_all( $raw );

		update_option( self::OPTION_KEY, $clean );
		evelia_flush_options_cache();

		$redirect_tab = isset( $_POST['evelia_active_tab'] ) ? sanitize_key( wp_unslash( $_POST['evelia_active_tab'] ) ) : 'header';

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'    => 'evelia-theme-options',
					'tab'     => $redirect_tab,
					'updated' => '1',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Render the full Theme Options screen.
	 */
	public static function render_page() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		$tabs         = evelia_theme_options_tabs();
		$schema       = evelia_theme_options_schema();
		$options      = get_option( self::OPTION_KEY, array() );
		$options      = is_array( $options ) ? $options : array();
		$active_tab   = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'header'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only tab selection.
		if ( ! isset( $tabs[ $active_tab ] ) ) {
			$active_tab = 'header';
		}
		?>
		<div class="wrap evelia-options-wrap">
			<div class="evelia-options-header">
				<h1><?php esc_html_e( 'Evelia Theme Options', 'evelia' ); ?></h1>
				<p><?php esc_html_e( 'Every visual and behavioural setting for your store lives here - no code required. Changes apply the moment you click Save.', 'evelia' ); ?></p>
			</div>

			<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Theme options saved.', 'evelia' ); ?></p></div>
			<?php endif; ?>

			<div class="evelia-options-layout">
				<nav class="evelia-options-tabs" aria-label="<?php esc_attr_e( 'Theme option sections', 'evelia' ); ?>">
					<?php foreach ( $tabs as $tab_key => $tab ) : ?>
						<button type="button" class="evelia-options-tab <?php echo $tab_key === $active_tab ? 'is-active' : ''; ?>" data-tab="<?php echo esc_attr( $tab_key ); ?>">
							<?php evelia_icon( $tab['icon'], array( 'class' => 'evelia-options-tab__icon' ) ); ?>
							<span><?php echo esc_html( $tab['label'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</nav>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="evelia-options-form">
					<input type="hidden" name="action" value="evelia_save_theme_options">
					<input type="hidden" name="evelia_active_tab" class="evelia-active-tab-input" value="<?php echo esc_attr( $active_tab ); ?>">
					<?php wp_nonce_field( self::NONCE_ACTION, 'evelia_options_nonce' ); ?>

					<div class="evelia-options-panels">
						<?php foreach ( $tabs as $tab_key => $tab ) : ?>
							<section class="evelia-options-panel <?php echo $tab_key === $active_tab ? 'is-active' : ''; ?>" data-tab-panel="<?php echo esc_attr( $tab_key ); ?>">
								<?php
								if ( 'homepage' === $tab_key ) {
									self::render_homepage_tab( $options );
								} elseif ( isset( $schema[ $tab_key ] ) ) {
									evelia_options_render_tab_fields( $tab_key, $schema[ $tab_key ], $options );
								}
								?>
							</section>
						<?php endforeach; ?>
					</div>

					<div class="evelia-options-footer">
						<button type="submit" class="button button-primary button-hero"><?php esc_html_e( 'Save Changes', 'evelia' ); ?></button>
					</div>
				</form>
			</div>
		</div>
		<?php
	}

	/**
	 * Render the Homepage Sections builder tab: drag-to-reorder list of
	 * sections with enable toggles, each expandable into its own
	 * content/spacing/animation field set.
	 *
	 * @param array $options Full saved options.
	 */
	private static function render_homepage_tab( $options ) {
		$saved_sections = $options['homepage']['sections'] ?? array();
		$defaults       = evelia_default_homepage_sections();

		if ( empty( $saved_sections ) ) {
			$sections = $defaults;
		} else {
			// Preserve saved order, but backfill label from defaults.
			$labels   = wp_list_pluck( $defaults, 'label', 'id' );
			$sections = array();
			foreach ( $saved_sections as $section ) {
				$sections[] = array(
					'id'      => $section['id'],
					'label'   => $labels[ $section['id'] ] ?? $section['id'],
					'enabled' => $section['enabled'],
				);
			}
		}

		$blocks       = $options['homepage']['blocks'] ?? array();
		$field_schema = evelia_homepage_block_fields();
		?>
		<p class="description">
			<?php esc_html_e( 'Drag sections to reorder. Toggle a section off to hide it without deleting its content. Click a section to edit its text, image, buttons, spacing and animation.', 'evelia' ); ?>
		</p>

		<input type="hidden" name="evelia_options[homepage][sections_json]" class="evelia-sections-json" value="<?php echo esc_attr( wp_json_encode( $sections ) ); ?>">

		<ul class="evelia-sections-list" id="evelia-sections-list">
			<?php foreach ( $sections as $section ) :
				$section_id     = $section['id'];
				$section_values = $blocks[ $section_id ] ?? array();
				?>
				<li class="evelia-section-item" data-section-id="<?php echo esc_attr( $section_id ); ?>">
					<div class="evelia-section-item__header">
						<span class="evelia-section-item__handle" aria-hidden="true">&#x2630;</span>
						<label class="evelia-switch evelia-switch--sm">
							<input type="checkbox" class="evelia-section-enabled-toggle" <?php checked( ! empty( $section['enabled'] ) ); ?>>
							<span class="evelia-switch__track"></span>
						</label>
						<button type="button" class="evelia-section-item__title">
							<?php echo esc_html( $section['label'] ); ?>
						</button>
						<span class="evelia-section-item__chevron">&#x25BE;</span>
					</div>
					<div class="evelia-section-item__body">
						<?php
						foreach ( $field_schema as $field ) :
							$value = $section_values[ $field['key'] ] ?? ( $field['default'] ?? '' );
							$name  = sprintf( 'evelia_options[homepage][blocks][%s][%s]', $section_id, $field['key'] );
							$id    = 'evelia-field-homepage-' . sanitize_html_class( $section_id . '-' . $field['key'] );
							evelia_options_render_field_raw( $id, $name, 'homepage.blocks.' . $section_id . '.' . $field['key'], $field, $value );
						endforeach;
						?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}

Evelia_Theme_Options::init();
