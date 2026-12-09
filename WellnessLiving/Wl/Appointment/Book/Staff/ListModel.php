<?php

namespace WellnessLiving\Wl\Appointment\Book\Staff;

use WellnessLiving\Core\a\AGenderSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Login\LoginRoleSid;
use WellnessLiving\Wl\Schedule\Design\StaffNameSid;

/**
 * Retrieves information about staff members for the current service.
 *
 * @deprecated Use {@link StaffListModel} instead.
 *
 * @method WlModelRequest get() Retrieves an information about staff members for the current service.  Returns the list of staff members who can perform the specified service at the given location  on the specified date and time. Each entry includes the staff member's name, image, gender,  and availability. An 'any staff' option is included when the service allows random staff assignment.  When {@link \Wl\Appointment\Book\Staff\ListApi::$is_dt_next} is `true` and {@link \Wl\Appointment\Book\Staff\ListApi::$dt_date} is passed, the list holds the staff  members who can perform the service at the location, whatever {@link \Wl\Appointment\Book\Staff\ListApi::$is_unavailable} says, and no  staff member is left out for being unavailable. Each entry then gets `dt_next`, the next time when the staff  member can be booked, found with the add-ons of {@link \Wl\Appointment\Book\Staff\ListApi::$s_product}. That search ignores  {@link \Wl\Appointment\Book\Staff\ListApi::$i_duration_custom} and {@link \Wl\Appointment\Book\Staff\ListApi::$k_appointment_ignore}.
 */
class ListModel extends WlModelAbstract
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
   *   <dd>
   *     Name of the staff member, in the form that the business shows to clients (the setting of the business, one
   *   of {@link StaffNameSid} constants).
   * <p>When {@link ListModel::$id_role} is {@link LoginRoleSid::STAFF} and the current user has the access to the
   *   back office of the business, the full first and last name of the staff member, for example
   *   `Anne Smith`.</p>
   *   </dd>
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
   * Custom appointment duration in minutes.
   *
   * `null` if not set.
   *
   * @get get
   * @var int|null
   */
  public $i_duration_custom = null;

  /**
   * User role by whom this api called.
   * For different roles different results might be generated.
   * {@link LoginRoleSid::STAFF} also gives the full names of the staff in `s_staff` of {@link ListModel::$a_staff} to
   * a user who has the access to the back office of the business.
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