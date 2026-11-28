<?php

namespace WellnessLiving\Wl\Promotion\Editor\List;

/**
 * The optional columns of the list of Purchase Options, whose data is read only when it is asked.
 *
 * The nine default columns and the status of a Purchase Option are always in a row, so they are not here.
 *
 * Last used ID: 11.
 *
 * @method static ListColumnEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static ListColumnEnum constantEid(string $s_constant)
 * @method static ListColumnEnum idEid(int $id)
 * @method static ListColumnEnum sidEid(string $sid)
 */
class ListColumnEnum
{
  /**
   * The limit of the purchases of one client.
   */
  const BUY_LIMIT = 1;

  /**
   * The client groups that the Purchase Option is only for.
   */
  const CLIENT_GROUP = 8;

  /**
   * The client types that the Purchase Option is only for.
   */
  const CLIENT_TYPE = 9;

  /**
   * Who created the Purchase Option and when.
   */
  const CREATE = 6;

  /**
   * Who changed the Purchase Option last and when.
   */
  const EDIT = 7;

  /**
   * The locations where the Purchase Option is sold.
   */
  const LOCATION = 10;

  /**
   * The date when the Purchase Option is published.
   */
  const PUBLISH = 2;

  /**
   * Whether the Purchase Option renews itself.
   */
  const RENEW = 3;

  /**
   * The store categories of the Purchase Option.
   */
  const SHOP_CATEGORY = 11;

  /**
   * The planned date when the Purchase Option is switched off.
   */
  const STATUS = 4;

  /**
   * The date when the Purchase Option is unpublished.
   */
  const UNPUBLISH = 5;
}

?>