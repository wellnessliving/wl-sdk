<?php

namespace WellnessLiving\Wl\Business\Service;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * The endpoint to get business services availability.
 *
 * @method WlModelRequest get() Returns which services are available for the business.  The gym visits (drop-ins) are reported as available when the business allows them. The current user must be a staff member with access to the business.
 */
class ServiceModel extends WlModelAbstract
{
  /**
   * Business service availability.
   *
   * Array where keys are service IDs 
   *     and values are `true` if the service is available for the business and `false` otherwise.
   *
   * @get result
   * @var array<int, bool>
   */
  public $a_services_enabled = [];

  /**
   * Business key. 
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>