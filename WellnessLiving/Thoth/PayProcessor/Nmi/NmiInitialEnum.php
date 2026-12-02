<?php

namespace WellnessLiving\Thoth\PayProcessor\Nmi;

/**
 * The operation that is the initial transaction of a card saved in NMI:
 *
 * NMI and the banks treat these operations differently when a later payment with the saved card refers to them, so
 *
 * Last used ID: 5
 */
class NmiInitialEnum
{
  /**
   * An authorization of a small amount that was voided at once.
   *
   * A card that is added without a purchase is checked this way when the amount of the check is not zero. The
   * initial transaction is the authorization, not its "void".
   */
  const AUTHORIZE_VOID = 3;

  /**
   * A sale made with a card reader, during which the card was saved.
   */
  const POS = 4;

  /**
   * A sale that the client has made with the card when it was saved already.
   *
   * Such a sale becomes the initial transaction when the card has no initial transaction of the client.
   */
  const REPEAT = 5;

  /**
   * A sale with a card typed into the payment form, during which the card was saved.
   */
  const SALE = 1;

  /**
   * A verification of the card with a zero amount.
   *
   * A card that is added without a purchase is checked this way when the amount of the check is zero.
   */
  const VALIDATE = 2;
}

?>