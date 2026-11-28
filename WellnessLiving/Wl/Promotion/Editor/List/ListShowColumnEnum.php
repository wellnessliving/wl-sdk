<?php

namespace WellnessLiving\Wl\Promotion\Editor\List;

/**
 * A column that the table of the list of Purchase Options can show.
 *
 * A staff member shows, hides, pins and orders the columns in the panel "Show and order columns" of the page; the
 * The data of a column comes from
 * {@link ListModel}: {@link ListShowColumnEnum::dataColumn()} gives the column of the data that {@link ListApi::get()} must be
 * asked for.
 *
 * Last used ID: 22.
 *
 * @method static ListShowColumnEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static ListShowColumnEnum constantEid(string $s_constant)
 * @method static ListShowColumnEnum idEid(int $id)
 * @method static ListShowColumnEnum sidEid(string $sid)
 */
class ListShowColumnEnum
{
  /**
   * Whether the Purchase Option is active. Hidden by default: the status of an option is shown by its row.
   */
  const ACTIVE = 1;

  /**
   * How many times one client can buy the Purchase Option.
   */
  const BUY_LIMIT = 13;

  /**
   * The number of the clients who use the Purchase Option.
   */
  const CLIENT = 9;

  /**
   * The client groups that the Purchase Option is only for.
   */
  const CLIENT_GROUP = 12;

  /**
   * The client types that the Purchase Option is only for.
   */
  const CLIENT_TYPE = 11;

  /**
   * Who created the Purchase Option.
   */
  const CREATE_BY = 19;

  /**
   * When the Purchase Option was created.
   */
  const CREATE_DATE = 20;

  /**
   * Who changed the Purchase Option last.
   */
  const EDIT_BY = 21;

  /**
   * When the Purchase Option was changed last.
   */
  const EDIT_DATE = 22;

  /**
   * The badge of an introductory offer.
   */
  const INTRODUCTORY = 3;

  /**
   * How long the Purchase Option lasts.
   */
  const LENGTH = 8;

  /**
   * The locations where the Purchase Option is sold.
   */
  const LOCATION = 17;

  /**
   * The name and the image of the Purchase Option. Always shown: a row without it cannot be read.
   */
  const NAME = 2;

  /**
   * Whether clients can buy the Purchase Option online.
   */
  const ONLINE_SELL = 10;

  /**
   * The price of the Purchase Option with the period of the payment.
   */
  const PRICE = 6;

  /**
   * When the Purchase Option is published.
   */
  const PUBLISH = 14;

  /**
   * The service categories of the Purchase Option.
   */
  const SERVICE_CATEGORY = 5;

  /**
   * The store categories of the Purchase Option.
   */
  const SHOP_CATEGORY = 18;

  /**
   * The status of the Purchase Option, with the planned date of the end.
   */
  const STATUS = 16;

  /**
   * The type of the Purchase Option.
   */
  const TYPE = 4;

  /**
   * When the Purchase Option is unpublished.
   */
  const UNPUBLISH = 15;

  /**
   * The visits that the Purchase Option includes.
   */
  const VISIT = 7;
}

?>