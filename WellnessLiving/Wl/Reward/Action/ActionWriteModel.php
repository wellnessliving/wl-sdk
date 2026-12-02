<?php

namespace WellnessLiving\Wl\Reward\Action;

use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsRewardScoreSid;

/**
 * Creates, edits, deletes and turns off the rules by which the clients of a business earn points.
 *
 * PUT turns on a type of the rules: creates its rule, or restores the rules of a type that was turned off before.
 * POST edits one rule. DELETE either deletes one rule of a type that may have several rules, together with the points
 * that the clients earned by it, or turns off a type of the rules and keeps their settings.
 *
 * @method WlModelRequest delete() Deletes one rule of the points, or turns off a type of the rules.  With `k_reward_action`, deletes that rule together with the points that the clients earned by it, which can not be undone, and returns how many records of the points, how many points and how many clients were removed. Only a rule of a type that may have several rules is deleted.  With `id_reward_score`, turns off all the rules of that type (of the given category for a custom rule) and keeps their settings and the earned points; PUT of the same type turns them on again.  Exactly one of `k_reward_action` and `id_reward_score` is sent.
 * @method WlModelRequest post() Updates configuration fields for the specified reward action.  Accepts changes to fields such as auto-renewal flag, point cap, point value, and linked promotions, and persists only the provided fields while logging the changes. The title of a custom rule and whether the clients see it are changed for a custom rule alone.
 * @method WlModelRequest put() Turns on a type of the rules of the points in the business.  Creates a rule of the type with its default settings. A type that was turned off before is restored with all its old rules and their settings instead, and the keys of all of them are returned. A type that may have several rules gets one more rule each time. A custom rule is created in the category that is sent. A type that belongs to a service, such as visits of classes, is refused when that service is turned off in the business.
 */
class ActionWriteModel extends WlModelAbstract
{
  /**
   * Promotions' list.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var string[]|null
   */
  public $a_promotion = null;

  /**
   * The keys of the rules that PUT turned on.
   *
   * One key when a new rule is created. When the type of the rules was turned off before, the keys of all its old
   * rules, which are restored with their settings.
   *
   * @put result
   * @var string[]
   */
  public $a_reward_action = [];

  /**
   * Maximum count of score.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var int|null
   */
  public $i_cap = null;

  /**
   * The number of the clients whose earned points DELETE removed with the deleted rule.
   *
   * `null` when DELETE turned off a type of the rules, which removes no earned points.
   *
   * @delete result
   * @var int|null
   */
  public $i_client_remove = null;

  /**
   * Count of the duration period.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var int|null
   */
  public $i_count = null;

  /**
   * The number of the records of the earned points that DELETE removed with the deleted rule.
   *
   * `null` when DELETE turned off a type of the rules, which removes no earned points.
   *
   * @delete result
   * @var int|null
   */
  public $i_reward_score_remove = null;

  /**
   * Score of the reward.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var int|null
   */
  public $i_score = null;

  /**
   * The sum of the points that DELETE removed with the deleted rule: the points that the clients had earned by it.
   *
   * `null` when DELETE turned off a type of the rules, which removes no earned points.
   *
   * @delete result
   * @var int|null
   */
  public $i_score_remove = null;

  /**
   * Period to apply maximum count of score.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var int|null
   * @see ADurationSid
   */
  public $id_cap = null;

  /**
   * Type of a period.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var int|null
   * @see ADurationSid
   */
  public $id_duration = null;

  /**
   * The type of the rules.
   *
   * PUT: the type to turn on. It is a custom rule or a type that has a category on the page of the rules. A type that
   * belongs to a service, such as visits of classes, is refused when that service is turned off in the business.
   *
   * DELETE: the type to turn off, with all its rules. Its rules and their settings are kept, and PUT of the same type
   * restores them. `null` to delete one rule by `k_reward_action` instead. Exactly one of the two is sent.
   *
   * @delete post
   * @put post
   * @var int|null
   * @see RsRewardScoreSid
   */
  public $id_reward_score = null;

  /**
   * Flag to define points type (account credits or points) in the 'Refer-a-Friend' section on the 'Enable Points' page.
   * `true`, if these are account credits.
   * `false`, if these are points.
   * `null` if field left unchanged.
   *
   * @post post
   * @var bool|null
   */
  public $is_account_credit;

  /**
   * Whether auto-renewal is enabled for this reward action.
   *
   * @post post
   * @var bool|null
   */
  public $is_auto_renewal = null;

  /**
   * Whether the clients see the custom rule.
   *
   * `true` if the clients see the rule, `false` if they do not. `null` leaves it unchanged. Only a custom rule takes
   * it.
   *
   * @post post
   * @var bool|null
   */
  public $is_public = null;

  /**
   * Business key.
   *
   * `null` if not set yet.
   *
   * @delete post
   * @post post
   * @put post
   * @var string|null
   */
  public $k_business = null;

  /**
   * Class ID.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var string|null
   */
  public $k_class = null;

  /**
   * Promotion key.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var string|null
   */
  public $k_promotion = null;

  /**
   * Reward action ID.
   *
   * `null` if not set yet.
   *
   * DELETE: the rule to delete, with the points that the clients earned by it. Only a rule of a type that may have
   * several rules is deleted. `null` to turn off a type of the rules by `id_reward_score` instead.
   *
   * @delete post
   * @post post
   * @var string|null
   */
  public $k_reward_action = null;

  /**
   * The category of a custom rule.
   *
   * Required by PUT and DELETE of a custom rule: PUT creates the custom rule in this category, DELETE turns off the
   * custom rules of this category. The category belongs to the business. Ignored for the other types.
   *
   * @delete post
   * @put post
   * @var string|null
   */
  public $k_reward_action_category = null;

  /**
   * Service key.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var string|null
   */
  public $k_service = null;

  /**
   * Shop product ID.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var string|null
   */
  public $k_shop_product = null;

  /**
   * The title of the custom rule.
   *
   * The spaces around it are removed; it may not be empty and is at most 2048 characters long. `null` leaves it
   * unchanged. Only a custom rule takes it.
   *
   * @post post
   * @var string|null
   */
  public $s_title = null;
}

?>