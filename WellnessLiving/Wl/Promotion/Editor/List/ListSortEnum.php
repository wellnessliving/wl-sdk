<?php

namespace WellnessLiving\Wl\Promotion\Editor\List;

/**
 * The sorts of the list of Purchase Options.
 *
 * Last used ID: 5.
 *
 * @method static ListSortEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static ListSortEnum constantEid(string $s_constant)
 * @method static ListSortEnum idEid(int $id)
 * @method static ListSortEnum sidEid(string $sid)
 */
class ListSortEnum
{
  /**
   * By the length of the Purchase Option: the unit of the duration, then its number.
   */
  const LENGTH = 3;

  /**
   * By the title of the Purchase Option.
   */
  const NAME = 1;

  /**
   * By the order in which clients see the Purchase Options in the store.
   */
  const ORDER = 5;

  /**
   * By the price of the Purchase Option.
   *
   * The order follows the price that is saved with the Purchase Option, as the old list does. A package shows the
   * sum of its components, so its place may differ from the price shown.
   */
  const PRICE = 2;

  /**
   * By the number of the visits that the Purchase Option includes.
   *
   * The order follows the limit that is saved with the Purchase Option, as the old list does. A guest pass shows the
   * limit of its own settings, so its place may differ from the visits shown.
   */
  const VISIT = 4;
}

?>