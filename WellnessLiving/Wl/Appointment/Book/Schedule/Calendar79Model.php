<?php

namespace WellnessLiving\Wl\Appointment\Book\Schedule;

use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\Core\a\AGenderSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Service\Bundle\BundleScheduleEnum;
use WellnessLiving\Wl\Service\Bundle\BundleStaffEnum;

/**
 * Retrieves the calendar of the booking schedule for available appointments, with add-ons and with several staff
 * members on one appointment.
 *
 * The same as {@link Calendar78Model}, and the list of the staff members of one appointment,
 * {@link Calendar79Model::$a_uid_staff_list}, which is also a part of the key of the model.
 *
 * @method WlModelRequest get() Retrieves a list with all calendar days in specified period with available and unavailable appointment booking schedule.  Returns each day in the requested month marked as available or unavailable for booking the given  service at the given location. Availability is determined by the business schedule, holidays,  and staff availability for the selected date range.  On a client request (`uid` set, `is_staff` false), time slots with the exact same start time as the client's  own confirmed bookings of the same service are excluded.
 */
class Calendar79Model extends WlModelAbstract
{
  /**
   * A list with all calendar days in the specified month with
   * available and unavailable appointment bookings in the schedule.
   *
   * <dl>
   *   <dt>string `dt_date`</dt>
   *   <dd>Date item of the calendar.</dd>
   * 
   *   <dt>int `i_week`</dt>
   *   <dd>Number of day in week.</dd>
   * 
   *   <dt>bool `is_available`</dt>
   *   <dd>Whether booking is available for this day.</dd>
   * 
   *   <dt>bool `is_current`</dt>
   *   <dd>Whether date is current.</dd>
   * 
   *   <dt>bool `is_out`</dt>
   *   <dd>Whether date is out of current month or it's business/location closed date.</dd>
   * 
   *   <dt>bool `is_waitlist_only`</dt>
   *   <dd>Whether booking for this day available only in wait list.</dd>
   * 
   *   <dt>bool `is_week_end`</dt>
   *   <dd>Whether date is last day of the week.</dd>
   * 
   *   <dt>bool `is_week_start`</dt>
   *   <dd>Whether date is first day of the week.</dd>
   * 
   *   <dt>string `s_day`</dt>
   *   <dd>String representation of day number with leading zeroes.</dd>
   * 
   *   <dt>string `s_week`</dt>
   *   <dd>String representation of week day (one letter, i.e. "F").</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_date;

  /**
   * The list of staff members to limit the availability to. Empty means no limit.
   * Each element is the user key of a staff member. 
   *
   * When the list is set, only the times that a listed staff member can take are returned, and the suggested staff
   * member of each time is taken from this list.
   * The list is ignored when {@link DayTimeModel::$uid_staff} (or the legacy {@link DayTimeModel::$k_staff}) is set,
   * and for asset bookings.
   * Listed staff members who cannot take the booking (not configured for the service, without a work period at the
   * location, inactive) are skipped. When none of the listed staff members remains, no availability is returned.
   *
   * @get get
   * @var string[]
   */
  public $a_staff = [];

  /**
   * An array with a schedule of available appointment booking times.
   *
   * <dl>
   *   <dt>string `dt_date`</dt>
   *   <dd>Date of the calendar.</dd>
   * 
   *   <dt>string `dtu_date`</dt>
   *   <dd>Same moment as `dt_date`, converted to real UTC date and time, in MySQL format.</dd>
   * 
   *   <dt>int `i_count`</dt>
   *   <dd>The count of clients that have already booked this appointment.</dd>
   * 
   *   <dt>int `i_time`</dt>
   *   <dd>Integer representation of appointment schedule time.</dd>
   * 
   *   <dt>int `i_wait`</dt>
   *   <dd>The count of clients on the waiting list for this appointment.</dd>
   * 
   *   <dt>bool `is_waitlist`</dt>
   *   <dd>Whether the appointment can be booked only in a wait list.</dd>
   * 
   *   <dt>string `k_staff`</dt>
   *   <dd>
   *     **DEPRECATED** If this time is already occupied by any client and staff member
   * (but service capacity is not exhausted), this key contains key of staff member.
   *  Otherwise - `0`.
   *   </dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>
   *     If this time is already occupied by any client and staff member (but service capacity is not exhausted),
   *   this key contains user key of staff member.  Otherwise - `0`.
   *   </dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>String representation of appointment schedule time.</dd>
   * 
   *   <dt>string `uid_staff_suggest`</dt>
   *   <dd>
   *     User key of the staff member the system would assign for this time if the client booked with any staff member.
   * Populated only when no specific staff member is requested and the booking is not back-to-back.
   * When {@link DayTimeModel::$a_staff} is set, this is a staff member from that list.
   * 
   * `'0'` when not applicable or for asset bookings, and for an appointment type with several staff members
   * on one appointment, which one staff member does not describe.
   *   </dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_time;

  /**
   * Information about timezone.
   *
   * <dl>
   *   <dt>array|null `a_timezone`</dt>
   *   <dd>
   *     `null` if business settings doesn't allow client to adjust timezone, otherwise list of timezones:
   *     <dl>
   *       <dt>int `i_order`</dt>
   *       <dd>Timezone order.</dd>
   * 
   *       <dt>int `i_shift`</dt>
   *       <dd>Timezone shift from UTC in hours.</dd>
   * 
   *       <dt>bool `is_select`</dt>
   *       <dd>
   *         `true` for selected timezone - from {@link CalendarModel::$k_timezone} param or client's default timezone when param not set.
   *       </dd>
   * 
   *       <dt>string `k_timezone`</dt>
   *       <dd>Timezone key.</dd>
   * 
   *       <dt>string `s_title`</dt>
   *       <dd>Timezone name.</dd>
   * 
   *       <dt>string `text_abbr`</dt>
   *       <dd>Timezone abbreviation.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string|null `name`</dt>
   *   <dd>`null` if business settings doesn't allow client to adjust timezone, otherwise timezone input name.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_timezone_data = [];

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
   * The staff members who conduct the appointment together, in their order, the main one first. 
   *
   * For an appointment type with several staff members on one appointment. A day is available only when it has a time
   * at which every staff member of the list is free for the whole appointment, and the other places of the
   * appointment can be taken by other free staff members of the appointment type. If
   * {@link Calendar79Model::$uid_staff} is given too, it must be the first of the list.
   *
   * Every staff member of the list must provide the appointment type, otherwise the request is refused with the error
   * `staff-not-service`. A list of 2 or more staff members is refused with the error `staff-multiple-off` while the
   * business cannot book several staff members on one appointment yet.
   *
   * The list may not be longer than the number of the staff members of one appointment of the type, also for a staff
   * member who books ({@link Calendar79Model::$is_staff}): the search finds exactly that number. The finish and the
   * conflicts of a booking by a staff member take a longer list, up to 6 staff members.
   *
   * Not for an asset booking, a back-to-back booking, a service bundle, and not together with
   * {@link Calendar79Model::$a_staff}. Empty to search by {@link Calendar79Model::$uid_staff}.
   *
   * @get get
   * @var string[]
   */
  public $a_uid_staff_list = [];

  /**
   * Array with short week day's names (2 letters, i.e. 'Fr') for calendar month view. Week days order according to business's settings.
   *
   * <dl>
   *   <dt>int `i_day`</dt>
   *   <dd>Week day, one of the {@link ADateWeekSid} constants.</dd>
   * 
   *   <dt>string `html_week_day`</dt>
   *   <dd>Short week day's name (2 letters, i.e. 'Fr').</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_week_name = [];

  /**
   * Whether previous calendar period can be shown (start of shown period later than current date).
   *
   * @get result
   * @var bool
   */
  public $can_backwards = false;

  /**
   * The date to show the available appointment booking schedule.
   *
   * @get get,result
   * @var string
   */
  public $dt_date = '';

  /**
   * Maximum number of clients that can simultaneously book this service.
   * `null` for asset bookings where this limit does not apply.
   *
   * @get result
   * @var int|null
   */
  public $i_capacity = null;

  /**
   * Maximum number of clients that can be placed on the waitlist for this service.
   * `null` if waitlist is disabled, the waitlist has no capacity limit, or for asset bookings.
   *
   * @get result
   * @var int|null
   */
  public $i_capacity_waitlist = null;

  /**
   * The duration of the asset booking or custom appointment duration in minutes. Zero in case of service predefined duration.
   * In case of back-to-back booking - custom duration of first appointment.
   *
   * @get get
   * @var int
   */
  public $i_duration = 0;

  /**
   * An index of the selected asset. `0` for booking of service or if asset is not on layout.
   *
   * @get get
   * @var int
   */
  public $i_index = 0;

  /**
   * Last day of the week. One of {@link ADateWeekSid} constants.
   *
   * @get result
   * @var int
   */
  public $i_week_end;

  /**
   * First day of the week. One of {@link ADateWeekSid} constants.
   *
   * @get result
   * @var int
   */
  public $i_week_start;

  /**
   * The ID of the staff member's gender.
   * In case of back-to-back booking - staff gender of first appointment.
   * One of the {@link AGenderSid} constants. `0` means no limitations on staff gender.
   *
   * @get get
   * @var int
   */
  public $id_gender_staff = 0;

  /**
   * Determines whether multiple appointments are booked in back-to-back mode.
   *
   * @get get
   * @var bool
   */
  public $is_back_to_back = false;

  /**
   * If calendar should be displayed in month view mode.
   *
   * @get get
   * @var bool
   */
  public $is_month_view = true;

  /**
   * `true` if the services of {@link DayTimeModel::$s_appointment} are booked at one time, as the services of a
   * service bundle of {@link BundleScheduleEnum::SAME_TIME} are: a time is offered only when
   * every service of the list is free at it.
   *
   * `false` if they are booked one after another: every next service starts when the previous one ends, plus its
   * padding and the gap `i_gap` of {@link DayTimeModel::$s_appointment}.
   *
   * Set together with {@link DayTimeModel::$is_back_to_back}, which says that the list is booked as one request at
   * all.
   *
   * @get get
   * @var bool
   */
  public $is_same_time = false;

  /**
   * `true` if the request is made by staff member; in this case booking policy restrictions are ignored.
   * `false` if the request is made by client; booking policy restrictions are applied.
   *
   * @get get
   * @var bool
   */
  public $is_staff = false;

  /**
   * `true` if one staff member provides every service of {@link DayTimeModel::$s_appointment}, as the setting
   * {@link BundleStaffEnum::ONE_STAFF} of a service bundle asks: a time is offered only when one
   * staff member who provides every service of the bundle is free for all of them. `false` if every service takes a
   * staff member of its own.
   *
   * Set together with {@link DayTimeModel::$is_back_to_back}, which says that the list is booked as one request at
   * all.
   *
   * @get get
   * @var bool
   */
  public $is_staff_same = false;

  /**
   * `true` - search in all tabs.
   * `false` - search only for the selected bookable tab.
   *
   * Cannot be set simultaneously with {DayTimeApi::$k_class_tab}.
   *
   * @get get
   * @var bool
   */
  public $is_tab_all = false;

  /**
   * `true` - return service categories that have no staff members able to conduct them.
   * `false` - return only service categories that have staff members able to conduct them.
   *
   * @get get
   * @var bool
   */
  public $is_unavailable = false;

  /**
   * Whether list of available times contains slots with only waitlist booking available.
   *
   * @get result
   * @var bool
   */
  public $is_waitlist;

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
   * staff member of the appointment conducts them. They are available only for the booking of an appointment, not of
   * an asset, and not for the back-to-back booking.
   *
   * @get get
   * @var string
   */
  public $json_service_addon = '';

  /**
   * Current booking tab.
   * Only used for asset booking with "Allow clients to select a date and time, then the available asset" booking policy enabled.
   *
   * Cannot be set simultaneously with {DayTimeApi::$is_tab_all}.
   *
   * @get get
   * @var string|null
   */
  public $k_class_tab = null;

  /**
   * Location to show available appointment booking schedule.
   *
   * @get get,result
   * @post get
   * @var string
   */
  public $k_location = '0';

  /**
   * The resource key to show which days are available for booking.
   * Should be `0` in case of back-to-back booking.
   *
   * @get get
   * @var string
   */
  public $k_resource = '0';

  /**
   * The service key used for showing the available appointment booking schedule.
   * In case of back-to-back booking - service key of first appointment.
   *
   * @get get
   * @var string
   */
  public $k_service = '0';

  /**
   * The service bundle whose services are booked by this request. Primary key of the service bundle. An empty
   * string for a booking that is not a bundle.
   *
   * It marks the request as a booking of a bundle, which the booking window follows: the window of a bundle is one
   * for every service of it, the strictest of the windows of its services, and not the window of each service
   * measured from its own start.
   *
   * Set together with {@link DayTimeModel::$is_back_to_back}, which says that the services are booked as one request
   * at all.
   *
   * @get get
   * @var string
   */
  public $k_service_bundle = '';

  /**
   * Key of timezone.
   *
   * `null` if not set to use client's profile timezone.
   *
   * @get get
   * @var string|null
   */
  public $k_timezone = null;

  /**
   * The staff key to show what days are available for booking.
   *
   * For back-to-back booking ({@link DayTimeModel::$is_back_to_back} == `true`): array of appointments for back-to-back booking.
   * Converted to JSON string to be usable as model key. Each item is an array with next structure:
   *
   * <dl>
   *   <dt>array `a_addon`</dt>
   *   <dd>Array of appointment addons.</dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>Custom duration of the appointment in minutes. Zero in case of service predefined duration.</dd>
   * 
   *   <dt>int `i_gap`</dt>
   *   <dd>
   *     The gap between this service and the next one of a service bundle, in minutes: the time the client has
   * between the two services. Zero or absent where there is no gap, which is every booking but a bundle of
   * {@link BundleScheduleEnum::BACK_TO_BACK}.
   *   </dd>
   * 
   *   <dt>int `id_gender_staff`</dt>
   *   <dd>Staff gender. One of {@link AGenderSid} constants. Zero mean no limitations on staff gender.</dd>
   * 
   *   <dt>string `k_service`</dt>
   *   <dd>Service key. </dd>
   * 
   *   <dt>string `k_staff`</dt>
   *   <dd>**DEPRECATED** Staff key. Zero means any available staff.
   * </dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>Staff user key. Zero means any available staff. </dd>
   * </dl>
   * 
   * <dl>
   *   <dt>string `dtl_date`</dt>
   *   <dd>Local date and time of appointment start in MySQL format.</dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>Duration of the appointment in minutes.</dd>
   * 
   *   <dt>string `k_service`</dt>
   *   <dd>Service key. </dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>Staff user key. Zero means any available staff. </dd>
   * </dl>
   * @get get
   * @var string
   */
  public $s_appointment = '';

  /**
   * A list of service add-ons keys(encoded as JSON string).
   * In case of back-to-back booking - add-ons of first appointment.
   *
   * @get get
   * @var string
   */
  public $s_product = '';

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
   * The staff user key used for showing the available appointment booking schedule.
   * In case of back-to-back booking - staff user key of first appointment.
   * `0` means any available staff.
   *
   * @get get
   * @var string
   */
  public $uid_staff = '0';
}

?>