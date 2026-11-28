<?php

namespace WellnessLiving\Wl\Promotion\Editor\List;

/**
 * The statuses by which the list of Purchase Options is filtered.
 *
 * Last used ID: 3.
 *
 * @method static ListStatusEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static ListStatusEnum constantEid(string $s_constant)
 * @method static ListStatusEnum idEid(int $id)
 * @method static ListStatusEnum sidEid(string $sid)
 */
class ListStatusEnum
{
  /**
   * Active Purchase Options: switched on and not expired.
   */
  const ACTIVE = 1;

  /**
   * Purchase Options of every status.
   */
  const ALL = 3;

  /**
   * Inactive Purchase Options: switched off or expired.
   */
  const INACTIVE = 2;
}

?>