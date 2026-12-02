<?php

namespace WellnessLiving\Wl\Reward\Action\ActionList;

use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsRewardScoreSid;

/**
 * Retrieves the reward rules of a business with their settings, for the staff.
 *
 * The item of a rule is returned in the fields that {@link \Wl\Reward\Action\ActionWriteApi::post()} takes, so the
 * values of this list may be posted back as they are.
 *
 * @method WlModelRequest get() Retrieves the reward rules of the business with their settings.  Lists the rules that the staff page of the rewards shows: a removed rule, a rule of a type that is hidden or whose service is turned off in the business, and a rule of a type without a default category that lies in no category of the business are left out. Rules with `0` points are listed. The list does not depend on whether the reward program of the business is turned on. Requires the privilege to manage the reward points. <i>The filters repeat the ones of {@link \RsRewardActionView::render()}: a change of them there is made here too.</i>
 */
class ActionListModel extends WlModelAbstract
{
  /**
   * The reward rules of the business, in the order of the staff page of the rewards.
   *
   * Every element has the following structure: 
   *
   * <dl>
   *   <dt>string[] `a_promotion`</dt>
   *   <dd>
   *     Keys of the purchase options that earn the points of a rule of the type
   * {@link RsRewardScoreSid::REFER_PURCHASE}. An empty list for such a rule means all the purchase options.
   * Always an empty list for the rules of the other types.
   * 
   *   </dd>
   * 
   *   <dt>int|null `i_cap`</dt>
   *   <dd>
   *     The maximum number of points that a client may earn by the rule in the period `id_cap`.
   * `0` means that the rule gives no points, `null` means that there is no cap.
   *   </dd>
   * 
   *   <dt>int `i_count`</dt>
   *   <dd>How many times the action is to be done to earn the points.</dd>
   * 
   *   <dt>int `i_score`</dt>
   *   <dd>The number of points that the rule gives. `0` is a valid value: such a rule is listed too.</dd>
   * 
   *   <dt>int|null `id_cap`</dt>
   *   <dd>The period of the cap `i_cap`. One of {@link ADurationSid} constants. `null` if the period is not set.</dd>
   * 
   *   <dt>int|null `id_duration`</dt>
   *   <dd>
   *     The period in which the action is to be done `i_count` times. One of {@link ADurationSid} constants.
   * `null` if the period is not set.
   *   </dd>
   * 
   *   <dt>int `id_reward_score`</dt>
   *   <dd>The type of the rule. One of {@link RsRewardScoreSid} constants.</dd>
   * 
   *   <dt>bool `is_account_credit`</dt>
   *   <dd>`true` if the rule gives account credits, `false` if it gives points.</dd>
   * 
   *   <dt>bool `is_auto_renewal`</dt>
   *   <dd>
   *     `true` if the rule gives the points every time a purchase option of the referred client auto-renews,
   * `false` if only at the first purchase.
   *   </dd>
   * 
   *   <dt>bool `is_public`</dt>
   *   <dd>
   *     `true` if clients see the rule and may report that they have done its action, `false` if only the staff
   * gives its points. It matters for the rules of the type {@link RsRewardScoreSid::CUSTOM} alone.
   *   </dd>
   * 
   *   <dt>string|null `k_class`</dt>
   *   <dd>
   *     The class or the event of a rule of the type {@link RsRewardScoreSid::VISIT_CLASS} or
   * {@link RsRewardScoreSid::VISIT_ENROLLMENT}. `null` if the rule is of another type, or if any class or
   * event earns the points. 
   *   </dd>
   * 
   *   <dt>string|null `k_promotion`</dt>
   *   <dd>
   *     The purchase option of a rule of the type {@link RsRewardScoreSid::PURCHASE_PROMOTION}. `null` if the rule
   * is of another type, or if any purchase option earns the points.
   * 
   *   </dd>
   * 
   *   <dt>string `k_reward_action`</dt>
   *   <dd>The key of the rule. </dd>
   * 
   *   <dt>string|null `k_reward_action_category`</dt>
   *   <dd>
   *     The category of the business that holds the rule. `null` if the rule is in the default category of its
   * type. 
   *   </dd>
   * 
   *   <dt>string|null `k_service`</dt>
   *   <dd>
   *     The appointment type of a rule of the type {@link RsRewardScoreSid::VISIT_APPOINTMENT}. `null` if the
   * rule is of another type, or if any appointment earns the points.
   * 
   *   </dd>
   * 
   *   <dt>string|null `k_shop_product`</dt>
   *   <dd>
   *     The product of a rule of the type {@link RsRewardScoreSid::PURCHASE_PRODUCT}. `null` if the rule is of
   * another type, or if any product earns the points. 
   *   </dd>
   * 
   *   <dt>string|null `s_title`</dt>
   *   <dd>
   *     The title of the rule, as the staff typed it. `null` if the rule has no title of its own: the rules of the
   * default types are named by their type.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_reward_action = [];

  /**
   * Key of the business whose reward rules are listed.
   *
   * `null` if the client did not send it; such a request is refused as one with a business that does not exist.
   *
   * @get get
   * @var string|null
   */
  public $k_business = null;
}

?>