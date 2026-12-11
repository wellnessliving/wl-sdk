<?php

namespace WellnessLiving\Wl\Business\Account\Invoice;

/**
 * The line of the totals of the invoice that the reduction of an invoice line lands on.
 *
 * Every reduction lands on exactly one of them (Requirement 47 of WL-97139). A line with no reduction has none (`null`).
 *
 * @method static InvoiceTotalEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static InvoiceTotalEnum constantEid(string $s_constant)
 * @method static InvoiceTotalEnum idEid(int $id)
 * @method static InvoiceTotalEnum sidEid(string $sid)
 */
class InvoiceTotalEnum
{
  /**
   * The reduction of a price override.
   *
   * @title Discounts
   */
  const DISCOUNT = 1;

  /**
   * The reduction of a skipped subscription.
   *
   * @title Skipped payment
   */
  const SKIP = 3;

  /**
   * The reduction of a free trial.
   *
   * @title Free trial
   */
  const TRIAL = 2;
}

?>