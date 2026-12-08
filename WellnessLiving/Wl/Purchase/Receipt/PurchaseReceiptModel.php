<?php

namespace WellnessLiving\Wl\Purchase\Receipt;

use WellnessLiving\Core\a\ACardSystemSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Catalog\Payment\PaymentModel;
use WellnessLiving\Wl\Purchase\Item\WlPurchaseItemSid;
use WellnessLiving\Wl\Visit\VisitStatusModel;
use WellnessLiving\Wl\WlProgramSid;
use WellnessLiving\Wl\WlSaleSid;

/**
 * Returns receipt data of certain purchase.
 *
 * @method WlModelRequest get() Gets purchase information.  Returns full receipt data for the specified purchase, including business details, customer information, itemized purchase items, payment methods, pricing summary, and print URLs. The access is granted to a user who has the rights to the purchase, or to anyone who passes a valid {@link \Wl\Purchase\Receipt\PurchaseReceiptApi::$text_token}.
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
   *   <dd>The card system name from {@link ACardSystemSid}.</dd>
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
   * The details of the purchase that belong to the whole purchase and not to one purchase item. The links work
   * without a login and do not expire, but the receipt is given to a guest only while
   * {@link PurchaseReceiptModel::$text_token} is valid, so a client keeps the links it got. Has the following keys:
   *
   * <dl>
   *   <dt>array[] `a_ticket_event`</dt>
   *   <dd>
   *     The tickets of the purchase grouped by the event: one element for every instance of an event that has a valid
   * ticket in the purchase, in the order of its first ticket. A ticket that is voided or refunded is not in the
   * links of the wallets and not in the PDF file, the page for print shows it as void, and an event whose tickets
   * are all void is not given. Empty if the purchase has no valid tickets. Every element has the following
   * keys:
   *     <dl>
   *       <dt>string `k_class`</dt>
   *       <dd>The key of the instance of the event.
   * </dd>
   * 
   *       <dt>string `text_event_title`</dt>
   *       <dd>The title of the event.</dd>
   * 
   *       <dt>string `url_download`</dt>
   *       <dd>The URL to download the PDF file with all the tickets of the event. The file works without a login.</dd>
   * 
   *       <dt>string `url_phone`</dt>
   *       <dd>
   *         The image of a QR code, as a `data:` URI of a PNG file. A phone that scans the code adds all the tickets
   * of the event to its own wallet: Apple Wallet on an `iPhone`, Google Wallet on any other device. It is
   * empty while one of the wallets is not set up, because a phone of the wallet that is off would get an
   * error.
   *       </dd>
   * 
   *       <dt>string `url_print`</dt>
   *       <dd>The URL of the page to print all the tickets of the event. The page works without a login.</dd>
   * 
   *       <dt>string `url_wallet_apple`</dt>
   *       <dd>
   *         The link that adds all the tickets of the event to Apple Wallet at once. It is empty if Apple Wallet is
   * not set up.
   *       </dd>
   * 
   *       <dt>string `url_wallet_google`</dt>
   *       <dd>
   *         The link that adds all the tickets of the event to Google Wallet at once. It is empty if Google Wallet
   * is not set up.
   *       </dd>
   *     </dl>
   *   </dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_purchase_detail = [];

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
   *   <dt>array `a_ticket_info`</dt>
   *   <dd>
   *     The ticket of the purchase item. Only available if the purchase item is a ticket: one purchase item is one
   * ticket. Empty if the purchase item has no ticket. Has the following keys:
   *     <dl>
   *       <dt>string `k_class`</dt>
   *       <dd>
   *         The key of the instance of the event the ticket is for. It is the same as `k_class` of `a_ticket_event`
   * in {@link PurchaseReceiptModel::$a_purchase_detail}, so the ticket matches the links of its event. The
   * instances of one event have the same ticket types, so this key tells the tickets of two instances apart.
   * 
   *       </dd>
   * 
   *       <dt>string `text_event_title`</dt>
   *       <dd>The title of the event the ticket is for.</dd>
   * 
   *       <dt>string `text_number`</dt>
   *       <dd>The number of the ticket.</dd>
   * 
   *       <dt>string `text_ticket_title`</dt>
   *       <dd>The title of the ticket type.</dd>
   * 
   *       <dt>string `url_download`</dt>
   *       <dd>
   *         The URL to download the PDF file with this ticket. The file works without a login. It does not expire
   * with {@link PurchaseReceiptModel::$text_token}.
   *       </dd>
   * 
   *       <dt>string `url_print`</dt>
   *       <dd>The URL of the page to print the ticket. The page works without a login.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_visit`</dt>
   *   <dd>
   *     List of visit keys. Only available if the purchase item is a class period,
   * enrollment, enrollment deposit, enrollment discount, or a ticket (a visit for every session of the event
   * that the ticket is for). Each element is a string visit key.
   * 
   *   </dd>
   * 
   *   <dt>array<string, string> `a_visit_secret`</dt>
   *   <dd>
   *     The temporary secrets of the visits of `a_visit`, by the key of the visit. Only available if the purchase item
   * is a ticket. A client passes the secret of a visit as
   * {@link VisitStatusModel::$s_status_secret}, and gets the status of that visit without a login: the
   * buyer of a ticket may be a guest who has only the token of the receipt. The secret expires in one hour after
   * the receipt is read. 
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
   * It makes no difference when the access to the purchase is granted by {@link PurchaseReceiptModel::$text_token}:
   * the URLs then always contain that token.
   *
   * @get get
   * @var bool
   */
  public $is_url_public = false;

  /**
   * Whether the payment of the purchase is a bank payment that the bank has not confirmed yet.
   *
   * `true` if the purchase is paid by a bank transfer (EFT) that waits for the confirmation of the bank, which can
   * take up to 5 business days, or by a US bank debit (ACH) of Stripe, up to 4 business days. The money is not
   * collected yet, so the receipt is not a proof of payment: a client
   * that draws the receipt by itself from the properties of this API shows a note about it. The same note is already
   * at the top of {@link PurchaseReceiptModel::$html_receipt}. `false` for every other purchase.
   *
   * @get result
   * @var bool
   */
  public $is_wait_bank = false;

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
   * The temporary token that gives access to the receipt without a login.
   *
   * Optional. Pass it when the user has no access to the purchase, for example a guest: the token is returned by
   * {@link PaymentModel::$text_receipt_token} after the payment and is valid for one hour. An empty string
   * means no token. If the user has access to the purchase, the token is not checked. If the token is not valid for
   * the purchase and the user has no access, the API returns the `access` error.
   *
   * When the access is granted by the token, {@link PurchaseReceiptModel::$url_print} and
   * {@link PurchaseReceiptModel::$url_print_receipt} contain the same token, so they stop working when the token
   * expires.
   *
   * @get get
   * @var string
   */
  public $text_token = '';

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