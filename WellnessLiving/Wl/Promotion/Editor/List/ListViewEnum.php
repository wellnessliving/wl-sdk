<?php

namespace WellnessLiving\Wl\Promotion\Editor\List;

/**
 * The ways in which the page shows the list of Purchase Options.
 *
 * Last used ID: 2.
 *
 * @method static ListViewEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static ListViewEnum constantEid(string $s_constant)
 * @method static ListViewEnum idEid(int $id)
 * @method static ListViewEnum sidEid(string $sid)
 */
class ListViewEnum
{
  /**
   * The cards, three across.
   */
  const CARD = 2;

  /**
   * The table.
   */
  const TABLE = 1;
}

?>