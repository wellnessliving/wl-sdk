<?php

namespace WellnessLiving\Wl\Business\Config;

use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Business\Policy\BlameSid;
use WellnessLiving\Wl\Business\Policy\BusinessPolicyWaitListPromotionEnum;
use WellnessLiving\Wl\Business\Policy\ChargeSid;
use WellnessLiving\Wl\Service\ServiceSid;

/**
 * Reads and saves the booking, cancellation and wait list policies of a business, and its penalties for a late
 * cancellation and a no-show.
 *
 * These are the settings of the page "Business Policies" of the setup of a business: how long before a session the
 * clients may book, the custom booking windows of the client groups, booking a session in progress, the late
 * cancellation period and its grace period, the low attendance cancellation, the wait list with its promotion mode,
 * and the penalties. The method GET also gives the return-visit policy of the section "Cancellation" of the page:
 * whether a visit is returned to the purchase option of the client on a late cancellation and on a no-show, and for
 * which purchase options.
 *
 * @method WlModelRequest get() Gets the booking, cancellation and wait list policies of a business, and its penalties.  The result holds the values of the page "Business Policies" of the setup of the business, the same values that the method POST takes. The result also holds the return-visit policy of the section "Cancellation" of the page, which the method POST does not take: `can_return_penalty`, `can_return_truancy`, `a_return_penalty` and `a_return_truancy`. The current user needs the privilege to edit the business policies in the business.
 * @method WlModelRequest post() Saves the booking, cancellation and wait list policies of a business, and its penalties.  Only the fields that are sent are changed: a field that is not sent, or is `null`, keeps the value that the business has. The other settings of the business stay as they are. The checks and the values kept while a switch is off are the ones of the page "Business Policies" of the setup of the business. The result holds all the policies and the penalties after the change. The current user needs the privilege to edit the business policies in the business.
 */
class BusinessPolicyModel extends WlModelAbstract
{
  /**
   * Custom booking windows of the client groups: how long before a session the clients of a group may book it.
   *
   * The keys are the keys of the client groups of the business
   * . Each value: 
   *
   * The windows are used while `is_member_group_book_window` is `true`. An empty list turns the custom booking
   * windows off.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * <dl>
   *   <dt>int `i_book_future`</dt>
   *   <dd>The clients of the group may book at most this time before the start of a session.</dd>
   * 
   *   <dt>int `id_book_future`</dt>
   *   <dd>Unit of `i_book_future`. One of {@link ADurationSid} constants.</dd>
   * </dl>
   * @get result
   * @post post,result
   * @var array<string, array>|null
   */
  public $a_member_group_book_window = null;

  /**
   * The penalties for a late cancellation and a no-show. Each element: 
   *
   * In a request, a key that a penalty does not have takes its default value. The list replaces all the penalties
   * of the business; an empty list removes them.
   *
   * `null` in a request keeps the penalties that the business has. The result always has a value.
   *
   * <dl>
   *   <dt>string[] `a_appointment`</dt>
   *   <dd>
   *     The appointment types the penalty applies to, while `is_appointment_all` is `false`.
   * 
   *   </dd>
   * 
   *   <dt>string[] `a_class`</dt>
   *   <dd>
   *     The classes the penalty applies to, while `is_class_all` is `false`.
   * 
   *   </dd>
   * 
   *   <dt>string[] `a_event`</dt>
   *   <dd>
   *     The events the penalty applies to, while `is_event_all` is `false`.
   * 
   *   </dd>
   * 
   *   <dt>string[] `a_login_type`</dt>
   *   <dd>
   *     The client types the penalty applies to. Must not be empty.
   * 
   *   </dd>
   * 
   *   <dt>string[] `a_resource`</dt>
   *   <dd>
   *     The assets the penalty applies to, while `is_resource_all` is `false`.
   * 
   *   </dd>
   * 
   *   <dt>int `i_blame`</dt>
   *   <dd>The number of late cancellations or no-shows after which the penalty is applied.</dd>
   * 
   *   <dt>int `i_cancel_period`</dt>
   *   <dd>The period in which the late cancellations and no-shows are counted, in the unit of `id_cancel_period`.</dd>
   * 
   *   <dt>int `i_charge_measure`</dt>
   *   <dd>The size of the charge: an amount of money or a percentage, see `is_charge_measure_money`.</dd>
   * 
   *   <dt>int `id_blame`</dt>
   *   <dd>What is counted: late cancellations, no-shows or both. One of {@link BlameSid} constants.</dd>
   * 
   *   <dt>int `id_cancel_period`</dt>
   *   <dd>Unit of `i_cancel_period`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_charge`</dt>
   *   <dd>The kind of the penalty. One of {@link ChargeSid} constants.</dd>
   * 
   *   <dt>bool `is_appointment_all`</dt>
   *   <dd>`true` if the penalty applies to all the appointment types, `false` to the ones of `a_appointment`.</dd>
   * 
   *   <dt>bool `is_charge_measure_money`</dt>
   *   <dd>`true` if `i_charge_measure` is an amount of money, `false` if it is a percentage.</dd>
   * 
   *   <dt>bool `is_class_all`</dt>
   *   <dd>`true` if the penalty applies to all the classes, `false` to the ones of `a_class`.</dd>
   * 
   *   <dt>bool `is_enable_cancel_charge`</dt>
   *   <dd>`true` if the penalty is on, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_event_all`</dt>
   *   <dd>`true` if the penalty applies to all the events, `false` to the ones of `a_event`.</dd>
   * 
   *   <dt>bool `is_resource_all`</dt>
   *   <dd>`true` if the penalty applies to all the assets, `false` to the ones of `a_resource`.</dd>
   * 
   *   <dt>bool `is_service_all`</dt>
   *   <dd>`true` if the penalty applies to all the services, `false` to the ones chosen by the other keys.</dd>
   * </dl>
   * @get result
   * @post post,result
   * @var array[]|null
   */
  public $a_penalty = null;

  /**
   * The purchase options to which a visit is returned on a late cancellation, while `can_return_penalty` is `true`.
   *
   * The keys of the purchase options as the business policy stores them, so a purchase option removed since may be
   * listed. A purchase of a client that is based on another purchase option is matched by the key of that base
   * purchase option.
   *
   * @get result
   * @var string[]
   */
  public $a_return_penalty = [];

  /**
   * The purchase options to which a visit is returned on a no-show, while `can_return_truancy` is `true`.
   *
   * The keys of the purchase options as the business policy stores them, so a purchase option removed since may be
   * listed. A purchase of a client that is based on another purchase option is matched by the key of that base
   * purchase option.
   *
   * @get result
   * @var string[]
   */
  public $a_return_truancy = [];

  /**
   * The services that have a wait list.
   *
   * The keys are the IDs of the services, of {@link ServiceSid} constants: classes, events, appointments and assets.
   * Each value is `1` if the service has a wait list, `0` otherwise. A service that is not in the list has no wait
   * list. While `is_wait` is `true` at least one service must be listed.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var array<int, int>|null
   */
  public $a_wait_service = null;

  /**
   * Whether a visit is returned to the purchase option of the client on a late cancellation, the setting "Return
   * visit on late cancel". `false` if the visit stays used.
   *
   * The visit is returned only for the purchase options of `a_return_penalty`.
   *
   * @get result
   * @var bool
   */
  public $can_return_penalty = false;

  /**
   * Whether a visit is returned to the purchase option of the client on a no-show, the setting "Return visit on
   * no-show". `false` if the visit stays used.
   *
   * The visit is returned only for the purchase options of `a_return_truancy`.
   *
   * @get result
   * @var bool
   */
  public $can_return_truancy = false;

  /**
   * How long before the start of a session the clients may book it at the latest, in the unit of `id_book_before`.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_book_before = null;

  /**
   * How long before the start of a session the clients may book it at the earliest, in the unit of
   * `id_book_future`. Must not be less than `i_book_before`.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_book_future = null;

  /**
   * For how many minutes after its start a session may be booked, while `is_book_in_progress` is `true`.
   *
   * `null` in a request keeps the value that the business has. `0` keeps it too. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_book_in_progress = null;

  /**
   * The late cancellation period: a cancellation later than this time before the start of a session is late. In the
   * unit of `id_cancel`.
   *
   * While `is_enable_client_cancel` is `false` the value that the business has is kept.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_cancel = null;

  /**
   * The low attendance cancellation: a class session is cancelled if fewer clients than this are booked.
   *
   * While `is_cancel_attendance` is `false` the value that the business has is kept.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_cancel_attendance = null;

  /**
   * The low attendance cancellation: how long before the start of a session the bookings are counted, in the unit of
   * `id_cancel_attendance_check`. From 1 hour to 7 days.
   *
   * While `is_cancel_attendance` is `false` the value that the business has is kept.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_cancel_attendance_check = null;

  /**
   * The grace period, in the unit of `id_grace_period`.
   *
   * While `is_enable_grace_period` is `false` the value that the business has is kept.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_grace_period = null;

  /**
   * The automatic promotion from the wait list: how long before the start of a session the clients are promoted, in
   * the unit of `id_promote`.
   *
   * Kept as the business has it while another promotion mode is chosen in `id_wait_list_promotion`.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_promote = null;

  /**
   * The promotion to the fastest response: how long before the start of a session the clients of the wait list are
   * asked, in the unit of `id_promote_fastest_response`.
   *
   * Kept as the business has it while another promotion mode is chosen in `id_wait_list_promotion`.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_promote_fastest_response = null;

  /**
   * The promotion in the order of priority with a confirmation: how long a client has to confirm the promotion, in
   * the unit of `id_promote_require_confirm`.
   *
   * Kept as the business has it while another promotion mode is chosen in `id_wait_list_promotion`.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_promote_require_confirm = null;

  /**
   * The capacity of the wait list of a session, while `is_wait_list_limit` is `true`.
   *
   * While `is_wait_list_limit` is `false` the value that the business has is kept.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_wait_list_limit = null;

  /**
   * Unit of `i_book_before`. One of {@link ADurationSid} constants: minutes, hours, days, weeks or months.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_book_before = null;

  /**
   * Unit of `i_book_future`. One of {@link ADurationSid} constants: minutes, hours, days, weeks or months.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_book_future = null;

  /**
   * Unit of `i_cancel`. One of {@link ADurationSid} constants: minutes, hours, days, weeks or months.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_cancel = null;

  /**
   * Unit of `i_cancel_attendance_check`. One of {@link ADurationSid} constants: hours or days.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_cancel_attendance_check = null;

  /**
   * Unit of `i_grace_period`. One of {@link ADurationSid} constants: minutes, hours, days, weeks or months.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_grace_period = null;

  /**
   * Unit of `i_promote`. One of {@link ADurationSid} constants: minutes, hours, days, weeks or months.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_promote = null;

  /**
   * Unit of `i_promote_fastest_response`. One of {@link ADurationSid} constants: minutes, hours, days, weeks or
   * months.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_promote_fastest_response = null;

  /**
   * Unit of `i_promote_require_confirm`. One of {@link ADurationSid} constants: minutes, hours, days, weeks or
   * months.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_promote_require_confirm = null;

  /**
   * How the clients are promoted from the wait list. One of {@link BusinessPolicyWaitListPromotionEnum} constants.
   *
   * The timing of the chosen mode is in `i_promote`, `i_promote_fastest_response` or `i_promote_require_confirm`.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_wait_list_promotion = null;

  /**
   * `true` to apply the late cancellation period also to the visits that are booked already, `false` to apply it
   * only to the bookings made after the change.
   *
   * @post post
   * @var bool
   */
  public $is_apply_already_scheduled = false;

  /**
   * Whether a client promoted from the wait list is charged automatically.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_auto_charge_promotion = null;

  /**
   * Whether the automatic charge of a promoted client is chosen by default when a client joins the wait list.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_auto_charge_promotion_default = null;

  /**
   * Whether a session may be booked after its start, during `i_book_in_progress` minutes.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_book_in_progress = null;

  /**
   * Whether class sessions are cancelled automatically when fewer than `i_cancel_attendance` clients are booked.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_cancel_attendance = null;

  /**
   * Whether the clients may cancel their bookings themselves.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_enable_client_cancel = null;

  /**
   * Whether the grace period of `i_grace_period` is on.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_enable_grace_period = null;

  /**
   * Whether the custom booking windows of the client groups, `a_member_group_book_window`, are on.
   *
   * The windows are turned off when the list of the windows is empty.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_member_group_book_window = null;

  /**
   * Whether a client promoted from the wait list after the start of the late cancellation period gets no penalty.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_promote_waive_penalty = null;

  /**
   * Whether the wait list is on.
   *
   * Turning the wait list off turns off its capacity, `is_wait_list_limit`.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_wait = null;

  /**
   * Whether the capacity of the wait list, `i_wait_list_limit`, is on.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_wait_list_limit = null;

  /**
   * Whether a client may join the wait list without paying.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_wait_list_unpaid = null;

  /**
   * Key of the business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Whether a session cancelled for low attendance stays on the schedule of the clients as cancelled. `false` if the
   * clients no longer see it.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $show_cancel_attendance = null;
}

?>