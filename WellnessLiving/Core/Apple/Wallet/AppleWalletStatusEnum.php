<?php

namespace WellnessLiving\Core\Apple\Wallet;

/**
 * Every case but {@link AppleWalletStatusEnum::OK} is a reason why {@link AppleWallet::isEnabled()} is `false`. The
 * cases are checked in the order they are listed in the description of {@link AppleWallet::status()}, so the first one
 * that holds is the answer.
 *
 * Last used ID: 6.
 *
 * @method static AppleWalletStatusEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static AppleWalletStatusEnum constantEid(string $s_constant)
 * @method static AppleWalletStatusEnum idEid(int $id)
 * @method static AppleWalletStatusEnum sidEid(string $sid)
 */
class AppleWalletStatusEnum
{
  /**
   * The certificate of the pass type has ended. After its end date Apple does not accept new passes signed with it.
   */
  const EXPIRED = 5;

  /**
   * The certificate of the pass type and the private key can be read, but they are not a pair.
   */
  const KEY_MISMATCH = 3;

  /**
   * Everything is set and readable, and the certificate has not ended: the integration is on.
   */
  const OK = 1;

  /**
   * The certificate of the pass type or the private key is not in PEM format, or can not be read.
   */
  const PEM_INVALID = 2;

  /**
   * At least one of the settings is empty: the integration is not set up on this server.
   */
  const SETTING_NX = 6;

  /**
   * The intermediate certificate of Apple (WWDR) is not in PEM format, or can not be read.
   */
  const WWDR_INVALID = 4;
}

?>