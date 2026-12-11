<?php

namespace WellnessLiving\Thoth\PayProcessor\StripeCom\BalanceTransaction;

/**
 * Status of a balance transaction of `stripe.com`: whether its money can already be paid out.
 *
 * Last used ID: 2
 *
 * @link https://docs.stripe.com/api/balance_transactions/object#balance_transaction_object-status
 * @link https://wellnessliving.atlassian.net/browse/SAL-1409
 */
class BalanceTransactionStatusEnum
{
  /**
   * The money is in the available balance and can be paid out.
   */
  const AVAILABLE = 1;

  /**
   * The money is not available yet, for example a bank payment that is not settled.
   */
  const PENDING = 2;
}

?>