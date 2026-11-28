<?php

namespace WellnessLiving\Wl\Visit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Mode\ModeSid;
use WellnessLiving\Wl\Purchase\Receipt\PurchaseReceiptModel;

/**
 * Views or changes the visit status.
 *
 * @method WlModelRequest get() Gets visit status.  Returns full details for the specified visit, including date, duration, staff, location, virtual service join URL, assigned resources, downloadable calendar data, and whether the visit can still be cancelled. Handles class, appointment, and gym visit types. Used to render the visit detail view and action buttons in the client portal. A visit of a class can also be read without a login and without the access of the user by its temporary secret, {@link \Wl\Visit\VisitStatusApi::$s_status_secret}. Such a visit has no link to join a virtual service.
 * @method WlModelRequest post() Changes visit status.  Applies a status transition to the specified visit (for example, check-in, no-show, or cancellation). Supports optimistic concurrency via an expected-from status, optional late-cancel fee charging, and client notification flags. Requires backend access or appropriate staff privileges.
 */
class VisitStatusModel extends WlModelAbstract
{
  /**
   * Information about whether the given user can cancel an online booking and what
   * consequences the cancellation would have:
   *  
   * A client that has come only by {@link VisitStatusModel::$s_status_secret}, with no login or with no access of its
   * own to the visit, cannot cancel the visit: it gets `can_cancel` as `false` and the other values as empty.
   *
   * <dl>
   *   <dt>array|null `a_penalty`</dt>
   *   <dd>
   *     `null` if penalty must be not applied.
   *     <dl>
   *       <dt>bool `is_flat`</dt>
   *       <dd>`true` in a case of flat penalty type; `false` in a case of percentage penalty type.</dd>
   * 
   *       <dt>string `k_currency`</dt>
   *       <dd>Currency .</dd>
   * 
   *       <dt>string `m_amount`</dt>
   *       <dd>Penalty amount.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>bool `can_cancel`</dt>
   *   <dd>`true` if the booking can be canceled online by the specified user, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_flag`</dt>
   *   <dd>`true` if the client's account will be flagged instead of charging a monetary fee, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_late`</dt>
   *   <dd>`true` if the cancellation would be considered a late cancel, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_refund`</dt>
   *   <dd>
   *     `true` if the visit credit (from the purchase option used to book) will be returned
   *    to the user's profile after cancellation, `false` otherwise.
   *   </dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_cancel;

  /**
   * An array of service resources.
   *
   * The key refers to the `k_resource_type`. 
   * The value is an array with the following key: `k_resource`. 
   * The array element contains a nested array with `i_index` and `i_quantity`. 
   *
   * This will be empty if not set yet.
   *
   * @get result
   * @var string[]|null
   */
  public $a_resource = [];

  /**
   * An array of service resources.
   *
   * Contains an extended data set, as well as a different format than {@link VisitStatusModel::$a_resource}.
   *
   * Each element contains the following set of data:
   *
   * <dl>
   *   <dt>string `k_resource`</dt>
   *   <dd>Resource .</dd>
   * 
   *   <dt>string `k_resource_type`</dt>
   *   <dd>Resource type .</dd>
   * 
   *   <dt>int `i_index`</dt>
   *   <dd>Index of the resource on the layout.</dd>
   * 
   *   <dt>int `i_quantity`</dt>
   *   <dd>Quantity of the resource on the layout.</dd>
   * 
   *   <dt>string `text_alias`</dt>
   *   <dd>Resource's custom name (alias) on the layout.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Resource's title.</dd>
   * </dl>
   * @get result
   * @var array[]|null
   */
  public $a_resource_alias = [];

  /**
   * The list of keys of staff members that conduct the class.
   *
   * @get result
   * @var string[]
   * @deprecated This field is deprecated. Use {@link VisitStatusModel::$a_uid_staff} instead.
   */
  public $a_staff = [];

  /**
   * The list of user IDs of staff members that conduct the class.
   *
   * @get result
   * @var string[]
   */
  public $a_uid_staff = [];

  /**
   * The visit date and time in UTC and in MySQL format.
   *
   * @get result
   * @var string
   */
  public $dt_date = '';

  /**
   * The visit date in the location's time zone and in MySQL format.
   *
   * @get result
   * @var string
   */
  public $dtl_date = '';

  /**
   * The service duration (in minutes).
   *
   * @get result
   * @var int
   */
  public $i_duration = 0;

  /**
   * The client's place in a waiting list.
   *
   * @get result
   * @var int
   */
  public $i_wait_spot = 0;

  /**
   * The source of the visit or the visit change.
   * One of the {@link ModeSid} constants.
   * If you're unsure about the value to use, keep the default value.
   *
   * @get result
   * @post post
   * @var int
   */
  public $id_mode = 0;

  /**
   * The status of the visit.
   * One of the {@link WlVisitSid} constants.
   *
   * @get result
   * @post post
   * @var int
   */
  public $id_visit = 0;

  /**
   * The status of the visit from which the transition is made. One of the {@link WlVisitSid} constants.
   *
   * If the visit status is passed, it will be used to check with the actual status in the database.
   * If `null`, the visit hasn't yet passed.
   *
   * If the status of this parameter is out of date, the API call will refresh it.
   *
   * @post post,error
   * @var int|null
   */
  public $id_visit_from = null;

  /**
   * The staff decision to charge (or not charge) a penalty when a client meets late cancel/no-show requirements.
   *
   * If `true`, a late cancel fee should be charged. Otherwise, this will be `false`.
   *
   * @post get
   * @var bool
   */
  public $is_charge_fee = true;

  /**
   * Determines whether the visit is from an event.
   *
   * @get result
   * @var bool
   */
  public $is_event = false;

  /**
   * Whether to send email notification.
   *
   * `true` - email notification will be sent.
   * `false` - email notification will not be sent.
   *
   * @post post
   * @var bool
   */
  public $is_mail = false;

  /**
   * The choice about the make-up pass of an early or a late cancel under the Make-up Passes policy of the business.
   *
   * `true` to issue the make-up pass, `false` not to issue it. Accepted only for an early or a late cancel
   * (`id_visit`). 
   *
   * `null` to change the status without make-up passes, as for a visit that does not qualify for a pass.
   *
   * Without the privilege "Override make-up passes", which an administrator always has, only the default of the
   * policy is accepted: to issue the pass for an early cancel of a client below the maximum of active passes and the
   * purchase limit of the pass, not to issue it otherwise; a choice to issue the pass for a client at the maximum is
   * accepted too and issues no pass.
   * The choice to issue the pass is refused when the visit no longer qualifies or the client has reached the
   * purchase limit of the pass.
   *
   * @post post
   * @var bool|null
   */
  public $is_makeup_issue = null;

  /**
   * Whether to send push notification.
   *
   * `true` - push notification will be sent.
   * `false` - push notification will not be sent.
   *
   * @post post
   * @var bool
   */
  public $is_push = false;

  /**
   * Whether this visit is requested and requires staff confirmation.
   *
   * * `true` - visit is requested.
   * * `false` - visit is confirmed or denied or this is a system request.
   *
   * @get result
   * @var bool
   */
  public $is_request = false;

  /**
   * Whether to send sms notification.
   *
   * `true` - sms notification will be sent.
   * `false` - sms notification will not be sent.
   *
   * @post post
   * @var bool
   */
  public $is_sms = false;

  /**
   * The business key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '0';

  /**
   * The class key.
   *
   * @get result
   * @var string
   */
  public $k_class = '';

  /**
   * The class period key.
   *
   * @get result
   * @var string
   */
  public $k_class_period = '';

  /**
   * The key of the location where visit provides.
   *
   * @get result
   * @var string
   */
  public $k_location = '';

  /**
   * The email pattern key.
   * If `null`, the live email pattern shouldn't be used.
   *
   * @post get
   * @var string|null
   */
  public $k_mail_pattern_live = null;

  /**
   * The service key.
   * If 'null', the visit isn't from an appointment.
   *
   * @get result
   * @var string|null
   */
  public $k_service = null;

  /**
   * The key of the staff providing the appointment.
   * If `null`, the visit isn't from an appointment (for example, the visit is from an asset).
   *
   * @get result
   * @var string|null
   * @deprecated This field is deprecated. Use {@link VisitStatusModel::$uid_staff} instead.
   */
  public $k_staff = null;

  /**
   * The time zone key.
   *
   * `null` if not set then use default timezone client.
   *
   * @get get
   * @var null|string
   */
  public $k_timezone = null;

  /**
   * The visit key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_visit = '0';

  /**
   * The .ics file for adding the service to a phone calendar.
   *
   * @get result
   * @var string
   */
  public $s_calendar_file_content = '';

  /**
   * The temporary secret of the visit, which gives its status to a client that has no login or has no access of its
   * own to the visit. It is given with the visit by the receipt of the purchase, see
   * {@link PurchaseReceiptModel::$a_purchase_item}, and expires in one hour. An empty value, a
   * secret that has expired or a secret of another visit gives nothing: the access is checked as without it. Only
   * the status is given by it, the visit cannot be changed, and the link to join a virtual visit is never given.
   *
   * The value is passed in the query of a GET request, so it may be written to the access logs of the web server and
   * to the referrer of a page. The expiration in one hour and the access to one visit limit what a leaked value gives.
   *
   * Example: `1767225600-0f3a...`, where the number is the time of the expiration in UTC, and the rest is the
   * signature in 64 hexadecimal digits.
   *
   * @get get
   * @var string
   */
  public $s_status_secret = '';

  /**
   * The text abbreviation of the time zone.
   *
   * @get result
   * @var string
   */
  public $text_abbr_timezone = '';

  /**
   * The full address of the location for the visit (not the name of the location).
   *
   * @get result
   * @var string
   */
  public $text_location = '';

  /**
   * The reason the visit was canceled.
   *
   * @post get
   * @var string
   */
  public $text_reason = '';

  /**
   * The full name of the staff member who conducts this visit.
   * If there are several staff members conducting the visit, their names will all be listed and separated by commas.
   *
   * @get result
   * @var string
   */
  public $text_staff = '';

  /**
   * The service title.
   *
   * @get result
   * @var string
   */
  public $text_title = '';

  /**
   * User key who made a visit.
   * `null` for a guest visit.
   *
   * @get result
   * @var string|null
   */
  public $uid;

  /**
   * The ID of the user who is the staff providing the appointment.
   * If `null`, the visit isn't from an appointment (for example, the visit is from an asset).
   *
   * @get result
   * @var string|null
   */
  public $uid_staff = null;

  /**
   * The direct link to start class/event booking on the WellnessLiving website.
   * `null` for appointments/events/gym visits.
   *
   * @get result
   * @var string|null
   */
  public $url_book_referral = null;

  /**
   * The shortened direct link to start class/event booking on the WellnessLiving website.
   * `null` for appointments/events/gym visits.
   *
   * @get result
   * @var string|null
   */
  public $url_book_referral_short = null;

  /**
   * URL of virtual service. Empty if the visit is not virtual. Also empty for a virtual visit that is opened only by
   * {@link VisitStatusModel::$s_status_secret}: the link holds the permanent secret of the visit.
   *
   * @get result
   * @var string
   */
  public $url_virtual_service = '';
}

?>