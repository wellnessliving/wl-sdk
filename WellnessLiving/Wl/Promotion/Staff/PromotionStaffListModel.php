<?php

namespace WellnessLiving\Wl\Promotion\Staff;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlCommissionTypeSid;

/**
 * Gives the automatic commissions that a Purchase Option gives the staff members.
 *
 * @method WlModelRequest get() Returns the automatic commissions that the Purchase Option gives the staff members.  The result has the same staff members and commissions that the page of the Purchase Option shows: the active staff members whose commission is for the online store. The caller must be a staff member of the business with the privilege to modify the commission rates of the products and the privilege to manage the Purchase Option (for a Daily Deal, the privilege of the Daily Deals). The list is empty when the business does not give automatic commissions for the products. Nothing is saved.
 */
class PromotionStaffListModel extends WlModelAbstract
{
  /**
   * The automatic commissions that the Purchase Option gives the staff members: one element for each staff member,
   * sorted by the full name of the staff member, then by the key of the user of the staff member. Empty when the
   * business does not give automatic commissions for the products, and when the Purchase Option gives none.
   *
   * <dl>
   *   <dt>string `f_rate`</dt>
   *   <dd>
   *     The rate of the commission: an amount of money when `id_commission_type` is the flat type, a percent of the
   * price when it is the percent type.
   *   </dd>
   * 
   *   <dt>int `id_commission_type`</dt>
   *   <dd>The type of the commission. One of {@link WlCommissionTypeSid} constants.</dd>
   * 
   *   <dt>string `k_staff_pay`</dt>
   *   <dd>The key of the pay rate. </dd>
   * 
   *   <dt>string `text_full_name`</dt>
   *   <dd>The full name of the staff member, as plain text.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The title of the pay rate, as plain text.</dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>The key of the user of the staff member. </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_staff = [];

  /**
   * The key of the business. 
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the Purchase Option. The Purchase Option must belong to the business `k_business`.
   *
   * @get get
   * @var string
   */
  public $k_promotion = '';
}

?>