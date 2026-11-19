<?php

namespace WellnessLiving\Thoth\PayProcessor\StripeCom;

/**
 * Payment method types.
 */
class StripePaymentMethodTypeSid
{
  /**
   * Canadian pre-authorized debit (PAD) from a bank account.
   *
   * @link https://docs.stripe.com/payments/acss-debit
   */
  const ACSS_DEBIT = 4;

  /**
   * Credit card.
   */
  const CARD = 1;

  /**
   * Payment method at a Points of sale - card swiper.
   */
  const CARD_PRESENT = 2;

  /**
   * Interac card present. Canada-specific present cards.
   *
   * @link https://stripe.com/docs/terminal/global?integration-country=CA#interac-payments
   */
  const INTERAC_PRESENT = 3;
}

?>