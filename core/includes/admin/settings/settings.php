<?php
/**
 * Settings
 *
 * @package     Kadence Memberships Pro
 * @subpackage  Admin/Settings
 * @copyright   Copyright (c) 2017, Kadence Memberships Pro
 * @license     http://opensource.org/licenses/gpl-2.0.php GNU Public License
 */

use RCP\StellarWP\Telemetry\Core as Telemetry;
use RCP\StellarWP\Telemetry\Opt_In\Status;
/**
 * Register the plugins settings
 *
 * @return void
 */
function rcp_register_settings() {
	// Create whitelist of options.
	register_setting( 'rcp_settings_group', 'rcp_settings', 'rcp_sanitize_settings' );
}
add_action( 'admin_init', 'rcp_register_settings' );

/**
 * Render the settings page
 *
 * @return void
 */
function rcp_settings_page() {
	global $rcp_options;

	$defaults = array(
		'currency_position'       => 'before',
		'currency'                => 'USD',
		'registration_page'       => 0,
		'redirect'                => 0,
		'redirect_from_premium'   => 0,
		'login_redirect'          => 0,
		'disable_trial_free_subs' => 0,
		'email_header_img'        => '',
		'email_header_text'       => __( 'Hello', 'rcp' ),
	);

	$rcp_options = wp_parse_args( $rcp_options, $defaults );

	// phpcs:ignore WordPress.NamingConventions.ValidHookName.UseUnderscores
	do_action( 'stellarwp/telemetry/restrict-content-pro/optin' );
	// phpcs:ignore WordPress.NamingConventions.ValidHookName.UseUnderscores
	do_action( 'stellarwp/telemetry/restrict-content/optin' );
	?>
	<div id="rcp-settings-wrap" class="wrap">
		<?php
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! isset( $_REQUEST['updated'] ) ) {
			$_REQUEST['updated'] = false;
		}
		?>

		<h1>
		<?php
		if ( defined( 'IS_PRO' ) && IS_PRO ) {
			esc_html_e( 'Kadence Memberships Pro', 'rcp' );
		} else {
			esc_html_e( 'Kadence Memberships', 'rcp' );
		}
		?>
			</h1>

		<?php
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! empty( $_GET['rcp_gateway_connect_error'] ) ) :
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$error_code = isset( $_GET['rcp_gateway_connect_error'] ) ? sanitize_text_field( wp_unslash( $_GET['rcp_gateway_connect_error'] ) ) : '';
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$error_description = isset( $_GET['rcp_gateway_connect_error_description'] ) ? sanitize_text_field( wp_unslash( $_GET['rcp_gateway_connect_error_description'] ) ) : '';
			?>
			<div class="notice error">
				<p>
				<?php
				printf(
					// translators: %1$s: Error code, %2$s: Error message, %3$s: Settings URL.
					esc_html__( 'There was an error processing your gateway connection request. Code: %1$s. Message: %2$s. Please <a href="%3$s">try again</a>.', 'rcp' ),
					esc_html( urldecode( $error_code ) ),
					esc_html( urldecode( $error_description ) ),
					esc_url( admin_url( 'admin.php?page=rcp-settings#payments' ) )
				);
				?>
				</p>
			</div>
			<?php
			return;
		endif;
		?>

		<h2 class="nav-tab-wrapper">
			<a href="#general" id="general-tab" class="nav-tab"><?php esc_html_e( 'General', 'rcp' ); ?></a>
			<a href="#payments" id="payments-tab" class="nav-tab"><?php esc_html_e( 'Payments', 'rcp' ); ?></a>
			<a href="#emails" id="emails-tab" class="nav-tab"><?php esc_html_e( 'Emails', 'rcp' ); ?></a>
			<a href="#invoices" id="invoices-tab" class="nav-tab"><?php esc_html_e( 'Invoices', 'rcp' ); ?></a>
			<a href="#misc" id="misc-tab" class="nav-tab"><?php esc_html_e( 'Misc', 'rcp' ); ?></a>
		</h2>
		<?php
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( false !== $_REQUEST['updated'] ) :
			?>
			<div class="updated fade"><p><strong><?php esc_html_e( 'Options saved', 'rcp' ); ?></strong></p></div>
		<?php endif; ?>
		<form method="post" action="options.php" class="rcp_options_form">

			<?php settings_fields( 'rcp_settings_group' ); ?>

			<?php $pages = get_pages(); ?>


			<div id="tab_container">

				<div class="tab_content" id="general">
					<table class="form-table">
						<tr valign="top">
							<th colspan=2>
								<h3><?php _e( 'General', 'rcp' ); ?></h3>
							</th>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[registration_page]"><?php esc_html_e( 'Registration Page', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[registration_page]" name="rcp_settings[registration_page]">
									<?php
									if ( $pages ) :
										foreach ( $pages as $page ) {
											$option  = '<option value="' . esc_attr( (string) $page->ID ) . '" ' . selected( $page->ID, $rcp_options['registration_page'], false ) . '>';
											$option .= esc_html( $page->post_title );
											$option .= ' (ID: ' . esc_html( (string) $page->ID ) . ')';
											$option .= '</option>';
											echo $option; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										}
									else :
										echo '<option>' . esc_html__( 'No pages found', 'rcp' ) . '</option>';
									endif;
									?>
								</select>
								<?php if ( ! empty( $rcp_options['registration_page'] ) ) : ?>
									<a href="<?php echo esc_url( get_edit_post_link( $rcp_options['registration_page'] ) ); ?>" class="button-secondary"><?php esc_html_e( 'Edit Page', 'rcp' ); ?></a>
									<a href="<?php echo esc_url( get_permalink( $rcp_options['registration_page'] ) ); ?>" class="button-secondary"><?php esc_html_e( 'View Page', 'rcp' ); ?></a>
								<?php endif; ?>
								<p class="description">
									<?php
									/* translators: %s is the URL for the knowledge base article on the register_form shortcode. */
									printf( wp_kses_post( __( 'Choose the primary registration page. This must contain the [register_form] short code. Additional registration forms may be added to other pages with [register_form id="x"]. <a href="%s" target="_blank">See documentation</a>.', 'rcp' ) ), esc_url( 'https://restrictcontentpro.com/knowledgebase/register_form' ) );
									?>
								</p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[redirect]"><?php esc_html_e( 'Success Page', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[redirect]" name="rcp_settings[redirect]">
									<?php
									if ( $pages ) :
										foreach ( $pages as $page ) {
											$option  = '<option value="' . esc_attr( (string) $page->ID ) . '" ' . selected( $page->ID, $rcp_options['redirect'], false ) . '>';
											$option .= esc_html( $page->post_title );
											$option .= ' (ID: ' . esc_html( (string) $page->ID ) . ')';
											$option .= '</option>';
											// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
											echo $option;
										}
									else :
										echo '<option>' . esc_html__( 'No pages found', 'rcp' ) . '</option>';
									endif;
									?>
								</select>
								<?php if ( ! empty( $rcp_options['redirect'] ) ) : ?>
									<a href="<?php echo esc_url( get_edit_post_link( $rcp_options['redirect'] ) ); ?>" class="button-secondary"><?php esc_html_e( 'Edit Page', 'rcp' ); ?></a>
									<a href="<?php echo esc_url( get_permalink( $rcp_options['redirect'] ) ); ?>" class="button-secondary"><?php esc_html_e( 'View Page', 'rcp' ); ?></a>
								<?php endif; ?>
								<p class="description"><?php esc_html_e( 'This is the page users are redirected to after a successful registration.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[account_page]"><?php _e( 'Account Page', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[account_page]" name="rcp_settings[account_page]">
									<?php
									if ( $pages ) :
										$rcp_options['account_page'] = isset( $rcp_options['account_page'] ) ? absint( $rcp_options['account_page'] ) : 0;
										foreach ( $pages as $page ) {
											$option  = '<option value="' . esc_attr( (string) $page->ID ) . '" ' . selected( $page->ID, $rcp_options['account_page'], false ) . '>';
											$option .= esc_html( $page->post_title );
											$option .= ' (ID: ' . esc_html( (string) $page->ID ) . ')';
											$option .= '</option>';
											// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
											echo $option;
										}
									else :
										echo '<option>' . esc_html__( 'No pages found', 'rcp' ) . '</option>';
									endif;
									?>
								</select>
								<?php if ( ! empty( $rcp_options['account_page'] ) ) : ?>
									<a href="<?php echo esc_url( get_edit_post_link( $rcp_options['account_page'] ) ); ?>" class="button-secondary"><?php esc_html_e( 'Edit Page', 'rcp' ); ?></a>
									<a href="<?php echo esc_url( get_permalink( $rcp_options['account_page'] ) ); ?>" class="button-secondary"><?php esc_html_e( 'View Page', 'rcp' ); ?></a>
								<?php endif; ?>
								<p class="description">
									<?php
									/* translators: %s is the URL for the knowledge base article on the subscription details feature. */
									printf( wp_kses_post( __( 'This page displays the account and membership information for members. Contains <a href="%s" target="_blank">[subscription_details] short code</a>.', 'rcp' ) ), esc_url( 'https://restrictcontentpro.com/knowledgebase/subscription_details' ) );
									?>
								</p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[edit_profile]"><?php esc_html_e( 'Edit Profile Page', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[edit_profile]" name="rcp_settings[edit_profile]">
									<?php
									if ( $pages ) :
										$rcp_options['edit_profile'] = isset( $rcp_options['edit_profile'] ) ? absint( $rcp_options['edit_profile'] ) : 0;
										foreach ( $pages as $page ) {
											$option  = '<option value="' . esc_attr( (string) $page->ID ) . '" ' . selected( $page->ID, $rcp_options['edit_profile'], false ) . '>';
											$option .= esc_html( $page->post_title );
											$option .= ' (ID: ' . esc_html( (string) $page->ID ) . ')';
											$option .= '</option>';
											echo $option; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										}
									else :
										echo '<option>' . esc_html__( 'No pages found', 'rcp' ) . '</option>';
									endif;
									?>
								</select>
								<?php if ( ! empty( $rcp_options['edit_profile'] ) ) : ?>
									<a href="<?php echo esc_url( get_edit_post_link( $rcp_options['edit_profile'] ) ); ?>" class="button-secondary"><?php esc_html_e( 'Edit Page', 'rcp' ); ?></a>
									<a href="<?php echo esc_url( get_permalink( $rcp_options['edit_profile'] ) ); ?>" class="button-secondary"><?php esc_html_e( 'View Page', 'rcp' ); ?></a>
								<?php endif; ?>
								<p class="description">
									<?php
									/* translators: %s is the URL for the knowledge base article on the profile editor feature. */
									printf( wp_kses_post( __( 'This page displays a profile edit form for logged-in members. Contains <a href="%s" target="_blank">[rcp_profile_editor] shortcode.', 'rcp' ) ), esc_url( 'https://restrictcontentpro.com/knowledgebase/rcp_profile_editor' ) );
									?>
								</p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[update_card]"><?php esc_html_e( 'Update Billing Card Page', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[update_card]" name="rcp_settings[update_card]">
									<?php
									if ( $pages ) :
										$rcp_options['update_card'] = isset( $rcp_options['update_card'] ) ? absint( $rcp_options['update_card'] ) : 0;
										foreach ( $pages as $page ) {
											$option  = '<option value="' . esc_attr( (string) $page->ID ) . '" ' . selected( $page->ID, $rcp_options['update_card'], false ) . '>';
											$option .= esc_html( $page->post_title );
											$option .= ' (ID: ' . esc_html( (string) $page->ID ) . ')';
											$option .= '</option>';
											echo $option; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										}
									else :
										echo '<option>' . esc_html__( 'No pages found', 'rcp' ) . '</option>';
									endif;
									?>
								</select>
								<?php if ( ! empty( $rcp_options['update_card'] ) ) : ?>
									<a href="<?php echo esc_url( get_edit_post_link( $rcp_options['update_card'] ) ); ?>" class="button-secondary"><?php esc_html_e( 'Edit Page', 'rcp' ); ?></a>
									<a href="<?php echo esc_url( get_permalink( $rcp_options['update_card'] ) ); ?>" class="button-secondary"><?php esc_html_e( 'View Page', 'rcp' ); ?></a>
								<?php endif; ?>
								<p class="description">
									<?php
									/* translators: %s is the URL for the knowledge base article on the update billing card feature. */
									printf( wp_kses_post( __( 'This page displays an update billing card form for logged-in members with recurring subscriptions. Contains <a href="%s" target="_blank">[rcp_update_card] short code</a>.', 'rcp' ) ), esc_url( 'https://restrictcontentpro.com/knowledgebase/rcp_update_card' ) );
									?>
								</p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<?php esc_html_e( 'Multiple Memberships', 'rcp' ); ?>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[multiple_memberships]" id="rcp_settings_multiple_memberships" <?php checked( isset( $rcp_options['multiple_memberships'] ) ); ?>/>
								<label for="rcp_settings_multiple_memberships"><?php _e( 'Check this to allow customers to sign up for multiple memberships at a time. If unchecked, each customer will only be able to hold one active membership at a time.', 'rcp' ); ?></label>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings_auto_renew"><?php esc_html_e( 'Auto Renew', 'rcp' ); ?></label>
							</th>
							<td>
								<select name="rcp_settings[auto_renew]" id="rcp_settings_auto_renew">
									<option value="1"<?php selected( '1', rcp_get_auto_renew_behavior() ); ?>><?php esc_html_e( 'Always auto renew', 'rcp' ); ?></option>
									<option value="2"<?php selected( '2', rcp_get_auto_renew_behavior() ); ?>><?php esc_html_e( 'Never auto renew', 'rcp' ); ?></option>
									<option value="3"<?php selected( '3', rcp_get_auto_renew_behavior() ); ?>><?php esc_html_e( 'Let customer choose whether to auto renew', 'rcp' ); ?></option>
								</select>
								<p class="description"><?php esc_html_e( 'Select the auto renew behavior you would like membership levels to have.', 'rcp' ); ?></p>
							</td>
						</tr>
						<?php
						$auto_renew_behavior = rcp_get_auto_renew_behavior();
						$show_auto_renew_checked = ( '3' === (string) $auto_renew_behavior );
						?>
						<tr valign="top"<?php echo $show_auto_renew_checked ? '' : ' style="display: none;"'; ?>>
							<th>
								<label for="rcp_settings[auto_renew_checked_on]">&nbsp;&mdash;&nbsp;<?php _e( 'Default to Auto Renew', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[auto_renew_checked_on]" id="rcp_settings[auto_renew_checked_on]" <?php checked( true, isset( $rcp_options['auto_renew_checked_on'] ) ); ?>/>
								<span><?php _e( 'Check this to have the auto renew checkbox enabled by default during registration. Customers will be able to change this.', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[restriction_message]"><?php _e( 'Restricted Content Message', 'rcp' ); ?></label>
							</th>
							<td>
								<?php
								$restriction_message = isset( $rcp_options['restriction_message'] ) ? $rcp_options['restriction_message'] : '';
								if ( empty( $restriction_message ) && ! empty( $rcp_options['paid_message'] ) ) {
									$restriction_message = $rcp_options['paid_message'];
								} elseif ( empty( $restriction_message ) && ! empty( $rcp_options['free_message'] ) ) {
									$restriction_message = $rcp_options['free_message'];
								}
								wp_editor(
									$restriction_message,
									'rcp_settings_restriction_message',
									array(
										'textarea_name' => 'rcp_settings[restriction_message]',
										'teeny'         => true,
									)
								);
								?>
								<p class="description"><?php esc_html_e( 'This is the message shown to users who do not have permission to view content.', 'rcp' ); ?></p>
							</td>
						</tr>
						<?php do_action( 'rcp_messages_settings', $rcp_options ); ?>
					</table>
					<?php do_action( 'rcp_general_settings', $rcp_options ); ?>

				</div><!--end #general-->

				<div class="tab_content" id="payments">
					<table class="form-table">
						<tr>
							<th>
								<label for="rcp_settings[currency]"><?php esc_html_e( 'Currency', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[currency]" name="rcp_settings[currency]">
									<?php
									$currencies = rcp_get_currencies();
									foreach ( $currencies as $key => $currency ) {
										echo '<option value="' . esc_attr( $key ) . '" ' . selected( $key, $rcp_options['currency'], false ) . '>' . esc_html( $currency ) . '</option>';
									}
									?>
								</select>
								<p class="description"><?php _e( 'Choose your currency.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[currency_position]"><?php esc_html_e( 'Currency Position', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[currency_position]" name="rcp_settings[currency_position]">
									<option value="before" <?php selected( 'before', $rcp_options['currency_position'] ); ?>><?php _e( 'Before - $10', 'rcp' ); ?></option>
									<option value="after" <?php selected( 'after', $rcp_options['currency_position'] ); ?>><?php _e( 'After - 10$', 'rcp' ); ?></option>
								</select>
								<p class="description"><?php _e( 'Show the currency sign before or after the price?', 'rcp' ); ?></p>
							</td>
						</tr>
						<?php if ( count( rcp_get_payment_gateways() ) > 1 ) : ?>
							<tr valign="top">
								<th>
									<h3><?php _e( 'Gateways', 'rcp' ); ?></h3>
								</th>
								<td>
									<?php _e( 'Check each of the payment gateways you would like to enable. Configure the selected gateways below.', 'rcp' ); ?>
								</td>
							</tr>
							<tr valign="top">
								<th><span><?php _e( 'Enabled Gateways', 'rcp' ); ?></span></th>
								<td>
									<?php
									$gateways = rcp_get_payment_gateways();

									foreach ( $gateways as $key => $gateway ) :

										$label = $gateway;

										if ( is_array( $gateway ) ) {
											$label = $gateway['admin_label'];
										}

										if ( 'twocheckout' === $key && '' === checked( true, isset( $rcp_options['gateways'][ $key ] ), false ) ) {
											// Skip twocheckout gateway.
											continue;
										} else {
											echo '<input name="rcp_settings[gateways][' . esc_attr( $key ) . ']" id="rcp_settings[gateways][' . esc_attr( $key ) . ']" type="checkbox" value="1" ' . checked( true, isset( $rcp_options['gateways'][ $key ] ), false ) . '/>&nbsp;';
											echo '<label for="rcp_settings[gateways][' . esc_attr( $key ) . ']">' . esc_html( $label ) . '</label><br/>';
										}

									endforeach;
									?>
								</td>
							</tr>
						<?php endif; ?>

						<table class="form-table stripe-form-table">
							<tr valign="top">
								<th>
									<label for="rcp_settings[sandbox]"><?php _e( 'Sandbox Mode', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[sandbox]" id="rcp_settings[sandbox]"
									<?php
									checked( rcp_is_sandbox() );
									echo ( defined( 'RCP_GATEWAY_SANDBOX_MODE' ) && RCP_GATEWAY_SANDBOX_MODE ) ? ' disabled="disabled"' : '';
									?>
									/>
									<span class="description">
									<?php
									esc_html_e( 'Use Kadence Memberships Pro in Sandbox mode. This allows you to test the plugin with test accounts from your payment processor.', 'rcp' );
									echo ( defined( 'RCP_GATEWAY_SANDBOX_MODE' ) && RCP_GATEWAY_SANDBOX_MODE ) ? ' ' . esc_html__( 'Note: Sandbox mode is enabled via the RCP_GATEWAY_SANDBOX_MODE constant.', 'rcp' ) : '';
									?>
									</span>
									<div id="rcp-sandbox-toggle-notice" style="visibility: hidden;"><p><?php esc_html_e( 'You just toggled the sandbox option. Save the settings using the Save Options button below, then connect your Stripe account for the selected mode.', 'rcp' ); ?></p></div>
								</td>
							</tr>
							<?php if ( ! function_exists( 'rcp_register_stripe_gateway' ) ) : ?>
								<tr valign="top">
									<th>
										<h3><?php esc_html_e( 'Stripe Settings', 'rcp' ); ?></h3>
									</th>
									<td>
										<?php
										$stripe_connect_url = add_query_arg(
											array(
												'rcp-action' => 'stripe_connect',
												'_wpnonce' => wp_create_nonce( 'rcp_stripe_connect' ),
											),
											admin_url( 'admin.php?page=rcp-settings' )
										);

										$stripe_connect_account_id = get_option( 'rcp_stripe_connect_account_id' );

										if ( empty( $stripe_connect_account_id ) || ( ( empty( $rcp_options['stripe_test_publishable'] ) && rcp_is_sandbox() ) || ( empty( $rcp_options['stripe_live_publishable'] ) && ! rcp_is_sandbox() ) ) ) :
											?>
											<a href="<?php echo esc_url_raw( $stripe_connect_url ); ?>" class="rcp-stripe-connect"><span><?php esc_html_e( 'Connect with Stripe', 'rcp' ); ?></span></a>
										<?php else : ?>
											<p>
												<?php
												$test_text = _x( 'test', 'current value for sandbox mode', 'rcp' );
												$live_text = _x( 'live', 'current value for sandbox mode', 'rcp' );
												if ( rcp_is_sandbox() ) {
													$current_mode  = $test_text;
													$opposite_mode = $live_text;
												} else {
													$current_mode  = $live_text;
													$opposite_mode = $test_text;
												}
												// translators: %1$s: Current mode (test/live), %2$s: Opposite mode (test/live).
												printf( esc_html__( 'Your Stripe account is connected in %1$s mode. To connect it in %2$s mode, toggle the Sandbox Mode setting above and save the settings to continue.', 'rcp' ), '<strong>' . esc_html( $current_mode ) . '</strong>', '<strong>' . esc_html( $opposite_mode ) . '</strong>' );
												?>
											</p>
											<p>
												<?php
												// translators: %1$s: Stripe connect URL, %2$s: Current mode (test/live).
												printf( wp_kses_post( __( '<a href="%1$s">Click here</a> to reconnect Stripe in %2$s mode.', 'rcp' ) ), esc_url_raw( $stripe_connect_url ), esc_html( $current_mode ) );
												?>
											</p>
										<?php endif; ?>
									</td>
								</tr>
								<tr>
									<th>
										<label for="rcp_settings[statement_descriptor]"><?php esc_html_e( 'Statement Descriptor', 'rcp' ); ?></label>
									</th>
									<td>
										<input class="stripe_settings__descriptor--suffix" type="text" id="rcp_settings[statement_descriptor]" name="rcp_settings[statement_descriptor]" value="<?php echo isset( $rcp_options['statement_descriptor'] ) ? esc_attr( $rcp_options['statement_descriptor'] ) : ''; ?>" />
										<p class="description"><?php esc_html_e( 'This allows you to add a statement descriptor', 'rcp' ); ?></p>
									</td>
								</tr>
								<tr>
									<th>
										<label for="rcp_settings[statement_descriptor_suffix]"><?php esc_html_e( 'Statement Descriptor Suffix', 'rcp' ); ?></label>
									</th>
									<td>
										<input class="stripe_settings__descriptor" type="text" id="rcp_settings[statement_descriptor_suffix]" name="rcp_settings[statement_descriptor_suffix]" value="<?php echo isset( $rcp_options['statement_descriptor_suffix'] ) ? esc_attr( $rcp_options['statement_descriptor_suffix'] ) : ''; ?>" />
										<p class="description"><?php echo wp_kses_post( __( 'This allows you to add a suffix to your statement descriptor. <strong>Note:</strong> The suffix will override the Statement descriptor.', 'rcp' ) ); ?></p>
										<div class="rcp__notification--inline"><?php echo wp_kses_post( __( '<strong>Note:</strong> The suffix will override the Statement descriptor.', 'rcp' ) ); ?></div>
									</td>
								</tr>
								<tr class="rcp-settings-gateway-stripe-key-row">
									<th>
										<label for="rcp_settings[stripe_test_publishable]"><?php esc_html_e( 'Test Publishable Key', 'rcp' ); ?></label>
									</th>
									<td>
										<input type="text" class="regular-text" id="rcp_settings[stripe_test_publishable]" style="width: 300px;" name="rcp_settings[stripe_test_publishable]" value="<?php echo isset( $rcp_options['stripe_test_publishable'] ) ? esc_attr( $rcp_options['stripe_test_publishable'] ) : ''; ?>" placeholder="pk_test_xxxxxxxx"/>
										<p class="description"><?php esc_html_e( 'Enter your test publishable key.', 'rcp' ); ?></p>
									</td>
								</tr>
								<tr class="rcp-settings-gateway-stripe-key-row">
									<th>
										<label for="rcp_settings[stripe_test_secret]"><?php _e( 'Test Secret Key', 'rcp' ); ?></label>
									</th>
									<td>
										<input type="text" class="regular-text" id="rcp_settings[stripe_test_secret]" style="width: 300px;" name="rcp_settings[stripe_test_secret]" value="<?php echo esc_attr( ( new RCP_Stripe_Secret_Key_Storage() )->get_masked( 'test' ) ); ?>" placeholder="sk_test_xxxxxxxx"/>
										<p class="description"><?php echo wp_kses_post( __( 'Enter your test secret key. Your API keys can be obtained from your <a href="https://dashboard.stripe.com/account/apikeys" target="_blank">Stripe account settings</a>.', 'rcp' ) ); ?></p>
									</td>
								</tr>
								<tr class="rcp-settings-gateway-stripe-key-row">
									<th>
										<label for="rcp_settings[stripe_live_publishable]"><?php esc_html_e( 'Live Publishable Key', 'rcp' ); ?></label>
									</th>
									<td>
										<input type="text" class="regular-text" id="rcp_settings[stripe_live_publishable]" style="width: 300px;" name="rcp_settings[stripe_live_publishable]" value="<?php echo isset( $rcp_options['stripe_live_publishable'] ) ? esc_attr( $rcp_options['stripe_live_publishable'] ) : ''; ?>" placeholder="pk_live_xxxxxxxx"/>
										<p class="description"><?php esc_html_e( 'Enter your live publishable key.', 'rcp' ); ?></p>
									</td>
								</tr>
								<tr class="rcp-settings-gateway-stripe-key-row">
									<th>
										<label for="rcp_settings[stripe_live_secret]"><?php esc_html_e( 'Live Secret Key', 'rcp' ); ?></label>
									</th>
									<td>
										<input type="text" class="regular-text" id="rcp_settings[stripe_live_secret]" style="width: 300px;" name="rcp_settings[stripe_live_secret]" value="<?php echo esc_attr( ( new RCP_Stripe_Secret_Key_Storage() )->get_masked( 'live' ) ); ?>" placeholder="sk_live_xxxxxxxx"/>
										<p class="description"><?php esc_html_e( 'Enter your live secret key.', 'rcp' ); ?></p>
									</td>
								</tr>
								<tr valign="top">
									<th>
										<label for="rcp_settings[disable_sitewide_scripts]"><?php esc_html_e( 'Disable Global Stripe.js', 'rcp' ); ?></label>
									</th>
									<td>
										<input type="checkbox" value="1" name="rcp_settings[disable_sitewide_scripts]" id="rcp_settings[disable_sitewide_scripts]" <?php checked( ! empty( $rcp_options['disable_sitewide_scripts'] ) ); ?>/>
										<span class="description">
										<?php
										// translators: %s: Stripe documentation URL.
										printf( wp_kses_post( __( 'If left unchecked, the Stripe.js file will be loaded on every page of your website to allow them to <a href="%s" target="_blank">better detect anomalous behavior that may be indicative of fraud</a>. This is what Stripe recommends. If you check this option on, then Stripe.js will only be loaded when required for payment processing.', 'rcp' ) ), esc_url( 'https://stripe.com/docs/stripe-js/v2#including-stripejs' ) );
										?>
										</span>
									</td>
								</tr>
								<tr>
									<th class="rcp_stripe_help_box" colspan=2>
										<div class="rcp_stripe_help_box_inner_container">
											<div class="rcp_stripe_help_box_content">
												<p>
													<?php
													echo wp_kses(
														sprintf(
															// translators: %s URL to the Stripe documentation.
															__( 'Have questions about connecting with Stripe? <a href="%s" target="_blank" rel="noopener noreferrer">See the documentation</a>.', 'rcp' ),
															'https://restrictcontentpro.com/knowledgebase/stripe/'
														),
														[
															'a' => [
																'href'   => [],
																'target' => [],
																'rel'    => [],
															],
														]
													);
													?>
												</p>
												<p><strong><?php esc_html_e( 'Note', 'rcp' ); ?></strong>: <?php echo wp_kses_post( __( 'in order for membership payments made through Stripe to be tracked, you must enter the following URL to your <a href="https://dashboard.stripe.com/account/webhooks" target="_blank">Stripe Webhooks</a> under Account Settings:', 'rcp' ) ); ?></p>
												<p style="text-decoration: underline; color: #646FDE;"><?php echo esc_url( add_query_arg( 'listener', 'stripe', home_url() . '/' ) ); ?></p>

												<?php do_action( 'rcp_after_stripe_help_box_admin' ); ?>
											</div>

											<div class="rcp_stripe_help_box_button">
												<a href="https://help.ithemes.com/hc/en-us/articles/360050099313-Stripe">
													<p class="need_help">Need Help?</p>
													<p>Contact Support</p>
												</a>
											</div>
										</div>
									</th>
								</tr>
							<?php endif; ?>
						</table>

						<?php do_action( 'rcp_after_stripe_payment_configuration_admin', $rcp_options ); ?>

					</table>
					<?php do_action( 'rcp_payments_settings', $rcp_options ); ?>

				</div><!--end #payments-->

				<div class="tab_content" id="emails">
					<div id="rcp_email_options">

						<table class="form-table">

							<?php

							/**
							 * Used to add html or additional functionality at the start of the Kadence Memberships Pro Settings > Emails tab
							 */
							do_action( 'rcp_emails_settings_tab_start', $rcp_options );

							?>

							<tr>
								<th colspan=2><h3><?php _e( 'Paid Membership Activation Email', 'rcp' ); ?></h3></th>
							</tr>
							<tr>
								<th>
									<label for="rcp_settings[disable_active_email]"><?php _e( 'Disable for Member', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_active_email]" id="rcp_settings[disable_active_email]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_active_email'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent out to the member when their membership becomes active.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_paid_membership_activation_email_member
							 *
							 * Used to add html or additional functionality after paid membership activation email member enable checkbox.
							 */
							do_action( 'rcp_emails_tab_after_paid_membership_activation_email_member' );

							?>

							<tr>
								<th>
									<label for="rcp_settings[disable_active_email_admin]"><?php _e( 'Disable for Admin', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_active_email_admin]" id="rcp_settings[disable_active_email_admin]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_active_email_admin'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent out to the administrator when a new member becomes active.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_paid_membership_activation_email_admin
							 *
							 * Used to add html or additional functionality after paid membership activation email admin enable checkbox.
							 */
							do_action( 'rcp_emails_tab_after_paid_membership_activation_email_admin' );

							?>

							<tr valign="top">
								<th colspan=2>
									<h3><?php _e( 'Free Membership Activation Email', 'rcp' ); ?></h3>
								</th>
							</tr>
							<tr>
								<th>
									<label for="rcp_settings[disable_free_email]"><?php _e( 'Disable for Member', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_free_email]" id="rcp_settings[disable_free_email]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_free_email'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent to a member when they register for a free membership.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_free_membership_activation_email_member
							 *
							 * Used to add html or additional functionality after free membership activation email member enable checkbox.
							 */
							do_action( 'rcp_emails_tab_after_free_membership_activation_email_member' );

							?>

							<tr>
								<th>
									<label for="rcp_settings[disable_free_email_admin]"><?php _e( 'Disable for Admin', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_free_email_admin]" id="rcp_settings[disable_free_email_admin]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_free_email_admin'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent to the administrator when a member registers for a free membership.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_free_membership_activation_email_admin
							 *
							 * Used to add html or additional functionality after free membership activation email admin enable checkbox.
							 */
							do_action( 'rcp_emails_tab_after_free_membership_activation_email_admin' );

							?>

							<?php

							/**
							 * Hook: rcp_emails_tab_before_trial_membership_activation_email
							 *
							 * Used to add html or additional functionality before trial membership activation email.
							 */
							do_action( 'rcp_emails_tab_before_trial_membership_activation_email' );

							?>

							<tr valign="top">
								<th colspan=2>
									<h3><?php _e( 'Cancelled Membership Email', 'rcp' ); ?></h3>
								</th>
							</tr>
							<tr>
								<th>
									<label for="rcp_settings[disable_cancelled_email]"><?php _e( 'Disable for Member', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_cancelled_email]" id="rcp_settings[disable_cancelled_email]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_cancelled_email'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent to a member when their membership is cancelled.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_cancelled_membership_email_member
							 *
							 * Used to add html or additional functionality after cancelled membership email member enable checkbox.
							 */
							do_action( 'rcp_emails_tab_after_cancelled_membership_email_member' );

							?>

							<tr>
								<th>
									<label for="rcp_settings[disable_cancelled_email_admin]"><?php _e( 'Disable for Admin', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_cancelled_email_admin]" id="rcp_settings[disable_cancelled_email_admin]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_cancelled_email_admin'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent to the administrator when a member\'s membership is cancelled.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_cancelled_membership_email_admin
							 *
							 * Used to add html or additional functionality after cancelled membership email admin enable checkbox.
							 */
							do_action( 'rcp_emails_tab_after_cancelled_membership_email_admin' );

							?>

							<tr valign="top">
								<th colspan=2>
									<h3><?php _e( 'Expired Membership Email', 'rcp' ); ?></h3>
								</th>
							</tr>
							<tr>
								<th>
									<label for="rcp_settings[disable_expired_email]"><?php _e( 'Disable for Member', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_expired_email]" id="rcp_settings[disable_expired_email]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_expired_email'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent out to a member when their membership expires.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_expired_membership_email_member
							 *
							 * Used to add html or additional functionality after expired membership enable checkbox.
							 */
							do_action( 'rcp_emails_tab_after_expired_membership_email_member' );

							?>

							<tr>
								<th>
									<label for="rcp_settings[disable_expired_email_admin]"><?php _e( 'Disable for Admin', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_expired_email_admin]" id="rcp_settings[disable_expired_email_admin]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_expired_email_admin'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent to the administrator when a member\'s membership expires.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_expired_membership_email_admin
							 *
							 * Used to add html or additional functionality after expired membership admin enable checkbox.
							 */
							do_action( 'rcp_emails_tab_after_expired_membership_email_admin' );

							?>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_membership_expiration_reminders
							 *
							 * Used to add html or additional functionality after membership expiration reminders.
							 */
							do_action( 'rcp_emails_tab_after_membership_expiration_reminders' );

							?>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_membership_renewal_reminders
							 *
							 * Used to add html or additional functionality after membership renewal reminders.
							 */
							do_action( 'rcp_emails_tab_after_membership_renewal_reminders' );

							?>

							<tr valign="top">
								<th colspan=2><h3><?php _e( 'Payment Received Email', 'rcp' ); ?></h3></th>
							</tr>
							<tr>
								<th>
									<label for="rcp_settings[disable_payment_received_email]"><?php _e( 'Disable for Member', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_payment_received_email]" id="rcp_settings[disable_payment_received_email]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_payment_received_email'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent out when a payment is received.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_payment_received_email_member
							 *
							 * Used to add html or additional functionality after payment received member enable checkbox.
							 */
							do_action( 'rcp_emails_tab_after_payment_received_email_member' );

							?>

							<tr>
								<th>
									<label for="rcp_settings[disable_payment_received_email_admin]"><?php _e( 'Disable for Admin', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_payment_received_email_admin]" id="rcp_settings[disable_payment_received_email_admin]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_payment_received_email_admin'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent out to the administrator when a payment is received.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_payment_received_email_admin
							 *
							 * Used to add html or additional functionality after payment received admin enable checkbox.
							 */
							do_action( 'rcp_emails_tab_after_payment_received_email_admin' );

							?>

							<tr valign="top">
								<th colspan=2><h3><?php _e( 'Renewal Payment Failed Email', 'rcp' ); ?></h3></th>
							</tr>
							<tr>
								<th>
									<label for="rcp_settings[disable_renewal_payment_failed_email]"><?php _e( 'Disable for Member', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_renewal_payment_failed_email]" id="rcp_settings[disable_renewal_payment_failed_email]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_renewal_payment_failed_email'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent out when a renewal payment fails.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_renewal_payment_failed_member
							 *
							 * Used to add html or additional functionality after renewal payment failed member enable checkbox.
							 *
							 * @since 3.6
							 */
							do_action( 'rcp_emails_tab_after_renewal_payment_failed_member' );

							?>

							<tr>
								<th>
									<label for="rcp_settings[disable_renewal_payment_failed_email_admin]"><?php _e( 'Disable for Admin', 'rcp' ); ?></label>
								</th>
								<td>
									<input type="checkbox" value="1" name="rcp_settings[disable_renewal_payment_failed_email_admin]" id="rcp_settings[disable_renewal_payment_failed_email_admin]" class="rcp-disable-email" <?php checked( true, isset( $rcp_options['disable_renewal_payment_failed_email_admin'] ) ); ?>/>
									<span><?php _e( 'Check this to disable the email sent to the administrator when a renewal payment fails.', 'rcp' ); ?></span>
								</td>
							</tr>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_renewal_payment_failed_email_admin
							 *
							 * Used to add html or additional functionality after renewal payment failed admin enable checkbox.
							 *
							 * @since 3.6
							 */
							do_action( 'rcp_emails_tab_after_renewal_payment_failed_email_admin' );

							?>

							<?php

							/**
							 * Hook: rcp_emails_tab_after_new_user_notifications
							 *
							 * Used to add fields or other html after New User Notifications.
							 *
							 * @since 3.6
							 */
							do_action( 'rcp_emails_tab_after_new_user_notifications' );

							?>

						</table>
						<?php do_action( 'rcp_email_settings', $rcp_options ); ?>

					</div><!--end #rcp_email_options-->
					<div class="clear"></div>
				</div><!--end #emails-->

				<div class="tab_content" id="invoices">
					<table class="form-table">
						<tr valign="top">
							<th>
								<label for="rcp_settings[invoice_logo]"><?php _e( 'Invoice Logo', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" class="regular-text rcp-upload-field" id="rcp_settings[invoice_logo]" style="width: 300px;" name="rcp_settings[invoice_logo]" value="
								<?php
								if ( isset( $rcp_options['invoice_logo'] ) ) {
									echo esc_attr( $rcp_options['invoice_logo'] );
								}
								?>
								" />
								<button class="button-secondary rcp-upload"><?php _e( 'Choose Logo', 'rcp' ); ?></button>
								<p class="description"><?php _e( 'Upload a logo to display on the invoices.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[invoice_company]"><?php _e( 'Company Name', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" class="regular-text" id="rcp_settings[invoice_company]" style="width: 300px;" name="rcp_settings[invoice_company]" value="
								<?php
								if ( isset( $rcp_options['invoice_company'] ) ) {
									echo esc_attr( $rcp_options['invoice_company'] );
								}
								?>
								" />
								<p class="description"><?php _e( 'Enter the company name that will be shown on the invoice.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[invoice_name]"><?php _e( 'Name', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" class="regular-text" id="rcp_settings[invoice_name]" style="width: 300px;" name="rcp_settings[invoice_name]" value="
								<?php
								if ( isset( $rcp_options['invoice_name'] ) ) {
									echo esc_attr( $rcp_options['invoice_name'] );
								}
								?>
								" />
								<p class="description"><?php _e( 'Enter the personal name that will be shown on the invoice.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[invoice_address]"><?php _e( 'Address Line 1', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" class="regular-text" id="rcp_settings[invoice_address]" style="width: 300px;" name="rcp_settings[invoice_address]" value="
								<?php
								if ( isset( $rcp_options['invoice_address'] ) ) {
									echo esc_attr( $rcp_options['invoice_address'] );
								}
								?>
								" />
								<p class="description"><?php _e( 'Enter the first address line that will appear on the invoice.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[invoice_address_2]"><?php _e( 'Address Line 2', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" class="regular-text" id="rcp_settings[invoice_address_2]" style="width: 300px;" name="rcp_settings[invoice_address_2]" value="
								<?php
								if ( isset( $rcp_options['invoice_address_2'] ) ) {
									echo esc_attr( $rcp_options['invoice_address_2'] );
								}
								?>
								" />
								<p class="description"><?php _e( 'Enter the second address line that will appear on the invoice.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[invoice_city_state_zip]"><?php _e( 'City, State, and Zip', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" class="regular-text" id="rcp_settings[invoice_city_state_zip]" style="width: 300px;" name="rcp_settings[invoice_city_state_zip]" value="
								<?php
								if ( isset( $rcp_options['invoice_city_state_zip'] ) ) {
									echo esc_attr( $rcp_options['invoice_city_state_zip'] );
								}
								?>
								" />
								<p class="description"><?php _e( 'Enter the city, state and zip/postal code that will appear on the invoice.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[invoice_email]"><?php _e( 'Email', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" class="regular-text" id="rcp_settings[invoice_email]" style="width: 300px;" name="rcp_settings[invoice_email]" value="
								<?php
								if ( isset( $rcp_options['invoice_email'] ) ) {
									echo esc_attr( $rcp_options['invoice_email'] );
								}
								?>
								" />
								<p class="description"><?php _e( 'Enter the email address that will appear on the invoice.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[invoice_header]"><?php _e( 'Header Text', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" class="regular-text" id="rcp_settings[invoice_header]" style="width: 300px;" name="rcp_settings[invoice_header]" value="
								<?php
								if ( isset( $rcp_options['invoice_header'] ) ) {
									echo esc_attr( $rcp_options['invoice_header'] );
								}
								?>
								" />
								<p class="description"><?php _e( 'Enter the message you would like to be shown on the header of the invoice.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings_invoice_notes"><?php _e( 'Notes', 'rcp' ); ?></label>
							</th>
							<td>
								<?php
								$invoice_notes = isset( $rcp_options['invoice_notes'] ) ? $rcp_options['invoice_notes'] : '';
								wp_editor(
									$invoice_notes,
									'rcp_settings_invoice_notes',
									array(
										'textarea_name' => 'rcp_settings[invoice_notes]',
										'teeny'         => true,
									)
								);
								?>
								<p class="description"><?php _e( 'Enter additional notes you would like displayed below the invoice totals.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[invoice_footer]"><?php _e( 'Footer Text', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" class="regular-text" id="rcp_settings[invoice_footer]" style="width: 300px;" name="rcp_settings[invoice_footer]" value="
								<?php
								if ( isset( $rcp_options['invoice_footer'] ) ) {
									echo esc_attr( $rcp_options['invoice_footer'] );
								}
								?>
								" />
								<p class="description"><?php _e( 'Enter the message you would like to be shown on the footer of the invoice.', 'rcp' ); ?></p>
							</td>
						</tr>
					</table>
					<?php do_action( 'rcp_invoice_settings', $rcp_options ); ?>
				</div><!--end #invoices-->

				<div class="tab_content" id="misc">
					<table class="form-table">
						<tr valign="top">
							<th>
								<label for="rcp_settings[hide_premium]"><?php _e( 'Hide Restricted Posts', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[hide_premium]" id="rcp_settings[hide_premium]"
								<?php
								if ( isset( $rcp_options['hide_premium'] ) ) {
									checked( '1', $rcp_options['hide_premium'] );}
								?>
								/>
								<span class="description"><?php _e( 'Check this to hide all restricted posts from queries when the user does not have access. (Recommended)', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[redirect]">&nbsp;&mdash;&nbsp;<?php _e( 'Redirect Page', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[redirect_from_premium]" name="rcp_settings[redirect_from_premium]">
									<?php
									if ( $pages ) :
										foreach ( $pages as $page ) {
											$option  = '<option value="' . esc_attr( (string) $page->ID ) . '" ' . selected( $page->ID, $rcp_options['redirect_from_premium'], false ) . '>';
											$option .= esc_html( $page->post_title );
											$option .= '</option>';
											// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
											echo $option;
										}
									else :
										echo '<option>' . esc_html__( 'No pages found', 'rcp' ) . '</option>';
									endif;
									?>
								</select>
								<?php if ( ! empty( $rcp_options['redirect_from_premium'] ) ) : ?>
									<a href="<?php echo esc_url( get_edit_post_link( $rcp_options['redirect_from_premium'] ) ); ?>" class="button-secondary"><?php _e( 'Edit Page', 'rcp' ); ?></a>
									<a href="<?php echo esc_url( get_permalink( $rcp_options['redirect_from_premium'] ) ); ?>" class="button-secondary"><?php _e( 'View Page', 'rcp' ); ?></a>
								<?php endif; ?>
								<p class="description"><?php _e( 'This is the page non-subscribed users are redirected to when attempting to access a premium post or page.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[hijack_login_url]"><?php _e( 'Redirect Default Login URL', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[hijack_login_url]" id="rcp_settings[hijack_login_url]"
								<?php
								if ( isset( $rcp_options['hijack_login_url'] ) ) {
									checked( '1', $rcp_options['hijack_login_url'] );}
								?>
								/>
								<span class="description"><?php esc_html_e( 'Check this to force the default login URL to redirect to the page specified below.', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[redirect]">&nbsp;&mdash;&nbsp;<?php esc_html_e( 'Login Page', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[login_redirect]" name="rcp_settings[login_redirect]">
									<?php
									if ( $pages ) :
										foreach ( $pages as $page ) {
											$option  = '<option value="' . esc_attr( (string) $page->ID ) . '" ' . selected( $page->ID, $rcp_options['login_redirect'], false ) . '>';
											$option .= esc_html( $page->post_title );
											$option .= '</option>';
											echo $option; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
										}
									else :
										echo '<option>' . esc_html__( 'No pages found', 'rcp' ) . '</option>';
									endif;
									?>
								</select>
								<?php if ( ! empty( $rcp_options['login_redirect'] ) ) : ?>
									<a href="<?php echo esc_url( get_edit_post_link( $rcp_options['login_redirect'] ) ); ?>" class="button-secondary"><?php _e( 'Edit Page', 'rcp' ); ?></a>
									<a href="<?php echo esc_url( get_permalink( $rcp_options['login_redirect'] ) ); ?>" class="button-secondary"><?php _e( 'View Page', 'rcp' ); ?></a>
								<?php endif; ?>
								<p class="description"><?php _e( 'This is the page the default login URL redirects to, if the option above is checked. This page must contain the [login_form] shortcode.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[auto_add_users]"><?php _e( 'Auto Add Users to Level', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[auto_add_users]" id="rcp_settings[auto_add_users]"
								<?php
								if ( isset( $rcp_options['auto_add_users'] ) ) {
									checked( '1', $rcp_options['auto_add_users'] );}
								?>
								/>
								<span class="description"><?php _e( 'Check this to automatically add new WordPress users to a membership level. This only needs to be turned on if you\'re adding users manually or through some means other than the registration form. This does not automatically take payment so it\'s best used for free levels.', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[auto_add_users_level]">&nbsp;&mdash;&nbsp;<?php _e( 'Membership Level', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[auto_add_users_level]" name="rcp_settings[auto_add_users_level]">
									<?php
									$selected_level = isset( $rcp_options['auto_add_users_level'] ) ? $rcp_options['auto_add_users_level'] : '';
									foreach ( rcp_get_membership_levels( array( 'number' => 999 ) ) as $key => $level ) :
										echo '<option value="' . esc_attr( (string) absint( $level->get_id() ) ) . '"' . selected( $level->get_id(), $selected_level, false ) . '>' . esc_html( $level->get_name() ) . '</option>';
									endforeach;
									?>
								</select>
								<p class="description"><?php _e( 'New WordPress users will be automatically added to this membership level if the above option is checked.', 'rcp' ); ?></p>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[content_excerpts]"><?php _e( 'Content Excerpts', 'rcp' ); ?></label>
							</th>
							<td>
								<?php $excerpts = isset( $rcp_options['content_excerpts'] ) ? $rcp_options['content_excerpts'] : 'individual'; ?>
								<select id="rcp_settings[content_excerpts]" name="rcp_settings[content_excerpts]">
									<option value="always" <?php selected( $excerpts, 'all' ); ?>><?php _e( 'Always show excerpts', 'rcp' ); ?></option>
									<option value="never" <?php selected( $excerpts, 'never' ); ?>><?php _e( 'Never show excerpts', 'rcp' ); ?></option>
									<option value="individual" <?php selected( $excerpts, 'individual' ); ?>><?php _e( 'Decide for each post individually', 'rcp' ); ?></option>
								</select>
								<p class="description"><?php _e( 'Whether or not to show excerpts to members without access to the content.', 'rcp' ); ?></p>
							</td>
						</tr>

						<?php

						/**
						 * Action to add Discount Signup Fees
						 */
						do_action( 'rcp_after_content_excerpts_admin', $rcp_options );

						?>

						<?php

						/**
						 * Action to add the maximum number of simultaneous connections per member
						 */
						do_action( 'rcp_after_after_discount_signup_fees_admin' );

						?>
						<tr valign="top">
							<th>
								<label for="rcp_settings[disable_toolbar]"><?php _e( 'Disable WordPress Toolbar', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[disable_toolbar]" id="rcp_settings[disable_toolbar]"<?php checked( true, isset( $rcp_options['disable_toolbar'] ) ); ?>/>
								<span class="description"><?php _e( 'Check this if you\'d like to disable the WordPress toolbar for members. Note: will not disable the toolbar for users with the edit_posts capability (e.g. authors, editors, & admins).', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[disable_css]"><?php _e( 'Disable Form CSS', 'rcp' ); ?></label><br/>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[disable_css]" id="rcp_settings[disable_css]"
								<?php
								if ( isset( $rcp_options['disable_css'] ) ) {
									checked( '1', $rcp_options['disable_css'] );}
								?>
								/>
								<span class="description"><?php _e( 'Check this to disable all included form styling.', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[enable_terms]"><?php _e( 'Agree to Terms', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[enable_terms]" id="rcp_settings[enable_terms]"
								<?php
								if ( isset( $rcp_options['enable_terms'] ) ) {
									checked( '1', $rcp_options['enable_terms'] );}
								?>
								/>
								<span class="description"><?php _e( 'Check this to add an "Agree to Terms" checkbox to the registration form.', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[terms_label]">&nbsp;&mdash;&nbsp;<?php _e( 'Agree to Terms Label', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" id="rcp_settings[terms_label]" style="width: 300px;" name="rcp_settings[terms_label]" value="<?php echo isset( $rcp_options['terms_label'] ) ? esc_attr( $rcp_options['terms_label'] ) : ''; ?>" />
								<p class="description"><?php _e( 'Label shown next to the agree to terms checkbox.', 'rcp' ); ?></p>
							<td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[terms_link]">&nbsp;&mdash;&nbsp;<?php _e( 'Terms Link', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" id="rcp_settings[terms_link]" style="width: 300px;" name="rcp_settings[terms_link]" value="<?php echo isset( $rcp_options['terms_link'] ) ? esc_attr( $rcp_options['terms_link'] ) : ''; ?>" placeholder="https://" />
								<p class="description"><?php _e( 'Optional - the URL to your terms page. If set, the terms label will link to this URL.', 'rcp' ); ?></p>
							<td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[enable_privacy_policy]"><?php _e( 'Agree to Privacy Policy', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[enable_privacy_policy]" id="rcp_settings[enable_privacy_policy]"
								<?php
								if ( isset( $rcp_options['enable_privacy_policy'] ) ) {
									checked( '1', $rcp_options['enable_privacy_policy'] );}
								?>
								/>
								<span class="description"><?php _e( 'Check this to add an "Agree to Privacy Policy" checkbox to the registration form.', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[privacy_policy_label]">&nbsp;&mdash;&nbsp;<?php _e( 'Agree to Privacy Policy Label', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" id="rcp_settings[privacy_policy_label]" style="width: 300px;" name="rcp_settings[privacy_policy_label]" value="<?php echo isset( $rcp_options['privacy_policy_label'] ) ? esc_attr( $rcp_options['privacy_policy_label'] ) : ''; ?>" />
								<p class="description"><?php _e( 'Label shown next to the agree to privacy policy checkbox.', 'rcp' ); ?></p>
							<td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[privacy_policy_link]">&nbsp;&mdash;&nbsp;<?php _e( 'Privacy Policy Link', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" id="rcp_settings[privacy_policy_link]" style="width: 300px;" name="rcp_settings[privacy_policy_link]" value="<?php echo isset( $rcp_options['privacy_policy_link'] ) ? esc_attr( $rcp_options['privacy_policy_link'] ) : ''; ?>" placeholder="https://" />
								<p class="description"><?php _e( 'Optional - the URL to your privacy policy page. If set, the privacy policy label will link to this URL.', 'rcp' ); ?></p>
							<td>
						</tr>

						<tr valign="top" class="rcp-settings-recaptcha-group">
							<th>
								<label for="rcp_settings[enable_recaptcha]"><?php _e( 'Enable reCAPTCHA', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[enable_recaptcha]"
									   id="rcp_settings[enable_recaptcha]" <?php checked( ! empty( $rcp_options['enable_recaptcha'] ) ); ?>/>
								<span class="description"><?php _e( 'Check this to enable reCAPTCHA on the registration form.', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top" class="rcp-settings-recaptcha-group">
							<th>
								<label for="rcp_settings[recaptcha_version]"><?php _e( 'reCAPTCHA Version', 'rcp' ); ?></label>
							</th>
							<td>
								<select id="rcp_settings[recaptcha_version]" name="rcp_settings[recaptcha_version]">
									<option value="2" <?php selected( '2', rcp_get_recaptcha_version() ); ?>><?php _e( 'reCAPTCHA v2', 'rcp' ); ?></option>
									<option value="3" <?php selected( '3', rcp_get_recaptcha_version() ); ?>><?php _e( 'reCAPTCHA v3', 'rcp' ); ?></option>
								</select>
								<span class="description"><?php _e( 'Select the reCAPTCHA version that corresponds to your site key.', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top" class="rcp-settings-recaptcha-group">
							<th>
								<label for="rcp_settings[recaptcha_public_key]"><?php _e( 'reCAPTCHA Site Key', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" id="rcp_settings[recaptcha_public_key]" style="width: 300px;"
									   name="rcp_settings[recaptcha_public_key]"
									   value="<?php echo isset( $rcp_options['recaptcha_public_key'] ) ? esc_attr( $rcp_options['recaptcha_public_key'] ) : ''; ?>" />
								<p class="description"><?php esc_html_e( 'This your own personal reCAPTCHA Site key. Go to', 'rcp' ); ?> <a
											href="https://www.google.com/recaptcha/"><?php esc_html_e( 'your account', 'rcp' ); ?></a>, <?php esc_html_e( 'then click on your domain (or add a new one) to find your site key.', 'rcp' ); ?>
								</p>
							<td>
						</tr>
						<tr valign="top" class="rcp-settings-recaptcha-group">
							<th>
								<label for="rcp_settings[recaptcha_private_key]"><?php _e( 'reCAPTCHA Secret Key', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="text" id="rcp_settings[recaptcha_private_key]" style="width: 300px;"
									   name="rcp_settings[recaptcha_private_key]"
									   value="<?php echo isset( $rcp_options['recaptcha_private_key'] ) ? esc_attr( $rcp_options['recaptcha_private_key'] ) : ''; ?>" />
								<p class="description"><?php esc_html_e( 'This your own personal reCAPTCHA Secret key. Go to', 'rcp' ); ?> <a
											href="https://www.google.com/recaptcha/"><?php esc_html_e( 'your account', 'rcp' ); ?></a>, <?php esc_html_e( 'then click on your domain (or add a new one) to find your secret key.', 'rcp' ); ?>
								</p>
							</td>
						</tr>

						<?php
						/**
						 * Action to add the maximum number of simultaneous connections per member.
						 */
						do_action( 'rcp_settings_after_privacy_policy_link', $rcp_options );
						?>

						<tr valign="top">
							<th>
								<label for="rcp_settings[debug_mode]"><?php esc_html_e( 'Enable Debug Mode', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[debug_mode]" id="rcp_settings[debug_mode]" <?php checked( true, ! empty( $rcp_options['debug_mode'] ) ); ?>/>
								<span class="description">
								<?php
								// translators: %s: Tools page URL.
								printf( wp_kses_post( __( 'Turn on error logging to help identify issues. Logs are kept in <a href="%s">Restrict > Tools</a>.', 'rcp' ) ), esc_url( admin_url( 'admin.php?page=rcp-tools' ) ) );
								?>
								</span>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[remove_data_on_uninstall]"><?php _e( 'Remove Data on Uninstall', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[remove_data_on_uninstall]" id="rcp_settings[remove_data_on_uninstall]" <?php checked( true, ! empty( $rcp_options['remove_data_on_uninstall'] ) ); ?>/>
								<span class="description"><?php _e( 'Remove all saved data for Kadence Memberships Pro when the plugin is uninstalled.', 'rcp' ); ?></span>
							</td>
						</tr>
						<tr valign="top">
							<th>
								<label for="rcp_settings[disable_trial_free_subs]"><?php _e( 'Switch Free Subscriptions', 'rcp' ); ?></label>
							</th>
							<td>
								<input type="checkbox" value="1" name="rcp_settings[disable_trial_free_subs]" id="rcp_settings[disable_trial_free_subs]" <?php checked( true, ! empty( $rcp_options['disable_trial_free_subs'] ) ); ?>/>
								<span class="description"><?php _e( 'Check this box if you would like to enable Free subscriptions switching.', 'rcp' ); ?></span>
							</td>
						</tr>
					</table>
					<?php do_action( 'rcp_misc_settings', $rcp_options ); ?>
				</div><!--end #misc-->
			</div><!--end #tab_container-->

			<!-- save the options -->
			<p class="submit">
				<input type="submit" class="button-primary" value="<?php _e( 'Save Options', 'rcp' ); ?>" />
			</p>

		</form>
	</div><!--end wrap-->

	<?php
}

/**
 * Sanitize settings.
 *
 * @param array $data Settings data to sanitize.
 * @return array Sanitized data.
 */
function rcp_sanitize_settings( $data ) {

	// Trim API key fields.
	$api_key_fields = array(
		'stripe_test_secret',
		'stripe_test_publishable',
		'stripe_live_secret',
		'stripe_live_publishable',
		'twocheckout_test_private',
		'twocheckout_test_publishable',
		'twocheckout_live_private',
		'twocheckout_live_publishable',
	);

	foreach ( $api_key_fields as $field ) {
		if ( ! empty( $data[ $field ] ) ) {
			$data[ $field ] = trim( $data[ $field ] );
		}
	}

	$data = ( new RCP_Stripe_Secret_Key_Storage() )->keep_masked( $data );

	delete_transient( 'rcp_login_redirect_invalid' );

	// Make sure the [login_form] short code is on the redirect page. Users get locked out if it is not.
	if ( isset( $data['hijack_login_url'] ) ) {

		$page_id = absint( $data['login_redirect'] );
		$page    = get_post( $page_id );

		if ( ! $page || 'page' !== $page->post_type ) {
			unset( $data['hijack_login_url'] );
		}

		if (
				// Check for various login form short codes.
				false === strpos( $page->post_content, '[login_form' ) &&
				false === strpos( $page->post_content, '[edd_login' ) &&
				false === strpos( $page->post_content, '[subscription_details' ) &&
				false === strpos( $page->post_content, '[login' )
		) {
			unset( $data['hijack_login_url'] );
			set_transient( 'rcp_login_redirect_invalid', 1, MINUTE_IN_SECONDS );
		}
	}

	// Sanitize email bodies.
	$email_bodies = array( 'active_email', 'cancelled_email', 'expired_email', 'renew_notice_email', 'free_email', 'trial_email', 'payment_received_email' );
	foreach ( $email_bodies as $email_body ) {
		if ( ! empty( $data[ $email_body ] ) ) {
			$data[ $email_body ] = wp_kses_post( $data[ $email_body ] );
		}
	}

	// Sanitize invoice fields.
	$invoice_text_fields = array( 'invoice_company', 'invoice_name', 'invoice_address', 'invoice_address_2', 'invoice_city_state_zip', 'invoice_header', 'invoice_footer' );
	foreach ( $invoice_text_fields as $field ) {
		if ( isset( $data[ $field ] ) ) {
			$data[ $field ] = sanitize_text_field( wp_unslash( $data[ $field ] ) );
		}
	}

	// Sanitize invoice email field.
	if ( isset( $data['invoice_email'] ) ) {
		$data['invoice_email'] = sanitize_email( wp_unslash( $data['invoice_email'] ) );
	}

	// Sanitize invoice logo field (URL).
	if ( isset( $data['invoice_logo'] ) ) {
		$data['invoice_logo'] = esc_url_raw( wp_unslash( $data['invoice_logo'] ) );
	}

	if ( ! defined( 'IS_PRO' ) ) {
		// We need to set the default templates for Free. See RC-141.
		$default_templates                       = rcp_create_default_email_templates();
		$default_templates['email_verification'] = 'all';
		$data                                    = array_merge( $data, $default_templates );
	}

	do_action( 'rcp_save_settings', $data );

	return apply_filters( 'rcp_save_settings', $data );
}

/**
 * Retrieves site data (plugin versions, etc.) to be sent along with the license check.
 *
 * @since 2.9
 * @return array Site tracking data.
 */
function rcp_get_site_tracking_data() {

	global $rcp_options;

	/**
	 * RCP levels database object.
	 *
	 * @var RCP_Levels $rcp_levels_db
	 */
	global $rcp_levels_db;

	/**
	 * RCP payments database object.
	 *
	 * @var RCP_Payments $rcp_payments_db
	 */
	global $rcp_payments_db;

	$data = array();

	$theme_data = wp_get_theme();
	$theme      = $theme_data->get( 'Name' ) . ' ' . $theme_data->get( 'Version' );

	$data['php_version']  = phpversion();
	$data['rcp_version']  = RCP_PLUGIN_VERSION;
	$data['wp_version']   = get_bloginfo( 'version' );
	$data['server']       = isset( $_SERVER['SERVER_SOFTWARE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['SERVER_SOFTWARE'] ) ) : '';
	$data['install_date'] = get_post_field( 'post_date', $rcp_options['registration_page'] );
	$data['multisite']    = is_multisite();
	$data['url']          = home_url();
	$data['theme']        = $theme;

	// Retrieve current plugin information.
	if ( ! function_exists( 'get_plugins' ) ) {
		include ABSPATH . '/wp-admin/includes/plugin.php';
	}

	$plugins        = array_keys( get_plugins() );
	$active_plugins = get_option( 'active_plugins', array() );

	foreach ( $plugins as $key => $plugin ) {
		if ( in_array( $plugin, $active_plugins, true ) ) {
			// Remove active plugins from list so we can show active and inactive separately.
			unset( $plugins[ $key ] );
		}
	}

	$enabled_gateways = array();
	$gateways         = new RCP_Payment_Gateways();

	foreach ( $gateways->enabled_gateways as $key => $gateway ) {
		if ( is_array( $gateway ) ) {
			$enabled_gateways[ $key ] = $gateway['admin_label'];
		}
	}

	$plugins_str = implode( ',', array_keys( get_plugins() ) );
	$upgraded    = strpos( $plugins_str, 'restrictcontent.php' );

	$data['active_plugins']      = $active_plugins;
	$data['inactive_plugins']    = $plugins;
	$data['locale']              = get_locale();
	$data['auto_renew']          = $rcp_options['auto_renew'];
	$data['currency']            = $rcp_options['currency'];
	$data['gateways']            = $enabled_gateways;
	$data['active_members']      = rcp_get_member_count( 'active' );
	$data['free_members']        = rcp_get_member_count( 'free' );
	$data['expired_members']     = rcp_get_member_count( 'expired' );
	$data['cancelled_members']   = rcp_get_member_count( 'cancelled' );
	$data['subscription_levels'] = $rcp_levels_db->count();
	$data['payments']            = $rcp_payments_db->count();
	$data['upgraded_to_pro']     = ! empty( $upgraded );

	return $data;

}


/**
 * Set rcp_manage_settings as the cap required to save RCP settings pages.
 *
 * @since 2.0
 * @return string Capability required.
 */
function rcp_set_settings_cap() {
	return 'rcp_manage_settings';
}
add_filter( 'option_page_capability_rcp_settings_group', 'rcp_set_settings_cap' );

/**
 * Send a test email.
 *
 * @return void
 */
function rcp_process_send_test_email() {

	if ( ! current_user_can( 'rcp_manage_settings' ) ) {
		wp_die( esc_html__( 'You do not have permission to send test emails', 'rcp' ), esc_html__( 'Error', 'rcp' ), array( 'response' => 403 ) );
	}

	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'rcp_send_test_email' ) ) {
		wp_die( esc_html__( 'Nonce verification failed', 'rcp' ), esc_html__( 'Error', 'rcp' ), array( 'response' => 401 ) );
	}

	if ( empty( $_GET['email'] ) ) {
		wp_die( esc_html__( 'No email template was provided', 'rcp' ), esc_html__( 'Error', 'rcp' ), array( 'response' => 400 ) );
	}

	$current_user = wp_get_current_user();

	rcp_log( sprintf( 'Sending test email template %s to user ID #%d.', sanitize_text_field( wp_unslash( $_GET['email'] ) ), $current_user->ID ) );

	global $rcp_options;

	$subject = '';
	$message = '';

	$email_type = sanitize_text_field( wp_unslash( $_GET['email'] ) );

	$allowed_templates = array(
		'active',
		'cancelled',
		'expired',
		'free',
		'trial',
		'payment_received',
		'renewal_payment_failed',
	);

	$is_admin_email = '_admin' === substr( $email_type, -6 );
	$base_template  = $is_admin_email ? substr( $email_type, 0, -6 ) : $email_type;
	$suffix         = $is_admin_email ? '_admin' : '';

	if ( in_array( $base_template, $allowed_templates, true ) ) {
		$subject = isset( $rcp_options[ $base_template . '_subject' . $suffix ] ) ? $rcp_options[ $base_template . '_subject' . $suffix ] : '';
		$message = isset( $rcp_options[ $base_template . '_email' . $suffix ] ) ? $rcp_options[ $base_template . '_email' . $suffix ] : '';
	}

	if ( empty( $subject ) || empty( $message ) ) {
		wp_safe_redirect( admin_url( 'admin.php?page=rcp-settings&rcp_message=test_email_blank#emails' ) );
		exit;
	}

	$emails            = new RCP_Emails();
	$emails->member_id = $current_user->ID;

	$sent = $emails->send( $current_user->user_email, $subject, $message );

	if ( $sent ) {
		wp_safe_redirect( admin_url( 'admin.php?page=rcp-settings&rcp_message=test_email_sent#emails' ) );
	} else {
		wp_safe_redirect( admin_url( 'admin.php?page=rcp-settings&rcp_message=test_email_not_sent#emails' ) );
	}
	exit;

}

add_action( 'rcp_action_send_test_email', 'rcp_process_send_test_email' );

/**
 * Listens for Stripe Connect completion requests and saves the Stripe API keys.
 *
 * @since 2.9.11
 */
function rcp_process_gateway_connect_completion() {

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! isset( $_GET['rcp_gateway_connect_completion'] ) || 'stripe_connect' !== sanitize_text_field( wp_unslash( $_GET['rcp_gateway_connect_completion'] ) ) || ! isset( $_GET['state'] ) ) {
		return;
	}

	if ( ! current_user_can( 'rcp_manage_settings' ) ) {
		return;
	}

	if ( headers_sent() ) {
		return;
	}

	$state = wp_unslash( $_GET['state'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Matched exactly against the state issued to this user.

	if ( ! is_string( $state ) || ! rcp_save_stripe_connect_credentials( $state ) ) {
		// translators: %s: Settings page URL.
		$message = '<p>' . sprintf( wp_kses_post( __( 'There was an error getting your Stripe credentials. Please <a href="%s">try again</a>. If you continue to have this problem, please contact support.', 'rcp' ) ), esc_url( admin_url( 'admin.php?page=rcp-settings#payments' ) ) ) . '</p>';
		wp_die( $message ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	wp_safe_redirect( esc_url_raw( admin_url( 'admin.php?page=rcp-settings#payments' ) ) );
	exit;

}
add_action( 'admin_init', 'rcp_process_gateway_connect_completion' );

/**
 * Sends the current user to the Stripe Connect service to start a connection.
 *
 * @since 4.0.12
 *
 * @return void
 */
function rcp_process_stripe_connect_start() {
	if ( ! current_user_can( 'rcp_manage_settings' ) ) {
		wp_die( esc_html__( 'You do not have permission to connect Stripe', 'rcp' ), esc_html__( 'Error', 'rcp' ), array( 'response' => 403 ) );
	}

	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'rcp_stripe_connect' ) ) {
		wp_die( esc_html__( 'Nonce verification failed', 'rcp' ), esc_html__( 'Error', 'rcp' ), array( 'response' => 401 ) );
	}

	wp_redirect( rcp_create_stripe_connect_url() ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- The Stripe Connect service is on another host.
	exit;
}
add_action( 'rcp_action_stripe_connect', 'rcp_process_stripe_connect_start' );

/**
 * Creates a new state for the current user and returns the Stripe Connect service URL that starts a connection with it.
 *
 * The service replaces a state it has already seen, so every connection needs a new one.
 *
 * @since 4.0.12
 *
 * @return string Stripe Connect service URL.
 */
function rcp_create_stripe_connect_url(): string {
	$state = str_pad( (string) wp_rand( wp_rand(), PHP_INT_MAX ), 100, (string) wp_rand(), STR_PAD_BOTH );

	set_transient( 'rcp_stripe_connect_state_' . get_current_user_id(), $state, DAY_IN_SECONDS );

	return add_query_arg(
		array(
			'live_mode'         => rawurlencode( (string) ( (int) ! rcp_is_sandbox() ) ),
			'state'             => rawurlencode( $state ),
			'customer_site_url' => rawurlencode( admin_url( 'admin.php?page=rcp-settings' ) ),
		),
		'https://restrictcontentpro.com/?rcp_gateway_connect_init=stripe_connect'
	);
}

/**
 * Saves the Stripe API keys the Stripe Connect service returns for the state issued to the current user.
 *
 * @since 4.0.12
 *
 * @param string $state State sent back by the Stripe Connect service.
 *
 * @return bool Whether the keys were saved.
 */
function rcp_save_stripe_connect_credentials( string $state ): bool {
	$transient    = 'rcp_stripe_connect_state_' . get_current_user_id();
	$issued_state = get_transient( $transient );

	if ( ! is_string( $issued_state ) || '' === $issued_state || ! hash_equals( $issued_state, $state ) ) {
		return false;
	}

	$rcp_credentials_url = add_query_arg(
		array(
			'live_mode'         => rawurlencode( (string) ( (int) ! rcp_is_sandbox() ) ),
			'state'             => rawurlencode( $state ),
			'customer_site_url' => rawurlencode( admin_url( 'admin.php?page=rcp-settings' ) ),
		),
		'https://restrictcontentpro.com/?rcp_gateway_connect_credentials=stripe_connect'
	);

	$response = wp_remote_get( esc_url_raw( $rcp_credentials_url ) );

	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return false;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	$data = is_array( $body ) && ! empty( $body['success'] ) && isset( $body['data'] ) && is_array( $body['data'] ) ? $body['data'] : array();

	$publishable_key = isset( $data['publishable_key'] ) && is_string( $data['publishable_key'] ) ? $data['publishable_key'] : '';
	$secret_key      = isset( $data['secret_key'] ) && is_string( $data['secret_key'] ) ? $data['secret_key'] : '';
	$account_id      = isset( $data['stripe_user_id'] ) && is_string( $data['stripe_user_id'] ) ? $data['stripe_user_id'] : '';

	// Sandbox Mode can change while a connection is in progress, so the keys must match the mode they are saved under.
	$mode = rcp_is_sandbox() ? 'test' : 'live';

	if ( ! preg_match( '/^pk_' . $mode . '_\w+$/', $publishable_key ) || ! preg_match( '/^sk_' . $mode . '_\w+$/', $secret_key ) || ! preg_match( '/^acct_\w+$/', $account_id ) ) {
		return false;
	}

	// A state completes one connection only.
	delete_transient( $transient );

	global $rcp_options;

	if ( 'test' === $mode ) {
		$rcp_options['stripe_test_publishable'] = $publishable_key;
		$rcp_options['stripe_test_secret']      = $secret_key;
	} else {
		$rcp_options['stripe_live_publishable'] = $publishable_key;
		$rcp_options['stripe_live_secret']      = $secret_key;
	}

	update_option( 'rcp_settings', $rcp_options );
	update_option( 'rcp_stripe_connect_account_id', $account_id, false );

	return true;
}
