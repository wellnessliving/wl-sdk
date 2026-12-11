<?php

namespace WellnessLiving\Wl\Appointment\Book\Conflict;

use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Appointment\Book\Finish\FinishModel;
use WellnessLiving\Wl\Appointment\Book\Finish\FinishMultipleModel;
use WellnessLiving\Wl\Appointment\Edit\EditRangeSid;

/**
 * Appointment booking conflicts data for multiple users.
 *
 * @method WlModelRequest get() Gets booking conflicts.  Validates the requested date, duration, location, staff member, and either the selected asset or service, then checks for scheduling conflicts (staff working hours, holidays, asset availability) and, for services with an age restriction, for client age conflicts. The result is written to {@link \Wl\Appointment\Book\Conflict\Conflict56Api::$a_conflict}.
 */
class Conflict56Model extends WlModelAbstract
{
  /**
   * List of appointment booking conflicts.
   *
   * <dl>
   *   <dt>string[] `a_resource`</dt>
   *   <dd>Titles of assets that cause the conflict. Not empty only if the conflict is caused by assets.</dd>
   * 
   *   <dt>array `a_session`</dt>
   *   <dd>
   *     The appointment session that makes the staff member busy: an appointment of the same service, staff
   * member, location and start time that other clients already hold, and that has no room for the clients of
   * the request. Given only for a conflict of the staff member of a service booking, and only to a user who
   * may book appointments for other clients in the business. Absent for every other conflict and for the other
   * users. 
   *     <dl>
   *       <dt>array[] `a_client`</dt>
   *       <dd>
   *         The clients who hold the session, one for each booked, attended or pending visit, in the order of the
   *   visits:
   *         <dl>
   *           <dt>string `text_name`</dt>
   *           <dd>Full name of the client, or the word "Walk-in" for a walk-in.</dd>
   * 
   *           <dt>string|null `uid`</dt>
   *           <dd>Key of the client. `null` for a walk-in.
   * </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>string[] `a_uid_wait`</dt>
   *       <dd>
   *         The clients of the request who are already on the wait list of the session, in the order of the request.
   *   
   *       </dd>
   * 
   *       <dt>int `i_wait`</dt>
   *       <dd>Number of the clients on the wait list of the session, including the clients awaiting
   *   confirmation.</dd>
   * 
   *       <dt>int `i_wait_confirm`</dt>
   *       <dd>Number of the clients on the wait list of the session who are awaiting confirmation, and only
   *   them.</dd>
   * 
   *       <dt>bool `is_wait_enabled`</dt>
   *       <dd>
   *         `true` if the wait list of the service is on, so clients may be added to the wait list of the session;
   *   `false` otherwise. 
   *       </dd>
   * 
   *       <dt>bool `is_wait_full`</dt>
   *       <dd>
   *         `true` if no client may join the session, also not by the wait list: the wait list is full, or the wait
   *   lists are off and the session is full. `false` otherwise.
   *       </dd>
   * 
   *       <dt>string `k_appointment`</dt>
   *       <dd>
   *         Key of the appointment of the session, the lowest key among its appointments with a booked, attended
   *   or pending visit. 
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `dt_date_global`</dt>
   *   <dd>Date and time of the conflict in UTC, in MySQL format.</dd>
   * 
   *   <dt>string `dt_date_local`</dt>
   *   <dd>Date and time of the conflict in the location timezone, in MySQL format.</dd>
   * 
   *   <dt>string `html_title`</dt>
   *   <dd>Message describing a client age restriction conflict, already HTML-escaped.</dd>
   * 
   *   <dt>bool `is_age_conflict`</dt>
   *   <dd>`true` if the conflict is caused by a client age restriction.</dd>
   * 
   *   <dt>bool `is_holiday`</dt>
   *   <dd>`true` if the conflict is caused by a holiday, `false` for another reason.</dd>
   * 
   *   <dt>bool `is_staff_conflict`</dt>
   *   <dd>`true` if the conflict is caused by the staff member's working hours, `false` for another reason.</dd>
   * 
   *   <dt>string `k_staff`</dt>
   *   <dd>Staff member key, kept only for applications still using the deprecated legacy staff identifier.</dd>
   * 
   *   <dt>string `text_staff`</dt>
   *   <dd>Name of the staff member who conducts the appointment.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>User ID of the client whose age restriction caused the conflict.</dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>Staff member user ID resolved for the conflict entry.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_conflict = [];

  /**
   * List of add-ons.
   *
   * @get get
   * @var string[]
   */
  public $a_product = [];

  /**
   * Data of appointment repeat.
   * See key `a_repeat` of {@link FinishModel::$a_book_data} for details.
   *
   * `null` if repeat is not required. Empty array if the appointment is not recurring, otherwise: 
   *
   * <dl>
   *   <dt>int[] `a_week`</dt>
   *   <dd>
   *     Days of week when the appointment repeats. One of {@link ADateWeekSid} constants.
   *    Empty if the appointment does not repeat weekly.
   *   </dd>
   * 
   *   <dt>string `dl_end`</dt>
   *   <dd>Date when the repeat cycle stops. Empty if the repeat cycle does not stop at a certain date.</dd>
   * 
   *   <dt>int `i_occurrence`</dt>
   *   <dd>
   *     Number of occurrences after which the repeat cycle stops. Empty if the repeat cycle does
   *    not stop after a certain number of occurrences.
   *   </dd>
   * 
   *   <dt>int `i_period`</dt>
   *   <dd>Frequency of the repeat cycle.</dd>
   * 
   *   <dt>int `id_period`</dt>
   *   <dd>Measurement unit of `i_period`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>bool `is_month`</dt>
   *   <dd>
   *     `true` if the appointment repeats monthly on the same date, `false` if it repeats
   *    monthly on the same day of the week, `null` if the appointment does not repeat monthly.
   *   </dd>
   * </dl>
   * @get get
   * @var null|array
   */
  public $a_repeat = null;

  /**
   * List of assets.
   *
   * May be specified for service booking only.
   *
   * <dl>
   *   <dt>int `i_index`</dt>
   *   <dd>Asset index in layout.</dd>
   * 
   *   <dt>string `k_resource`</dt>
   *   <dd>Asset key. </dd>
   * </dl>
   * @get get
   * @var array[]
   */
  public $a_resource = [];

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
   * New weekdays for a weekly forward reschedule, constants of {@link ADateWeekSid}.
   * Empty to keep the current weekdays.
   *
   * @get get
   * @var int[]
   */
  public $a_week = [];

  /**
   * First local date of the bounded reschedule range, in MySQL format.
   * Required for {@link EditRangeSid::RANGE}; empty otherwise.
   *
   * @get get
   * @var string
   */
  public $dl_edit_from = '';

  /**
   * Last local date of the bounded reschedule range, in MySQL format.
   * Required for {@link EditRangeSid::RANGE}; empty otherwise.
   *
   * @get get
   * @var string
   */
  public $dl_edit_to = '';

  /**
   * Date/time of appointment. In location timezone.
   *
   * @get get
   * @var string
   */
  public $dt_date = '';

  /**
   * Appointment duration.
   * Must be specified for asset booking only.
   *
   * @get get
   * @var int
   */
  public $i_duration = 0;

  /**
   * Scope of a staff reschedule of a recurring appointment.
   *
   * Omitted or {@link EditRangeSid::ONCE} keeps the existing single-session behavior.
   * A wider scope keeps each session's calendar date and checks its new time in the destination location.
   * Each returned `dt_date_global` is the key of that session's conflict solution on the write.
   *
   * @get get
   * @var int
   * @see EditRangeSid
   */
  public $id_edit_range = 1;

  /**
   * If `true`, the client is a walk-in. Otherwise, this will be `false`.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_walk_in = false;

  /**
   * Appointment key. Empty for a new appointment.
   *
   * @get get
   * @var string
   */
  public $k_appointment = '0';

  /**
   * A session of a recurring series to extend. Empty for a booking that does not extend a series.
   *
   * Given, the request checks the new sessions of the series as {@link FinishMultipleModel::$a_book_data} books them
   * (key `k_appointment_extend` of a provider): `dt_date` is the first new session, `a_repeat` has only the new end
   * of the series (`id_end` with `i_occurrence`, the new total of the sessions, or with `dl_end`, the new last day),
   * and the pattern, the staff member and the time of the sessions are the ones of the series. The conflicts are
   * the ones of the new sessions alone. Requires exactly one client, who is the client of the series, a staff
   * member with access to the back office, no `k_appointment` and no `id_edit_range` other than
   * {@link EditRangeSid::ONCE}.
   *
   * @get get
   * @var string
   */
  public $k_appointment_extend = '0';

  /**
   * Location to show available appointment booking schedule.
   *
   * @get get,result
   * @post get
   * @var string
   */
  public $k_location = '0';

  /**
   * Asset key. Empty for service booking.
   *
   * @get get
   * @var string
   */
  public $k_resource = '0';

  /**
   * Service key. Empty for asset booking.
   *
   * @get get
   * @var string
   */
  public $k_service = '0';

  /**
   * Staff member key.
   *
   * @get get
   * @var string
   * @deprecated Use {@link Conflict56Model::$uid_staff}.
   */
  public $k_staff = '0';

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

  /**
   * Staff member user key.
   *
   * @get get
   * @var string
   */
  public $uid_staff = '0';
}

?>