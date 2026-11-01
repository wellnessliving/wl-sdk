<?php

namespace WellnessLiving\Wl\Appointment\Book\Block;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Finds the add-ons of an appointment that a client is not eligible for.
 *
 * @method WlModelRequest get() Finds the selected add-ons that the client is not eligible for.  Each add-on is checked under the restrictions of its own, independent of the appointment: the age of the client, the type and the group of the client, and the sale online. The client or the staff member who books for him removes only these add-ons from the booking, after telling the booker. The appointment and the other add-ons stay. A guest is not checked, because nothing is known about him before he signs in.
 */
class EligibleModel extends WlModelAbstract
{
  /**
   * The selected add-ons that the client is not eligible for, in the order in which they run after the appointment.
   *
   * <dl>
   *   <dt>bool `is_age`</dt>
   *   <dd>`true` if the age of the client does not fit the age restriction of the add-on.</dd>
   * 
   *   <dt>bool `is_restricted`</dt>
   *   <dd>`true` if the type or the group of the client, or the sale online, does not allow the add-on.</dd>
   * 
   *   <dt>string `k_service_addon`</dt>
   *   <dd>Key of the add-on service. </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_ineligible = [];

  /**
   * List of user keys to book appointments.
   * There may be empty values in this list, which means that this is a walk-in.
   *
   * @get get
   * @post get
   * @var string[]
   */
  public $a_uid = [];

  /**
   * Whether a staff member books for the client. `false` if the client books.
   *
   * @get get
   * @var bool
   */
  public $is_staff = false;

  /**
   * If `true`, the client is a walk-in. Otherwise, this will be `false`.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_walk_in = false;

  /**
   * Keys of the selected add-ons of the appointment, in JSON.
   *
   * For example `["12","34"]`. An empty string or an empty list if the appointment is booked without add-ons. The
   * add-ons are services that are linked to the appointment as its add-ons. They run after the appointment, and the
   * staff member of the appointment conducts them.
   *
   * @get get
   * @var string
   */
  public $json_service_addon = '';

  /**
   * Location to show available appointment booking schedule.
   *
   * @get get,result
   * @post get
   * @var string
   */
  public $k_location = '0';

  /**
   * Key of the appointment to which the add-ons are added.
   *
   * @get get
   * @var string
   */
  public $k_service = '0';

  /**
   * The user key.
   *
   * This field is used if the client books for himself or for the relative.
   *
   * This field is incorrect to use for guest booking since in this case the client will be checked as a relative.
   *
   * In case of a group booking or a guest booking, the key of the client who is making the booking is set here.
   *
   * @get get
   * @post get
   * @var string
   */
  public $uid = '0';
}

?>