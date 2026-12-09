<?php

namespace WellnessLiving\Wl\Discount\Code\Edit;

use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Purchase\Item\WlPurchaseItemSid;
use WellnessLiving\Wl\WlDurationTypeSid;

/**
 * API point for read, create and edit existing discount code.
 *
 * @method WlModelRequest get() Gets information about discount.  Used to load the discount code editor form. Returns the full configuration of an existing discount code so the staff member can review or modify it: value, date range, usage limit, which items it applies to, client type restrictions, and whether it is currently active.
 * @method WlModelRequest post() Saves information about discount code or create new.  Used to create a new discount code or update an existing one from the backend editor. Pass no discount code key to create; pass an existing key to update. Returns the key of the saved code.  An update keeps the stored value of each field that is not sent, and a create gives such a field the default of a new discount code. Two groups of fields go together on an update. When {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$id_duration_type} is not sent, the stored type is kept together with the stored {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$dl_end}, {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$i_duration} and {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$id_duration} that are not sent; when it is sent, the duration and the period that are not sent are `0` and the end date that is not sent is empty. When {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$is_login_type} is not sent, the stored {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$a_login_type} and {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$a_member_group} that are not sent are kept, and the limit by the client types and groups is on when either list is not empty; when it is sent, a list that is not sent is empty. When {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$s_component} is not sent, the stored {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$a_service_bundle} is kept if it is not sent; when it is sent, the bundles that are not sent are empty.  Refused: {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$id_duration_type} {@link \RsDurationTypeSid::PERIOD} without {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$i_duration} or {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$id_duration}; an update that changes {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$is_percent} without {@link \Wl\Discount\Code\Edit\DiscountCodeEditApi::$f_value}.
 * @method WlModelRequest put() Duplicates an existing discount code.  Used in the backend when a staff member wants to create a similar discount code without re-entering all settings manually. Creates an exact copy with a new unique code string.
 */
class DiscountCodeEditModel extends WlModelAbstract
{
  /**
   * List of components that are affected by this discount code.
   * Each element is an array containing:
   *
   * <dl>
   *   <dt>int `id_purchase_item`</dt>
   *   <dd>Type ID of the purchase item. One of {@link WlPurchaseItemSid} constants.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>
   *     Primary key of the component.
   * <p>Special Notes:</p>
   * <ul>
   *   <li>Zero means that all elements of this type are available.</li>
   *   <li>
   *     For `id_purchase_item`={@link WlPurchaseItemSid::CLASS_PERIOD} it's class key.
   *     
   *   </li>
   * </ul>
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the component.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_component = [];

  /**
   * List of client types.
   *
   * `null` on an edit keeps the stored client types when {@link DiscountCodeEditModel::$is_login_type} is not sent
   * either, and clears them when it is sent. `null` on a create gives no client types.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_login_type = null;

  /**
   * List of client groups.
   *
   * `null` on an edit keeps the stored client groups when {@link DiscountCodeEditModel::$is_login_type} is not sent
   * either, and clears them when it is sent. `null` on a create gives no client groups.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_member_group = null;

  /**
   * Expiration date. `null` if discount code is never expires.
   *
   * When the date is not sent on an edit, the stored date is kept if
   * {@link DiscountCodeEditModel::$id_duration_type} is not sent either, and the date is empty otherwise. A create
   * without the date gives an empty date.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $dl_end = null;

  /**
   * Activation date.
   *
   * `null` on an edit keeps the stored date. `null` on a create leaves the date empty, which is refused.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $dl_start = null;

  /**
   * Value of the percentage or fixed discount.
   *
   * `null` on an edit keeps the stored value, and is refused when {@link DiscountCodeEditModel::$is_percent} changes
   * the kind of the discount. `null` on a create is `0.00`, which is refused.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $f_value = null;

  /**
   * Count of calendar periods from `id_duration` before expiration.
   *
   * Required when {@link DiscountCodeEditModel::$id_duration_type} is {@link WlDurationTypeSid::PERIOD}: `null` with
   * that type is refused. `null` on an edit keeps the stored count when
   * {@link DiscountCodeEditModel::$id_duration_type} is not sent either, and is `0` otherwise. `null` on a create is
   * `0`.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $i_duration = null;

  /**
   * Maximum count of usage. Zero means unlimited usage.
   *
   * `null` on an edit keeps the stored count. `null` on a create is `0`.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $i_limit = null;

  /**
   * Calendar periods for discount code duration from {@link ADurationSid}. Zero if discount code is never expires.
   *
   * Required when `id_duration_type` is the type of a duration of calendar periods: `null` with that type is
   * refused. `null` on an edit keeps the stored period when `id_duration_type` is not sent either, and is `0`
   * otherwise. `null` on a create is `0`.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_duration = null;

  /**
   * Type of the discount code duration from {@link WlDurationTypeSid}.
   *
   * `null` on an edit keeps the stored type, and with it the stored `dl_end`, `i_duration` and `id_duration` that
   * are not sent. `null` on a create is `0`.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_duration_type = null;

  /**
   * `true` means discount code is active.
   * `false` means discount code is inactive.
   *
   * `null` on an edit keeps the stored value. `null` on a create is `false`.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_active = null;

  /**
   * `true` means membership will auto-renew at discounted rate.
   * `false` means membership will auto-renew at full rate.
   *
   * `null` on an edit keeps the stored value. `null` on a create is `false`.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_auto_renew = null;

  /**
   * `true` means discount code can reduce price of the gift cards.
   * `false` means discount code cannot reduce price of the gift cards.
   *
   * If {@link DiscountCodeEditModel::$is_purchase_all} is `true` this fields does not matter.
   *
   * `null` on an edit keeps the stored value. `null` on a create is `false`.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_coupon = null;

  /**
   * `true` means discount code can be applied to first membership payment only.
   * `false` means discount code can be applied to all membership payments.
   *
   * `null` on an edit keeps the stored value. `null` on a create is `false`.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_first_payment = null;

  /**
   * `true` means that only selected client types or groups can use this discount code.
   * `false` means that all client types and groups can use this discount code.
   *
   * `null` on an edit is `true` when {@link DiscountCodeEditModel::$a_login_type} or
   * {@link DiscountCodeEditModel::$a_member_group} is not empty, each list being the stored one when it is not sent,
   * and `false` otherwise. `null` on a create is `false`.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_login_type = null;

  /**
   * `true` if clients can use this discount code in online store,
   * `false` if discount code can be used only in point of sale.
   *
   * `null` on an edit keeps the stored value. `null` on a create is `false`.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_online = null;

  /**
   * `true` means discount value is percent from the purchase amount.
   * `false` means discount value is fixed sum from the purchase amount.
   *
   * `null` on an edit keeps the stored kind. An edit that changes the kind without
   * {@link DiscountCodeEditModel::$f_value} is refused. `null` on a create is `false`.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_percent = null;

  /**
   * `true` means discount can be applied to all products and purchase options.
   * `false` means discount can be applied only to the selected product and purchase options.
   *
   * `null` on an edit keeps the stored value. `null` on a create is `false`.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_purchase_all = null;

  /**
   * Business key.
   *
   * @get get
   * @post get
   * @put get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the discount code. Empty, if this is creation of a new code.
   *
   * @get get
   * @post get,result
   * @put get,result
   * @var string
   */
  public $k_discount_code = '';

  /**
   * List of product and purchase options that are effected with this discount code.
   * Each element has the next format: `id_purchase_item`:`k_id`, where `id_purchase_item` -
   * one of {@link WlPurchaseItemSid}, `k_id` is key of certain purchase item.
   *
   * `null` on an edit keeps the stored components. `null` on a create gives no components.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $s_component = null;

  /**
   * Discount code that can be used during purchase.
   *
   * `null` on an edit keeps the stored code. `null` on a create leaves the code empty, which is refused.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_code = null;

  /**
   * Description of the discount code.
   *
   * `null` on an edit keeps the stored description. `null` on a create gives an empty description.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_description = null;

  /**
   * Name of the discount code.
   *
   * `null` on an edit keeps the stored name. `null` on a create leaves the name empty, which is refused.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_title = null;
}

?>