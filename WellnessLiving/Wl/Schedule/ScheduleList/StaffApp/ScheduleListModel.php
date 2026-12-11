<?php

namespace WellnessLiving\Wl\Schedule\ScheduleList\StaffApp;

use WellnessLiving\Core\Quiz\ResponseStatusSid;
use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsRepeatEndSid;
use WellnessLiving\Wl\Schedule\Design\OptionSid;
use WellnessLiving\Wl\Visit\WlVisitSid;
use WellnessLiving\Wl\WlServiceSid;

/**
 * Gets information about sessions (both classes and appointments) at a business on a given day.
 *
 * @method WlModelRequest get() Gets schedule of business {@link \Wl\Schedule\ScheduleList\StaffApp\ScheduleListApi::$k_business} for day {@link \Wl\Schedule\ScheduleList\StaffApp\ScheduleListApi::$dt_date}.  Returns all classes and appointments scheduled for the given business on the specified date, sorted chronologically. Supports both single-day and date-range modes, and includes full session details such as staff, visit counts, assets, and class images.
 */
class ScheduleListModel extends WlModelAbstract
{
  /**
   * Configuration options for schedule.
   * Key is option name, value is boolean.
   *
   * May contain the following keys:
   *
   * <dl>
   *   <dt>bool `is_appointment_cancel_recurring`</dt>
   *   <dd>If needed to show recurring canceled appointments on schedule.</dd>
   * 
   *   <dt>bool `is_appointment_cancel_single`</dt>
   *   <dd>If needed to show single canceled appointments on schedule.</dd>
   * 
   *   <dt>bool `is_class_cancel`</dt>
   *   <dd>If needed to show canceled classes on schedule.</dd>
   * </dl>
   * @get get
   * @var array
   */
  public $a_config = [];

  /**
   * The sessions present on the business schedule. These are sorted chronologically in ascending order.
   * Every element has the following keys:
   *
   * <dl>
   *   <dt>string[] `a_note`</dt>
   *   <dd>List of notes.</dd>
   * 
   *   <dt>array[]|null `a_quiz`</dt>
   *   <dd>
   *     List of quizzes.
   * Has next structure:
   * 
   * 
   * `null` if no quizzes for schedule item.
   *     <dl>
   *       <dt>int `id_status`</dt>
   *       <dd>Response status ID. One of {@link ResponseStatusSid} constants.</dd>
   * 
   *       <dt>bool `is_hide`</dt>
   *       <dd>Whether it's hidden. `true` quiz is hidden, `false` otherwise.</dd>
   * 
   *       <dt>bool `is_require`</dt>
   *       <dd>Whether it's required. `true` quiz is required, `false` otherwise.</dd>
   * 
   *       <dt>string `k_quiz`</dt>
   *       <dd>Quiz key. </dd>
   * 
   *       <dt>string `k_quiz_login`</dt>
   *       <dd>Quiz login key. </dd>
   * 
   *       <dt>string `k_quiz_response`</dt>
   *       <dd>Quiz response key. </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>Quiz title.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array `a_appointment_visit_info`</dt>
   *   <dd>
   *     Additional visit information about this appointment. Empty array if it's a class.
   *     <dl>
   *       <dt>int `id_visit`</dt>
   *       <dd>Visit id. One of {@link WlVisitSid} constants.</dd>
   * 
   *       <dt>bool `is_confirmed`</dt>
   *       <dd>`true` means that appointment was requested and confirmed by the staff.</dd>
   * 
   *       <dt>bool `is_deny`</dt>
   *       <dd>`true` means that appointment was requested and denied by the staff.</dd>
   * 
   *       <dt>bool `is_notify_request_accept`</dt>
   *       <dd>`true` means that the client will receive a notification, if appointment will be confirmed by the staff.</dd>
   * 
   *       <dt>bool `is_notify_request_deny`</dt>
   *       <dd>`true` means that the client will receive a notification, if appointment will be denied by the staff.</dd>
   * 
   *       <dt>bool `is_request`</dt>
   *       <dd>`true` means that appointment was requested, but not confirmed by the staff.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_resource`</dt>
   *   <dd>A list of assets involved in the session.
   * </dd>
   * 
   *   <dt>array[] `a_resource_padding`</dt>
   *   <dd>
   *     Padding of the assets of `a_resource`. Keys are asset keys, values are:
   * Classes are not padded. Whether to show the padding is up to the application.
   *     <dl>
   *       <dt>int `i_padding_after`</dt>
   *       <dd>Padding after each booking of the asset, in minutes. `0` if the asset has no padding after.</dd>
   * 
   *       <dt>int `i_padding_before`</dt>
   *       <dd>Padding before each booking of the asset, in minutes. `0` if the asset has no padding before.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_resource_removed`</dt>
   *   <dd>List of removed assets involved in the session.
   * </dd>
   * 
   *   <dt>string[] `a_staff`</dt>
   *   <dd>
   *     A list of staff members who will conduct the session.
   * 
   * Deprecated. Returned only for applications in the `APPS_USE_OLD_K_STAFF` allow-list.
   * New applications should use `a_uid_staff` instead.
   *   </dd>
   * 
   *   <dt>string[] `a_uid_staff`</dt>
   *   <dd>
   *     A list of staff members who will conduct the session.
   * For an appointment of several staff members, every one of them: the main staff member first, then the
   * others in their order.
   * 
   *   </dd>
   * 
   *   <dt>array `a_staff_info`</dt>
   *   <dd>
   *     Information about staff members who conduct this session.
   * For applications in the `APPS_USE_OLD_K_STAFF` allow-list, keys are staff keys.
   * 
   * For other applications, keys are staff user keys.
   * 
   * Every value is an array with the following data:
   *     <dl>
   *       <dt>string `text_staff`</dt>
   *       <dd>Staff full name.</dd>
   * 
   *       <dt>bool `is_staff_change`</dt>
   *       <dd>`true` means staff is substituted, `false` simple staff member.</dd>
   * 
   *       <dt>string `k_staff`</dt>
   *       <dd>
   *         Staff key. 
   * Returned only for applications in the `APPS_USE_OLD_K_STAFF` allow-list.
   *       </dd>
   * 
   *       <dt>string `uid_staff`</dt>
   *       <dd>Staff user key. </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_user`</dt>
   *   <dd>For appointments, this is a list of the names of users who are scheduled to attend the session.</dd>
   * 
   *   <dt>string[] `a_virtual_location`</dt>
   *   <dd>List of virtual locations. </dd>
   * 
   *   <dt>string `dt_date`</dt>
   *   <dd>The date/time of the session in UTC.</dd>
   * 
   *   <dt>string `dt_date_cancel`</dt>
   *   <dd>The date/time when the session was canceled in UTC. Only used for appointments.</dd>
   * 
   *   <dt>string `dt_date_local`</dt>
   *   <dd>The date/time of the session in local time.</dd>
   * 
   *   <dt>bool `has_quiz_uncompleted`</dt>
   *   <dd>`true` if has uncompleted quizzes, `false` otherwise.</dd>
   * 
   *   <dt>int `i_addon`</dt>
   *   <dd>The number of addons for the current appointment.
   * Set only if the current session is an appointment.</dd>
   * 
   *   <dt>int `i_book`</dt>
   *   <dd>The number of clients booked into the session.</dd>
   * 
   *   <dt>int `i_capacity`</dt>
   *   <dd>The maximum capacity of the session.</dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>The duration of the session in minutes.</dd>
   * 
   *   <dt>int `i_padding_after`</dt>
   *   <dd>The padding time after the session in minutes. Only used for appointments.</dd>
   * 
   *   <dt>int `i_padding_before`</dt>
   *   <dd>The padding time before the session in minutes. Only used for appointments.</dd>
   * 
   *   <dt>int `i_start`</dt>
   *   <dd>
   *     The start time in minutes after midnight.
   * For example, a class starting at 10:30 in the morning local time will have an `i_start` value of 630.
   *   </dd>
   * 
   *   <dt>int `i_wait`</dt>
   *   <dd>Count clients on waitlist.</dd>
   * 
   *   <dt>int `id_option`</dt>
   *   <dd>
   *     Appointment title display style.
   *  Set only for appointments, for others it will be equal to 0.
   *  Constants from {@link OptionSid}.
   *   </dd>
   * 
   *   <dt>int `id_service`</dt>
   *   <dd>The ID of the service type. One of {@link WlServiceSid} constants.</dd>
   * 
   *   <dt>bool `is_arrive`</dt>
   *   <dd>For appointments: `true` if user has checked-in; `false` otherwise.
   * For classes always `null`.</dd>
   * 
   *   <dt>bool `is_class_view`</dt>
   *   <dd>
   *     `true` if this class or event session is visible only through the "View other staff schedules"
   * permission and must be shown read-only (no attendance roster, no booked client identities,
   * and no edit, cancel, reschedule, or booking actions); `false` otherwise.
   *   </dd>
   * 
   *   <dt>bool `is_pay`</dt>
   *   <dd>For appointments: `true` if appointment is paid; `false` otherwise.
   * For classes always `null`.</dd>
   * 
   *   <dt>bool `is_phone_call`</dt>
   *   <dd>
   *     For appointments: `true` if the appointment was booked as a Phone Call; `false` otherwise.
   * This is the type of the service at the time of booking, so it stays `true` after the service is switched to another type.
   * For classes and events always `false`.
   *   </dd>
   * 
   *   <dt>bool `is_repeat`</dt>
   *   <dd>For appointments: `true` if appointment is recurring; `false` otherwise.
   * For classes always `null`.</dd>
   * 
   *   <dt>bool `is_ticket`</dt>
   *   <dd>
   *     `true` if the session belongs to a ticketed event, `false` otherwise.
   * Always `false` for classes, appointments, assets and events that are not ticketed.
   *   </dd>
   * 
   *   <dt>string `k_appointment`</dt>
   *   <dd>
   *     The appointment key. 
   * If the session isn't an appointment, this will be `0`.
   *   </dd>
   * 
   *   <dt>string `dt_confirm`</dt>
   *   <dd>
   *     Confirmation date for appointment in MySQL format. Will be zero date + time in case appointment
   * is not yet confirmed by client.
   *   </dd>
   * 
   *   <dt>string `k_class`</dt>
   *   <dd>
   *     The class key. 
   * If the session isn't a class, this will be `0`.
   *   </dd>
   * 
   *   <dt>string `k_class_period`</dt>
   *   <dd>
   *     The class period key. 
   * If the session isn't a class, this will be `0`.
   *   </dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>The location key for where the session takes place. </dd>
   * 
   *   <dt>string `k_service`</dt>
   *   <dd>
   *     This is the key of the appointment type, while `k_appointment` is the specific instance.
   * 
   * For other cases, this will be `0`.
   *   </dd>
   * 
   *   <dt>array `o_series`</dt>
   *   <dd>
   *     The series of a recurring appointment. Present only when `is_repeat` is `true`:
   *     <dl>
   *       <dt>int[] `a_week`</dt>
   *       <dd>
   *         The days of the week, sorted, one of {@link ADateWeekSid} each.
   * For a weekly series, the days of the series.
   * For a monthly series by the day of the week, the day of the week of the first session.
   * Empty for the others.
   *       </dd>
   * 
   *       <dt>string `dl_booked_end`</dt>
   *       <dd>
   *         The local date of the last session of the series that is booked and not cancelled.
   * A session of a denied request is not counted. Empty if there is no such session.
   *       </dd>
   * 
   *       <dt>string `dl_end`</dt>
   *       <dd>
   *         The local date when the series ends.
   * For a series with an end date, this date.
   * For a series of a number of sessions, the date of the last of these sessions.
   * Empty for an ongoing series, and when the date can not be found.
   *       </dd>
   * 
   *       <dt>int `i_day_month`</dt>
   *       <dd>The day of the month of a monthly series by the date. `0` for the others.</dd>
   * 
   *       <dt>int `i_period`</dt>
   *       <dd>How many `id_period` units are between two repeats.</dd>
   * 
   *       <dt>int `i_week_month`</dt>
   *       <dd>
   *         The number of the week in the month of a monthly series by the day of the week:
   * from `1` to `4`, or `-1` for the last week. `0` for the others.
   *       </dd>
   * 
   *       <dt>int `id_end`</dt>
   *       <dd>How the series ends. One of {@link RsRepeatEndSid}.</dd>
   * 
   *       <dt>int `id_period`</dt>
   *       <dd>The unit of the repeat. One of {@link ADurationSid}: day, week, month or year.</dd>
   * 
   *       <dt>bool `is_month`</dt>
   *       <dd>`true` for a monthly series by the date, `false` otherwise.</dd>
   * 
   *       <dt>bool `is_partial`</dt>
   *       <dd>
   *         `true` if the series is not booked to its end: it is stopped, nothing is booked,
   * an ongoing series is booked less than 30 days ahead, a series of a number of sessions is booked
   * before `dl_end`, or a series with an end date is booked before its last planned session.
   * `false` otherwise.
   *       </dd>
   * 
   *       <dt>bool `is_stopped`</dt>
   *       <dd>
   *         `true` if an ongoing series that is not cancelled can not be continued: its appointment type is
   * deleted, or its staff member is removed. `false` otherwise.
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>The name of the session.</dd>
   * 
   *   <dt>bool `show_quiz_icon`</dt>
   *   <dd>`true` when need show quiz icon, `false` otherwise.</dd>
   * 
   *   <dt>int `t_business_start`</dt>
   *   <dd>The earliest time the business where the session takes place, opens. In Unix format.</dd>
   * 
   *   <dt>int `t_business_end`</dt>
   *   <dd>The latest time the business where the session takes place, closes. In Unix format.</dd>
   * 
   *   <dt>string `text_alert`</dt>
   *   <dd>Alert message.</dd>
   * 
   *   <dt>string `text_color_background`</dt>
   *   <dd>The background color in hex representation as used on WellnessLiving.</dd>
   * 
   *   <dt>string `text_color_border`</dt>
   *   <dd>The border color in hex representation as used on WellnessLiving.</dd>
   * 
   *   <dt>string `text_quiz_title`</dt>
   *   <dd>Title for quiz icon.</dd>
   * 
   *   <dt>bool `is_virtual_service`</dt>
   *   <dd>`true` - If the business has at least one virtual service, `false` - otherwise.</dd>
   * 
   *   <dt>string `url_image`</dt>
   *   <dd>URL to image. Empty if image not exist.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_schedule;

  /**
   * The end date of the range from which the list of schedule sessions should be retrieved.
   *
   * This will be `null` if the range has no end date. If this value is used,
   * {@link ScheduleListModel::$dt_date} should not be set.
   *
   * @get get
   * @var string
   */
  public $dl_end = '';

  /**
   * The start date of the range from which the list of scheduled sessions should be retrieved.
   *
   * This will be `null` if the range has no start date. If this value is used,
   * {@link ScheduleListModel::$dt_date} should not be set.
   *
   * @get get
   * @var string
   */
  public $dl_start = '';

  /**
   * The date of the sessions in Coordinated Universal Time (UTC) and MySQL format.
   *
   * If this value is used, then
   * {@link ScheduleListModel::$dl_end} and
   * {@link ScheduleListModel::$dl_start} should not be set.
   *
   * @get get
   * @var string
   */
  public $dt_date = '';

  /**
   * `true` - If the business has at least one virtual service, `false` - otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_virtual_service;

  /**
   * Business key.
   *
   * @delete get
   * @get get
   * @post get
   * @put get
   * @var string
   */
  public $k_business = null;

  /**
   * User key.
   *
   * @delete get
   * @get get
   * @post get
   * @put get
   * @var string
   */
  public $uid = null;
}

?>