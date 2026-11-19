<?php

namespace WellnessLiving\Wl\Appointment\Book\Finish;

use WellnessLiving\Core\a\AGenderSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Appointment\Book\Question\QuestionModel;
use WellnessLiving\Wl\Classes\Tab\TabSid;
use WellnessLiving\Wl\Mode\ModeSid;
use WellnessLiving\Wl\Purchase\Item\WlPurchaseItemSid;
use WellnessLiving\Wl\Visit\WlVisitSid;

/**
 * Changes the client of an appointment by ending the original client's visit and booking a new client
 * in one atomic transaction.
 *
 * The visit is ended in one of two ways, which the staff member confirmed ({@link ClientChangeModel::$is_deny}):
 * - an early cancel of a Booked, Pending or Checked-in visit;
 * - a denial of an unanswered booking request, as the denial in the back office does it. An unfinished
 *   Book & pay (a system request) is ended by the denial too: it sends no mail, because the client has not been
 *   told about the booking.
 *
 * The status of the visit that the staff member saw is sent in {@link ClientChangeModel::$id_visit}. The visit is
 * locked and checked inside the transaction, and when it has another status now, nothing is written.
 *
 * Either both the ending of the visit and the booking succeed, or neither is written.
 *
 * The booking input follows the same format as a single provider entry of
 * {@link FinishMultipleModel::$a_book_data}.
 *
 * @method WlModelRequest post() Changes the client of an appointment in one atomic transaction.  Ends the original client's visit (an early cancel without a fee, or the denial of the request), then books the new client. If the booking fails, the whole transaction is rolled back: neither the ending of the visit nor the booking is committed.  Returns the newly booked appointment data in {@link \Wl\Appointment\Book\Finish\ClientChangeApi::$a_appointment}, {@link \Wl\Appointment\Book\Finish\ClientChangeApi::$a_login_activity_visit}, {@link \Wl\Appointment\Book\Finish\ClientChangeApi::$a_visit} and {@link \Wl\Appointment\Book\Finish\ClientChangeApi::$a_visit_provider}.
 */
class ClientChangeModel extends WlModelAbstract
{
  /**
   * A list of answers for the questions from {@link QuestionModel::$a_question}.
   *
   * Keys refer to hashes of the questions. Values refer to answers for the questions.
   *
   * @post post
   * @var string[]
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
   * All data required to book the new appointment for the replacement client.
   *
   * Uses the same format as a single element of the `a_provider` array within
   * {@link FinishMultipleModel::$a_book_data}.
   *
   * <dl>
   *   <dt>array[] `a_product`</dt>
   *   <dd>
   *     Add-ons to the appointment. Each element:
   *     <dl>
   *       <dt>int `i_count`</dt>
   *       <dd>The add-on buy count.</dd>
   * 
   *       <dt>int `i_count_use`</dt>
   *       <dd>The add-on use count. Defaults to buy count.</dd>
   * 
   *       <dt>string `k_shop_product_option`</dt>
   *       <dd>The add-on key. </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array `a_resource`</dt>
   *   <dd>
   *     The list of assets for the appointment booking.
   * Keys refer to asset categories. Values are arrays with the next keys:
   *     <dl>
   *       <dt>int `i_index`</dt>
   *       <dd>The asset index on the layout.</dd>
   * 
   *       <dt>string `k_resource`</dt>
   *       <dd>The asset. </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `dt_date`</dt>
   *   <dd>The date/time for the booking in MySQL format in the location's time zone.</dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>The duration for the asset booking in minutes. For separate asset bookings only.</dd>
   * 
   *   <dt>int `i_index`</dt>
   *   <dd>The asset index on the layout. For separate asset bookings only.</dd>
   * 
   *   <dt>int `id_gender_staff`</dt>
   *   <dd>The gender of the staff member. One of the {@link AGenderSid} constants.</dd>
   * 
   *   <dt>int `id_purchase_item`</dt>
   *   <dd>Type of the purchase item. One of the {@link WlPurchaseItemSid} constants.</dd>
   * 
   *   <dt>bool `is_unpaid_force`</dt>
   *   <dd>`true` to book the appointment as unpaid.</dd>
   * 
   *   <dt>bool `is_wait_list_unpaid`</dt>
   *   <dd>`true` if appointment waits unpaid.</dd>
   * 
   *   <dt>string `k_login_prize`</dt>
   *   <dd>The user's prize.
   * </dd>
   * 
   *   <dt>string `k_login_promotion`</dt>
   *   <dd>The user's Purchase Option.
   * </dd>
   * 
   *   <dt>string `k_resource`</dt>
   *   <dd>The asset. For separate asset bookings only.
   * </dd>
   * 
   *   <dt>string `k_service`</dt>
   *   <dd>The appointment service.
   * </dd>
   * 
   *   <dt>string `k_session_pass`</dt>
   *   <dd>The user's pass.
   * </dd>
   * 
   *   <dt>string `k_timezone`</dt>
   *   <dd>The time zone key.</dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>The staff member conducting the appointment.
   * </dd>
   * 
   *   <dt>string `uid_staff_date`</dt>
   *   <dd>
   *     The staff member conducting the appointment. Set only when adding a customer
   * to an existing appointment.
   * 
   *   </dd>
   * 
   *   <dt>string `url_virtual`</dt>
   *   <dd>The meeting link for a non-integrated virtual service.</dd>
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
  public $a_login_activity_visit = [];

  /**
   * Information for sending an appointment notification to the new client.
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
   * Edited content of the cancellation notification for the original client.
   * Used only when the visit is cancelled. A denial of a request sends the standard denial mail and ignores this field.
   *
   * <dl>
   *   <dt>bool `is_attach`</dt>
   *   <dd>`true` to attach calendar file, `false` to not attach calendar file.</dd>
   * 
   *   <dt>bool `is_campaign`</dt>
   *   <dd>Whether mail should track as a part of campaign. `true` if yes, `false` if no.</dd>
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
  public $a_notification_cancel = [];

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
   * The visit IDs of the newly booked appointments.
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
   * The booking service type. One of the {@link TabSid} constants.
   *
   * @post post
   * @var int
   */
  public $id_class_tab = 0;

  /**
   * The mode type. One of the {@link ModeSid} constants.
   *
   * @post post
   * @var int
   */
  public $id_mode = 0;

  /**
   * The status of the original visit that the staff member saw. One of the {@link WlVisitSid} constants.
   *
   * When the visit has another status when the request is processed, the request is refused.
   *
   * @post post
   * @var int
   */
  public $id_visit = 0;

  /**
   * `true` if the staff member confirmed the denial of an unanswered booking request (the original visit is
   * ended as the denial of a request in the back office does it, the denial mail is always sent).
   * `false` if the staff member confirmed the early cancel of the visit.
   *
   * @post post
   * @var bool
   */
  public $is_deny = false;

  /**
   * `true` to send cancellation mail to the original client.
   * `false` to suppress cancellation mail.
   *
   * @post post
   * @var bool
   */
  public $is_inform_mail = true;

  /**
   * `true` to send cancellation push notification to the original client.
   * `false` to suppress push notification.
   *
   * @post post
   * @var bool
   */
  public $is_inform_push = true;

  /**
   * `true` to send cancellation SMS to the original client.
   * `false` to suppress SMS notification.
   *
   * @post post
   * @var bool
   */
  public $is_inform_sms = true;

  /**
   * `true` if the new client is a walk-in: a client without a profile, who has no key. {@link ClientChangeModel::$uid_new}
   * is ignored then. `false` if the new client is the user {@link ClientChangeModel::$uid_new}.
   *
   * @post get
   * @var bool
   */
  public $is_walk_in = false;

  /**
   * The appointment key of the original appointment whose client is being changed.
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
   * The location of the original appointment and of the new booking.
   *
   * @post get
   * @var string
   */
  public $k_location = '0';

  /**
   * The visit key of the original visit being cancelled.
   *
   * @post get
   * @var string
   */
  public $k_visit = '0';

  /**
   * Unique identifier of the wizard.
   *
   * @post post
   * @var string
   */
  public $s_id = '';

  /**
   * The reason of the cancellation. Ignored when the request is denied.
   *
   * @post post
   * @var string
   */
  public $text_reason = '';

  /**
   * The user key of the new client to book.
   *
   * @post get
   * @var string
   */
  public $uid_new = '0';

  /**
   * The user key of the original client whose visit is being cancelled.
   * For walk-in appointments, this should be empty.
   *
   * @post get
   * @var string
   */
  public $uid_original = '';
}

?>