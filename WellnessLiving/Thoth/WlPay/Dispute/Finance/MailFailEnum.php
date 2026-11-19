<?php

namespace WellnessLiving\Thoth\WlPay\Dispute\Finance;

/**
 * The step of the funds of a Stripe dispute that failed, and that Finance must do by hand.
 *
 * Stored in the column `id_fail` of {@link \Thoth\PayProcessor\StripeCom\Dispute\StripeDisputeSql} and given to
 * The code does not repeat a failed step, see
 *
 * Last used ID: 3
 *
 * @link https://wellnessliving.atlassian.net/browse/SAL-1343
 */
class MailFailEnum
{
  /**
   * The funds came back to the platform, but the code did not recover them from the studio.
   */
  const REINSTATED = 3;

  /**
   * The studio was not repaid after a won dispute.
   */
  const REPAY = 2;

  /**
   * The transfer of the disputed payment was not reversed.
   */
  const REVERSE = 1;
}

?>