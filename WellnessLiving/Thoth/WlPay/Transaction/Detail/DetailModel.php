<?php

namespace WellnessLiving\Thoth\WlPay\Transaction\Detail;

use WellnessLiving\Thoth\WlPay\PayExceptionSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Pay\Transaction\WlPayTransactionStatusSid;
use WellnessLiving\Wl\RsPayRefundMethodSid;
use WellnessLiving\Wl\RsPayTransactionProcessSid;
use WellnessLiving\Wl\WlPayMethodSid;
use WellnessLiving\Wl\WlPayProcessorSid;

/**
 * Details of a payment transaction for the staff: the transaction, its events, the other transactions of the same
 * purchase and the disputes.
 *
 * Gives the same values as the page of the details of the transaction. Reads only: nothing is changed.
 *
 * @method WlModelRequest get() Returns the details of a payment transaction.  The current user must be a staff member of the business of the transaction with the privilege to view the details of transactions. Gives the transaction, its references at the payment processor, its events, the other transactions of the same purchase, and the disputes at `stripe.com`.
 */
class DetailModel extends WlModelAbstract
{
  /**
   * The disputes of the transaction at `stripe.com` (chargebacks and inquiries), the oldest first. Empty if the
   * transaction has no dispute, or its payment processor is not `stripe.com`.
   *
   * Each element has the following structure: 
   *
   * <dl>
   *   <dt>string|null `dtu_due`</dt>
   *   <dd>Date and time in UTC by which the evidence must be submitted. `null` if the dispute has no deadline.</dd>
   * 
   *   <dt>bool `is_inquiry`</dt>
   *   <dd>`true` if the dispute is an inquiry, which moves no money, `false` if it is a chargeback.</dd>
   * 
   *   <dt>string `m_amount`</dt>
   *   <dd>The disputed amount.</dd>
   * 
   *   <dt>string `m_fee`</dt>
   *   <dd>The fee of the dispute.</dd>
   * 
   *   <dt>string `text_dispute`</dt>
   *   <dd>Identifier of the dispute at `stripe.com`. Example: `du_1MtJUT2eZvKYlo2CNaw2HvEv`.</dd>
   * 
   *   <dt>string `text_reason`</dt>
   *   <dd>Reason of the dispute as `stripe.com` gives it. Example: `fraudulent`.</dd>
   * 
   *   <dt>string `text_status`</dt>
   *   <dd>Status of the dispute as `stripe.com` gives it. Example: `needs_response`.</dd>
   * 
   *   <dt>string `text_submission`</dt>
   *   <dd>
   *     Who submits the evidence, as `stripe.com` gives it. Example: `smart_disputes`. Empty if `stripe.com` has
   * not reported it.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_dispute = [];

  /**
   * The other transactions of the same purchase, the oldest first. Empty if the transaction has no purchase, or
   * the purchase has no other transaction.
   *
   * Each element has the following structure: 
   *
   * <dl>
   *   <dt>string `dtl_date`</dt>
   *   <dd>Date and time of the transaction in the time zone of the business.</dd>
   * 
   *   <dt>string `dtu_date`</dt>
   *   <dd>Date and time of the transaction in UTC.</dd>
   * 
   *   <dt>int `id_pay_transaction_status`</dt>
   *   <dd>Status of the transaction. One of {@link WlPayTransactionStatusSid} constants.</dd>
   * 
   *   <dt>string `k_pay_transaction`</dt>
   *   <dd>Key of the transaction.
   * </dd>
   * 
   *   <dt>string `m_amount`</dt>
   *   <dd>Amount of the transaction.</dd>
   * 
   *   <dt>string `m_amount_refunded`</dt>
   *   <dd>The refunded amount. `0.00` if nothing was refunded.</dd>
   * 
   *   <dt>string|null `m_amount_rest`</dt>
   *   <dd>
   *     The amount that remains after the refunds. `null` if the transaction is refunded in full or voided, and
   * the remaining amount is not known.
   *   </dd>
   * 
   *   <dt>string `text_card`</dt>
   *   <dd>The partial number of the card, as it is shown to the staff. Empty if the transaction has no card.</dd>
   * 
   *   <dt>string `text_pay_method`</dt>
   *   <dd>Name of the payment method: the custom name of the business, or the title of the method.</dd>
   * 
   *   <dt>string `text_status`</dt>
   *   <dd>Title of the status of the transaction.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_linked = [];

  /**
   * The events of the transaction (the payment, the refunds, the voids), the oldest first.
   *
   * Each element has the following structure: 
   *
   * <dl>
   *   <dt>string `dtl_process`</dt>
   *   <dd>Date and time of the event in the time zone of the business.</dd>
   * 
   *   <dt>string `dtu_process`</dt>
   *   <dd>Date and time of the event in UTC.</dd>
   * 
   *   <dt>int|null `id_pay_exception`</dt>
   *   <dd>
   *     The error of the event. One of {@link PayExceptionSid} constants. `null` if the event
   * succeeded.
   *   </dd>
   * 
   *   <dt>int|null `id_pay_refund_method`</dt>
   *   <dd>
   *     How the money was refunded. One of {@link RsPayRefundMethodSid} constants. `null` if the event is not
   * a refund.
   *   </dd>
   * 
   *   <dt>int `id_pay_transaction_process`</dt>
   *   <dd>Type of the event. One of {@link RsPayTransactionProcessSid} constants.</dd>
   * 
   *   <dt>string `k_pay_transaction_process`</dt>
   *   <dd>Key of the event.
   * </dd>
   * 
   *   <dt>string `m_amount`</dt>
   *   <dd>Amount of the event.</dd>
   * 
   *   <dt>string|null `text_pay_exception`</dt>
   *   <dd>
   *     The text of the error: the text the payment processor gave, or the general text of the error. `null` if
   * the event succeeded.
   *   </dd>
   * 
   *   <dt>string `text_process`</dt>
   *   <dd>Title of the type of the event.</dd>
   * 
   *   <dt>string|null `text_refund_method`</dt>
   *   <dd>Title of the way the money was refunded. `null` if the event is not a refund.</dd>
   * 
   *   <dt>string|null `uid_actor`</dt>
   *   <dd>
   *     Key of the user who made the event. `null` if it is not known.
   * 
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_process = [];

  /**
   * The references of the transaction at the payment processor, to look it up in the dashboard of the processor.
   * Empty if the processor gives no reference that can be looked up, or the reference cannot be read.
   *
   * The structure: 
   *
   * <dl>
   *   <dt>string `s_payment_intent`</dt>
   *   <dd>
   *     Identifier of the payment intent at `stripe.com`. Not set if the processor is not `stripe.com`, or the
   * payment was made through a Checkout Session.
   *   </dd>
   * 
   *   <dt>string `s_transaction`</dt>
   *   <dd>
   *     Identifier of the transaction at the processor (Direct Connect or Cyber Source). Not set for other processors.
   *   </dd>
   * 
   *   <dt>string `s_transaction_id`</dt>
   *   <dd>Identifier of the transaction at Nuvei. Not set for other processors.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_reference = [];

  /**
   * Date and time of the transaction in the time zone of the business.
   *
   * @get result
   * @var string
   */
  public $dtl_date = '';

  /**
   * Date and time of the transaction in UTC.
   *
   * @get result
   * @var string
   */
  public $dtu_date = '';

  /**
   * Payment method of the transaction. One of {@link WlPayMethodSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_pay_method = 0;

  /**
   * Payment processor of the transaction. One of {@link WlPayProcessorSid} constants.
   *
   * `null` if the transaction was not made through a payment processor.
   *
   * @get result
   * @var int|null
   */
  public $id_pay_processor = null;

  /**
   * Status of the transaction. One of {@link WlPayTransactionStatusSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_pay_transaction_status = 0;

  /**
   * Key of the business of the transaction.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * Key of the currency of the transaction.
   *
   * @get result
   * @var string
   */
  public $k_currency = '0';

  /**
   * Key of the transaction.
   *
   * @get get,result
   * @var string
   */
  public $k_pay_transaction = '0';

  /**
   * Key of the purchase of the transaction. `null` if the transaction belongs to no purchase.
   *
   * @get result
   * @var string|null
   */
  public $k_purchase = null;

  /**
   * Amount of the transaction, the surcharge included.
   *
   * @get result
   * @var string
   */
  public $m_amount = '0.00';

  /**
   * The surcharge included in {@link DetailModel::$m_amount}. `0.00` if the transaction has no surcharge.
   *
   * @get result
   * @var string
   */
  public $m_surcharge = '0.00';

  /**
   * The partial number of the card, as it is shown to the staff. Empty if the transaction has no card.
   *
   * @get result
   * @var string
   */
  public $text_card = '';

  /**
   * Why the transaction was declined, or another hint about its status. Empty if there is nothing to explain.
   *
   * @get result
   * @var string
   */
  public $text_decline_reason = '';

  /**
   * The note of the transaction. Empty if the transaction has no note.
   *
   * @get result
   * @var string
   */
  public $text_info = '';

  /**
   * Name of the owner of the money: the title of the business, or the full name of the client.
   *
   * @get result
   * @var string
   */
  public $text_owner_name = '';

  /**
   * Title of the payment method of the transaction.
   *
   * @get result
   * @var string
   */
  public $text_pay_method = '';

  /**
   * The name of the payment method that the business gave it. Empty if the method has no such name.
   *
   * @get result
   * @var string
   */
  public $text_pay_method_custom = '';

  /**
   * Title of the payment processor of the transaction. `null` if the transaction was not made through a payment
   * processor.
   *
   * @get result
   * @var string|null
   */
  public $text_pay_processor = null;

  /**
   * Title of the status of the transaction.
   *
   * @get result
   * @var string
   */
  public $text_status = '';

  /**
   * Why a surcharge was not applied to the transaction. Empty if a surcharge was applied, or the transaction is
   * not subject to the rule.
   *
   * @get result
   * @var string
   */
  public $text_surcharge_suppress_reason = '';

  /**
   * Key of the user who owns the money of the transaction. `null` if the money is not of a user.
   *
   * @get result
   * @var string|null
   */
  public $uid_money = null;
}

?>