<?php

namespace WellnessLiving\Wl\Visit\Kiosk;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Visit\VisitDenyReasonSid;

/**
 * Evaluates a gym check-in of a client at the staff check-in kiosk, without checking the client in.
 *
 * Gives the gym visit of the client on the day, every reason why the check-in would be refused (in `a_deny_reason`,
 * the first one also in `id_deny_reason`), the state of the profile of the client and the passes that may pay for the
 * visit. Works in the session of a staff member with access to the location and the privilege to see the profile of
 * the client; no key of a kiosk is needed. Writes nothing.
 *
 * @method WlModelRequest get() Evaluates a gym check-in of the client.  Finds the gym visit of the client on the local day of the location (at any location of the business), every reason why the check-in would be refused, in the order of the check-in, and the reason why the pass of the client would not pay for the visit. Fills the state of the profile: the balance, the unpaid visits, the waiver, the contract, the required forms, the credit cards, the flag, the passes on hold and expired, and the passes that may pay for the visit. Every reason is given in `a_deny_reason`, and the first one in `id_deny_reason`. Nothing is written: no visit and no failed attempt.
 */
class EvaluateModel extends WlModelAbstract
{
  /**
   * Every reason why the check-in would be refused, in the order of the check-in.
   *
   * Each is one of {@link VisitDenyReasonSid} constants. The first one equals {@link EvaluateModel::$id_deny_reason}.
   * Empty if no reason is found; the check-in still may be refused by the rules of the booking. A client already
   * checked in on the day gets only {@link VisitDenyReasonSid::ATTEND_ONCE}.
   *
   * @get result
   * @var int[]
   */
  public $a_deny_reason = [];

  /**
   * Passes of the client that may pay for a gym visit.
   *
   * The pass that the check-in would take is marked with `is_use`. No pass is marked when the check-in would take
   * the booked visit of the day at the location of the kiosk.
   *
   * <dl>
   *   <dt>string|null `dl_expire`</dt>
   *   <dd>Last day of the pass, local date in MySQL format. `null` if the pass does not expire.</dd>
   * 
   *   <dt>int|null `i_limit`</dt>
   *   <dd>Number of the visits that the pass gives, `null` if the pass does not limit them.</dd>
   * 
   *   <dt>int|null `i_remain`</dt>
   *   <dd>Number of the visits left before the check-in. `null` if the pass is unlimited.</dd>
   * 
   *   <dt>bool `is_last`</dt>
   *   <dd>`true` if the pass is limited and has 2 or fewer visits left before the check-in.</dd>
   * 
   *   <dt>bool `is_unlimited`</dt>
   *   <dd>`true` if the pass does not limit the visits.</dd>
   * 
   *   <dt>bool `is_use`</dt>
   *   <dd>`true` if the check-in would take this pass.</dd>
   * 
   *   <dt>string `k_login_promotion`</dt>
   *   <dd>
   *     Key of the pass; for a pass inside a package, the key of the package.
   * 
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the pass.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_login_promotion = [];

  /**
   * Local date and time of the check-in at the location, in MySQL format, for example `2026-11-05 09:30:00`.
   *
   * `null` for the current time.
   *
   * @get get
   * @var string|null
   */
  public $dtl_date = null;

  /**
   * Time of the check-in of the gym visit of the day, in UTC and MySQL format, for example `2026-11-05 14:30:00`.
   *
   * The time of the visit when the visit has not been checked in. `null` if the client has no gym visit on the day.
   *
   * @get result
   * @var string|null
   */
  public $dtu_attend = null;

  /**
   * The first reason why the check-in would be refused, the first element of {@link EvaluateModel::$a_deny_reason}.
   *
   * One of {@link VisitDenyReasonSid} constants. `0` if no reason is found; the check-in still may be refused by
   * the rules of the booking.
   *
   * @get result
   * @var int
   */
  public $id_deny_reason = 0;

  /**
   * Reason why the pass of the client does not pay for the visit.
   *
   * One of {@link VisitDenyReasonSid} constants. `0` if a pass pays for the visit.
   *
   * @get result
   * @var int
   */
  public $id_unpaid_reason = 0;

  /**
   * Whether the gym visit of the day is checked in.
   *
   * `false` also when the client has no gym visit on the day.
   *
   * @get result
   * @var bool
   */
  public $is_attend = false;

  /**
   * Whether the balance of the account of the client (or of the payer of the client) is negative.
   *
   * @get result
   * @var bool
   */
  public $is_balance_owing = false;

  /**
   * Whether the client has only expired credit cards.
   *
   * @get result
   * @var bool
   */
  public $is_card_expired = false;

  /**
   * Whether a credit card of the client expires in less than a month.
   *
   * @get result
   * @var bool
   */
  public $is_card_expiring = false;

  /**
   * Whether the client has a purchase whose contract is not signed.
   *
   * @get result
   * @var bool
   */
  public $is_contract = false;

  /**
   * Whether the client is flagged for booking at the location.
   *
   * @get result
   * @var bool
   */
  public $is_flag = false;

  /**
   * Whether the client has a required form that is not completed.
   *
   * @get result
   * @var bool
   */
  public $is_form_mandatory = false;

  /**
   * Whether the pass that the check-in would take has 2 or fewer visits left.
   *
   * `false` when no pass would be taken or the pass is unlimited.
   *
   * @get result
   * @var bool
   */
  public $is_pass_last_visit = false;

  /**
   * Whether a pass of the client has expired.
   *
   * @get result
   * @var bool
   */
  public $is_promotion_expired = false;

  /**
   * Whether a pass of the client is on hold.
   *
   * @get result
   * @var bool
   */
  public $is_promotion_hold = false;

  /**
   * Whether the client has unpaid visits.
   *
   * @get result
   * @var bool
   */
  public $is_unpaid_visit = false;

  /**
   * Whether the business requires a waiver that the client has not signed.
   *
   * @get result
   * @var bool
   */
  public $is_waiver = false;

  /**
   * Business key.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the location of the kiosk.
   *
   * @get get
   * @var string
   */
  public $k_location = '';

  /**
   * Location of the gym visit of the day; it may be another location of the business.
   *
   * `null` if the client has no gym visit on the day. 
   *
   * @get result
   * @var string|null
   */
  public $k_location_visit = null;

  /**
   * Gym visit of the client on the local day of the location.
   *
   * `null` if the client has no gym visit on the day.
   *
   * @get result
   * @var string|null
   */
  public $k_visit = null;

  /**
   * Balance of the account of the client (or of the payer of the client), for example `-25.00`.
   *
   * `null` if the staff member may not see the balances of the clients.
   *
   * @get result
   * @var string|null
   */
  public $m_balance = null;

  /**
   * Key of the client.
   *
   * @get get
   * @var string
   */
  public $uid = '';
}

?>