<?php

namespace WellnessLiving\Wl\Appointment\Info;

use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Appointment\WlAppointmentPaySid;
use WellnessLiving\Wl\RsAppointmentRequestSid;
use WellnessLiving\Wl\RsRepeatEndSid;
use WellnessLiving\Wl\Schedule\Design\StaffNameSid;
use WellnessLiving\Wl\Virtual\VirtualProviderSid;

/**
 * Appointment information.
 *
 * @method WlModelRequest get() Gets information about appointment.  Returns detailed information about the specified appointment, including service details, staff member, date and time in the location's timezone, booking status, client information, and any associated assets or add-ons. Access is validated against the current user's permissions.
 */
class InfoModel extends WlModelAbstract
{
  /**
   * Next appointment data, or empty array if there are no appointments in the future:
   *
   * <dl>
   *   <dt>string `dt_date_local`</dt>
   *   <dd>Start date and time of the next appointment in local time in MySQL format.</dd>
   * 
   *   <dt>bool `has_note`</dt>
   *   <dd>`true` if visit has a note, `false` otherwise.</dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>Duration of the next appointment in minutes.</dd>
   * 
   *   <dt>bool `can_view`</dt>
   *   <dd>`true` if employees (staff) can view this appointment, `false` otherwise.</dd>
   * 
   *   <dt>string `k_appointment`</dt>
   *   <dd>Next appointment key. </dd>
   * 
   *   <dt>string `k_visit`</dt>
   *   <dd>Visit key of next appointment.</dd>
   * 
   *   <dt>string `text_appointment_title`</dt>
   *   <dd>Title of next appointment.</dd>
   * 
   *   <dt>string `text_staff_name`</dt>
   *   <dd>
   *     Name of the staff member. For a request from the back office of the business, the full first and last name,
   *   for example `Anne Smith`. Otherwise in the form that the business shows to clients (the setting of the
   *   business, one of {@link StaffNameSid} constants).
   * <p>Empty if no staff assigned.</p>
   *   </dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_next;

  /**
   * Previous appointment data, or empty array if there are no appointments in the past:
   *
   * <dl>
   *   <dt>string `dt_date_local`</dt>
   *   <dd>Start date and time of the previous appointment in local time in MySQL format.</dd>
   * 
   *   <dt>bool `has_note`</dt>
   *   <dd>`true` if visit has a note, `false` otherwise.</dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>Duration of the previous appointment in minutes.</dd>
   * 
   *   <dt>bool `can_view`</dt>
   *   <dd>`true` if employees (staff) can view this appointment, `false` otherwise.</dd>
   * 
   *   <dt>string `k_appointment`</dt>
   *   <dd>Previous appointment key. </dd>
   * 
   *   <dt>string `k_visit`</dt>
   *   <dd>Visit key of previous appointment.</dd>
   * 
   *   <dt>string `text_appointment_title`</dt>
   *   <dd>Title of previous appointment.</dd>
   * 
   *   <dt>string `text_staff_name`</dt>
   *   <dd>
   *     Name of the staff member. For a request from the back office of the business, the full first and last name,
   *   for example `Anne Smith`. Otherwise in the form that the business shows to clients (the setting of the
   *   business, one of {@link StaffNameSid} constants).
   * <p>Empty if no staff assigned.</p>
   *   </dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_previous;

  /**
   * List of questions and answers:
   *
   * <dl>
   *   <dt>int `i_size`</dt>
   *   <dd>Size of rows for answer.</dd>
   * 
   *   <dt>bool `is_multiple`</dt>
   *   <dd>`true` if `i_size` greater than 1, `false` otherwise. Can be empty if answer is loaded.</dd>
   * 
   *   <dt>string `s_answer`</dt>
   *   <dd>Answer for `s_question`.</dd>
   * 
   *   <dt>string `s_key`</dt>
   *   <dd>Answer key.</dd>
   * 
   *   <dt>string `s_question`</dt>
   *   <dd>Question.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_question = [];

  /**
   * Repeat settings for appointment reschedule.
   *
   * Empty array for non-recurring appointment.
   *
   * Has next keys:
   *
   * <dl>
   *   <dt>int[] `a_week`</dt>
   *   <dd>Days of week to repeat appointment. Constants from {@link ADateWeekSid}.</dd>
   * 
   *   <dt>string `dl_edit_from`</dt>
   *   <dd>Start date for range edit in location timezone.
   *   This is a current appointment date.</dd>
   * 
   *   <dt>string `dl_edit_to`</dt>
   *   <dd>
   *     End date for range edit in location timezone.
   *   This is a date of last created appointment in repeatable group.
   *   </dd>
   * 
   *   <dt>string `dl_end`</dt>
   *   <dd>
   *     Date when the repeat cycle stops, in location timezone.
   * Empty if the repeat cycle does not stop at a certain date.
   *   </dd>
   * 
   *   <dt>int `i_occurrence`</dt>
   *   <dd>
   *     Number of occurrences after that the repeat cycle stops.
   * `0` if the repeat cycle does not stop after a certain number of occurrences.
   *   </dd>
   * 
   *   <dt>int `i_period`</dt>
   *   <dd>Frequency of the repeats. For example, `2` for every second week.</dd>
   * 
   *   <dt>int `id_end`</dt>
   *   <dd>Type of repeat cycle end. One of {@link RsRepeatEndSid} constants.</dd>
   * 
   *   <dt>int `id_period`</dt>
   *   <dd>Measurement unit of `i_period`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>bool `is_month`</dt>
   *   <dd>
   *     `true` if the appointment repeats monthly at the same date.
   * `false` if the appointment repeats monthly at the same week day or does not repeat monthly.
   *   </dd>
   * 
   *   <dt>string `s_time`</dt>
   *   <dd>
   *     Current appointment local start time in MySQL time format (`HH:MM:SS`).
   *  <p><b>WARNING!</b></p>
   *  <p>If the session you are starting the reschedule with was previously changed, its time may NOT match
   *  the time of the remaining sessions.</p>
   *   </dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_repeat = [];

  /**
   * How the request of the appointment was answered and who answered it, or `null` if the appointment was not
   * requested or its request is not answered yet: 
   *
   * The first answer counts for every staff member of an appointment of several staff members, so this tells a
   * staff member who answers later that the request was answered already, by whom and how. It is given to a staff
   * member of the business or an administrator only, `null` for a client.
   *
   * <dl>
   *   <dt>int `id_request_status`</dt>
   *   <dd>
   *     How the request was answered: accepted or denied. One of {@link RsAppointmentRequestSid} constants,
   * `APPROVE` or `DENY`.
   *   </dd>
   * 
   *   <dt>string|null `text_name`</dt>
   *   <dd>Full name of the user who answered, `null` if the answer came without a user.</dd>
   * 
   *   <dt>string|null `uid_answer`</dt>
   *   <dd>
   *     Key of the user who answered, a staff member of the appointment as a rule, `null` if the answer came
   * without a user. 
   *   </dd>
   * </dl>
   * @get result
   * @var array|null
   */
  public $a_request_answer = null;

  /**
   * List of assets used by this appointment. Each element contains: 
   *
   * <dl>
   *   <dt>int `i_color_background`</dt>
   *   <dd>Background color of the asset as an integer (RGB).</dd>
   * 
   *   <dt>int `i_color_border`</dt>
   *   <dd>Border color of the asset as an integer (RGB).</dd>
   * 
   *   <dt>int `i_index`</dt>
   *   <dd>Index of the booked asset slot.</dd>
   * 
   *   <dt>bool `is_remove`</dt>
   *   <dd>`true` if the asset was removed from the booking, `false` otherwise.</dd>
   * 
   *   <dt>string `k_resource`</dt>
   *   <dd>Asset key. </dd>
   * 
   *   <dt>string `k_resource_type`</dt>
   *   <dd>Asset category key. </dd>
   * 
   *   <dt>string `s_resource`</dt>
   *   <dd>Asset name.</dd>
   * 
   *   <dt>string `s_resource_type`</dt>
   *   <dd>Asset category name.</dd>
   * 
   *   <dt>string `text_resource_alias`</dt>
   *   <dd>Display alias for the asset slot, if configured.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_resource;

  /**
   * List of appointment add-ons. Every element has next keys:
   *
   * <dl>
   *   <dt>string[] `a_login_product`</dt>
   *   <dd>
   *     List of purchased product keys. Empty if no products were purchased. Each element:
   *     <dl>
   *       <dt>string `k_login_product`</dt>
   *       <dd>Purchased product key. </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `k_login_product`</dt>
   *   <dd>Deprecated, always `null`.</dd>
   * 
   *   <dt>string `k_shop_product`</dt>
   *   <dd>Primary key of add-on.</dd>
   * 
   *   <dt>string `k_shop_product_option`</dt>
   *   <dd>Add-on option. </dd>
   * 
   *   <dt>string `m_amount`</dt>
   *   <dd>Price that it adds to an appointment.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_shop_product_option;

  /**
   * Staff members who conduct this appointment: the main staff member first (the one of `uid_staff`), then the
   * others in their order. Empty if no staff member conducts it (an asset is booked).
   *
   * @get result
   * @var string[]
   */
  public $a_uid_staff_list = [];

  /**
   * Date/time of appointment in location timezone.
   *
   * @get result
   * @var string
   */
  public $dt_date_local;

  /**
   * Date and time when the booking was made, in UTC, in MySQL format.
   *
   * Returned only to staff with the privilege to view the appointment.
   * `null` for every other user, or when the date of the booking is not known.
   *
   * @get result
   * @var string|null
   */
  public $dtu_book = null;

  /**
   * The date and time when the appointment was cancelled, in UTC in MySQL format, for example `2026-03-06 09:00:00`.
   *
   * An empty string if the appointment is not cancelled (also if it is marked as a no-show and was not cancelled),
   * and if the current user has no staff access to the appointment (a client who reads their own appointment).
   *
   * @get result
   * @var string
   */
  public $dtu_cancel = '';

  /**
   * Background color of the appointment on the schedule (RGB).
   *
   * Uses the service color, or the asset color for a booking with no service.
   *
   * @get result
   * @var int
   */
  public $i_color_background = 0;

  /**
   * Border color of the appointment on the schedule (RGB).
   *
   * Uses the service color, or the asset color for a booking with no service.
   *
   * @get result
   * @var int
   */
  public $i_color_border = 0;

  /**
   * Appointment duration (in minutes).
   *
   * @get result
   * @var int|null
   */
  public $i_duration;

  /**
   * Index of booked asset.
   *
   * @get result
   * @var int|null
   */
  public $i_index;

  /**
   * Status of appointment payment. One of {@link WlAppointmentPaySid} constants.
   *
   * @get result
   * @var int
   */
  public $id_appointment_pay;

  /**
   * Virtual provider ID.
   *
   * `null` for non-virtual services.
   *
   * @get result
   * @var int|null
   * @see VirtualProviderSid
   */
  public $id_virtual_provider;

  /**
   * Whether a user marked the appointment as cancelled or as a no-show.
   *
   * `true` if a user marked it: a staff member, or a user who is not an active staff member of the business (then
   * `text_cancel_name` is `Admin`). `false` if no user marked it: the automatic attendance tracking did, or the
   * system removed a request of the appointment that was neither approved nor denied (then `text_cancel_name` says
   * that the request was not paid or approved in time). The schedule shows the first case as "Marked as ... by ..."
   * and the second one as "Marked as ... via ...".
   *
   * Also `false` if the appointment is not marked as cancelled (early or late) or as a no-show, and if the current
   * user has no staff access to the appointment (a client who reads their own appointment).
   *
   * @get result
   * @var bool
   */
  public $is_cancel_staff = false;

  /**
   * Whether the booking was made as a Phone Call.
   *
   * This is the type of the service at the time of booking. It stays `true` after the service is switched to another type,
   * so it can differ from `id_virtual_provider`. `false` otherwise (in-person, virtual, class visits).
   *
   * @get result
   * @var bool
   */
  public $is_phone_call = false;

  /**
   * Whether the service is virtual.
   *
   * `null` for non-virtual services.
   *
   * @get result
   * @var bool
   */
  public $is_virtual;

  /**
   * Appointment key to get information for.
   *
   * @get get
   * @var string
   */
  public $k_appointment = '0';

  /**
   * Location key.
   *
   * @get result
   * @var string
   */
  public $k_location;

  /**
   * Purchased promotion which provides this appointment.
   *
   * @get result
   * @var string|null
   */
  public $k_login_promotion;

  /**
   * Asset key.
   *
   * @get result
   * @var string|null
   */
  public $k_resource;

  /**
   * Asset category key.
   *
   * @get result
   * @var string|null
   */
  public $k_resource_type;

  /**
   * Service key.
   *
   * @get result
   * @var string|null
   */
  public $k_service;

  /**
   * Service category key.
   *
   * @get result
   * @var string|null
   */
  public $k_service_category;

  /**
   * Purchased drop-in which provides this appointment.
   *
   * @get result
   * @var string|null
   */
  public $k_session_pass;

  /**
   * Staff member who conducts this appointment.
   *
   * Deprecated: returned only for a limited list of third-party apps to keep backward compatibility.
   * Use `uid_staff` instead.
   *
   * @get result
   * @var string|null
   */
  public $k_staff = null;

  /**
   * Who made the booking, as plain text, the same as the class roster shows it.
   *
   * The full name of the staff member, the client or the relative who booked, or a label such as `AI`, `GymPass`,
   * `System` or `Admin`. The labels are translated into the language of the user.
   *
   * Returned only to staff with the privilege to view the appointment.
   * `null` for every other user.
   *
   * @get result
   * @var string|null
   */
  public $text_book_by = null;

  /**
   * Who marked the appointment as cancelled or as a no-show, translated to the language of the current user.
   *
   * The full name of the staff member who marked it. `Admin` if the user who marked it is not an active staff member
   * of the business. If no user marked it (see `is_cancel_staff`): `automatic removal of a request that was not paid
   * or approved in time` if the system removed a request of the appointment that was neither approved nor denied,
   * and `automatic attendance tracking` otherwise.
   *
   * An empty string if the appointment is not marked as cancelled (early or late) or as a no-show, and if the
   * current user has no staff access to the appointment (a client who reads their own appointment).
   *
   * @get result
   * @var string
   */
  public $text_cancel_name = '';

  /**
   * The reason of the cancel, as it was entered when the appointment was cancelled.
   *
   * An empty string if no reason was given, if the appointment is not marked as cancelled (early or late) or as a
   * no-show, and if the current user has no staff access to the appointment (a client who reads their
   * own appointment).
   *
   * @get result
   * @var string
   */
  public $text_cancel_reason = '';

  /**
   * Phone number the staff calls for this Phone Call booking.
   *
   * The number in the international E.164 format, for example `+15550101001`.
   * `null` if the booking is not a Phone Call or has no number.
   * The number is returned wherever the appointment is returned, like the meeting link of a virtual appointment.
   *
   * @get result
   * @var string|null
   */
  public $text_phone = null;

  /**
   * Title of the appointment.
   *
   * @get result
   * @var string
   */
  public $text_title;

  /**
   * User for whom this appointment was booked.
   *
   * @get result
   * @var string
   */
  public $uid_appointment;

  /**
   * User who made the booking.
   *
   * Returned only to staff with the privilege to view the appointment.
   * `null` for every other user, or when the booking has no author (a booking of the system or an import).
   *
   * @get result
   * @var string|null
   */
  public $uid_book = null;

  /**
   * Staff member who conducts this appointment.
   *
   * @get result
   * @var string|null
   */
  public $uid_staff;

  /**
   * The absolute URL of the profile of the staff member named in `text_cancel_name`, for example
   * `https://example.com/rs/staff-edit.html?k_staff=12345`.
   *
   * An empty string if `text_cancel_name` is not the name of an active staff member of the business, if the
   * appointment is not marked as cancelled (early or late) or as a no-show, and if the current user has no staff
   * access to the appointment (a client who reads their own appointment).
   *
   * @get result
   * @var string
   */
  public $url_cancel_staff = '';
}

?>