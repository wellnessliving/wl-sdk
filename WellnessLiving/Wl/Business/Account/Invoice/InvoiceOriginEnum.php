<?php

namespace WellnessLiving\Wl\Business\Account\Invoice;

/**
 * The page that a user opened the invoice from, which sets the breadcrumb of the invoice (Requirements 25 and 26 of
 * WL-97139).
 *
 * @method static InvoiceOriginEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static InvoiceOriginEnum constantEid(string $s_constant)
 * @method static InvoiceOriginEnum idEid(int $id)
 * @method static InvoiceOriginEnum sidEid(string $sid)
 */
class InvoiceOriginEnum
{
  /**
   * The list of the bills of the business, in the Setup menu.
   *
   * @title Billing
   */
  const BILLING = 1;

  /**
   * Subscription Payments, the Payment Schedule tab.
   *
   * @title Subscription Payments
   */
  const SCHEDULE = 2;
}

?>