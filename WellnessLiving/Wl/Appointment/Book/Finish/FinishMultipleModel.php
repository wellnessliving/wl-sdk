<?php

namespace WellnessLiving\Wl\Appointment\Book\Finish;

use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\Core\a\AGenderSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Appointment\Book\Payment\PaymentModel;
use WellnessLiving\Wl\Appointment\Book\Payment\PaymentMultipleModel;
use WellnessLiving\Wl\Appointment\Book\Payment\PaymentPostModel;
use WellnessLiving\Wl\Appointment\Book\Question\QuestionModel;
use WellnessLiving\Wl\Appointment\Edit\EditRangeSid;
use WellnessLiving\Wl\Appointment\WlAppointmentPaySid;
use WellnessLiving\Wl\Classes\Tab\TabSid;
use WellnessLiving\Wl\Mode\ModeSid;
use WellnessLiving\Wl\Purchase\Item\WlPurchaseItemSid;
use WellnessLiving\Wl\RsAppointmentEditConflictSid;

/**
 * Pays for an appointment or appointment Purchase Option for a client.
 *
 * @method WlModelRequest post() Completes the appointment booking for one or more providers, optionally creating a new client.  Accepts booking details for one or more providers in {@link \Wl\Appointment\Book\Finish\FinishMultipleApi::$a_book_data},  processes payment using the selected Purchase Option, creates appointment records, and sends  booking confirmation notifications. A new client account can be created by supplying user  details in {@link \Wl\Appointment\Book\Finish\FinishMultipleApi::$a_user} when no UID is provided.
 */
class FinishMultipleModel extends WlModelAbstract
{
  /**
   * A list of answers for the questions from {@link QuestionModel::$a_question}.
   *
   * 1st dimension - provider index.
   * 2nd dimension - keys refer to hashes of the questions. Values refer to answers for the questions.
   *
   * @post post
   * @var string[][]
   */
  public $a_answer = [];

  /**
   * The booked appointments. Every element has the key:
   *
   * <dl>
   *   <dt>string `k_appointment`</dt>
   *   <dd>The appointment key. </dd>
   * </dl>
   * @post result
   * @var array[]
   */
  public $a_appointment = [];

  /**
   * All data required to book an appointment.
   *
   * <dl>
   *   <dt>int `id_class_tab`</dt>
   *   <dd>The booking service type. One of the {@link TabSid} constants.</dd>
   * 
   *   <dt>array[] `a_provider`</dt>
   *   <dd>
   *     A list of providers and their booking details. Every element has next keys:
   *     <dl>
   *       <dt>array[] `a_conflict`</dt>
   *       <dd>
   *         Information about booking conflicts. Keys are bookings dates/times in MySQL format in UTC. Values are arrays with next keys:
   * 
   * For a long recurring series, send the same information in `json_conflict` instead.
   *         <dl>
   *           <dt>string `dt_date_local`</dt>
   *           <dd>New appointment date/time in MySQL in locale timezone.</dd>
   * 
   *           <dt>int `i_duration`</dt>
   *           <dd>New asset booking duration.</dd>
   * 
   *           <dt>int `i_index`</dt>
   *           <dd>New asset index.</dd>
   * 
   *           <dt>int `id_conflict`</dt>
   *           <dd>Solution type. One of {@link RsAppointmentEditConflictSid} constants.</dd>
   * 
   *           <dt>string `k_resource`</dt>
   *           <dd>New asset. </dd>
   * 
   *           <dt>string|null `k_staff`</dt>
   *           <dd>New staff member.  `null` in a case of asset booking.</dd>
   * 
   *           <dt>string|null `uid_staff`</dt>
   *           <dd>
   *             New staff member.  `null` in a case of asset booking.
   *           </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>array `a_product`</dt>
   *       <dd>
   *         Add-ons to the appointment. Specified for appointment bookings only.
   * The old format used array keys.  While the new format has each element as an array:
   *         <dl>
   *           <dt>int `i_count`</dt>
   *           <dd>The add-on buy count.</dd>
   * 
   *           <dt>int `i_count_use`</dt>
   *           <dd>The add-on use count. If not set, then use count is equals to buy count.</dd>
   * 
   *           <dt>string `k_shop_product_option`</dt>
   *           <dd>The add-on key. </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>array `a_repeat`</dt>
   *       <dd>
   *         Information for the recurring booking:
   * 
   * This will be empty if the appointment isn't booked recurringly.
   *         <dl>
   *           <dt>int[] `a_week`</dt>
   *           <dd>
   *             The days of the week when the appointment repeats. One of the constants of the {@link ADateWeekSid} class.
   * This will be empty if the appointment doesn't repeat weekly.
   *           </dd>
   * 
   *           <dt>string `dl_end`</dt>
   *           <dd>
   *             The date when the appointment's repeat cycle stops. This will be empty if the repeat cycle doesn't stop at a certain date.
   *           </dd>
   * 
   *           <dt>int `i_occurrence`</dt>
   *           <dd>
   *             The number of occurrences after which the appointment's repeat cycle stops.
   * This will be empty if the repeat cycle doesn't stop after a certain number of occurrences.
   *           </dd>
   * 
   *           <dt>int `i_period`</dt>
   *           <dd>The frequency at which the appointment repeats.</dd>
   * 
   *           <dt>int `id_period`</dt>
   *           <dd>The measurement unit of `i_period`. One of the {@link ADurationSid} constants.</dd>
   * 
   *           <dt>bool `is_month`</dt>
   *           <dd>
   *             <tt>true</tt> if the appointment repeats monthly on the same date.
   * <tt>false</tt> if the appointment repeats monthly on the same day of the week.
   * <tt>null</tt> if the appointment doesn't repeat monthly.
   *           </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>array `a_resource`</dt>
   *       <dd>
   *         The list of assets for the appointment booking.
   * Keys refer to asset categories. Values are arrays with the next keys:
   * 
   * Specify this only for an appointment booking.
   *         <dl>
   *           <dt>int `i_index`</dt>
   *           <dd>The asset index on the layout. This is only specified if the asset category has a layout.</dd>
   * 
   *           <dt>string `k_resource`</dt>
   *           <dd>The asset. </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>int[] `a_week`</dt>
   *       <dd>
   *         New days of the week for a weekly `FORWARD` reschedule, constants of {@link ADateWeekSid}.
   * Omitted or empty to keep the current weekdays. Ignored for other scopes.
   *       </dd>
   * 
   *       <dt>string `dl_edit_from`</dt>
   *       <dd>
   *         The start of the date range of a recurring reschedule, in MySQL format in the location's time zone.
   * Specify this only when `id_edit_range` is {@link EditRangeSid::RANGE}:
   * only the visits of the recurring series on or after this date are rescheduled.
   *       </dd>
   * 
   *       <dt>string `dl_edit_to`</dt>
   *       <dd>
   *         The end of the date range of a recurring reschedule, in MySQL format in the location's time zone.
   * Specify this only when `id_edit_range` is {@link EditRangeSid::RANGE}:
   * only the visits of the recurring series on or before this date are rescheduled.
   *       </dd>
   * 
   *       <dt>string `dt_date`</dt>
   *       <dd>The date/time for the booking in MySQL format in the location's time zone.</dd>
   * 
   *       <dt>int `i_duration`</dt>
   *       <dd>The duration for the asset booking in minutes. Specify this for separate asset bookings only.</dd>
   * 
   *       <dt>int `i_index`</dt>
   *       <dd>
   *         The asset index on the layout.
   * Specify this for separate asset bookings only and for cases when the asset category only has the layout.
   *       </dd>
   * 
   *       <dt>int `i_provider_parent`</dt>
   *       <dd>
   *         Set it if the entry is an appointment add-on of another appointment. It is the index of the entry of the
   * appointment in this list, counted from `0`. The appointment must be before the add-on in the list and must
   * not be an add-on itself. The add-ons of an appointment follow it in the list, in the order of the add-ons
   * of the appointment, and have the same client and the same staff member, and the start time of every
   * add-on is the end of the entry before it. The add-ons do not work for a recurring booking, an asset, the
   * back-to-back booking and the wait list.
   * Specify this for appointment add-ons only.
   *       </dd>
   * 
   *       <dt>int `id_edit_range`</dt>
   *       <dd>
   *         The scope of a recurring reschedule. One of the {@link EditRangeSid} constants:
   * `ONCE` (default) reschedules this visit only; `FORWARD` reschedules this visit and all the following
   * visits of the recurring series (new weekly days are supplied in `a_week`); `RANGE`
   * reschedules only the visits inside the `dl_edit_from` / `dl_edit_to` range.
   * Applied in backend mode only, while rescheduling (the top-level `k_appointment` is set).
   * A wider-than-`ONCE` scope requires exactly one provider. Its `dt_date` keeps the opened session's
   * original local date; only the time changes. The repeat frequency and end remain unchanged.
   *       </dd>
   * 
   *       <dt>int `id_gender_staff`</dt>
   *       <dd>
   *         The gender of the staff member conducting the appointment. One of the {@link AGenderSid} constants.
   * Specify this for appointment bookings only.
   *       </dd>
   * 
   *       <dt>int `id_purchase_item`</dt>
   *       <dd>Type of the purchase item. One of the {@link WlPurchaseItemSid} constants.</dd>
   * 
   *       <dt>bool `is_unpaid_force`</dt>
   *       <dd>
   *         If `true`, the appointment is booked as unpaid. Otherwise, this will be `false` to select an available Purchase Option.
   *       </dd>
   * 
   *       <dt>bool `is_wait_list_unpaid`</dt>
   *       <dd>If `true`, appointment waits unpaid.</dd>
   * 
   *       <dt>string `json_conflict`</dt>
   *       <dd>
   *         The same information about booking conflicts as `a_conflict`, encoded as one JSON object: keys are
   * booking dates/times in MySQL format in UTC, values are the objects with the keys described in
   * `a_conflict`.
   * When it is not empty, it replaces `a_conflict` of this provider. An empty string, an empty JSON object
   * and an empty JSON array leave `a_conflict` in effect.
   * A value that is not a JSON object or array is refused with the `json-invalid` error.
   * The errors in the entries are reported for `a_conflict`, as for the entries of `a_conflict` itself.
   * Use it for a long recurring series: every entry of `a_conflict` costs several POST variables, and the
   * number of the POST variables of one request is limited.
   *       </dd>
   * 
   *       <dt>string `k_login_prize`</dt>
   *       <dd>The user's prize.
   * </dd>
   * 
   *       <dt>string `k_login_promotion`</dt>
   *       <dd>
   *         The user's Purchase Option.
   * Specify this if you want to use a specific Purchase Option to pay for the booking.
   * 
   *       </dd>
   * 
   *       <dt>string `k_resource`</dt>
   *       <dd>
   *         The asset booking. Specify this for separate asset bookings only.
   * 
   *       </dd>
   * 
   *       <dt>string `k_service`</dt>
   *       <dd>
   *         The appointment booking. Specify this for appointment bookings only.
   * 
   *       </dd>
   * 
   *       <dt>string `k_session_pass`</dt>
   *       <dd>
   *         The user's pass (for example, a membership or a package).
   * Specify this if you want to set the pass to use to pay for the booking.
   * 
   *       </dd>
   * 
   *       <dt>string `k_staff`</dt>
   *       <dd>
   *         The staff member conducting the appointment.
   * Specify this for appointment bookings only.
   * deprecated Use <var>uid_staff</var>. Available for legacy allow-list only.
   * 
   *       </dd>
   * 
   *       <dt>string `uid_staff`</dt>
   *       <dd>
   *         The staff member conducting the appointment.
   * Specify this for appointment bookings only.
   * 
   *       </dd>
   * 
   *       <dt>string `k_staff_date`</dt>
   *       <dd>
   *         The staff member conducting the appointment.
   * The difference between this and <var>k_staff</var> is that this value must be set only in cases
   * when you want to add customer to an appointment that already exists.
   * Specify this for appointment bookings only.
   * 
   *       </dd>
   * 
   *       <dt>string `uid_staff_date`</dt>
   *       <dd>
   *         The staff member conducting the appointment.
   * The difference between this and <var>uid_staff</var> is that this value must be set only in cases
   * when you want to add customer to an appointment that already exists.
   * Specify this for appointment bookings only.
   * 
   *       </dd>
   * 
   *       <dt>string `k_timezone`</dt>
   *       <dd>The time zone key. This will be 'null' if the time zone used matches the time zone of the location.</dd>
   * 
   *       <dt>string `text_phone`</dt>
   *       <dd>
   *         The number to call the client at, for a Phone Call appointment. Any format is accepted.
   * Ignored if the service is not a Phone Call.
   * Required if the user who books is not staff and neither this user nor the client has a valid cell phone
   * in the profile. Staff members may leave it empty.
   * Empty string if not provided.
   *       </dd>
   * 
   *       <dt>string `uid`</dt>
   *       <dd>
   *         User key. 
   * Specify only in a case of booking for a lof of different users.
   *       </dd>
   * 
   *       <dt>string `url_virtual`</dt>
   *       <dd>
   *         The meeting link for a non-integrated virtual service.
   * Specify this for appointment bookings only when the service uses a non-integrated virtual provider.
   * When provided, saved as both join and host link for the appointment.
   *       </dd>
   *     </dl>
   *   </dd>
   * </dl>
   * @post post
   * @var array
   */
  public $a_book_data = [];

  /**
   * The activity IDs of bookings that have been made.
   *
   * @post result
   * @var string[]
   */
  public $a_login_activity_visit;

  /**
   * Information for sending an appointment notification.
   *
   * <dl>
   *   <dt>bool `is_attach`</dt>
   *   <dd>`true` to attach calendar file, `false` to not attach calendar file.</dd>
   * 
   *   <dt>bool `is_campaign`</dt>
   *   <dd>Whether mail should track as a part of campaign. `true` if yes, `false` if no.</dd>
   * 
   *   <dt>bool `is_mail`</dt>
   *   <dd>`true` to send mail; `false` to not send.</dd>
   * 
   *   <dt>bool `is_push`</dt>
   *   <dd>`true` to send push notification; `false` to not send.</dd>
   * 
   *   <dt>bool `is_sms`</dt>
   *   <dd>`true` to send SMS; `false` to not send.</dd>
   * 
   *   <dt>string `text_business_name`</dt>
   *   <dd>Business name.</dd>
   * 
   *   <dt>string `text_business_reply`</dt>
   *   <dd>Reply email address.</dd>
   * 
   *   <dt>string `text_campaign`</dt>
   *   <dd>Campaign name.</dd>
   * 
   *   <dt>string `text_content_mail`</dt>
   *   <dd>Email content.</dd>
   * 
   *   <dt>string `text_push`</dt>
   *   <dd>Push notification content.</dd>
   * 
   *   <dt>string `text_sms`</dt>
   *   <dd>SMS content.</dd>
   * 
   *   <dt>string `text_subject`</dt>
   *   <dd>Email subject.</dd>
   * </dl>
   * @post post
   * @var array
   */
  public $a_notification = [];

  /**
   * The sum paid without tax for each provider.
   *
   * * Keys refer to provider indexes.
   * * Values are the paid amounts without tax.
   *
   * Only used for the following types of purchases:
   * * {@link WlPurchaseItemSid::SERVICE}
   * * {@link WlPurchaseItemSid::RESOURCE}
   * * {@link WlPurchaseItemSid::RESOURCE_DEPOSIT}
   * * {@link WlPurchaseItemSid::APPOINTMENT_DEPOSIT}
   *
   * This is a multi-provider equivalent of {@link FinishModel::$m_pay}.
   *
   * @post post
   * @var string[]
   * @deprecated Paid amount is calculated and verified automatically from booking data.
   *  The field is left for compatibility with old code and to control the new algorithm.
   */
  public $a_paid = [];

  /**
   * The payment type ID for each provider.
   *
   * * Keys refer to provider indexes.
   * * Values are one of the {@link WlAppointmentPaySid} constants.
   *
   * This is a multi-provider equivalent of {@link FinishModel::$id_pay}.
   *
   * @post get
   * @var int[]
   * @deprecated Payment type is calculated and verified automatically from booking data.
   *  The field is left for compatibility with old code and to control the new algorithm.
   */
  public $a_pay = [];

  /**
   * Payment is not processed by this API.
   *
   * Use the following APIs for payment:
   * * {@link PaymentModel}
   * * {@link PaymentPostModel}
   * * {@link PaymentMultipleModel}
   *
   * @post post
   * @var array
   * @deprecated Not used. See documentation.
   */
  public $a_pay_form = [];

  /**
   * Payment is not processed by this API.
   *
   * Use the following APIs for payment:
   * * {@link PaymentModel}
   * * {@link PaymentPostModel}
   * * {@link PaymentMultipleModel}
   *
   * @post post
   * @var array
   * @deprecated Not used. See documentation.
   */
  public $a_payment_data = [];

  /**
   * The keys of purchased items.
   *
   * The first level of the array is the list of providers from the batch.
   * The second level of the array is the list of purchased items for this booking.
   *
   * If a purchased item was transferred, the transferred purchase item key is returned instead of the original one.
   *
   * @post post
   * @var string[][]
   */
  public $a_purchase_item = [];

  /**
   * The list of quiz response keys.
   * Key is quiz key.
   * Value is quiz response key.
   *
   * @post post
   * @var string[]
   */
  public $a_quiz_response = [];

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
   * Data to create new users.
   * Specify this if <var>$uid</var> is empty.
   * The data must contain the next keys:
   *
   * <dl>
   *   <dt>string|string[] `a_note`</dt>
   *   <dd>The note or list of notes to add to the new user's profile.</dd>
   * 
   *   <dt>string `text_mail`</dt>
   *   <dd>The new user's email address.</dd>
   * 
   *   <dt>string `text_name_first`</dt>
   *   <dd>The new user's first name.</dd>
   * 
   *   <dt>string `text_name_last`</dt>
   *   <dd>The new user's last name.</dd>
   * 
   *   <dt>string `text_phone`</dt>
   *   <dd>The new user's mobile phone number.</dd>
   * </dl>
   * @post get
   * @var array
   */
  public $a_user = [];

  /**
   * The visit IDs.
   *
   * @post result
   * @var string[]
   */
  public $a_visit = [];

  /**
   * Keys of booked visits.
   *
   * Structured into a two-dimensional array.
   * 1st dimension - providers; 2nd dimension - visit keys inside a provider.
   *
   * @post result
   * @var string[][]
   */
  public $a_visit_provider = [];

  /**
   * The mode type. One of the {@link ModeSid} constants.
   *
   * @post post
   * @var int
   */
  public $id_mode = 0;

  /**
   * Determines whether multiple appointments have been booked in back-to-back mode.
   *
   * @post post
   * @var bool
   */
  public $is_back_to_back = false;

  /**
   * This will be `true` when trying to make a test booking and rollback should be applied.
   * Otherwise, this will be `false`.
   *
   * If the flag is set to `true`, credit card requirement will be ignored during this check.
   *
   * @post post
   * @var bool
   */
  public $is_try = false;

  /**
   * If `true`, the client is a walk-in. Otherwise, this will be `false`.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_walk_in = false;

  /**
   * The appointment key.
   * Specify this to reschedule a certain appointment.
   *
   * @post get
   * @var string
   */
  public $k_appointment = '0';

  /**
   * The business key.
   *
   * @post get
   * @var string
   */
  public $k_business = '0';

  /**
   * Location to show available appointment booking schedule.
   *
   * @get get,result
   * @post get
   * @var string
   */
  public $k_location = '0';

  /**
   * Unique identifier of the wizard.
   *
   * @post post
   * @var string
   */
  public $s_id = '';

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