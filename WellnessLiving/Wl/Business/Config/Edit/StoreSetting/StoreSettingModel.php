<?php

namespace WellnessLiving\Wl\Business\Config\Edit\StoreSetting;

use WellnessLiving\Core\a\ACardSystemSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Business\Config\LocationDefaultSid;
use WellnessLiving\Wl\Tax\WlTaxSid;
use WellnessLiving\Wl\WlCommissionTypeSid;
use WellnessLiving\Wl\WlPayMethodSid;

/**
 * Reads and saves the payment settings of the store of a business: the accepted standard payment methods, the accepted
 * card types, the tips, the surcharges of credit card and ACH payments, the sales taxes and the kinds of items they
 * apply to, the selection of a location at checkout, the list of the discount codes at staff checkout, the purchases
 * as a guest, the saving of the payment methods of the clients and the credit card that clients must add to their
 * profile to register or to book. Also reads the list of the standard payment methods and the name of the currency of the business.
 *
 * @method WlModelRequest get() Returns the payment settings of the store of a business.  Returns the list of the standard payment methods with the accepted ones, the accepted card types, the settings of the tips with the preset tip percentages, the commissions of the staff members, the surcharges of credit card and ACH payments, the sales taxes with their locations, the active locations of the business itself, the kinds of items the taxes apply to, the selection of a location at checkout with the location selected by default, the list of the discount codes at staff checkout, the purchases as a guest, the saving of the payment methods of the clients, the credit card that clients must add to register or to book, the name of the currency, and the links of the pages of the discount codes, of the fields of the client profile and of the staff members. A business that has not chosen its payment methods gets the default ones.
 * @method WlModelRequest post() Saves the payment settings of the store of a business.  Saves only the fields that are sent: a field that is not sent keeps the value of the row that is locked for the saving. Nothing is saved if any of the sent fields is invalid. A sent list replaces the saved one. The change is written to the log of the store settings. Returns the saved settings, as the GET request does.
 */
class StoreSettingModel extends WlModelAbstract
{
  /**
   * The card types that the business accepts. Each is one of {@link ACardSystemSid} constants.
   *
   * In a POST request: the new list, which replaces the saved one. It may not be empty, and each card type must be
   * one that a business may accept: {@link ACardSystemSid::VISA}, {@link ACardSystemSid::MASTERCARD},
   * {@link ACardSystemSid::AMERICAN_EXPRESS} or {@link ACardSystemSid::DISCOVER}. `null` if it is not sent: the
   * list is kept.
   *
   * In the result: the saved list.
   *
   * @get result
   * @post post,result
   * @var int[]|null
   */
  public $a_card_system = null;

  /**
   * The card types that a business may accept, in the order of the Store Settings page, whether they are accepted or
   * not. The accepted card types are {@link StoreSettingModel::$a_card_system}.
   *
   * Each element: 
   *
   * <dl>
   *   <dt>int `id_card_system`</dt>
   *   <dd>The card type. One of {@link ACardSystemSid} constants.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The name of the card type, in the language of the user.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array[]
   */
  public $a_card_system_available = [];

  /**
   * The active locations of the business itself, in the order of the business. The locations of its franchisees are
   * not in this list: a business may apply a tax only to its own locations, and the page offers these.
   *
   * Read only.
   *
   * Each element: 
   *
   * <dl>
   *   <dt>string `k_location`</dt>
   *   <dd>The key of the location.
   * </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The name of the location.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array[]
   */
  public $a_location = [];

  /**
   * The standard payment methods that the business accepts. Each is one of {@link WlPayMethodSid} constants. The
   * custom payment methods of the business are not in this list.
   *
   * In a POST request: the new list, which replaces the saved one. A list with the payment from the account balance
   * ({@link WlPayMethodSid::ACCOUNT}) alone is refused. An empty list returns the business to the default payment
   * methods. `null` if it is not sent: the list is kept.
   *
   * In the result: the saved list, or the default payment methods if the business has not chosen any.
   *
   * @get result
   * @post post,result
   * @var int[]|null
   */
  public $a_pay_method = null;

  /**
   * The standard payment methods that the business may accept, in the order of the Store Settings page, whether they
   * are accepted or not. The custom payment methods of the business are not in this list; the accepted methods are
   * {@link StoreSettingModel::$a_pay_method}.
   *
   * Each element: 
   *
   * <dl>
   *   <dt>int `id_pay_method`</dt>
   *   <dd>The payment method. One of {@link WlPayMethodSid} constants.</dd>
   * 
   *   <dt>bool `is_editable`</dt>
   *   <dd>
   *     `true` if the payment method has settings of its own, such as the payment from the account balance;
   * `false` otherwise.
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The name of the payment method, in the language of the user.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array[]
   */
  public $a_pay_method_standard = [];

  /**
   * The sales taxes of the business, each with the locations where it applies.
   *
   * In a POST request: the new list, which replaces the saved one. A tax with a key is changed, a tax without a key
   * is created, and a saved tax that is not in the list is removed. The name of a tax is required and unique in the
   * list; a new or a changed name is 50 characters at most, while a saved longer name is accepted unchanged. The
   * value is from `0.001` to `1000`. The tax applies either to all the locations of the business or to a list of
   * its active locations. `null` if it is not sent: the taxes are kept. An empty list can not be sent by a form, so
   * all the taxes are removed by {@link StoreSettingModel::$is_tax_clear}.
   *
   * In the result: the saved taxes.
   *
   * Each element: 
   *
   * <dl>
   *   <dt>string[] `a_location`</dt>
   *   <dd>
   *     The keys of the locations where the tax applies. Empty, or not sent, when the tax applies to all the
   * locations. In a POST request a location must be an active location of the business, or one that the tax
   * already has.
   * 
   *   </dd>
   * 
   *   <dt>float `f_value`</dt>
   *   <dd>
   *     The value of the tax. Its meaning depends on `id_tax`: a percent of the price for a percent tax. In a POST
   * request a value sent as a string is 20 characters at most.
   *   </dd>
   * 
   *   <dt>int `id_tax`</dt>
   *   <dd>The type of the tax. One of {@link WlTaxSid} constants.</dd>
   * 
   *   <dt>bool `is_location_all`</dt>
   *   <dd>
   *     `true` if the tax applies to all the locations of the business, the locations added later included; then
   * `a_location` is empty. `false`, or not sent, if the tax applies to the locations of `a_location`.
   *   </dd>
   * 
   *   <dt>string `k_tax`</dt>
   *   <dd>
   *     The key of the tax. Not sent, or empty, in a POST request for a new tax.
   * 
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The name of the tax.</dd>
   * </dl>
   * @get result
   * @post post,result
   * @var array[]|null
   */
  public $a_tax = null;

  /**
   * The time zones that the batch report may be set to: the zones of the locale of the business, with the saved zone
   * of the batch report, as the Store Settings page lists them (`\AGeoTimezoneView`). All the zones where the locale
   * has none. Empty while the batch report is not available ({@link StoreSettingModel::$is_batch_available}).
   *
   * Each element: 
   *
   * Read only.
   *
   * <dl>
   *   <dt>string `k_timezone`</dt>
   *   <dd>
   *     Key of the time zone, the value of {@link StoreSettingModel::$k_timezone_batch_report}.
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The name of the time zone, for example `(GMT-05:00) Eastern Time - Toronto`.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array[]
   */
  public $a_timezone = [];

  /**
   * The preset tip percentages that are offered at checkout, for example `15.00`.
   *
   * In a POST request: the new list, which replaces the saved one while preset tips are on
   * ({@link StoreSettingModel::$is_tip_predefine}). Each percentage is a number from `0.01` to `100.00`, with at most
   * 2 decimal places; a percentage repeated in the list is saved once. While preset tips are off, the sent list is
   * ignored. `null` if it is not sent: the list is kept. An empty list can not be sent by a form, so the list is
   * cleared by {@link StoreSettingModel::$is_tip_clear}, or by turning the preset percentages off
   * ({@link StoreSettingModel::$is_tip_predefine} `false`).
   *
   * In the result: the saved list.
   *
   * @get result
   * @post post,result
   * @var string[]|null
   */
  public $a_tip_percent = null;

  /**
   * The cut-off time of the batch report: the time of the day, in seconds from midnight, after which the sales go into
   * the report of the next day. It is counted in the timezone {@link StoreSettingModel::$k_timezone_batch_report}.
   *
   * In a POST request: the new value, sent together with {@link StoreSettingModel::$k_timezone_batch_report}, never
   * alone. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved time; while the business has saved no time and no timezone, the one that the payment
   * processor of the business gives. `0` if there is none.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_time_batch_report = null;

  /**
   * The type of the surcharge of credit card payments: a fixed amount or a percent of the payment. One of
   * {@link WlCommissionTypeSid} constants.
   *
   * In a POST request: the new type. It must be sent together with {@link StoreSettingModel::$m_surcharge}. `null` if
   * it is not sent: the type is kept.
   *
   * In the result: the saved type.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_commission_type = null;

  /**
   * The type of the surcharge of ACH payments: a fixed amount or a percent of the payment. One of
   * {@link WlCommissionTypeSid} constants.
   *
   * In a POST request: the new type. It must be sent together with {@link StoreSettingModel::$m_surcharge_ach}. `null`
   * if it is not sent: the type is kept.
   *
   * In the result: the saved type.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_commission_type_ach = null;

  /**
   * The location that is selected by default for a staff member at checkout. One of {@link LocationDefaultSid}
   * constants.
   *
   * In a POST request: the new location. It is saved only while staff members must select a location at checkout
   * ({@link StoreSettingModel::$is_location_select}), and is ignored otherwise. `null` if it is not sent: the saved
   * location is kept, and no location is selected by default when staff members start to select one.
   *
   * In the result: the saved location. `null` while staff members do not select a location at checkout.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_location_default = null;

  /**
   * Whether a surcharge is added to credit card payments.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_apply_surcharge = null;

  /**
   * Whether a surcharge is added to ACH payments.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_apply_surcharge_ach = null;

  /**
   * Whether the commissions of the staff members chosen in the settings of a product or a purchase option apply
   * automatically when that item is sold.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_auto_product_commission = null;

  /**
   * Whether the batch report can be set for the business: `false` if the payment processor of any merchant of the
   * business does not batch its transactions. The settings of the batch report are shown only while it is `true`.
   *
   * @get result
   * @post result
   * @var bool
   */
  public $is_batch_available = false;

  /**
   * Whether clients must add a credit card to their profile to book services online.
   *
   * In a POST request: the new value. It is saved as `true` while clients must add a credit card to register
   * ({@link StoreSettingModel::$is_register_require_card}), whatever is sent. `null` if it is not sent: the value is
   * kept, and it is turned on when the rule of the registration is turned on.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_booking_require_card = null;

  /**
   * Whether clients may remove their saved payment methods from their profile.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_client_remove_method = null;

  /**
   * Whether staff members may apply commissions manually at checkout.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_commission = null;

  /**
   * Whether staff members may add a custom note to the receipt of a client at checkout.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_custom_receipt_note = null;

  /**
   * Whether staff members choose a discount code from a list of the discount codes of the business at checkout,
   * instead of typing it.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_discount_code_mode_select = null;

  /**
   * Whether clients may buy in the online store as a guest, without signing in or creating an account.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_guest_purchase = null;

  /**
   * Whether clients must select a location at checkout in the online store.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_location_client_select = null;

  /**
   * Whether the online store shows the purchase options of all the locations, not only of the location that the
   * client chose.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_location_regardless = null;

  /**
   * Whether staff members must select a location at checkout.
   *
   * In a POST request: the new value. While it is off, the location selected by default
   * ({@link StoreSettingModel::$id_location_default}) is not kept. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_location_select = null;

  /**
   * `true` to save the empty list of the standard payment methods, which returns the business to the default payment
   * methods.
   *
   * The same as an empty list of {@link StoreSettingModel::$a_pay_method}, which a form can not send. Must not be sent
   * together with a list of the payment methods that is not empty. `false` or `null` if it is not sent: the list is
   * saved by {@link StoreSettingModel::$a_pay_method}.
   *
   * @post post
   * @var bool|null
   */
  public $is_pay_method_clear = null;

  /**
   * Whether the products of the business can be set to track their usage: the products that clients buy are kept in
   * their profiles and counted down at every use, such as prepaid add-ons of a service.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_product_track = null;

  /**
   * Whether clients must add a credit card to their profile to register.
   *
   * In a POST request: the new value. While it is on, clients must add a credit card to book services too
   * ({@link StoreSettingModel::$is_booking_require_card}). `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_register_require_card = null;

  /**
   * Whether a new credit card or bank account of a client is saved to the profile of the client by default: the
   * initial state of the choice to save it in the payment form.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_save = null;

  /**
   * Whether clients choose whether their credit card or bank account is saved when they pay online. While it is off,
   * the payment method is always saved.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_save_optional = null;

  /**
   * Whether the batch numbers of the payment processor are used in the All Sales Report and the Batch Reconciliation
   * Report instead of the batch numbers of WellnessLiving.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_sync_batch_number = null;

  /**
   * `true` to remove all the sales taxes of the business.
   *
   * The same as an empty list of {@link StoreSettingModel::$a_tax}, which a form can not send. Must not be sent
   * together with a list of the taxes that is not empty. `false` or `null` if it is not sent: the taxes are saved by
   * {@link StoreSettingModel::$a_tax}.
   *
   * @post post
   * @var bool|null
   */
  public $is_tax_clear = null;

  /**
   * Whether the sales taxes apply to products by default.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `true` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_tax_product = null;

  /**
   * Whether the sales taxes apply to purchase options by default.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_tax_promotion = null;

  /**
   * Whether the sales taxes apply to services by default.
   *
   * In a POST request: the new value. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value, `false` if the business has never saved it.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_tax_visit = null;

  /**
   * Whether the business accepts tips at checkout.
   *
   * In a POST request: the new value. While tips are off, {@link StoreSettingModel::$is_tip_no},
   * {@link StoreSettingModel::$is_tip_predefine} and {@link StoreSettingModel::$is_tip_sign} are saved as `false`.
   * `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_tip = null;

  /**
   * `true` to remove all the preset tip percentages of the business, while the preset percentages stay on.
   *
   * The same as an empty list of {@link StoreSettingModel::$a_tip_percent}, which a form can not send. Must not be sent
   * together with a list of the percentages that is not empty. `false` or `null` if it is not sent: the list is saved
   * by {@link StoreSettingModel::$a_tip_percent}.
   *
   * @post post
   * @var bool|null
   */
  public $is_tip_clear = null;

  /**
   * Whether the "No tip" option is offered at checkout.
   *
   * In a POST request: the new value. It is saved as `false` while tips are off ({@link StoreSettingModel::$is_tip}).
   * `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_tip_no = null;

  /**
   * Whether the preset tip percentages ({@link StoreSettingModel::$a_tip_percent}) are offered at checkout.
   *
   * In a POST request: the new value. When `false` is sent, the list of the preset tip percentages is cleared. It is
   * saved as `false` while tips are off ({@link StoreSettingModel::$is_tip}), and the list is then kept. `null` if it
   * is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_tip_predefine = null;

  /**
   * Whether the client must sign after selecting a tip.
   *
   * In a POST request: the new value. It is saved as `false` while tips are off ({@link StoreSettingModel::$is_tip}).
   * `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_tip_sign = null;

  /**
   * Key of the business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the timezone in which the cut-off time of the batch report is counted.
   *
   * In a POST request: the new value, sent together with {@link StoreSettingModel::$i_time_batch_report}, never alone.
   * `null` if it is not sent: the value is kept.
   *
   * In the result: the saved timezone; while the business has saved no time and no timezone, the one that the payment
   * processor of the business or the timezone of the business gives. Empty if there is none.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $k_timezone_batch_report = null;

  /**
   * The surcharge of credit card payments: the amount for the type {@link WlCommissionTypeSid::FLAT}, or the
   * percent for the type {@link WlCommissionTypeSid::PERCENT}, for example `2.50`.
   *
   * In a POST request: the new amount or percent, a number of `0` or more with at most 2 decimal places; a percent
   * may not be over `100.00`. Sent without {@link StoreSettingModel::$id_commission_type}, it is taken by the saved
   * type. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $m_surcharge = null;

  /**
   * The surcharge of ACH payments: the amount for the type {@link WlCommissionTypeSid::FLAT}, or the percent for
   * the type {@link WlCommissionTypeSid::PERCENT}, for example `2.50`.
   *
   * In a POST request: the new amount or percent, a number of `0` or more with at most 2 decimal places; a percent
   * may not be over `100.00`. Sent without {@link StoreSettingModel::$id_commission_type_ach}, it is taken by the
   * saved type. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $m_surcharge_ach = null;

  /**
   * The text that is shown at the bottom of every receipt of a client, in the current language.
   *
   * In a POST request: the new text, at most 2000 characters. `null` if it is not sent: the text is kept. An empty
   * text is saved as it is.
   *
   * In the result: the saved text; the default one ("Thanks for visiting" and the title of the business) while the
   * saved text is empty.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $s_receipt = null;

  /**
   * The name of the currency of the business, for example `Canadian dollars`.
   *
   * Read only: the currency follows the country of the business, set in its general information.
   *
   * @get result
   * @post result
   * @var string
   */
  public $text_currency = '';

  /**
   * The sign of the currency of the business, for example `$`: the sign of a fixed surcharge.
   *
   * Read only, as {@link StoreSettingModel::$text_currency}.
   *
   * @get result
   * @post result
   * @var string
   */
  public $text_currency_sign = '';

  /**
   * The current date and time in the timezone of the batch report, in the format of the locale of the business, with
   * the abbreviation of the timezone. Empty if the business has no such timezone.
   *
   * @get result
   * @post result
   * @var string
   */
  public $text_date_current = '';

  /**
   * The URL of the page of the discount codes of the business, where the codes listed at staff checkout are managed.
   *
   * Empty if the current user may not manage the discount codes.
   *
   * @get result
   * @post result
   * @var string
   */
  public $url_discount_code = '';

  /**
   * The URL of the page of the fields of the client profile, where the fields that a guest fills in are set.
   *
   * Empty if the current user may not edit the fields of the client profile.
   *
   * @get result
   * @post result
   * @var string
   */
  public $url_field = '';

  /**
   * The URL of the list of the products of the business, where the tracking of the usage of a product is set.
   *
   * Empty if the current user may not open the list of the products, or the business is in the bank mode.
   *
   * @get result
   * @post result
   * @var string
   */
  public $url_product = '';

  /**
   * The URL of the list of the staff members of the business, where the commission rates of a staff member are set.
   *
   * Empty if the current user may not open the list of the staff members.
   *
   * @get result
   * @post result
   * @var string
   */
  public $url_staff = '';
}

?>