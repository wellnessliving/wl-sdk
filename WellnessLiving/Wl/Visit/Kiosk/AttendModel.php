<?php

namespace WellnessLiving\Wl\Visit\Kiosk;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Visit\VisitDenyReasonSid;
use WellnessLiving\Wl\Visit\WlVisitSid;

/**
 * Checks a client in for a gym visit at the staff check-in kiosk.
 *
 * The code of a refusal tells the kiosk what has happened, for example:
 * <ul>
 *   <li>`access-backend`: no session of a staff member, or no access to the business;</li>
 *   <li>`access`: no access to the location or to the client;</li>
 *   <li>`attend-once`: the client is already checked in for a gym visit on the day;</li>
 *   <li>`attend-disable-gym`: the business does not allow gym visits;</li>
 *   <li>`rest-negative`: the balance of the client prevents the check-in;</li>
 *   <li>the codes of the passes and of the payment, as the check-in of the backend gives them.</li>
 * </ul>
 * The reason of a refusal is also given as an identifier in `id_deny_reason`, and every reason of the refusal in
 * `a_deny_reason`.
 *
 * @method WlModelRequest post() Checks the client in for a gym visit at the staff check-in kiosk.  Works in the session of a staff member with access to the location and the privilege to see the profile of the client; no key of a kiosk is needed. The visit is checked in from the source "Kiosk". A client is checked in for a gym visit once a day: a second check-in on the same local day, at any location of the business, is refused and nothing is written. A booked gym visit of the day at the location of the kiosk is checked in. A refusal gives its reason, every reason of the refusal, its message and the key of the failed attempt; a refusal for a negative balance does not show the amount to a staff member who may not see the balances of the clients.
 */
class AttendModel extends WlModelAbstract
{
  /**
   * Every reason why the check-in has been refused.
   *
   * Each is one of {@link VisitDenyReasonSid} constants. The first one is the reason given by the check-in and equals
   * {@link AttendModel::$id_deny_reason}; the others are the reasons found by the evaluation of the check-in, in the
   * order of the check-in, without duplicates. Empty if the check-in has been made.
   *
   * @post result,error
   * @var int[]
   */
  public $a_deny_reason = [];

  /**
   * Time of the check-in of the gym visit that the client already has on the day, in UTC and MySQL format, for
   * example `2026-11-05 14:30:00`.
   *
   * `null` unless the check-in is refused because the client is already checked in on the day.
   *
   * @post result,error
   * @var string|null
   */
  public $dtu_attend = null;

  /**
   * Time of the check-in in UTC and MySQL format, for example `2026-11-05 14:30:00`.
   *
   * `null` if the check-in has been refused.
   *
   * @post result
   * @var string|null
   */
  public $dtu_register = null;

  /**
   * Number of seconds after which the kiosk closes the message of a failed check-in.
   *
   * `0` if the business does not close this message automatically. A setting of the business.
   *
   * @post result,error
   * @var int
   */
  public $i_attend_quick_close_fail = 0;

  /**
   * Number of seconds after which the kiosk closes the message of a successful check-in.
   *
   * `0` if the business does not close this message automatically. A setting of the business.
   *
   * @post result,error
   * @var int
   */
  public $i_attend_quick_close_success = 0;

  /**
   * Reason why the check-in has been refused, the first element of {@link AttendModel::$a_deny_reason}.
   *
   * One of {@link VisitDenyReasonSid} constants. `0` if the check-in has been made.
   *
   * @post result,error
   * @var int
   */
  public $id_deny_reason = 0;

  /**
   * Reason why no pass pays for the visit.
   *
   * One of {@link VisitDenyReasonSid} constants. `0` if the visit is paid or the check-in has been refused. `0`
   * also if the check-in has taken the booked visit of the day that has no payment while the client has a valid
   * pass, and the business does not reconcile that visit with the pass at the check-in.
   *
   * @post result
   * @var int
   */
  public $id_unpaid_reason = 0;

  /**
   * Status of the visit after the check-in.
   *
   * One of {@link WlVisitSid} constants. `0` if the check-in has been refused.
   *
   * @post result
   * @var int
   */
  public $id_visit = 0;

  /**
   * Whether the kiosk opens the profile of the client after a successful check-in. A setting of the business.
   *
   * @post result,error
   * @var bool
   */
  public $is_attend_quick_navigate = false;

  /**
   * Whether the visit is paid.
   *
   * A visit may be paid without a pass, by a purchase item or by a partner system: then it is `true`, while
   * {@link AttendModel::$k_login_promotion} and {@link AttendModel::$text_pass} are `null`. `false` also if the
   * check-in has been refused.
   *
   * @post result
   * @var bool
   */
  public $is_paid = false;

  /**
   * Business key.
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the location of the kiosk.
   *
   * @post post
   * @var string
   */
  public $k_location = '';

  /**
   * Location of the gym visit that the client already has on the day, when the check-in is refused for it.
   *
   * `null` in all other cases. 
   *
   * @post result,error
   * @var string|null
   */
  public $k_location_visit = null;

  /**
   * Pass that pays for the visit.
   *
   * `null` if no pass pays for the visit or the check-in has been refused. `null` also for a visit paid without a
   * pass, by a purchase item or by a partner system, while {@link AttendModel::$is_paid} is `true`.
   *
   * @post result
   * @var string|null
   */
  public $k_login_promotion = null;

  /**
   * The checked-in visit; when the check-in is refused because the client is already checked in on the day, the
   * visit that the client has.
   *
   * `null` if the check-in has been refused for another reason.
   *
   * @post result,error
   * @var string|null
   */
  public $k_visit = null;

  /**
   * Key of the failed attempt of the check-in, the same as in the list of the attempts of the location
   * ({@link AttemptListModel}).
   *
   * `null` if the check-in has been made, or has been refused without a record of a failed attempt (the client is
   * already checked in on the day).
   *
   * @post result,error
   * @var string|null
   */
  public $s_attempt = null;

  /**
   * Message of the refusal for the staff member.
   *
   * Empty string if the check-in has been made.
   *
   * @post result,error
   * @var string
   */
  public $text_message = '';

  /**
   * Title of the pass that pays for the visit.
   *
   * `null` if no pass pays for the visit or the check-in has been refused. `null` also for a visit paid without a
   * pass, by a purchase item or by a partner system, while {@link AttendModel::$is_paid} is `true`.
   *
   * @post result
   * @var string|null
   */
  public $text_pass = null;

  /**
   * Key of the client.
   *
   * @post post
   * @var string
   */
  public $uid = '';

  /**
   * Address of the store where the client may buy a pass, for example `https://example.com/catalog-list.html`.
   *
   * `null` if the visit is paid or the check-in has been refused.
   *
   * @post result
   * @var string|null
   */
  public $url_store = null;
}

?>