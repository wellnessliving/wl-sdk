<?php

namespace WellnessLiving\Core\Google\Wallet;

/**
 * The state of the settings of the integration with Google Wallet on this server, as {@link GoogleWallet::status()}
 * tells it.
 *
 * It is not the answer of {@link GoogleWallet::isEnabled()}: that method looks only at whether the settings are set, and
 * says `true` for a key that can not be read, so the buttons are shown and every click fails.
 * {@link GoogleWalletStatusEnum::KEY_INVALID} is that case. Whether Google accepts the account is not told here: only a
 *
 * Last used ID: 3.
 *
 * @method static GoogleWalletStatusEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static GoogleWalletStatusEnum constantEid(string $s_constant)
 * @method static GoogleWalletStatusEnum idEid(int $id)
 * @method static GoogleWalletStatusEnum sidEid(string $sid)
 */
class GoogleWalletStatusEnum
{
  /**
   * The private key is set, but it is not a PEM key that can be read, or it is not an RSA key: nothing can be signed
   * with it.
   */
  const KEY_INVALID = 2;

  /**
   * The issuer, the service account and a readable RSA key are set.
   */
  const OK = 1;

  /**
   * At least one of the settings is empty: the integration is not set up on this server.
   */
  const SETTING_NX = 3;
}

?>