<?php

namespace WellnessLiving\Wl\Coupon\CouponList;

use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Coupon\Edit\ActivationSid;
use WellnessLiving\Wl\Coupon\Edit\DurationTypeSid;
use WellnessLiving\Wl\Coupon\PurchaseRestrictionSid;
use WellnessLiving\Wl\Coupon\WlTypeSid;
use WellnessLiving\Wl\Purchase\Item\WlPurchaseItemSid;

/**
 * Retrieves a list of gift cards.
 *
 * @method WlModelRequest get() Gets list of coupons.  Used to populate the gift card picker in the store and booking flows. Returns all gift card types offered by the business. In franchise mode, gift cards from all franchise locations are included. With `is_setup`, also returns the setup of each gift card and the gift card images of the business, as the Gift Cards page of the backend shows them.
 */
class ListModel extends WlModelAbstract
{
  /**
   * A list of gift cards. The keys in brackets are returned only when {@link ListModel::$is_setup} is `true`: they
   * are the setup of the gift card. Every element has the following keys:
   *
   * <dl>
   *   <dt>array[] `a_amount`</dt>
   *   <dd>
   *     The amounts that a client chooses from when buying a gift card of the type
   * {@link WlTypeSid::AMOUNT}, sorted by the amount, the smallest first. An empty list when the gift
   * card has no amounts. Every element has the following keys:
   *     <dl>
   *       <dt>string `k_coupon_amount`</dt>
   *       <dd>The key of the amount. </dd>
   * 
   *       <dt>string `m_amount`</dt>
   *       <dd>The amount.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_component`</dt>
   *   <dd>
   *     The items included in a gift card of the type {@link WlTypeSid::COMPONENT}: the classes and events
   * first, then the products, then the purchase options. An empty list for a gift card of another type.
   * Every element has the following keys:
   *     <dl>
   *       <dt>string `f_discount`</dt>
   *       <dd>The discount on the item: a percent when `is_percent` is `true`, an amount of money otherwise.</dd>
   * 
   *       <dt>int `i_quantity`</dt>
   *       <dd>The quantity of the item in the gift card.</dd>
   * 
   *       <dt>int `id_purchase_item`</dt>
   *       <dd>The type of the item. One of {@link WlPurchaseItemSid} constants.</dd>
   * 
   *       <dt>bool `is_percent`</dt>
   *       <dd>`true` if `f_discount` is a percent, `false` if it is an amount of money.</dd>
   * 
   *       <dt>string `k_id`</dt>
   *       <dd>
   *         The key of the item: of the class or the event, of the product option, or of the purchase option,
   * depending on `id_purchase_item`.
   * 
   *       </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the item, as the store shows it.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_login_type`</dt>
   *   <dd>
   *     The keys of the client types that may buy the gift card when `id_restriction` is
   * {@link PurchaseRestrictionSid::TYPE}. 
   *   </dd>
   * 
   *   <dt>string[] `a_member_group`</dt>
   *   <dd>
   *     The keys of the client groups that may buy the gift card when `id_restriction` is
   * {@link PurchaseRestrictionSid::TYPE}.
   * 
   *   </dd>
   * 
   *   <dt>string[] `a_shop_category`</dt>
   *   <dd>
   *     The keys of the store categories of the gift card. 
   *   </dd>
   * 
   *   <dt>string|null `dl_expire`</dt>
   *   <dd>The local date when the gift card expires. `null` if the date is not set.</dd>
   * 
   *   <dt>string|null `dl_start`</dt>
   *   <dd>The local date when the gift card starts. `null` if the date is not set.</dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>The number of the periods of `id_duration` during which the gift card is active.</dd>
   * 
   *   <dt>int `id_activation`</dt>
   *   <dd>How the start date of the gift card is set. One of {@link ActivationSid} constants.</dd>
   * 
   *   <dt>int `id_duration`</dt>
   *   <dd>The period of `i_duration`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_duration_type`</dt>
   *   <dd>How the duration of the gift card is set. One of {@link DurationTypeSid} constants.</dd>
   * 
   *   <dt>int `id_restriction`</dt>
   *   <dd>Who may buy the gift card. One of {@link PurchaseRestrictionSid} constants.</dd>
   * 
   *   <dt>int `id_type`</dt>
   *   <dd>The type of coupon. One of {@link WlTypeSid} constants.</dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>`true` if the gift card is active, `false` if it is disabled.</dd>
   * 
   *   <dt>bool `is_custom`</dt>
   *   <dd>
   *     `true` if a client may enter a custom amount for the gift card, `false` if the amount is chosen from
   * `a_amount`.
   *   </dd>
   * 
   *   <dt>bool `is_online_sell`</dt>
   *   <dd>`true` if clients may buy the gift card online, `false` if only staff members sell it.</dd>
   * 
   *   <dt>string `k_business`</dt>
   *   <dd>The key of the business of the gift card. </dd>
   * 
   *   <dt>string `k_coupon`</dt>
   *   <dd>The gift card key.</dd>
   * 
   *   <dt>string `m_price`</dt>
   *   <dd>The price of the gift card.</dd>
   * 
   *   <dt>string `text_advertisement`</dt>
   *   <dd>The message to the recipient of the gift card. An empty string if it is not set.</dd>
   * 
   *   <dt>string `text_description`</dt>
   *   <dd>The description of the gift card. An empty string if it is not set.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The title of the gift card.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_coupon;

  /**
   * The gift card images of the business. They belong to the business, not to one gift card: they are the
   * original images, in the order in which the Gift Cards page of the business shows them. An empty list when
   * {@link ListModel::$is_setup} is `false`. Every element has the following keys:
   *
   * <dl>
   *   <dt>int `i_height`</dt>
   *   <dd>The height of the original image, in pixels.</dd>
   * 
   *   <dt>int `i_width`</dt>
   *   <dd>The width of the original image, in pixels.</dd>
   * 
   *   <dt>string `url_view`</dt>
   *   <dd>The URL of the original image.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_image = [];

  /**
   * Whether to return franchisee-created coupons (if business is franchisor).
   * `true` to include franchisee-created coupons.
   *
   * @get get
   * @var bool
   */
  public $is_franchise = false;

  /**
   * `true` to get only gift cards available for current user; `false` to get all gift cards.
   *
   * @get get
   * @var bool
   */
  public $is_frontend = false;

  /**
   * A flag to include disabled items in the query result
   *
   * @get get
   * @var bool
   */
  public $is_inactive_include = false;

  /**
   * `true` to add the setup of each gift card to {@link ListModel::$a_coupon} and to return the gift card images of
   * the business in {@link ListModel::$a_image}. `false` to return the list without them.
   *
   * For staff members only: `true` is refused together with {@link ListModel::$is_frontend} and with
   * {@link ListModel::$is_franchise}, and needs the privilege to manage the gift cards of the business and an account
   * of the business that includes gift cards.
   *
   * @get get
   * @var bool
   */
  public $is_setup = false;

  /**
   * The business key to retrieve a list of all the gift cards in a business.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>