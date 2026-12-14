<?php
/**
 * Stripe Secret Key Storage
 *
 * @since 4.0.12
 *
 * @package Kadence Memberships Pro
 */

/**
 * Encrypts the Stripe secret keys in the rcp_settings option and decrypts them for use.
 *
 * @since 4.0.12
 */
final class RCP_Stripe_Secret_Key_Storage {

	/**
	 * Settings that hold a secret key, by mode.
	 *
	 * @since 4.0.12
	 *
	 * @var array<string, string>
	 */
	private const FIELDS = [
		'test' => 'stripe_test_secret',
		'live' => 'stripe_live_secret',
	];

	/**
	 * Returns the secret key of a mode, decrypted.
	 *
	 * A key stored without encryption is returned as it is. A key that cannot be decrypted is returned
	 * as an empty string, so Stripe reads as not set up.
	 *
	 * @since 4.0.12
	 *
	 * @param string|null $mode Mode of the key, test or live. Defaults to the mode the site is in.
	 *
	 * @phpstan-param 'test'|'live'|null $mode
	 *
	 * @return string
	 */
	public function get( ?string $mode = null ): string {
		global $rcp_options;

		$field = $this->get_field( $mode );
		$value = $rcp_options[ $field ] ?? '';

		if ( ! is_string( $value ) ) {
			return '';
		}

		return trim( $this->decrypt( $value, $field ) );
	}

	/**
	 * Returns the secret key of a mode with all but its type and its last four characters hidden, to show in the settings form.
	 *
	 * @since 4.0.12
	 *
	 * @param string|null $mode Mode of the key, test or live. Defaults to the mode the site is in.
	 *
	 * @phpstan-param 'test'|'live'|null $mode
	 *
	 * @return string
	 */
	public function get_masked( ?string $mode = null ): string {
		$secret_key = $this->get( $mode );

		if ( '' === $secret_key ) {
			return '';
		}

		return substr( $secret_key, 0, 8 ) . str_repeat( '*', 16 ) . substr( $secret_key, -4 );
	}

	/**
	 * Returns whether the secret key of a mode is encrypted but cannot be decrypted.
	 *
	 * @since 4.0.12
	 *
	 * @param string|null $mode Mode of the key, test or live. Defaults to the mode the site is in.
	 *
	 * @phpstan-param 'test'|'live'|null $mode
	 *
	 * @return bool
	 */
	public function is_unreadable( ?string $mode = null ): bool {
		global $rcp_options;

		$field = $this->get_field( $mode );
		$value = $rcp_options[ $field ] ?? '';

		if ( ! is_string( $value ) ) {
			return false;
		}

		$encryption = new RCP_Encryption( $value, $field );

		return $encryption->is_encrypted() && null === $encryption->decrypt();
	}

	/**
	 * Returns a stored secret key, decrypted.
	 *
	 * A key stored without encryption is returned as it is. A key that cannot be decrypted is returned
	 * as an empty string.
	 *
	 * @since 4.0.12
	 *
	 * @param string $value Stored value of the setting.
	 * @param string $field Name of the setting, such as stripe_live_secret.
	 *
	 * @return string
	 */
	public function decrypt( string $value, string $field ): string {
		$encryption = new RCP_Encryption( $value, $field );

		if ( ! $encryption->is_encrypted() ) {
			return $value;
		}

		return $encryption->decrypt() ?? '';
	}

	/**
	 * Returns the settings with each secret key encrypted.
	 *
	 * A key that is empty or already encrypted is left as it is. A key that cannot be encrypted is left
	 * as it is too, so Stripe keeps working.
	 *
	 * @since 4.0.12
	 *
	 * @param mixed $settings Settings about to be saved.
	 *
	 * @return mixed
	 */
	public function encrypt( $settings ) {
		if ( ! is_array( $settings ) ) {
			return $settings;
		}

		foreach ( self::FIELDS as $field ) {
			if ( ! $this->is_plaintext( $settings[ $field ] ?? null, $field ) ) {
				continue;
			}

			$encrypted = ( new RCP_Encryption( $settings[ $field ], $field ) )->encrypt();

			if ( null !== $encrypted ) {
				$settings[ $field ] = $encrypted;
			}
		}

		return $settings;
	}

	/**
	 * Returns whether any secret key in the settings is stored without encryption.
	 *
	 * @since 4.0.12
	 *
	 * @param mixed $settings Settings.
	 *
	 * @return bool
	 */
	public function has_plaintext( $settings ): bool {
		if ( ! is_array( $settings ) ) {
			return false;
		}

		foreach ( self::FIELDS as $field ) {
			if ( $this->is_plaintext( $settings[ $field ] ?? null, $field ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Keeps the saved secret keys when the settings form sends back a masked key.
	 *
	 * Stripe keys never contain an asterisk, so a value with one is a mask, even a mask of a key that
	 * was replaced after the form loaded. A key that cannot be decrypted shows as an empty field, so an
	 * empty field keeps it too. Connecting Stripe again or entering a new key replaces it.
	 *
	 * @since 4.0.12
	 *
	 * @param mixed $data Submitted settings.
	 *
	 * @phpstan-return ($data is array ? array<mixed> : mixed)
	 *
	 * @return mixed
	 */
	public function keep_masked( $data ) {
		$saved = get_option( 'rcp_settings' );

		if ( ! is_array( $data ) || ! is_array( $saved ) ) {
			return $data;
		}

		foreach ( self::FIELDS as $field ) {
			if ( ! isset( $data[ $field ], $saved[ $field ] ) || ! is_string( $data[ $field ] ) || ! is_string( $saved[ $field ] ) ) {
				continue;
			}

			$is_mask     = false !== strpos( $data[ $field ], '*' );
			$shown_empty = '' === trim( $this->decrypt( $saved[ $field ], $field ) );

			if ( $is_mask || ( '' === $data[ $field ] && $shown_empty ) ) {
				$data[ $field ] = $saved[ $field ];
			}
		}

		return $data;
	}

	/**
	 * Returns the name of the setting that holds the secret key of a mode.
	 *
	 * @since 4.0.12
	 *
	 * @param string|null $mode Mode of the key, test or live. Defaults to the mode the site is in.
	 *
	 * @phpstan-param 'test'|'live'|null $mode
	 *
	 * @return string
	 */
	private function get_field( ?string $mode ): string {
		return self::FIELDS[ $mode ?? ( rcp_is_sandbox() ? 'test' : 'live' ) ];
	}

	/**
	 * Returns whether a stored value is a secret key without encryption.
	 *
	 * @since 4.0.12
	 *
	 * @param mixed  $value Stored value.
	 * @param string $field Name of the setting the value is stored in.
	 *
	 * @phpstan-assert-if-true non-empty-string $value
	 *
	 * @return bool
	 */
	private function is_plaintext( $value, string $field ): bool {
		return is_string( $value ) && '' !== $value && ! ( new RCP_Encryption( $value, $field ) )->is_encrypted();
	}
}
