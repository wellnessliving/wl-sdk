<?php

namespace WellnessLiving\Thoth\PayProcessor\StripeCom;

/**
 * Available Payment Intent confirmation methods.
 *
 * @link https://stripe.com/docs/api/payment_intents/create#create_payment_intent-confirmation_method
 */
class StripePaymentIntentConfirmationMethodSid
{
  /**
   * Payment Intent can be confirmed using a publishable key. After `next_actions` are handled, no additional
   * confirmation is required to complete the payment.
   */
  const AUTOMATIC = 1;

  /**
   * All payment attempts must be made using a secret key. The Payment Intent returns to the `requires_confirmation`
   * state after handling `next_actions`, and requires your server to initiate each payment attempt with an explicit
   * confirmation.
   */
  const MANUAL = 2;
}

?>