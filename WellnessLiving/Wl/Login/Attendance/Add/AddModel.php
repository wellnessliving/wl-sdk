<?php

namespace WellnessLiving\Wl\Login\Attendance\Add;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Login\Attendance\AddOptionSid;
use WellnessLiving\Wl\Mode\ModeSid;
use WellnessLiving\Wl\Visit\WlVisitSid;
use WellnessLiving\Wl\WlProgramTypeSid;

/**
 * Adds a client to an attendance list.
 * This endpoint can also be used to get a list of Purchase Options suitable to pay for the session in question.
 *
 * @method WlModelRequest get() Gets information about ability of user to pay for given session in any ways.  Returns available Purchase Options and session passes that can be used to pay for the specified class session, along with the session price, the client's account balance, and whether the session is free.
 * @method WlModelRequest post() Adds client to attendance list.  Books the specified client into the given class session using the chosen payment option (debit, Purchase Option, session pass, or unpaid), and returns the resulting visit key, visit status, and a store URL if payment is still required.
 */
class AddModel extends WlModelAbstract
{
  /**
   * A list of sessions that are being booked asynchronously in the background.
   *
   * When a multi-session block event booking is processed, the clicked session is booked synchronously
   * and the remaining sessions are queued for background processing. The progress of
   * the background booking can be tracked through the `sid_book_background` field in the
   * attendance list response.
   *
   * `null` if there are no background sessions (single session booking or all sessions were booked synchronously).
   *
   * Each element is an array with the following keys:
   *
   * <dl>
   *   <dt>string `dt_date`</dt>
   *   <dd>The date and time of the session in UTC.</dd>
   * 
   *   <dt>string `k_class_period`</dt>
   *   <dd>The class period key.
   * </dd>
   * </dl>
   * @post result
   * @var array[]|null
   */
  public $a_book_background;

  /**
   * Any of the client memberships that can be used to pay for the session.
   * The best purchase option goes first: the one that is chosen automatically when none is selected.
   * Every element is an array with the following keys:
   *
   * <dl>
   *   <dt>string `k_login_promotion`</dt>
   *   <dd>
   *     The login promotion key, available to pay for the session.
   * 
   *   </dd>
   * 
   *   <dt>string `text_remain_duration`</dt>
   *   <dd>
   *     The time left on the login promotion in hours and minutes, for example `2 h 25 min`.
   * An empty string if the program of the promotion is not of the type {@link WlProgramTypeSid::DURATION},
   * or if the promotion has no limit of time.
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The title of the login promotion.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_login_promotion;

  /**
   * Any user's session passes that can be used to pay for the session.
   * Every element is an array with the following keys:
   *
   * <dl>
   *   <dt>string `k_session_pass`</dt>
   *   <dd>
   *     The session pass key, available to pay for the session.
   * 
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The title of the session pass.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_session_pass;

  /**
   * The start date and time of the class in GMT and MySQL format.
   *
   * @get get
   * @post get
   * @var string
   */
  public $dt_date_global = '';

  /**
   * Determines how the payment was handled for the session.
   * One of the {@link AddOptionSid} constants.
   *
   * @post post
   * @var int
   */
  public $id_add_option = 0;

  /**
   * Determines how the session was booked.
   * One of the {@link ModeSid} constants.
   * We recommend using the `WEB_BACKEND` value.
   *
   * @post post
   * @var int
   */
  public $id_mode = 0;

  /**
   * The status of the visit.
   * One of the {@link WlVisitSid} constants.
   *
   * @post result
   * @var int
   */
  public $id_visit;

  /**
   * Defines whether only single session can be booked for block event.
   *
   * <tt>true</tt> Only current session of the block event will be booked in a case if staff event has appropriate setting to do this action.
   *   In this case this session will be considered as session out of event block.
   * <tt>false</tt> all available event sessions will be booked.
   *   In this case session will be considered as part of event block.
   *
   * @post get
   * @var bool
   */
  public $is_event_single = false;

  /**
   * If `true`, the session is free with no methods of payment. If `false`, the session can be paid for.
   *
   * @get result
   * @var bool
   */
  public $is_free;

  /**
   * If `true`, the visit was automatically paid for in any available way during the booking.
   * If `false`, the visit wasn't automatically paid for.
   *
   * @post result
   * @var bool
   */
  public $is_paid;

  /**
   * Key of the business in which the request must be processed.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '0';

  /**
   * The class period key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_class_period = '0';

  /**
   * The key of the user's promotion to be used for booking.
   * If empty, use any suitable user's promotion.
   *
   * @get result
   * @post post
   * @var string
   */
  public $k_login_promotion = '0';

  /**
   * The key of a session pass that can be used for a single session payment.
   * If no such payment is available, `0` will be returned.
   *
   * @get result
   * @post post
   * @var string
   */
  public $k_session_pass = '0';

  /**
   * The key of the booked visit. This will be set on success.
   * This value will be needed if the session still needs to be paid for.
   *
   * For multi-session block events, this is the visit for the clicked session (the one
   * matching {@link AddModel::$dt_date_global}). Remaining sessions are booked in the background.
   *
   * @post result
   * @var string
   */
  public $k_visit;

  /**
   * Account balance.
   *
   * @get result
   * @var string
   */
  public $m_account;

  /**
   * The price of the session, including any taxes and discounts.
   *
   * If `null`, the price of the session hasn't been loaded yet.
   *
   * @get result
   * @var string|null
   */
  public $m_price;

  /**
   * The user's account balance if they were charged the {@link AddModel::$m_price} amount.
   *
   * @get result
   * @var string|null
   */
  public $m_rest;

  /**
   * The client user key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $uid_client = '0';

  /**
   * The URL link to the store to allow for the payment of the visit.
   *
   * This link is for web only.
   *
   * @post result
   * @var string
   */
  public $url_store;
}

?>