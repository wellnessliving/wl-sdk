<?php

namespace WellnessLiving\Core\Apple\Wallet;

/**
 * Last used ID: 3.
 *
 * @method static ApplePushStatusEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static ApplePushStatusEnum constantEid(string $s_constant)
 * @method static ApplePushStatusEnum idEid(int $id)
 * @method static ApplePushStatusEnum sidEid(string $sid)
 */
class ApplePushStatusEnum
{
  /**
   * The push did not go: Apple refused it for a reason that is not about the device, or did not answer. The device keeps
   * its registration and gets the next push.
   */
  const FAIL = 3;

  /**
   * The token is not valid any more: the device removed the pass, or the token is not a token. The registration of the
   * device is to be removed.
   */
  const GONE = 2;

  /**
   * Apple accepted the push.
   */
  const SENT = 1;
}

?>