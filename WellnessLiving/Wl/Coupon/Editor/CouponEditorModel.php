<?php

namespace WellnessLiving\Wl\Coupon\Editor;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Coupon\Edit\ActivationSid;
use WellnessLiving\Wl\Coupon\Edit\DurationTypeSid;
use WellnessLiving\Wl\Coupon\WlTypeSid;
use WellnessLiving\Wl\Purchase\Item\WlPurchaseItemSid;

/**
 * Creates and edits a Gift Card of a business with its amounts or its items.
 *
 * GET returns the settings of a saved Gift Card, or the settings that a new Gift Card of the given type starts with.
 * POST creates a Gift Card of any type or changes a saved one. A setting that is not sent keeps its saved value (for a
 * new Gift Card, the value that GET returns for it), and a list that is sent replaces the saved list. A setting that
 * the Gift Card does not have by its type or by its other settings is refused when it is sent.
 *
 * @method WlModelRequest get() Returns the settings of a Gift Card.  For a saved Gift Card returns its settings, for a new Gift Card of the given type the settings that it starts with: it is sold from the moment of the sale and never expires, it is active and sold online, it has no texts, no amounts and no items, and a Gift Card of the type {@link \Wl\Coupon\TypeSid::AMOUNT} lets the client enter an amount. A setting that the Gift Card does not have is `null`.
 * @method WlModelRequest post() Creates or changes a Gift Card.  Creates a Gift Card of the given type when no Gift Card is given, changes the given Gift Card otherwise, and returns the key of the saved Gift Card. A setting that is not sent keeps its saved value (for a new Gift Card, the value that GET returns for it), and a list that is sent replaces the saved list. A setting that the Gift Card does not have by its type, its activation or its way to expire is refused when it is sent.
 */
class CouponEditorModel extends WlModelAbstract
{
  /**
   * The amounts that a client chooses from when buying the Gift Card, in the currency of the business, for example
   * `25.00`.
   *
   * Only a Gift Card of the type {@link WlTypeSid::AMOUNT} has amounts: `null` in the result for the other types, and
   * refused when sent for them.
   *
   * `null` if it is not sent: the saved amounts are kept.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_amount = null;

  /**
   * The items included in the Gift Card. Each item has the following structure: 
   *
   * Only a Gift Card of the type {@link WlTypeSid::COMPONENT} has items: `null` in the result for the other types, and
   * refused when sent for them.
   *
   * `null` if it is not sent: the saved items are kept.
   *
   * <dl>
   *   <dt>string `f_discount`</dt>
   *   <dd>
   *     The discount for the item: an amount in the currency of the business, or percents when `is_percent` is
   * `true`.
   *   </dd>
   * 
   *   <dt>int `i_quantity`</dt>
   *   <dd>How many of the item the Gift Card includes.</dd>
   * 
   *   <dt>int `id_purchase_item`</dt>
   *   <dd>
   *     The kind of the item. One of {@link WlPurchaseItemSid} constants: an event
   * ({@link WlPurchaseItemSid::ENROLLMENT}), a product ({@link WlPurchaseItemSid::PRODUCT}) or a purchase
   * option ({@link WlPurchaseItemSid::PROMOTION}).
   *   </dd>
   * 
   *   <dt>bool `is_percent`</dt>
   *   <dd>`true` if `f_discount` is in percents, `false` if it is an amount.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>
   *     The key of the item: the key of the event, of the option of the product, or of the purchase option.
   * 
   *   </dd>
   * </dl>
   * @get result
   * @post post
   * @var array[]|null
   */
  public $a_component = null;

  /**
   * Keys of the franchise regions where the Gift Card is sold.
   *
   * Only a Gift Card of a franchise has regions: `null` in the result when the regions are not available for the
   * Gift Card. A franchisee may not change them: a list that differs from the saved one is refused then.
   *
   * `null` if it is not sent: the saved regions are kept.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_franchise_region = null;

  /**
   * Keys of the login types that may buy the Gift Card. An empty list if any login type may buy it.
   *
   * `null` if it is not sent: the saved list is kept.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_login_type = null;

  /**
   * Keys of the client groups that may buy the Gift Card. An empty list if any client may buy it.
   *
   * `null` if it is not sent: the saved list is kept.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_member_group = null;

  /**
   * Keys of the store categories where the Gift Card is shown.
   *
   * A Gift Card of the type {@link WlTypeSid::QUICK} has no categories: `null` in the result for it, and refused when
   * sent for it.
   *
   * `null` if it is not sent: the saved list is kept.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_shop_category = null;

  /**
   * The revenue categories of the Gift Card. Each of them has the following structure: 
   *
   * `null` if it is not sent: the saved list is kept.
   *
   * <dl>
   *   <dt>bool `is_primary`</dt>
   *   <dd>`true` if this is the primary revenue category of the Gift Card. At most one of them is primary.</dd>
   * 
   *   <dt>string `k_tag`</dt>
   *   <dd>Key of the revenue category. </dd>
   * </dl>
   * @get result
   * @post post
   * @var array[]|null
   */
  public $a_tag = null;

  /**
   * The local date when the Gift Card expires, for example `2027-12-31`.
   *
   * Only a Gift Card that expires on a date ({@link DurationTypeSid::DATE}) has it: `null` in the result for the
   * other ways to expire, and refused when sent for them.
   *
   * `null` if it is not sent: the saved date is kept.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $dl_expire = null;

  /**
   * The local date when the Gift Card starts, for example `2027-01-01`.
   *
   * Only a Gift Card that starts on a fixed date ({@link ActivationSid::FIXED}) has it: `null` in the result for the
   * other activations, and refused when sent for them. Such a Gift Card needs the date: when
   * {@link CouponEditorModel::$id_activation} or this date is sent, the Gift Card without the date is refused.
   *
   * `null` if it is not sent: the saved date is kept.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $dl_start = null;

  /**
   * The number of the periods of {@link CouponEditorModel::$id_duration} that the Gift Card lasts, when it expires
   * after a period ({@link DurationTypeSid::PERIOD}). At most 10 years: 3650 days, 520 weeks or 120 months.
   *
   * `null` if it is not sent: the saved number is kept.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $i_duration = null;

  /**
   * How the Gift Card starts: when it is sold ({@link ActivationSid::SALE}) or on a fixed date
   * ({@link ActivationSid::FIXED}). Another activation that the Gift Card already has is kept, but cannot be chosen
   * here.
   *
   * `null` if it is not sent: the saved activation is kept.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_activation = null;

  /**
   * The period of {@link CouponEditorModel::$i_duration}.
   *
   * `null` if it is not sent: the saved period is kept.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_duration = null;

  /**
   * How the Gift Card expires: never, on a date or after a period.
   *
   * `null` if it is not sent: the saved way is kept.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_duration_type = null;

  /**
   * Who may buy the Gift Card.
   *
   * `null` if it is not sent: the saved restriction is kept.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_restriction = null;

  /**
   * The type of the Gift Card.
   *
   * Required to create a Gift Card. For a saved Gift Card it may be omitted; a type that differs from the saved one
   * is refused. The result is always the type of the Gift Card.
   *
   * @get get,result
   * @post get
   * @var int|null
   */
  public $id_type = null;

  /**
   * `true` if the Gift Card is active and may be sold, `false` if it may not be sold.
   *
   * `null` if it is not sent: the saved value is kept.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_active = null;

  /**
   * `true` if a client may enter an amount of their own when buying the Gift Card, `false` if the client chooses
   * one of {@link CouponEditorModel::$a_amount}.
   *
   * Only a Gift Card of the type {@link WlTypeSid::AMOUNT} has it: `null` in the result for the other types, and
   * refused when sent for them.
   *
   * `null` if it is not sent: the saved value is kept.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_custom = null;

  /**
   * `true` if clients may buy the Gift Card online, `false` if only the staff may sell it.
   *
   * `null` if it is not sent: the saved value is kept.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_online_sell = null;

  /**
   * Key of the business of the Gift Card. 
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the Gift Card to show or to change. 
   *
   * `null` for a new Gift Card.
   *
   * @get get
   * @post get
   * @var string|null
   */
  public $k_coupon = null;

  /**
   * Key of the saved Gift Card: of the new one, or the same as {@link CouponEditorModel::$k_coupon}.
   *
   * @post result
   * @var string
   */
  public $k_coupon_save = '';

  /**
   * The title of the Gift Card, at most 1024 characters. It must not be empty.
   *
   * `null` if it is not sent: the saved title is kept.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_title = null;

  /**
   * The advertisement of the Gift Card in HTML, at most 2048 characters.
   *
   * It is saved and returned as it is sent, without cleaning: a client cleans it before it shows it.
   *
   * `null` if it is not sent: the saved advertisement is kept.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $xml_advertisement = null;

  /**
   * The description of the Gift Card in HTML, at most 65535 bytes.
   *
   * It is saved and returned as it is sent, without cleaning: a client cleans it before it shows it.
   *
   * `null` if it is not sent: the saved description is kept.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $xml_description = null;
}

?>