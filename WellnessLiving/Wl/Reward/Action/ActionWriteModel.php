<?php

namespace WellnessLiving\Wl\Reward\Action;

use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Point for modify the reward action.
 *
 * @method WlModelRequest post() Updates configuration fields for the specified reward action.  Accepts changes to fields such as auto-renewal flag, point cap, point value, and linked promotions, and persists only the provided fields while logging the changes.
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
   * Maximum count of score.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var int|null
   */
  public $i_cap = null;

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
   * Score of the reward.
   *
   * `null` if not set yet.
   *
   * @post post
   * @var int|null
   */
  public $i_score = null;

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
   * Business key.
   *
   * `null` if not set yet.
   *
   * @post post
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
   * @post post
   * @var string|null
   */
  public $k_reward_action = null;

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
}

?>