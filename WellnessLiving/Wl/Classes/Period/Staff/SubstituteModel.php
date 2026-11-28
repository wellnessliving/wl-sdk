<?php

namespace WellnessLiving\Wl\Classes\Period\Staff;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Replaces the instructors of one session of a class or an event.
 *
 * @method WlModelRequest post() Replaces the instructors of one session of a class or an event.  Sets the given instructors for the session of {@link \Wl\Classes\Period\Staff\SubstituteApi::$k_class_period} that takes place at {@link \Wl\Classes\Period\Staff\SubstituteApi::$dt_date_local}. The other sessions of the series keep their instructors: the series is split around the date, so that the session gets a class period of its own, and the sessions before and after it get new class periods. Every instructor must work for the business and teach the kind of the session, a class or an event. The clients booked into the session and the instructors who are added or removed are notified. A call with the instructors that the session already has changes nothing and notifies nobody.
 */
class SubstituteModel extends WlModelAbstract
{
  /**
   * Keys of the class periods that the call created or changed.
   *
   * The first key is {@link SubstituteModel::$k_class_period}, which holds only the given session after the call. The
   * other keys are the class periods that the call created for the sessions of the series before and after the
   * given session, where there are such sessions. Empty if the call changed nothing.
   *
   * @post result
   * @var string[]
   */
  public $a_class_period = [];

  /**
   * The instructors of the session.
   *
   * In the request, the full list of the instructors that the session must have: an instructor of the session who is
   * not in the list is removed from the session. In the result, the instructors of the session after the call.
   *
   * Each element has the following structure: 
   *
   * <dl>
   *   <dt>string|null `k_staff_pay`</dt>
   *   <dd>
   *     Key of the pay rate of the instructor for the session. `null` if the session uses no pay rate of its own. The
   * request may also send an empty string or leave this key out, which both mean `null`; the result always has
   * this key.
   * 
   *   </dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>Key of the user of the instructor.
   * </dd>
   * </dl>
   * @post post,result
   * @var array[]
   */
  public $a_staff = [];

  /**
   * Local date and start time of one session of the series in MySQL format, for example `2026-12-03 14:00:00`.
   *
   * @post post
   * @var string
   */
  public $dt_date_local = '';

  /**
   * Whether the call changed the instructors of the session.
   *
   * `true` if the instructors were changed, `false` if the session already had the given instructors with the given
   * pay rates.
   *
   * @post result
   * @var bool
   */
  public $is_change = false;

  /**
   * Key of the business.
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the class period of the session.
   *
   * @post post
   * @var string
   */
  public $k_class_period = '';
}

?>