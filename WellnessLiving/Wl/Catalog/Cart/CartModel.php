<?php

namespace WellnessLiving\Wl\Catalog\Cart;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlSaleSid;

/**
 * Displays information about the cart in the catalog.
 *
 * @method WlModelRequest get() Gets purchase cost data.  Used in the client-facing checkout flow to show a live price summary before the client submits payment. Calculates the full breakdown - subtotal, taxes, applied discounts, reward redemptions, and tips - so the client can review the total before confirming.
 */
class CartModel extends WlModelAbstract
{
  /**
   * The list of discounts for each item.
   *
   * Keys refer to unique item keys, and values refer to discount amounts for the item.
   *
   * @get result
   * @var string[]
   */
  public $a_discount_item = [];

  /**
   * The list of items in the cart.
   *
   * <dl>
   *   <dt>string `dl_client_prorate`</dt>
   *   <dd>The client prorate date. This will be `null` in cases where the client prorate date hasn't passed.</dd>
   * 
   *   <dt>int `i_quantity`</dt>
   *   <dd>The quantity of sale items.</dd>
   * 
   *   <dt>int `id_sale`</dt>
   *   <dd>The sale item type, one of the {@link WlSaleSid} constants.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>
   *     The sale item key.
   *   Note:
   *      
   *      You need to specify the product option key in the `k_shop_product_option` field or the first available
   *          option will be used automatically.
   *   </dd>
   * 
   *   <dt>array `a_config`</dt>
   *   <dd>
   *     Additional configuration. Used only for `id_sale` = {@link WlSaleSid::TUITION}
   * and `id_sale` = {@link WlSaleSid::TICKET}.
   *     <dl>
   *       <dt>array `a_event_list`</dt>
   *       <dd>
   *         List of tuition events.
   * Each entry has the next structure:
   *         <dl>
   *           <dt>string[] `a_checkout_tax`</dt>
   *           <dd>
   *             Output only. The taxes charged right now for this event, keyed by tax key.  `a_tax` is the tax of the full event price.
   *           </dd>
   * 
   *           <dt>array `a_discount`</dt>
   *           <dd>
   *             Output only. Discounts applied to the event price:
   *             <dl>
   *               <dt>string `m_discount`</dt>
   *               <dd>Discount amount of the full event price.</dd>
   * 
   *               <dt>string `m_discount_checkout`</dt>
   *               <dd>
   *                 The part of this discount that is taken from `m_checkout_subtotal`. A percentage discount takes
   * its percent of `m_checkout_subtotal` (it is not stacked with the other discounts), a flat
   * discount is taken in full.
   *               </dd>
   *             </dl>
   *           </dd>
   * 
   *           <dt>array<string, string> `a_tax`</dt>
   *           <dd>
   *             Output only. The taxes of the full event price. Keys are tax keys.
   * 
   *           </dd>
   * 
   *           <dt>string `k_class`</dt>
   *           <dd>Key of the event class. </dd>
   * 
   *           <dt>string `m_checkout`</dt>
   *           <dd>
   *             Output only. The amount that will be charged for this event when the tuition is purchased, including
   * tax: `m_checkout_subtotal` minus `m_discount_checkout` plus `m_checkout_tax`. It is the prorated part
   * of the event when the first payment is prorated.
   *           </dd>
   * 
   *           <dt>string `m_checkout_subtotal`</dt>
   *           <dd>
   *             Output only. The price of the event that is charged when the tuition is purchased, before discount
   * and before tax: the prorated price when the first payment is prorated, the full price when it is not.
   *           </dd>
   * 
   *           <dt>string `m_checkout_tax`</dt>
   *           <dd>Output only. The sum of `a_checkout_tax`.</dd>
   * 
   *           <dt>string `m_discount`</dt>
   *           <dd>Output only. The discount of the full event price.</dd>
   * 
   *           <dt>string `m_discount_checkout`</dt>
   *           <dd>
   *             Output only. The sum of `m_discount_checkout` of `a_discount`: the discount taken from
   * `m_checkout_subtotal`.
   *           </dd>
   * 
   *           <dt>string `uid`</dt>
   *           <dd>Key of the tuition participant. </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>array `a_registration_fee_list`</dt>
   *       <dd>
   *         Registration fees for tuition participants.
   * Keys are participant keys. 
   * Each value has the next structure:
   *         <dl>
   *           <dt>string `m_amount`</dt>
   *           <dd>Registration fee amount for the tuition participant.</dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>string `k_class`</dt>
   *       <dd>
   *         Used only for `id_sale` = {@link WlSaleSid::TICKET}.
   * Key of the event instance the ticket is purchased for. 
   * Required for a ticket of an event with several instances. The class must belong to the event of the
   * ticket, otherwise the user error `ticket-nx` or `ticket-class-settings-mismatch` is returned.
   *       </dd>
   * 
   *       <dt>string `m_checkout`</dt>
   *       <dd>The total amount that will be charged for the tuition item when during purchase.</dd>
   * 
   *       <dt>string `m_deferred`</dt>
   *       <dd>
   *         The part of the tuition cost that is not charged during purchase. Always `0.00` for a tuition
   *   billed as memberships: the days of the period that are gone are not billed at all.
   *   
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `k_login_prize`</dt>
   *   <dd>Key of login prize used on item. </dd>
   * 
   *   <dt>string `k_shop_product_option`</dt>
   *   <dd>
   *     
   *   Note:
   *      Used for products only `id_sale` = {@link WlSaleSid::PRODUCT}.
   *      If empty the first available option will be used automatically.
   *   </dd>
   * </dl>
   * @get get,result
   * @var array[]
   */
  public $a_item = [];

  /**
   * List of prizes that can be redeemed and applied to items in the cart.
   *
   * <dl>
   *   <dt>int `i_score`</dt>
   *   <dd>Amount of points needed to redeem the prize.</dd>
   * 
   *   <dt>string `k_reward_prize`</dt>
   *   <dd>Reward prize key. </dd>
   * 
   *   <dt>string `text_discount`</dt>
   *   <dd>Reward prize discount, e.g. '.00 off', '10% off'.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>
   *     Reward prize title, e.g. 'on any item', 'on Water bottle', 'on any Appointment Pass or Membership Purchase Option'.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_prize_propose = [];

  /**
   * List of cart items to which the selected prize can be applied
   *
   * <dl>
   *   <dt>int `i_quantity`</dt>
   *   <dd>The quantity of sale items.</dd>
   * 
   *   <dt>int `id_sale`</dt>
   *   <dd>The sale item type, one of the {@link WlSaleSid} constants.</dd>
   * 
   *   <dt>bool `is_login_prize_used`</dt>
   *   <dd>Whether selected login prize discount applied to item.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>The sale item key.</dd>
   * 
   *   <dt>string `k_shop_product_option`</dt>
   *   <dd>The shop product option. If `null`, the sale item has no options.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_reward_item = [];

  /**
   * List of login prizes that can be applied to items in the cart.
   *
   * <dl>
   *   <dt>string `k_login_prize`</dt>
   *   <dd>Login prize key. </dd>
   * 
   *   <dt>string `text_discount`</dt>
   *   <dd>Reward prize discount, e.g. '.00 off', '10% off'.</dd>
   * 
   *   <dt>string `text_discount_applied`</dt>
   *   <dd>Applied login prize discount title, e.g. '10% discount'.</dd>
   * 
   *   <dt>string `text_discount_purpose`</dt>
   *   <dd>Purpose login prize discount title, e.g. 'Apply 10% off'.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>
   *     Reward prize title, e.g. 'on any item', 'on Water bottle', 'on any Appointment Pass or Membership Purchase Option'.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_reward_propose = [];

  /**
   * Values derived for individual tax rates.
   *
   * Keys refer to tax keys, values refer to the amount of tax in the cart.
   *
   * @get result
   * @var string[]
   */
  public $a_tax_list = [];

  /**
   * Amount of client's reward points.
   *
   * @get result
   * @var int|null
   */
  public $i_score;

  /**
   * Whether selected login prize should be auto applied to first applicable item.
   *
   * @get get
   * @var bool
   */
  public $is_auto_apply_prize = true;

  /**
   * Specify this if the cart is calculated for a staff member in the backend (optional).
   *
   * Products in such a cart have the retail price, not the online discounted price that clients get.
   *
   * @get get
   * @var bool
   */
  public $is_staff = false;

  /**
   * The location key.
   *
   * @get get
   * @var string
   */
  public $k_location = '0';

  /**
   * The login prize key.
   *
   * @get get
   * @var string
   */
  public $k_login_prize = '0';

  /**
   * The amount that has to be charged right now for the cart.
   *
   * Equals {@link CartModel::$m_total} for everything that is paid for in full at once. A tuition
   * defers a part of its cost to an installment plan, and `m_total` covers the full cost
   * regardless, so this is the amount to put into the payment form. A tuition billed as memberships
   * defers nothing: its part of `m_total` is the prorated first payment. It is `m_total` minus
   * `a_config.m_deferred` of every tuition item in {@link CartModel::$a_item}.
   *
   * @get result
   * @var string
   */
  public $m_checkout = '0.00';

  /**
   * The full discount of the cart.
   *
   * If `null`, the discount isn't calculated yet.
   *
   * @get result
   * @var string|null
   */
  public $m_discount;

  /**
   * The total discount amount.
   *
   * @get result
   * @var string
   */
  public $m_discount_total;

  /**
   * The total amount in the catalog cart without tax.
   *
   * If `null`, the total amount isn't set yet.
   *
   * @get result
   * @var string|null
   */
  public $m_subtotal;

  /**
   * The tax amount.
   *
   * If `null`, the tax amount isn't set yet.
   *
   * @get result
   * @var string|null
   */
  public $m_tax;

  /**
   * The amount of appointment tips.
   *
   * @get result
   * @var string|null
   */
  public $m_tip_purchase;

  /**
   * The total amount in the catalog cart.
   *
   * If `null`, the total amount isn't set yet.
   *
   * @get result
   * @var string|null
   */
  public $m_total;

  /**
   * The discount code.
   *
   * If `null`, the discount code has been reset.
   *
   * @get get
   * @var string|null
   */
  public $text_discount_code = '';

  /**
   * The user key.
   *
   * This will be `0` for guests.
   *
   * @get get
   * @var string
   */
  public $uid = '0';
}

?>