<?php

namespace WellnessLiving\Wl\Purchase\Receipt;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Purchase\Item\WlPurchaseItemSid;
use WellnessLiving\Wl\WlProgramSid;
use WellnessLiving\Wl\WlSaleSid;

/**
 * Returns receipt data of certain purchase.
 *
 * @method WlModelRequest get() Gets purchase information.  Returns full receipt data for the specified purchase, including business details, customer information, itemized purchase items, payment methods, pricing summary, and print URLs.
 */
class PurchaseReceiptModel extends WlModelAbstract
{
  /**
   * Information about the account balance for a user's account after payment for the purchase. Every element has the following keys:
   *
   * <dl>
   *   <dt>string `m_amount`</dt>
   *   <dd>The account balance on the user's account.</dd>
   * 
   *   <dt>string `text_currency`</dt>
   *   <dd>The currency of the amount.</dd>
   * 
   *   <dt>string `text_method`</dt>
   *   <dd>The payment method title.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_account_rest = [];

  /**
   * Information about the business.
   *
   * <dl>
   *   <dt>array `a_logo`</dt>
   *   <dd>
   *     The business logo.
   *     <dl>
   *       <dt>int `i_height`</dt>
   *       <dd>The image height.</dd>
   * 
   *       <dt>int `i_width`</dt>
   *       <dd>The image width.</dd>
   * 
   *       <dt>bool `is_empty`</dt>
   *       <dd>This will be `true` if the image is empty. Otherwise, this will be `false`.</dd>
   * 
   *       <dt>string `text_url`</dt>
   *       <dd>The URL of the image.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `text_address`</dt>
   *   <dd>The business's address.</dd>
   * 
   *   <dt>string `text_mail`</dt>
   *   <dd>The business's email address.</dd>
   * 
   *   <dt>string `text_phone`</dt>
   *   <dd>The business's phone number.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The business name.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_business = [];

  /**
   * Payment transaction information. Every element has the following keys:
   *
   * <dl>
   *   <dt>string `text_card_number`</dt>
   *   <dd>The card or account number.</dd>
   * 
   *   <dt>string `text_card_system`</dt>
   *
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The payment account title. This will be 'Account number' for ACH, 'Card' for all other cases.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_card = [];

  /**
   * Information about the customer.
   *
   * <dl>
   *   <dt>string `text_address`</dt>
   *   <dd>The customer's address.</dd>
   * 
   *   <dt>string `text_mail`</dt>
   *   <dd>The customer's email address.</dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>The customer's name.</dd>
   * 
   *   <dt>string `text_phone`</dt>
   *   <dd>The customer's phone number.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_customer = [];

  /**
   * A list of payment methods for the current purchase. Every element has the following keys:
   *
   * <dl>
   *   <dt>string `m_amount`</dt>
   *   <dd>The amount of the payment.</dd>
   * 
   *   <dt>string `text_currency`</dt>
   *   <dd>The currency of the amount.</dd>
   * 
   *   <dt>string `text_pay_method`</dt>
   *   <dd>The payment method title.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_pay_method = [];

  /**
   * Information about the payor (money owner) of the purchase. Empty when the money owner is the client.
   *
   * <dl>
   *   <dt>string `text_address`</dt>
   *   <dd>The payor's address.</dd>
   * 
   *   <dt>string `text_mail`</dt>
   *   <dd>The payor's email address.</dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>The payor's name.</dd>
   * 
   *   <dt>string `text_phone`</dt>
   *   <dd>The payor's phone number.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_payor = [];

  /**
   * Complete information about price information for the purchase.
   *
   * <dl>
   *   <dt>string `m_discount`</dt>
   *   <dd>The discount amount.</dd>
   * 
   *   <dt>string `m_discount_code`</dt>
   *   <dd>The discount amount for a discount code.</dd>
   * 
   *   <dt>string `m_sum`</dt>
   *   <dd>The subtotal amount (the sum of the prices).</dd>
   * 
   *   <dt>string `m_tax`</dt>
   *   <dd>The amount of taxes.</dd>
   * 
   *   <dt>string `m_tip`</dt>
   *   <dd>The amount of tips.</dd>
   * 
   *   <dt>string `m_total`</dt>
   *   <dd>The total amount.</dd>
   * 
   *   <dt>string `text_currency`</dt>
   *   <dd>The currency of the purchase.</dd>
   * 
   *   <dt>string `text_discount_code`</dt>
   *   <dd>The discount code applied to the purchase.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_price = [];

  /**
   * A list of purchase items. Every element has the following keys:
   *
   * <dl>
   *   <dt>array `a_logo`</dt>
   *   <dd>
   *     The purchase item logo.
   *     <dl>
   *       <dt>int `i_height`</dt>
   *       <dd>The image height.</dd>
   * 
   *       <dt>int `i_width`</dt>
   *       <dd>The image width.</dd>
   * 
   *       <dt>bool `is_empty`</dt>
   *       <dd>Determines whether the image is empty.</dd>
   * 
   *       <dt>string `text_url`</dt>
   *       <dd>he URL of the image.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_ticket_list`</dt>
   *   <dd>
   *     The tickets of the purchase item. Only available if the purchase item is a ticket. Every element has the
   * following keys:
   *     <dl>
   *       <dt>string `text_number`</dt>
   *       <dd>The number of the ticket.</dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the event the ticket is for.</dd>
   * 
   *       <dt>string `url_print`</dt>
   *       <dd>The URL of the page to print the ticket. The page works without a login.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_visit`</dt>
   *   <dd>
   *     List of visit keys. Only available if the purchase item is a class period,
   * enrollment, enrollment deposit, or enrollment discount. Each element is a string visit key.
   * 
   *   </dd>
   * 
   *   <dt>int `i_count`</dt>
   *   <dd>The number of items in the purchase.</dd>
   * 
   *   <dt>int|null `id_program`</dt>
   *   <dd>
   *     Program ID. One of {@link WlProgramSid} constants. Only applies to promotions. `null` if the purchase item is not a promotion.
   *   </dd>
   * 
   *   <dt>int `id_purchase_item`</dt>
   *   <dd>Purchase item ID. One of {@link WlPurchaseItemSid} constants.</dd>
   * 
   *   <dt>int `id_sale`</dt>
   *   <dd>Sale ID. One of {@link WlSaleSid} constants.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>The identifier of the item.</dd>
   * 
   *   <dt>string `k_purchase_item`</dt>
   *   <dd>The key of the purchase item.</dd>
   * 
   *   <dt>string `k_shop_product`</dt>
   *   <dd>
   *     Product key.
   * Set only if `id_purchase_item`is {@link WlPurchaseItemSid::PRODUCT}.
   * 
   *   </dd>
   * 
   *   <dt>string `m_price`</dt>
   *   <dd>The price of the single item.</dd>
   * 
   *   <dt>string `m_price_total`</dt>
   *   <dd>The price of all items.</dd>
   * 
   *   <dt>string `text_category`</dt>
   *   <dd>The type of the item (for example, a pass or membership).</dd>
   * 
   *   <dt>string `text_currency`</dt>
   *   <dd>The currency of the price.</dd>
   * 
   *   <dt>string `text_info`</dt>
   *   <dd>Additional information about the purchase item.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The name of the purchase item.</dd>
   * 
   *   <dt>string `text_description`</dt>
   *   <dd>The description of the purchase item.</dd>
   * 
   *   <dt>string `url_print`</dt>
   *   <dd>
   *     The URL to print. Only available if the purchase item is a coupon (gift card) or a ticket. For a ticket it
   * is the page to print all the tickets of the purchase item, one ticket on a page. It is empty if the
   * purchase item has no tickets.
   *   </dd>
   * 
   *   <dt>string `url_ticket_view`</dt>
   *   <dd>
   *     The URL of the page with the tickets of the order. The page works without a login. Only available if the
   * purchase item is a ticket. Empty if the purchase item has no tickets.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_purchase_item = [];

  /**
   * The local date of the purchase in MySQL format.
   *
   * @get result
   * @var string
   */
  public $dtl_purchase;

  /**
   * Determines whether the payment contained a signature.
   *
   * @get result
   * @var bool
   */
  public $has_signature;

  /**
   * HTML representation of the purchase receipt.
   *
   * @get result
   * @var string
   */
  public $html_receipt;

  /**
   * Whether {@link PurchaseReceiptModel::$url_print} and {@link PurchaseReceiptModel::$url_print_receipt} require authentication.
   *
   * If `true`, the URL contains a token that allows temporary access to the page without logging in. If 'false', the
   * page requires authentication.
   *
   * @get get
   * @var bool
   */
  public $is_url_public = false;

  /**
   * The key of the purchase.
   *
   * @get get
   * @var string|null
   */
  public $k_purchase = null;

  /**
   * The normalized purchase ID.
   *
   * @get result
   * @var string
   */
  public $text_purchase_id;

  /**
   * The receipt text set in the store settings.
   *
   * @get result
   * @var string
   */
  public $text_receipt;

  /**
   * The key of the payor (money owner) of the purchase. Primary key in  table.
   *
   * Empty when the money owner is the client (the normal case).
   *
   * @get result
   * @var string
   */
  public $uid_payor = '';

  /**
   * The URL for printing on a normal printer.
   *
   * @get result
   * @var string
   */
  public $url_print;

  /**
   * The URL for printing on a receipt printer.
   *
   * @get result
   * @var string
   */
  public $url_print_receipt;
}

?>