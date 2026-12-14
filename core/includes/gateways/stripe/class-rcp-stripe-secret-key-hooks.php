<?php
/**
 * Stripe Secret Key Hooks
 *
 * @since 4.0.12
 *
 * @package Kadence Memberships Pro
 */

/**
 * Keeps the Stripe secret keys encrypted in the settings, and tells managers when the key in use cannot be decrypted.
 *
 * @since 4.0.12
 */
final class RCP_Stripe_Secret_Key_Hooks {

	/**
	 * Secret key storage.
	 *
	 * @since 4.0.12
	 *
	 * @var RCP_Stripe_Secret_Key_Storage
	 */
	private RCP_Stripe_Secret_Key_Storage $storage;

	/**
	 * Constructor.
	 *
	 * @since 4.0.12
	 *
	 * @param RCP_Stripe_Secret_Key_Storage $storage Secret key storage.
	 */
	public function __construct( RCP_Stripe_Secret_Key_Storage $storage ) {
		$this->storage = $storage;
	}

	/**
	 * Registers the WordPress hooks.
	 *
	 * @since 4.0.12
	 *
	 * @return void
	 */
	public function register(): void {
		// update_option() runs this filter before it adds a missing option too, so every save of the settings stores the keys encrypted.
		add_filter( 'pre_update_option_rcp_settings', [ $this->storage, 'encrypt' ] );
		add_action( 'init', [ $this, 'encrypt_saved_keys' ] );
		add_action( 'admin_notices', [ $this, 'show_unreadable_notice' ] );
	}

	/**
	 * Saves the settings again when a secret key is stored without encryption, so the keys get encrypted.
	 *
	 * The check reads only the autoloaded option, so it runs on every request until no key is left
	 * without encryption. That also covers a key written by code that skipped update_option().
	 *
	 * @since 4.0.12
	 *
	 * @return void
	 */
	public function encrypt_saved_keys(): void {
		$settings = get_option( 'rcp_settings' );

		if ( ! $this->storage->has_plaintext( $settings ) ) {
			return;
		}

		update_option( 'rcp_settings', $settings );
	}

	/**
	 * Shows an admin notice on the plugin's admin pages asking to connect Stripe again when the secret key of the site's mode cannot be decrypted.
	 *
	 * @since 4.0.12
	 *
	 * @return void
	 */
	public function show_unreadable_notice(): void {
		if (
			! current_user_can( 'rcp_manage_settings' )
			|| ! rcp_is_rcp_admin_page()
			|| ! rcp_is_gateway_enabled( 'stripe' )
			|| ! $this->storage->is_unreadable()
		) {
			return;
		}
		?>
		<div class="notice notice-error">
			<p><?php esc_html_e( 'Kadence Memberships Pro cannot read the saved Stripe secret key, so Stripe payments are paused. This happens when the security keys in wp-config.php change after the key was saved.', 'rcp' ); ?></p>
			<p>
				<?php
				printf(
					// translators: %1$s: Opening link tag to the payment settings. %2$s: Closing link tag.
					esc_html__( 'To take payments again, open the %1$spayment settings%2$s and connect Stripe again, or enter your secret key again.', 'rcp' ),
					'<a href="' . esc_url( admin_url( 'admin.php?page=rcp-settings#payments' ) ) . '">',
					'</a>'
				);
				?>
			</p>
		</div>
		<?php
	}
}

( new RCP_Stripe_Secret_Key_Hooks( new RCP_Stripe_Secret_Key_Storage() ) )->register();
