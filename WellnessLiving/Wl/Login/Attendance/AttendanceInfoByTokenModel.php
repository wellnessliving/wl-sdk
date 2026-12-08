<?php

namespace WellnessLiving\Wl\Login\Attendance;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Schedule\Page\WlVisitNoteSid;
use WellnessLiving\Wl\WlPrivilegeSid;
use WellnessLiving\Wl\WlSaleSid;
use WellnessLiving\Wl\WlServiceSid;

/**
 * Displays information for certain sessions.
 * Version of {@link AttendanceInfoModel} for access validation by security token.
 *
 * @method WlModelRequest get() Returns detailed information about a single class period, appointment, or asset session.  Accepts either a class period key with a local date or an appointment key, validates access, and returns scheduling details including title, start and end times, location, staff, assets, service type, and default purchase option information.
 */
class AttendanceInfoByTokenModel extends WlModelAbstract
{
  /**
   * Additional visit information about this appointment. Empty array if it's not an appointment:
   *
   * <dl>
   *   <dt>bool `is_deny`</dt>
   *   <dd>`true` means that appointment was requested and denied by the staff.</dd>
   * 
   *   <dt>bool `is_notify_request_accept`</dt>
   *   <dd>`true` means that the client will receive a notification, if appointment will be confirmed by the staff.</dd>
   * 
   *   <dt>bool `is_notify_request_deny`</dt>
   *   <dd>`true` means that the client will receive a notification, if appointment will be denied by the staff.</dd>
   * 
   *   <dt>bool `is_request`</dt>
   *   <dd>`true` means that appointment was requested, but not confirmed by the staff.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_appointment_visit_info = [];

  /**
   * Service logo information:
   *
   * <dl>
   *   <dt>bool `is_empty`</dt>
   *   <dd>Whether service image is empty.</dd>
   * 
   *   <dt>string `s_url`</dt>
   *   <dd>Url link to image.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_logo = null;

  /**
   * Default purchase option information.
   *
   * <dl>
   *   <dt>int|null `id_sale`</dt>
   *   <dd>
   *     The sale item type, one of the {@link WlSaleSid} constants.
   * This will be `null` if the class has no default Purchase Option, or it sets to "Drop-in rate".
   *   </dd>
   * 
   *   <dt>string|null `k_id`</dt>
   *   <dd>
   *     The default Purchase Option key. 
   * This will be `null` if the class has no default Purchase Option, or it sets to "Drop-in rate".
   *   </dd>
   * 
   *   <dt>bool `is_single_default`</dt>
   *   <dd>If the default Purchase Option is set to "Drop-in rate" then the value will be `true`, `false` otherwise.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_purchase_option_default = [];

  /**
   * Assets which are bound to this session.
   *
   * @get result
   * @var string[]
   */
  public $a_resource = null;

  /**
   * Asset layouts of session:
   *
   * <dl>
   *   <dt>array `a_client`</dt>
   *   <dd>
   *     List of clients who occupy assets of class.
   * It is a double nesting array.
   * Keys -  Sub keys - asset index.
   * Values - sub array with keys:
   *     <dl>
   *       <dt>string `text_client`</dt>
   *       <dd>User's name.</dd>
   * 
   *       <dt>string `uid`</dt>
   *       <dd>User's primary key.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_resource_available`</dt>
   *   <dd>Key of asset. </dd>
   * 
   *   <dt>string `k_resource_layout`</dt>
   *   <dd>Key of layout. </dd>
   * 
   *   <dt>string `text_resource_type`</dt>
   *   <dd>Title of asset category.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_resource_layout = null;

  /**
   * List of staff members who provide service:
   *
   * <dl>
   *   <dt>array `a_logo`</dt>
   *   <dd>
   *     Data of staff member's photo. Empty if staff has no photo. Otherwise contains next keys:
   *     <dl>
   *       <dt>int `i_height`</dt>
   *       <dd>Height in pixels.</dd>
   * 
   *       <dt>int `i_width`</dt>
   *       <dd>Width in pixels.</dd>
   * 
   *       <dt>string `url_logo`</dt>
   *       <dd>Image URL.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `k_staff`</dt>
   *   <dd>deprecated Legacy staff key. Returned only for applications from allow-list.</dd>
   * 
   *   <dt>string|null `k_staff_pay`</dt>
   *   <dd>
   *     Key of the pay rate that pays the staff member for the session: the pay rate of the staff member in the
   * session, otherwise the default pay rate of the staff member in the business.
   * 
   * `null` if the staff member has neither, or if the pay rate is not found in the business.
   * Returned only for a class session and only when the current user has the
   * {@link WlPrivilegeSid::STAFF_PAY_ALL} privilege in the business.
   *   </dd>
   * 
   *   <dt>string `text_staff_pay`</dt>
   *   <dd>
   *     Title of the pay rate `k_staff_pay`. An empty string if `k_staff_pay` is `null`.
   * Returned only together with `k_staff_pay`.
   *   </dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>Staff user key. </dd>
   * 
   *   <dt>string `html_firstname`</dt>
   *   <dd>Staff member's first name.</dd>
   * 
   *   <dt>string `html_lastname`</dt>
   *   <dd>Staff member's last name.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_staff = null;

  /**
   * Confirmation date+time of appointment in MySQL format. If client never confirmed, will be zero date + time.
   *
   * @get result
   * @var string
   */
  public $dt_confirm = '';

  /**
   * Start date of the session in MySQL format in GMT.
   *
   * @get result
   * @var string
   */
  public $dt_date_global = null;

  /**
   * Start date of the class in MySQL format in local time.
   *
   * @get get
   * @var string
   */
  public $dt_date_local = '';

  /**
   * End date and time of the session in MySQL format in local timezone.
   *
   * @get result
   * @var string
   */
  public $dtl_end = '';

  /**
   * End date and time of the session in MySQL format in GMT.
   *
   * @get result
   * @var string
   */
  public $dtu_end = '';

  /**
   * Date and time in UTC when the visit is promoted from wait list to active list.
   * Not empty for appointments.
   *
   * @get result
   * @var string
   */
  public $dtu_wait_promote = '';

  /**
   * Whether notes added to visit.
   *
   * @get result
   * @var bool
   */
  public $has_note = null;

  /**
   * Duration of the session in minutes.
   *
   * @get result
   * @var int
   */
  public $i_duration;

  /**
   * Type of note. One of {@link WlVisitNoteSid} constants. `false` if notes not allowed.
   *
   * @get result
   * @var int|false
   */
  public $id_note = null;

  /**
   * Service type, one of {@link WlServiceSid}.
   *
   * @get result
   * @var int
   */
  public $id_service = null;

  /**
   * Whether the schedule of this class or event session is offered on `ClassPass`.
   *
   * `true` if the schedule is offered on `ClassPass`, `false` if it is not. The value is the setting of the schedule
   * and does not depend on the `ClassPass` integration of the business: whether the integration is active is told by
   * {@link AttendanceInfoModel::$is_class_pass_available}.
   * `null` for an appointment or an asset booking.
   *
   * @get result
   * @var bool|null
   */
  public $is_class_pass = null;

  /**
   * Whether the `ClassPass` integration of the business is active now.
   *
   * `true` if the integration is active, `false` if the business has no `ClassPass` integration or it is turned off.
   * `null` for an appointment or an asset booking.
   *
   * @get result
   * @var bool|null
   */
  public $is_class_pass_available = null;

  /**
   * Whether the booking was made as a Phone Call.
   *
   * This is the type of the service at the time of booking. It stays `true` after the service is switched to another type,
   * so it can differ from `id_virtual_provider` of the service. `false` otherwise (in-person, virtual, class visits).
   *
   * @get result
   * @var bool
   */
  public $is_phone_call = false;

  /**
   * Whether this service be carried out in Zoom.
   * `true` - If the service can be carried out in Zoom.
   * `false` - otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_start_virtual_service = false;

  /**
   * Whether the session belongs to a ticketed event.
   *
   * `false` for classes, appointments, assets and events that are not ticketed.
   *
   * @get result
   * @var bool
   */
  public $is_ticket = false;

  /**
   * ID of appointment to get information for.
   *
   * @get get
   * @var string
   */
  public $k_appointment = '0';

  /**
   * ID of business to get information for.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * Class identifier. Not empty if service is class or event reservation.
   *
   * @get result
   * @var string
   */
  public $k_class = null;

  /**
   * ID of class period to get information for.
   *
   * @get get
   * @var string
   */
  public $k_class_period = '0';

  /**
   * Location identifier.
   *
   * @get result
   * @var string
   */
  public $k_location = null;

  /**
   * Resource identifier. Not empty if service is asset reservation.
   *
   * @get result
   * @var string
   */
  public $k_resource = null;

  /**
   * Service identifier. Not empty if service is appointment reservation.
   *
   * @get result
   * @var string
   */
  public $k_service = null;

  /**
   * Location name.
   *
   * @get result
   * @var string
   */
  public $text_location = null;

  /**
   * Phone number the staff calls for this Phone Call booking.
   *
   * The number in the international E.164 format, for example `+15550101001`.
   * `null` if the booking is not a Phone Call or has no number.
   * The number is returned wherever the appointment is returned, like the meeting link of a virtual appointment,
   * also to a caller with a token.
   *
   * @get result
   * @var string|null
   */
  public $text_phone = null;

  /**
   * Time when service starts in format `8:00AM`.
   *
   * @get result
   * @var string
   */
  public $text_time_end = null;

  /**
   * Start time of the session in format '9:30AM'.
   *
   * @get result
   * @var string
   */
  public $text_time_start = null;

  /**
   * Title of the appointment.
   *
   * @get result
   * @var string
   */
  public $text_title = null;

  /**
   * The security token.
   *
   * @get get
   * @var string
   */
  public $text_token = '';

  /**
   * URL that leads directly to the class/event booking page in the Client Web App.
   * Empty string if the service is an appointment reservation.
   *
   * @get result
   * @var string
   */
  public $url_booking;
}

?>