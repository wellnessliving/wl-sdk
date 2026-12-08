<?php

namespace WellnessLiving\Wl\Achieve\Eligibility\Api;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Achieve\Eligibility\EligibilityPlacementEnum;
use WellnessLiving\Wl\Achieve\Eligibility\EligibilityReasonEnum;

/**
 * Answers the Achieve card and slide-out whether a health offer may be shown to a client (WL-95593, A.8).
 *
 * Takes the client, the business they are viewing, the offer and the placement, and returns whether the offer is
 * eligible, the reason it is not (one {@link EligibilityReasonEnum} case) and the minimum age applied. It fails
 * closed: an offer with no readable policy, or any rule that cannot run, gives not eligible
 * ({@link EligibilityReasonEnum::DEPENDENCY_UNAVAILABLE}). Only a signed request of an application of the group
 * `wl.achieve.eligibility` is accepted (the Achieve app), and the client must be a member of the business, as
 * {@link ExposureModel} requires.
 *
 * @link namespace.Wl/Achieve/Eligibility/doc/eligibility-service-design.md
 *
 * @method WlModelRequest get() Answers whether the offer may be shown.  Runs the whole rule set for the client in the business they are viewing and returns whether the offer is eligible, the reason it is not, the minimum age applied and the policy version. An offer with no readable policy, or a client who fails any rule, is not eligible.
 */
class EligibilityModel extends WlModelAbstract
{
  /**
   * The minimum age in years applied to the answer, or `null` if the age rule did not run.
   *
   * @get result
   * @var int|null
   */
  public $i_age_min = null;

  /**
   * The placement the offer would be shown in. The identifier of one {@link EligibilityPlacementEnum} case.
   *
   * @get get
   * @var int
   * @see EligibilityPlacementEnum
   */
  public $id_placement = 0;

  /**
   * The reason the client is not eligible, the identifier of one {@link EligibilityReasonEnum} case, or `null` when
   * the client is eligible.
   *
   * @get result
   * @var int|null
   * @see EligibilityReasonEnum
   */
  public $id_reason = null;

  /**
   * `true` if the offer may be shown to the client, `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_eligible = false;

  /**
   * Business the client is viewing, which the offer would be shown on.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * The offer to weigh.
   *
   * @get get
   * @var string
   */
  public $s_offer = '';

  /**
   * The version of the offer policy's rule set used for the answer, or `null` if no policy could be loaded.
   *
   * @get result
   * @var string|null
   */
  public $s_policy_version = null;

  /**
   * The client the offer would be shown to. It must be the signed-in user.
   *
   * @get get
   * @var string
   */
  public $uid = '';
}

?>