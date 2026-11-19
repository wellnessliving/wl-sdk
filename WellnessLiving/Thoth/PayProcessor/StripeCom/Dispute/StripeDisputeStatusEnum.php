<?php

namespace WellnessLiving\Thoth\PayProcessor\StripeCom\Dispute;

/**
 * Status of a `stripe.com` dispute.
 *
 * The statuses that begin with `warning_` are an inquiry: the bank asks a question and no money moves. The database and
 * the pages keep the status as `stripe.com` gives it, because `stripe.com` may add a status that this enumeration does
 * not know: {@link StripeDisputeStatusEnum::stripeEid()} answers `null` for such a status, and the handler of the
 * event works with it as with an open chargeback.
 *
 * Last used ID: 7
 *
 * @link https://docs.stripe.com/api/disputes/object#dispute_object-status
 * @link https://wellnessliving.atlassian.net/browse/SAL-1343
 */
class StripeDisputeStatusEnum
{
  /**
   * The studio lost the chargeback.
   */
  const LOST = 4;

  /**
   * The chargeback is open, the evidence is needed.
   */
  const NEEDS_RESPONSE = 1;

  /**
   * The evidence is submitted, the bank decides.
   */
  const UNDER_REVIEW = 2;

  /**
   * The inquiry is closed.
   */
  const WARNING_CLOSED = 7;

  /**
   * The inquiry is open, the answer is needed.
   */
  const WARNING_NEEDS_RESPONSE = 5;

  /**
   * The answer to the inquiry is submitted.
   */
  const WARNING_UNDER_REVIEW = 6;

  /**
   * The studio won the chargeback.
   */
  const WON = 3;
}

?>