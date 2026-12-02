<?php

namespace WellnessLiving\Thoth\PayProcessor\StripeCom;

use WellnessLiving\Core\Locale\CurrencySid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsPayActorSid;

/**
 * Updates created Payment Intent, or the line items of an open Checkout Session.
 *
 * The client card form that runs on a Checkout Session passes the ID of the session instead of the ID of a Payment
 * Intent, see {@link StripeComPayInitModel::$s_checkout_session}.
 *
 * WARNING: Can be used for Stripe Payment Element only.
 * Currently this API is used to update Payment Intent, that is created to show Stripe Payment Element form, in case of cart
 * changes, and to attach the payment method of a new card to it and decide the surcharge of the card on the server
 * ({@link PaymentIntentUpdateModel::$s_payment_method}, SAL-1411).
 * To use for other cases, please consider extending code of this API.
 *
 * @method WlModelRequest post() Updates a `Stripe` Payment Intent.  Adjusts the amount and surcharge of the Payment Intent created for the Stripe Payment Element  form when the cart contents change, keeping the underlying payment transaction in sync.
 */
class PaymentIntentUpdateModel extends WlModelAbstract
{
  /**
   * Items of the sale to set in the Checkout Session. Every element: 
   *
   * The whole list is sent, the items of the session that are not in it are removed. The total of the items must
   * equal {@link PaymentIntentUpdateModel::$m_amount}.
   * Empty to replace the items of the session with one item for {@link PaymentIntentUpdateModel::$m_amount}.
   * Used only with {@link PaymentIntentUpdateModel::$s_checkout_session}.
   *
   * <dl>
   *   <dt>int `i_quantity`</dt>
   *   <dd>Quantity, at least `1`. An integer, or a string of digits: the values of an API request are strings.</dd>
   * 
   *   <dt>string `m_amount`</dt>
   *   <dd>Unit amount. Not negative: a discount is a smaller amount.</dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>Name of the item.</dd>
   * </dl>
   * @post post
   * @var array[]
   */
  public $a_line_item = [];

  /**
   * ID of the currency.
   * Required.
   *
   * @post post
   * @var int
   * @see CurrencySid
   */
  public $id_currency = 0;

  /**
   * ID of the actor. One of {@link RsPayActorSid} constants.
   *
   * @post get
   * @var int
   */
  public $id_pay_actor = 0;

  /**
   * Key of the business to update Payment Intent for.
   *
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the business merchant to update Payment Intent for.
   *
   * @post get
   * @var string
   */
  public $k_business_merchant = '';

  /**
   * Key of the payment transaction to update.
   * Required.
   *
   * @post get
   * @var string
   */
  public $k_pay_transaction = '';

  /**
   * Payment amount to set.
   * Required.
   *
   * With {@link PaymentIntentUpdateModel::$s_payment_method} for a business that is under the rule of the surcharge it is
   * the amount without the surcharge, and the answer gives the total with the surcharge decided by the server. A form
   * that posts the model with the answer again, the total in it and the surcharge, gets the same: the posted surcharge
   * is taken off the amount first.
   *
   * @post post,result
   * @var string
   */
  public $m_amount = '0.00';

  /**
   * Surcharge amount to set.
   * Required.
   *
   * With {@link PaymentIntentUpdateModel::$s_payment_method} for a business that is under the rule of the surcharge the
   * posted value is not charged: the surcharge is decided by the server and comes in the answer. The value only tells
   * how much of {@link PaymentIntentUpdateModel::$m_amount} is the surcharge of an earlier answer.
   *
   * @post post,result
   * @var string
   */
  public $m_surcharge = '0.00';

  /**
   * ID of the Checkout Session to update.
   * Required if {@link PaymentIntentUpdateModel::$s_payment_intent} is empty.
   *
   * @post get
   * @var string
   */
  public $s_checkout_session = '';

  /**
   * Payment intent ID to update.
   * Required if {@link PaymentIntentUpdateModel::$s_checkout_session} is empty.
   *
   * @post get
   * @var string
   */
  public $s_payment_intent = '';

  /**
   * The payment method of the new card to attach to the Payment Intent, `null` if there is none.
   *
   * The card form makes it after the card is entered (`stripe.createPaymentMethod()` of the Payment Element), and the
   * payment is confirmed in the browser with the client secret alone. Stripe tells whether the card can be surcharged
   * and the maximum only when a payment method is attached, so the server attaches it, decides the surcharge and sets
   * the amount and the surcharge on the Payment Intent and on the transaction. A changed card is a new payment
   * method: the step is repeated, and the amount and the surcharge are put back by the same request. Not for a
   * Checkout Session, and not for a payment that is not under the rule of the surcharge (the business has no surcharge
   * of the card, the country is not one of the rule, or the switch of the feature is off): the call is refused with
   * `payment-method-rule`.
   *
   * The length is at most `PAYMENT_METHOD_LENGTH_MAX` characters, a longer value is refused with
   * `payment-method-invalid`.
   *
   * @post post
   * @var string|null
   */
  public $s_payment_method = null;

  /**
   * Payment owner user key.
   * `null` if pay owner is anonymous.
   *
   * @post get
   * @var string|null
   */
  public $uid_purchase = null;
}

?>