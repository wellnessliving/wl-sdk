<?php

namespace WellnessLiving\Wl\Book\Process\Info;

use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Book\Process\ProcessSpaSid;
use WellnessLiving\Wl\Mode\ModeSid;
use WellnessLiving\Wl\RsRepeatEndSid;

/**
 * Offers functionality for the class booking wizard on the "Class and Location" page.
 *
 * When using this endpoint, take into account the {@link ProcessSpaSid::QUIZ} step.
 *
 * @method WlModelRequest get() Returns class and location booking information, enriched with localized date and time for each session.  Delegates to the parent implementation and then appends a localized `html_date_time` string to each available session using the business locale and either the client's profile timezone or the location timezone.
 * @method WlModelRequest post() Processes the "Class and Location" step of the booking wizard, optionally recording the waiver agreement and booking the session.  Accepts the selected sessions, asset assignments, recurring configuration, and waiver signature, then attempts to book the session immediately when no further payment or resource steps are needed. Returns booking keys, activity keys, and flags indicating whether additional wizard steps are required.
 */
class Info54Model extends WlModelAbstract
{
  /**
   * Week days available for recurring booking. Constants of {@link ADateWeekSid} class.
   *
   * `null` if recurring booking is not available.
   *
   * @get result
   * @var int[]|null
   */
  public $a_day_available;

  /**
   * The keys of users' activity.
   *
   * @post result
   * @var string[]
   */
  public $a_login_activity;

  /**
   * Information about the recurring booking:
   *
   * This will be `null` if the booking isn't recurring.
   *
   * <dl>
   *   <dt>int[] `a_day`</dt>
   *   <dd>
   *     The days of week when the appointment repeat.One of the {@link ADateWeekSid} constants.
   * Should be passed for any type of repetition.
   *   </dd>
   * 
   *   <dt>int[] `a_week`</dt>
   *   <dd>Deprecated, use `a_day` instead!</dd>
   * 
   *   <dt>string `dl_end`</dt>
   *   <dd>Deprecated, use `dt_from` and `dt_to` instead!</dd>
   * 
   *   <dt>string `dt_from`</dt>
   *   <dd>Date to start recurring booking.
   * Expected for `id_repeat_end` = {@link RsRepeatEndSid::DATE}.</dd>
   * 
   *   <dt>string `dt_to`</dt>
   *   <dd>Date to complete recurring booking.
   * Expected for `id_repeat_end` = {@link RsRepeatEndSid::DATE}.</dd>
   * 
   *   <dt>int `i_count`</dt>
   *   <dd>
   *     The number of occurrences after which the appointment's repeat cycle stops.
   *  Should be empty if the repeat cycle doesn't stop after a certain number of occurrences.
   *  Expected for `id_repeat_end` = {@link RsRepeatEndSid::COUNT}.
   *   </dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>Count of days\weeks\months between recurring bookings.</dd>
   * 
   *   <dt>int `i_occurrence`</dt>
   *   <dd>Deprecated, use `i_count` instead!</dd>
   * 
   *   <dt>int `i_period`</dt>
   *   <dd>Deprecated, use `i_duration` instead!</dd>
   * 
   *   <dt>int `id_duration`</dt>
   *   <dd>
   *     The measurement unit of `i_period`. One of the {@link ADurationSid} constants.
   * Available duration units are: {@link ADurationSid::DAY}, {@link ADurationSid::WEEK}, {@link ADurationSid::MONTH}.
   *   </dd>
   * 
   *   <dt>int `id_period`</dt>
   *   <dd>Deprecated, use `id_duration` instead! One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_repeat_end`</dt>
   *   <dd>Possible ways to stop repeatable events. One of the {@link RsRepeatEndSid} constants.</dd>
   * </dl>
   * @post post
   * @var array|null
   */
  public $a_repeat = null;

  /**
   * A list of assets being booked. Every element has the next structure:
   *
   * <dl>
   *   <dt>int `i_index`</dt>
   *   <dd>Order number of the asset (maybe from 1 to asset quantity).</dd>
   * 
   *   <dt>string `k_resource`</dt>
   *   <dd>The key of asset. </dd>
   * </dl>
   * @post post
   * @var array[]
   */
  public $a_resource = [];

  /**
   * A list of all class sessions that can be booked together. Every element has the next structure:
   *
   * <dl>
   *   <dt>string[] `a_staff`</dt>
   *   <dd>List of staff names that are leading this session.</dd>
   * 
   *   <dt>string[] `a_virtual_location`</dt>
   *   <dd>List of virtual locations.</dd>
   * 
   *   <dt>string `dt_date`</dt>
   *   <dd>The date/time when session starts in MySQL format and in GMT.</dd>
   * 
   *   <dt>int `i_active`</dt>
   *   <dd>Total number of clients on the active list.</dd>
   * 
   *   <dt>int `i_active_limit`</dt>
   *   <dd>Total capacity of the active list.</dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>Duration of a service.</dd>
   * 
   *   <dt>int `i_wait`</dt>
   *   <dd>Total number of clients on the wait list.</dd>
   * 
   *   <dt>int|null `i_wait_limit`</dt>
   *   <dd>Total capacity the wait list. `null` if wail list in unlimited. `0` if wait list is disabled.</dd>
   * 
   *   <dt>bool `is_select`</dt>
   *   <dd><tt>true</tt> if this session should be selected when page is initialized;
   * <tt>false</tt> if otherwise.</dd>
   * 
   *   <dt>bool `is_wait`</dt>
   *   <dd>`true` if client is added to a wait list, `false` - to an active list.</dd>
   * 
   *   <dt>bool `is_wait_list_unpaid`</dt>
   *   <dd>Allow clients to join the wait list unpaid.</dd>
   * 
   *   <dt>string `k_class_period`</dt>
   *   <dd>The key of the session. </dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>Location key. </dd>
   * 
   *   <dt>string `m_price`</dt>
   *   <dd>Price of the session.</dd>
   * 
   *   <dt>string `s_location`</dt>
   *   <dd>The name of the location where the session occurred.</dd>
   * 
   *   <dt>string `s_start`</dt>
   *   <dd>The date/time when the session starts in human-readable format.
   * Returned in the time zone of the location.</dd>
   * 
   *   <dt>string `text_duration`</dt>
   *   <dd>
   *     String representation of session duration.
   * 
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_session_all;

  /**
   * List of sessions that can be paid without new purchases.
   * Such as previously prepaid or free sessions.
   *
   * Each its item has the key of following format: `dt_date::k_class_period` and
   * the value of following structure: 
   *
   * <dl>
   *   <dt>string `dt_date`</dt>
   *   <dd>Session date.</dd>
   * 
   *   <dt>string `k_class_period`</dt>
   *   <dd>Class period key for the session.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_session_free;

  /**
   * The selected sessions.
   *
   * Keys are class period keys. 
   * Values are index arrays of date/time strings when the session occurred, in MySQL format and in GMT.
   *
   * @post post
   * @var string[]
   */
  public $a_session_select = [];

  /**
   * Selected sessions on the waiting list without pay.
   *
   * Keys are class period keys. 
   * Values are index arrays of dates/time strings when the session occurred, in MySQL format and in GMT.
   *
   * @post post
   * @var string[]
   */
  public $a_session_wait_list_unpaid = [];

  /**
   * The staff member conducting the session. Every element has the next structure:
   *
   * <dl>
   *   <dt>array `a_logo`</dt>
   *   <dd>
   *     The staff member photo:
   *     <dl>
   *       <dt>int `i_height`</dt>
   *       <dd>The image height.</dd>
   * 
   *       <dt>int `i_width`</dt>
   *       <dd>The image width.</dd>
   * 
   *       <dt>string `s_url`</dt>
   *       <dd>The image URL.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `s_family`</dt>
   *   <dd>The first letter of staff member surname.</dd>
   * 
   *   <dt>string `s_staff`</dt>
   *   <dd>The staff member's name.</dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>UID of the staff member. </dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>Alias of `uid_staff` for backward compatibility.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_staff;

  /**
   * The keys of the bookings made.
   *
   * @post result
   * @var string[]
   */
  public $a_visit;

  /**
   * Values are arrays with next keys:
   *
   * <dl>
   *   <dt>bool `is_free`</dt>
   *   <dd>`true` if the visit is free; `false` otherwise.</dd>
   * 
   *   <dt>bool `is_pay_required`</dt>
   *   <dd>
   *     `true` if the booking triggered the payment flow: the visit is booked, is not paid, and the client must
   *   pay for it by the link in `text_payment_link`, otherwise the visit is cancelled automatically.
   *   `false` otherwise: the visit is paid, free, waitlisted, cancelled, or the payment is optional
   *   (pay later, or the application is allowed to book without paying).
   *   </dd>
   * 
   *   <dt>bool `is_waitlist`</dt>
   *   <dd>`true` whether the booked slot was waitlisted; `false` otherwise.</dd>
   * 
   *   <dt>string `k_login_promotion`</dt>
   *   <dd>Applied user's purchase option. </dd>
   * 
   *   <dt>string `k_promotion`</dt>
   *   <dd>Purchase option. </dd>
   * 
   *   <dt>string `k_session_pass`</dt>
   *   <dd>Applied session pass. </dd>
   * 
   *   <dt>string|null `text_payment_link`</dt>
   *   <dd>
   *     Link to complete the payment, the same one the client receives by email.
   *   `null` if `is_pay_required` is `false`.
   *   </dd>
   * 
   *   <dt>string `text_promotion`</dt>
   *   <dd>Purchase option title.</dd>
   * </dl>
   * @post result
   * @var array[]
   */
  public $a_visit_payment;

  /**
   * Determines whether the class/event can be booked at this step or not.
   * This is an external process control flag.
   *
   * @post post
   * @var bool
   */
  public $can_book = true;

  /**
   * Date when this class session occurrences stop.
   *
   * @get result
   * @var string
   */
  public $dl_end;

  /**
   * Date/time to which session is booked.
   *
   * @get get
   * @post get
   * @var string
   */
  public $dt_date_gmt = '';

  /**
   * The date/time of the session the user is booking in MySQL format in the location's timezone.
   *
   * @get result
   * @var string
   */
  public $dt_date_local;

  /**
   * `true` if price for the individual session should be hidden, if client has applicable pricing option to pay for this
   * booking.
   * `false` if price should be shown always.
   *
   * @get result
   * @var bool
   */
  public $hide_price;

  /**
   * The text of the contract to which the user must agree before book this session.
   * Not empty if business has contract and if user did not agree to this contract.
   *
   * @get result
   * @var string
   */
  public $html_contract;

  /**
   * Class duration in human-readable format.
   *
   * @get result
   * @var string
   */
  public $html_duration;

  /**
   * The special instructions for the class.
   *
   * @get result
   * @var string
   */
  public $html_special;

  /**
   * Special instructions preview for class.
   *
   * @get result
   * @var string
   */
  public $html_special_preview;

  /**
   * Number of available spots.
   *
   * `null` if this information is not available.
   *
   * @get result
   * @var int|null
   */
  public $i_available = null;

  /**
   * Number of booked spots.
   *
   * `null` if this information is not available.
   *
   * @get result
   * @var int|null
   */
  public $i_book = null;

  /**
   * The duration of the session in minutes.
   *
   * @get result
   * @var int
   */
  public $i_duration;

  /**
   * Total number of sessions.
   *
   * For classes this value is always `1`.
   * For events this value includes both past and future sessions.
   *
   * @get result
   * @var int
   */
  public $i_session_all = 1;

  /**
   * Total number of clients on the wait list.
   *
   * @get result
   * @var int
   */
  public $i_wait;

  /**
   * Total capacity the wait list.
   * `null` if wail list in unlimited.
   * `0` if wait list is disabled.
   *
   * @get result
   * @var int|null
   */
  public $i_wait_limit;

  /**
   * Estimated place of reservation on the waiting list.
   *
   * @get result
   * @var int
   */
  public $i_wait_spot = 0;

  /**
   * The mode type. One of the {@link ModeSid} constants.
   *
   * @get get
   * @post get
   * @var int
   */
  public $id_mode = 0;

  /**
   * Determines if the user has agreed to the liability release.
   * `true` - if  the user has agreed. Otherwise, this will be.
   * `false` - if the user hasn't agreed or the agreement isn't required.
   *
   * @post post
   * @var bool
   */
  public $is_agree = false;

  /**
   * `true` if action is performed as a staff member; `false` otherwise.
   *
   * If `true` is sent, access to the business and to the client will be checked.
   * If `false` is sent, user can book only for himself or for relatives if this is allowed in business settings.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_backend = false;

  /**
   * `true` if recurring booking is available, `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_book_repeat_client;

  /**
   * `true` if the setting for frequency during class recurring booking will be `never end` by default, `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_book_repeat_no_end_date;

  /**
   * `true` to book unpaid.
   * `false` otherwise.
   *
   * Allows booking unpaid when client has a login promotion that can be used to pay for the service.
   * Allowed in {@link ModeSid::WIDGET} mode only.
   *
   * @post post
   * @var bool
   */
  public $is_book_unpaid = false;

  /**
   * If client must authorize credit card.
   *
   * @post result
   * @var bool
   */
  public $is_card_authorize = false;

  /**
   * Checking whether the client has a credit card (if configured in the business) will be skipped if this flag is set to `false`.
   *
   * Use this field with caution.
   * The final booking will not use this flag, and the check will still be performed.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_credit_card_check = true;

  /**
   * Can client chooses several session per booking.
   *
   * @get result
   * @var bool
   */
  public $is_event_session = false;

  /**
   * Can the class/event be booked immediately or not.
   *
   * The verification is based on the search for client's promotions and other features of the class/event.
   * But it does not take into account the presence of other mandatory steps.
   * Their presence will be indicated by the {@link InfoModel::$is_next} flag.
   *
   * @post result
   * @var bool
   */
  public $is_force_book = false;

  /**
   * `true` if user pressed 'Pay later'.
   * `false` if user pressed 'Pay now'.
   *
   * @post post
   * @var bool
   */
  public $is_force_pay_later = false;

  /**
   * `true` if need to display location phone number, `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_location_phone = false;

  /**
   * `true` - next steps of the wizard are needed (for example, to purchase something to book the selected session).
   * `false` - no need for next steps (all that's needed has already been purchased).
   *
   * @post result
   * @var bool
   */
  public $is_next;

  /**
   * `true` if event can be paid with pricing option only.
   * `false` if full event purchase or single session purchase are allowed.
   *
   * @get result
   * @var bool
   */
  public $is_promotion_only;

  /**
   * Whether the class can be paid with single session.
   *
   * @get result
   * @var bool
   */
  public $is_single_buy;

  /**
   * Whether the full text of the special instructions fits within the preview length or not.
   *
   * @get result
   * @var bool
   * @see InfoModel::$html_special
   * @see InfoModel::$html_special_preview
   */
  public $is_special_preview = false;

  /**
   * `true` if class is virtual, `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_virtual;

  /**
   * Key of session which is booked.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_class_period = '0';

  /**
   * Class period location key.
   *
   * @get result
   * @var string
   */
  public $k_location;

  /**
   * Login promotion to be used to book a class.
   *
   * @post post
   * @var string
   */
  public $k_login_promotion = '';

  /**
   * Host login promotion key that grants the guest pass used to pay for the guest's visit.
   * Empty string if the booking is not paid with a guest pass.
   *
   * @post post
   * @var string
   */
  public $k_login_promotion_guest_pass = '';

  /**
   * Session pass to be used to book a class.
   *
   * @post post
   * @var string
   */
  public $k_session_pass = '';

  /**
   * Price of the session.
   *
   * @get result
   * @var string
   */
  public $m_price;

  /**
   * Whole event cost.
   *
   * @get result
   * @var string
   */
  public $m_price_total;

  /**
   * Event price at an early discount.
   *
   * An empty string if there is no discount.
   *
   * @get result
   * @var string
   */
  public $m_price_total_early;

  /**
   * The class title.
   *
   * @get result
   * @var string
   */
  public $s_class;

  /**
   * The location address.
   *
   * @get result
   * @var string
   */
  public $s_location_address;

  /**
   * The location title.
   *
   * @get result
   * @var string
   */
  public $s_location_title;

  /**
   * User signature.
   *
   * @post post
   * @var string
   */
  public $s_signature = '';

  /**
   * The time when the session takes place in the location's time zone. In format `hh:mm`.
   *
   * @get result
   * @var string
   */
  public $s_time;

  /**
   * `true` if class capacity should be shown,
   * `false` to use business setting. 
   *
   * @get get
   * @var bool
   */
  public $show_class_capacity = false;

  /**
   * `true` to show "book for" option in booking wizard. `false` for default behavior.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $show_relation = false;

  /**
   * `true` to include in {@link InfoModel::$a_session_all} the sessions of a non-block event that overlap other
   * bookings of the current client, when the business prevents overlapping class and event bookings.
   * Such sessions have `is_select` set to `false`, and their booking is still refused.
   *
   * `false` to leave such sessions out of the list.
   *
   * @get get
   * @var bool
   */
  public $show_session_overlap = false;

  /**
   * Location phone number.
   *
   * @get result
   * @var string
   */
  public $text_location_phone = '';

  /**
   * Room where session takes place.
   *
   * @get result
   * @var string
   */
  public $text_room;

  /**
   * Text representation of the list of staffs.
   * List of staff see {@link InfoModel::$a_staff}.
   *
   * @get result
   * @var string
   */
  public $text_staff;

  /**
   * Timezone abbreviation.
   *
   * @get result
   * @var string
   */
  public $text_timezone;

  /**
   * The client key for which the booking is being made.
   *
   * @get get
   * @post get
   * @var string
   */
  public $uid = '0';
}

?>