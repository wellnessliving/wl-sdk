<?php

namespace WellnessLiving\Wl\Visit\Kiosk;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Mode\ModeSid;
use WellnessLiving\Wl\Visit\VisitDenyReasonSid;

/**
 * The gym check-ins and the failed gym check-in attempts of a day at a location, for the staff check-in kiosk.
 *
 * @method WlModelRequest get() Returns the gym check-ins and the failed gym check-in attempts of a local day at the location.  The list holds the checked-in gym visits of the location and the failed gym check-in attempts at the location, made from every source (the kiosk, the backend, the self check-in and the others); the visits and the attempts of the classes and of the appointments are not listed. The newest attempt goes first, 100 attempts a page. The totals count the whole day. The attempts of the clients whom the staff member may not see (the scope of the clients of the staff member) are neither listed nor counted. Works in the session of a staff member with access to the location and either the privilege to manage the profiles of the clients or the privilege to view the details of the clients; no key of a kiosk is needed.
 */
class AttemptListModel extends WlModelAbstract
{
  /**
   * The attempts of the page, the newest first: 
   *
   * <dl>
   *   <dt>string `dtu_attempt`</dt>
   *   <dd>
   *     Time of the attempt (of the check-in for a visit), in UTC and MySQL format, for example
   * `2026-11-05 14:30:00`.
   *   </dd>
   * 
   *   <dt>int `id_deny_reason`</dt>
   *   <dd>Reason of the failure. One of {@link VisitDenyReasonSid} constants. `0` for a visit.</dd>
   * 
   *   <dt>int|null `id_mode`</dt>
   *   <dd>
   *     Source of the attempt. One of {@link ModeSid} constants. `null` if a visit was checked in before the
   * source was recorded.
   *   </dd>
   * 
   *   <dt>bool `is_fail`</dt>
   *   <dd>`true` for a failed attempt, `false` for a checked-in visit.</dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>Location of the attempt. </dd>
   * 
   *   <dt>string|null `k_login_promotion`</dt>
   *   <dd>
   *     Pass that pays for the visit. `null` for a failed attempt or a visit that no pass pays for.
   * 
   *   </dd>
   * 
   *   <dt>string|null `k_visit`</dt>
   *   <dd>
   *     The checked-in visit. `null` for a failed attempt.
   * 
   *   </dd>
   * 
   *   <dt>string|null `s_attempt`</dt>
   *   <dd>
   *     Key of the failed attempt, the same as the check-in of the kiosk gives ({@link AttendModel}). `null` for a
   * visit.
   *   </dd>
   * 
   *   <dt>string|null `text_actor_name`</dt>
   *   <dd>Full name of the user who made the attempt. `null` if nobody was signed in.</dd>
   * 
   *   <dt>string|null `text_name_first`</dt>
   *   <dd>First name of the client. `null` for a walk-in.</dd>
   * 
   *   <dt>string|null `text_name_last`</dt>
   *   <dd>Last name of the client. `null` for a walk-in.</dd>
   * 
   *   <dt>string|null `text_pass`</dt>
   *   <dd>Title of the pass that pays for the visit. `null` when `k_login_promotion` is `null`.</dd>
   * 
   *   <dt>string|null `uid_actor`</dt>
   *   <dd>
   *     User who made the attempt. `null` if nobody was signed in.
   * 
   *   </dd>
   * 
   *   <dt>string|null `uid_attend`</dt>
   *   <dd>The client. `null` for a walk-in. </dd>
   * 
   *   <dt>string|null `url_photo`</dt>
   *   <dd>Address of the photo of the client, for example `https://example.com/photo.jpg`. `null` for a
   * walk-in.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_attempt = [];

  /**
   * Local day at the location, in MySQL format, for example `2026-11-05`.
   *
   * `null` for the current day at the location.
   *
   * @get get
   * @var string|null
   */
  public $dl_date = null;

  /**
   * Time in UTC and MySQL format, for example `2026-11-05 14:30:00`: only the attempts made at this time or later
   * are listed.
   *
   * `null` to list the whole day. The totals always count the whole day.
   *
   * @get get
   * @var string|null
   */
  public $dtu_since = null;

  /**
   * Number of the gym check-ins and the failed attempts of the whole day.
   *
   * @get result
   * @var int
   */
  public $i_count_all = 0;

  /**
   * Number of the failed attempts of the whole day.
   *
   * @get result
   * @var int
   */
  public $i_count_fail = 0;

  /**
   * Number of the gym check-ins of the whole day.
   *
   * @get result
   * @var int
   */
  public $i_count_success = 0;

  /**
   * Page of the list, from `0`. A page holds 100 attempts.
   *
   * @get get
   * @var int
   */
  public $i_page = 0;

  /**
   * Whether the page is the last one.
   *
   * @get result
   * @var bool
   */
  public $is_page_last = true;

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
}

?>