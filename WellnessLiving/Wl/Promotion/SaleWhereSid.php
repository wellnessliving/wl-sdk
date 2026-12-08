<?php

namespace WellnessLiving\Wl\Promotion;

/**
 * Where clients can buy a purchase option online.
 *
 * It is the only place that knows how the two flags {@link \RsPromotionSql}.`is_direct_buy_only` and
 * The flags are never both set by the code; a row that holds both
 * is read as {@link SaleWhereSid::DIRECT_URL}.
 *
 * Last used ID: 3.
 */
class SaleWhereSid
{
  /**
   * Clients can buy the purchase option anywhere online.
   */
  const ANYWHERE = 1;

  /**
   * Clients can buy the purchase option only during booking.
   */
  const BOOKING_ONLY = 3;

  /**
   * Clients can buy the purchase option only through its direct buy URL.
   */
  const DIRECT_URL = 2;
}

?>