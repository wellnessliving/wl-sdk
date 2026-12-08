<?php

namespace WellnessLiving\Wl\Appointment\Book\Staff;

use WellnessLiving\Core\a\AGenderSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Appointment\Book\Schedule\DayTime79Model;
use WellnessLiving\Wl\Login\LoginRoleSid;

/**
 * Retrieves information about staff members for the current service, with the add-ons of the service.
 *
 * With the selected add-ons the list has only the staff members who are listed for the service and for every add-on,
 * and who are free for the combined duration of the service and the add-ons.
 *
 * @method WlModelRequest get()
 */
class StaffList78Model extends WlModelAbstract
{
  /**
   * A list of staff members with information about them.
   *
   * <dl>
   *   <dt>string|null `dt_next`</dt>
   *   <dd>
   *     The first time from {@link ListModel::$dt_date} to the end of the booking window when the staff member can be
   *   booked without the wait list. Local date and time in the time zone of {@link ListModel::$dt_date}, in MySQL
   *   format, for example `2026-11-12 13:00:00`.
   * `null` when the staff member is available at {@link ListModel::$dt_date}, or has no such time in the booking
   *   window.
   * <p>Returned only when {@link ListModel::$is_dt_next} is `true` and {@link ListModel::$dt_date} is passed.</p>
   *   </dd>
   * 
   *   <dt>int `id_gender`</dt>
   *   <dd>Staff member's gender. One of {@link AGenderSid} constants.</dd>
   * 
   *   <dt>int|null `i_free_spot`</dt>
   *   <dd>
   *     How many clients can still be booked with the staff member at the requested time.
   * <p>If {@link ListModel::$dt_date} is not passed, this value is `null`.</p>
   * <p>If {@link ListModel::$dt_date} is passed, this is calculated for the specific staff member at that time.</p>
   *   </dd>
   * 
   *   <dt>bool `is_available`</dt>
   *   <dd>
   *     Whether staff member is available for booking. Note, if staff member reached daily limits, this field
   * will be different for client and staff booking flows. If client books, such staff member is not available and
   * this field is `false`. If staff member books, such staff member is available.
   * <p>When {@link ListModel::$is_dt_next} is `true`, this field is `true` exactly when the first time found for
   *   `dt_next` is {@link ListModel::$dt_date} itself, whoever books.</p>
   *   </dd>
   * 
   *   <dt>bool `is_daily_limit`</dt>
   *   <dd>
   *     Whether staff member reached daily limits on number or total duration of the appointments for one day.
   * <p>When {@link ListModel::$is_dt_next} is `true`, the add-ons of {@link ListModel::$s_product} count in the
   *   duration.</p>
   *   </dd>
   * 
   *   <dt>bool `is_wait_list`</dt>
   *   <dd>
   *     Whether staff member available only for wait list booking.
   * <p>When {@link ListModel::$is_dt_next} is `true`, the add-ons of {@link ListModel::$s_product} count in the
   *   duration.</p>
   *   </dd>
   * 
   *   <dt>string `k_staff`</dt>
   *   <dd>
   *     **DEPRECATED** Legacy staff key.  Returned only for allow-listed apps.
   *   </dd>
   * 
   *   <dt>string `s_position`</dt>
   *   <dd>Position of the staff member in the business.</dd>
   * 
   *   <dt>string `s_staff`</dt>
   *   <dd>Name of the staff member.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>UID of the staff member. </dd>
   * 
   *   <dt>string `xml_biography`</dt>
   *   <dd>Biography of the staff member.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_staff;

  /**
   * Can staff booked unavailable staff.
   *
   * @get result
   * @var bool
   */
  public $can_book_unavailable_staff;

  /**
   * The date/time of the appointment selected by user, in the location's time zone.
   *
   * @get get
   * @var string
   */
  public $dt_date = '';

  /**
   * Determines whether to select the staff member's gender for the appointment.
   *
   * @get result
   * @var bool
   */
  public $has_gender;

  /**
   * Determines whether to select staff member(s) for the appointment.
   *
   * @get result
   * @var bool
   */
  public $has_staff;

  /**
   * Count of clients on the appointment.
   *
   * Default value is 1.
   *
   * @get get
   * @var int
   */
  public $i_client = 1;

  /**
   * Custom appointment duration in minutes.
   *
   * `null` if not set.
   *
   * @get get
   * @var int|null
   */
  public $i_duration_custom = null;

  /**
   * The number of the staff members who conduct one appointment of the service together.
   *
   * `1` for an appointment of one staff member, and while the business cannot book several staff members on one
   * appointment yet. For 2 or more, the client picks a staff member for every place of the appointment, or leaves a
   * place to any free staff member: the list {@link StaffList78Model::$a_staff} gives the availability of every staff
   * member alone at {@link StaffList78Model::$dt_date}, the same for every place, and the picker of a place leaves out
   * the staff members already picked for the other places. The picked staff members are sent to the next steps in
   * the order of the places, as `a_uid_staff_list` of
   * {@link DayTime79Model::$a_uid_staff_list} and of the finish.
   *
   * @get result
   * @var int
   */
  public $i_staff_appointment = 1;

  /**
   * User role by whom this api called.
   * For different roles different results might be generated.
   *
   * @get get
   * @var int
   * @see LoginRoleSid
   */
  public $id_role = 2;

  /**
   * Whether to find the next time when every staff member can be booked.
   *
   * `true` together with a non-empty {@link ListModel::$dt_date} turns the search on. Then the list holds every staff
   *   member who can conduct the service at the location, whatever {@link ListModel::$is_unavailable} says, no staff
   *   member is left out for being unavailable, and every element of {@link ListModel::$a_staff} gets `dt_next`.
   * `false` to return the list without this search. Without {@link ListModel::$dt_date} this field changes nothing.
   *
   * @get get
   * @var bool
   */
  public $is_dt_next = false;

  /**
   * Determines if the staff list has male and female members.
   *
   * @get result
   * @var bool
   */
  public $is_gender_different;

  /**
   * `true` - returns service categories that have no staff members available to conduct them.
   * `false` - returns only service categories that have staff members available to conduct them.
   *
   * @get get
   * @var bool
   */
  public $is_unavailable = false;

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
   * Key of appointment which must be ignored when searches available staff.
   *
   * The appointment that is rescheduled. A staff member who sees the own appointments only gets the list of the
   * staff member alone, except for an appointment of several staff members where the staff member is one of them
   * (WL-27036): then every staff member can be picked for every row of the Reschedule drawer.
   *
   * @get get
   * @var string
   */
  public $k_appointment_ignore = '0';

  /**
   * The key of the location.
   *
   * @get get
   * @var string
   */
  public $k_location = '0';

  /**
   * The key of a service for which to show information.
   *
   * @get get
   * @var string
   */
  public $k_service = '0';

  /**
   * User's timezone.
   *
   * `null` until initialized or to use location timezone.
   *
   * @get get
   * @var string|null
   */
  public $k_timezone = null;

  /**
   * Add-ons of the service, as a JSON array of the keys of the add-on options, for example `["15","27"]`.
   *
   * Read only when {@link ListModel::$is_dt_next} is `true` and {@link ListModel::$dt_date} is passed: then the duration
   *   of these add-ons counts in `dt_next`, `is_available`, `is_daily_limit` and `is_wait_list` of
   *   {@link ListModel::$a_staff}. An empty string means no add-ons. At most 1000 characters.
   *
   * @get get
   * @var string
   */
  public $s_product = '';

  /**
   * The user key for whom the service is booking.
   *
   * `null` when not set.
   *
   * @get get
   * @var string|null
   */
  public $uid = null;
}

?>