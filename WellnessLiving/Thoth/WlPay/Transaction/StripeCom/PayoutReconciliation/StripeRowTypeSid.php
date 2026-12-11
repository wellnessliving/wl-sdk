<?php

namespace WellnessLiving\Thoth\WlPay\Transaction\StripeCom\PayoutReconciliation;

/**
 * The type of a row of the report "Stripe Payout Reconciliation": what the balance transaction of the row is for the
 * studio, by the decision of the product (SAL-1409).
 *
 * The labels are working labels until the Design Review and Tech Writing of SAL-1409.
 *
 * Last used id: 6.
 */
class StripeRowTypeSid
{
  /**
   * A dispute: the amount of a dispute recovered from the studio by the reversal of the transfer of the disputed
   * payment, or a dispute of `stripe.com` on the account of the studio itself.
   *
   * @title Dispute
   */
  const DISPUTE = 3;

  /**
   * The repayment of a won dispute to the studio: a new transfer of the platform without a charge.
   *
   * @title Dispute repayment
   */
  const DISPUTE_REPAYMENT = 4;

  /**
   * A transaction of a reporting category that the report does not know yet.
   *
   * @title Other adjustment
   */
  const OTHER_ADJUSTMENT = 6;

  /**
   * A refund to the client.
   *
   * @title Refund
   */
  const REFUND = 2;

  /**
   * A payment of a sale.
   *
   * @title Sale
   */
  const SALE = 1;

  /**
   * Any other movement of money made by `stripe.com`: a fee, an adjustment, a reversal of a payout and the like.
   *
   * @title Stripe adjustment
   */
  const STRIPE_ADJUSTMENT = 5;
}

?>