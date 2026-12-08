<?php

namespace WellnessLiving\Thoth\WlPay\Method\Edit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlPayMethodSid;

/**
 * Reads, adds, changes and deletes the custom payment methods of a business, and changes the options of the payment
 * from the account balance.
 *
 * Each change applies at once and is written to the log of the store settings.
 *
 * @method WlModelRequest delete() Deletes a custom payment method of the business.  The method is deleted at once, and the deletion is written to the log of the store settings. A method that any payment was ever recorded with can not be deleted: it can be turned off instead.
 * @method WlModelRequest get() Returns the custom payment methods of the business and the options of the payment from the account balance.  Returns each custom method with its name, the standard method that it works like, whether it is turned on, whether clients may pay with it online and go into a negative balance with it, and whether it may be deleted.
 * @method WlModelRequest post() Adds a custom payment method, or changes one, or changes the options of the payment from the account balance.  A new method is added when {@link \Thoth\WlPay\Method\Edit\MethodEditApi::$k_pay_method} is `''`: then its name and the standard method that it works like are required, and it is turned on. For an existing method every field that is not sent keeps its saved value; the standard method that it works like can not be changed. With {@link \Thoth\WlPay\Method\Edit\MethodEditApi::$is_account_balance} the options of the account balance are changed. With {@link \Thoth\WlPay\Method\Edit\MethodEditApi::$a_pay_method_active} and {@link \Thoth\WlPay\Method\Edit\MethodEditApi::$a_pay_method_inactive} the methods of the lists are turned on and off, which the button Save changes of the page does. The change applies at once and is written to the log of the store settings. The key of the saved method is returned in {@link \Thoth\WlPay\Method\Edit\MethodEditApi::$k_pay_method_save}; it is `''` when the lists are saved.
 */
class MethodEditModel extends WlModelAbstract
{
  /**
   * The options of the payment from the account balance.
   *
   * The structure: 
   *
   * <dl>
   *   <dt>bool `is_account_negative`</dt>
   *   <dd>
   *     Whether clients may go into a negative account balance when they pay online. Always `false` while
   * `is_client` is `false`.
   *   </dd>
   * 
   *   <dt>bool `is_client`</dt>
   *   <dd>Whether clients may pay from their account balance in the online store.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_account = [];

  /**
   * The custom payment methods of the business, in the order of their creation.
   *
   * Each element: 
   *
   * <dl>
   *   <dt>bool `can_remove`</dt>
   *   <dd>Whether the method may be deleted: `false` if any payment was ever recorded with it.</dd>
   * 
   *   <dt>int `id_pay_method`</dt>
   *   <dd>The standard payment method that this one works like. One of {@link WlPayMethodSid} constants.</dd>
   * 
   *   <dt>bool `is_account_negative`</dt>
   *   <dd>
   *     Whether clients may go into a negative account balance with this method. Always `false` while `is_client`
   * is `false`.
   *   </dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>Whether the method is turned on.</dd>
   * 
   *   <dt>bool `is_client`</dt>
   *   <dd>Whether clients may pay with this method in the online store.</dd>
   * 
   *   <dt>string `k_pay_method`</dt>
   *   <dd>The key of the method.
   * </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The name of the method.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_method = [];

  /**
   * The keys of the custom payment methods of the business to turn on.
   *
   * Sent together with {@link MethodEditModel::$a_pay_method_inactive} by the button Save changes of the page: the
   * methods of both lists get the state of their list, the other methods are not changed. Then no other field of the
   * request may be sent. `null` or an empty list if no method is turned on.
   *
   * @post post
   * @var string[]|null
   */
  public $a_pay_method_active = null;

  /**
   * The keys of the custom payment methods of the business to turn off.
   *
   * Sent together with {@link MethodEditModel::$a_pay_method_active}: see there. `null` or an empty list if no method is
   * turned off.
   *
   * @post post
   * @var string[]|null
   */
  public $a_pay_method_inactive = null;

  /**
   * The standard payment method that a new custom method works like. One of {@link WlPayMethodSid} constants.
   *
   * Required for a new method. Must not be sent for an existing method or for the account balance: it can not be
   * changed.
   *
   * @post post
   * @var int|null
   */
  public $id_pay_method = null;

  /**
   * `true` to change the options of the payment from the account balance instead of a custom payment method.
   *
   * Then {@link MethodEditModel::$id_pay_method}, {@link MethodEditModel::$k_pay_method} and
   * {@link MethodEditModel::$text_title} must not be sent.
   *
   * @post post
   * @var bool|null
   */
  public $is_account_balance = null;

  /**
   * Whether clients may go into a negative account balance with the method.
   *
   * Saved as `false` while clients may not pay with the method in the online store. `null` if it is not sent: the
   * saved value is kept, `false` for a new method.
   *
   * @post post
   * @var bool|null
   */
  public $is_account_negative = null;

  /**
   * Whether clients may pay with the method in the online store.
   *
   * Always saved as `false` for a method that works like a card reader or a coupon. `null` if it is not sent: the
   * saved value is kept, `false` for a new method.
   *
   * @post post
   * @var bool|null
   */
  public $is_client = null;

  /**
   * The key of the business.
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the custom payment method to change or to delete.
   *
   * `''` in a POST request to add a new method.
   *
   * @delete get
   * @post get
   * @var string
   */
  public $k_pay_method = '';

  /**
   * The key of the saved custom payment method: the key of the new method when a method is added.
   *
   * @post result
   * @var string
   */
  public $k_pay_method_save = '';

  /**
   * The name of the custom payment method.
   *
   * Required for a new method. Unique among the custom methods of the business, the letter case ignored. A new or a
   * changed name is 50 characters at most; a saved longer name is accepted unchanged. `null` if it is not sent: the
   * saved name is kept.
   *
   * @post post
   * @var string|null
   */
  public $text_title = null;
}

?>