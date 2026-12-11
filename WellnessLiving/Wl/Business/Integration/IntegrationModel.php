<?php

namespace WellnessLiving\Wl\Business\Integration;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Returns the state of the `ClassPass` and Wellhub integrations of a business and of each of its locations.
 *
 * Wellhub is the former `Gympass`.
 *
 * @method WlModelRequest get() Returns the state of the `ClassPass` and Wellhub integrations of a business and of each of its locations.  The current user must be a staff member of the business with the privilege to edit the business. Returns whether the business turned each integration on, the state of both integrations in every location of the business, removed locations included, and the classes of the business that are connected to Wellhub. Changes nothing.
 */
class IntegrationModel extends WlModelAbstract
{
  /**
   * Keys of the classes of the business that are connected to Wellhub.
   *
   * @get result
   * @var string[]
   */
  public $a_class_gym_pass = [];

  /**
   * The state of the `ClassPass` and Wellhub integrations of every location of the business, removed locations
   * included, in the order of the locations. Each element has the next structure: 
   *
   * <dl>
   *   <dt>bool `is_class_pass`</dt>
   *   <dd>`true` if the location is connected to `ClassPass`, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_gym_pass`</dt>
   *   <dd>
   *     `true` if the location is integrated with Wellhub: its Wellhub connection is active and has a gym ID.
   * `false` otherwise.
   *   </dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>Location key. </dd>
   * 
   *   <dt>string `s_gym_id`</dt>
   *   <dd>
   *     ID of the gym of the location in Wellhub, also when its Wellhub connection is not active.
   * Empty if the location was never connected to Wellhub.
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Location title.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_location = [];

  /**
   * The state of the `ClassPass` and Wellhub integrations of the business, as the business turned them on or off,
   * in this order: `ClassPass`, then Wellhub.
   *
   * <dl>
   *   <dt>string|null `dtu_change`</dt>
   *   <dd>
   *     Date and time in UTC when the integration was last turned on or off, in the MySQL format:
   * `2026-11-01 10:00:00`. `null` if the integration was never turned on or off in the business.
   *   </dd>
   * 
   *   <dt>int `id_business_integration`</dt>
   *   <dd>ID of the integration. One of {@link Sid} constants.</dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>`true` if the integration is turned on in the business,
   * `false` if it is turned off or was never turned on.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_partner = [];

  /**
   * Business key. 
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>