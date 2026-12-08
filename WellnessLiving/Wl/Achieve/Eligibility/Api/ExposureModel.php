<?php

namespace WellnessLiving\Wl\Achieve\Eligibility\Api;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Achieve\Eligibility\Exposure\ExposureActionEnum;

/**
 * Records how a client met an Achieve health offer, for the suppression rules (WL-95593, D9).
 *
 * {@link ExposureApi::post()} writes one action - the offer was shown, or the client closed the slide-out - for the
 * client, so the suppression rules can hold the offer back later. Only a signed request of an application of the group
 * `wl.achieve.eligibility` is accepted (the Achieve widget), and the client must be a member of the business the
 * widget is acting for, so the action cannot be written for an arbitrary account holder. It returns nothing.
 *
 * @link namespace.Wl/Achieve/Eligibility/doc/eligibility-service-design.md
 *
 *ActionEnum
 *
 * @method WlModelRequest post() Records the action.  Writes one exposure action for the client - the offer was shown, or the client closed the slide-out - so the suppression rules can hold the offer back later. The action is accepted only for an offer that has a reviewed configuration.
 */
class ExposureModel extends WlModelAbstract
{
  /**
   * What the widget reports. The identifier of one {@link ExposureActionEnum} case: offer shown, or slide-out
   * closed.
   *
   * @post post
   * @var int
   *ActionEnum
   */
  public $id_action = 0;

  /**
   * Business the widget is acting for, which the client must be a member of.
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * The offer the action is about.
   *
   * @post post
   * @var string
   */
  public $s_offer = '';

  /**
   * The client the action is about. It must be the signed-in user.
   *
   * @post post
   * @var string
   */
  public $uid = '';
}

?>