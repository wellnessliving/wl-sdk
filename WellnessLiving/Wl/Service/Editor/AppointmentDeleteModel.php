<?php

namespace WellnessLiving\Wl\Service\Editor;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Deletes an appointment type of a business.
 *
 * @method WlModelRequest delete() Deletes an appointment type.  The delete is permanent and cannot be undone. It is refused while the appointment type has reservations that are not cancelled, or purchase items. The appointment type goes out of the service bundles that hold it, and a bundle left with fewer than two appointment types is turned off. Returns the service bundles that held the appointment type.
 */
class AppointmentDeleteModel extends WlModelAbstract
{
  /**
   * The service bundles that held the deleted appointment type, an empty list if none held it. Each element has the
   * following structure: 
   *
   * <dl>
   *   <dt>bool `is_off`</dt>
   *   <dd>
   *     `true` if the bundle was left with fewer than two appointment types and is turned off now, `false` if it
   * keeps enough appointment types and stays as it was.
   *   </dd>
   * 
   *   <dt>string `k_service_bundle`</dt>
   *   <dd>
   *     The key of the service bundle. 
   *   </dd>
   * </dl>
   * @delete result
   * @var array[]
   */
  public $a_bundle = [];

  /**
   * The key of the business of the appointment type. 
   *
   * @delete get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the appointment type to delete. 
   *
   * @delete get
   * @var string
   */
  public $k_service = '';
}

?>