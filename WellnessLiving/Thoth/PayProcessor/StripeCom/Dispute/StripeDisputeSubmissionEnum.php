<?php

namespace WellnessLiving\Thoth\PayProcessor\StripeCom\Dispute;

/**
 * Who submits the evidence of a `stripe.com` dispute: `intended_submission_method` of the dispute.
 *
 * The database and the pages keep the value as `stripe.com` gives it, because `stripe.com` may add a value that this
 * enumeration does not know: {@link StripeDisputeSubmissionEnum::stripeEid()} answers `null` for such a value, and
 * the dispute is then treated as one that Smart Disputes does not take, so a studio is never told that someone
 * responds when nobody does.
 *
 * Last used ID: 4
 *
 * @link https://docs.stripe.com/api/disputes/object#dispute_object-intended_submission_method
 * @link https://wellnessliving.atlassian.net/browse/SAL-1343
 */
class StripeDisputeSubmissionEnum
{
  /**
   * Stripe does not submit the evidence, the platform does it by hand.
   */
  const MANUAL = 4;

  /**
   * Stripe prefers that the platform submits the evidence by hand, and may submit it itself.
   */
  const PREFER_MANUAL = 3;

  /**
   * Stripe prefers to submit the evidence itself, and may leave it to the platform.
   */
  const PREFER_SMART_DISPUTES = 2;

  /**
   * Stripe submits the evidence itself (Smart Disputes).
   */
  const SMART_DISPUTES = 1;
}

?>