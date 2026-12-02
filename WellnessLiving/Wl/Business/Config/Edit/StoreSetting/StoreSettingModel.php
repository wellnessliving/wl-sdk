<?php

namespace WellnessLiving\Wl\Business\Config\Edit\StoreSetting;

use WellnessLiving\Core\a\ACardSystemSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlCommissionTypeSid;
use WellnessLiving\Wl\WlPayMethodSid;

/**
 * Reads and saves the payment settings of the store of a business: the accepted standard payment methods, the accepted
 * card types, the tips, and the surcharges of credit card and ACH payments.
 *
 * @method WlModelRequest get() Returns the payment settings of the store of a business.  Returns the accepted standard payment methods, the accepted card types, the settings of the tips with the preset tip percentages, and the surcharges of credit card and ACH payments. A business that has not chosen its payment methods gets the default ones.
 * @method WlModelRequest post() Saves the payment settings of the store of a business.  Saves only the fields that are sent: a field that is not sent keeps its value. Nothing is saved if any of the sent fields is invalid. A sent list replaces the saved one. The change is written to the log of the store settings. Returns the saved settings, as the GET request does.
 */
class StoreSettingModel extends WlModelAbstract
{
  /**
   * The card types that the business accepts. Each is one of {@link ACardSystemSid} constants.
   *
   * In a POST request: the new list, which replaces the saved one. It may not be empty, and each card type must be
   * one that a business may accept. `null` if it is not sent: the list is kept.
   *
   * In the result: the saved list.
   *
   * @get result
   * @post post,result
   * @var int[]|null
   */
  public $a_card_system = null;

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
   * The preset tip percentages that are offered at checkout, for example `15.00`.
   *
   * In a POST request: the new list, which replaces the saved one while preset tips are on
   * ({@link StoreSettingModel::$is_tip_predefine}). Each percentage is a number above `0` and at most `1000000.00`,
   * with at most 2 decimal places; a percentage repeated in the list is saved once. While preset tips are off, the
   * list is cleared and the sent one is ignored. `null` if it is not sent: the list is kept.
   *
   * In the result: the saved list.
   *
   * @get result
   * @post post,result
   * @var string[]|null
   */
  public $a_tip_percent = null;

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
   * In a POST request: the new value. When it is `false`, the list of the preset tip percentages is cleared. It is
   * saved as `false` while tips are off ({@link StoreSettingModel::$is_tip}). `null` if it is not sent: the value is
   * kept.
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
}

?>