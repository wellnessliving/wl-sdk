<?php

namespace WellnessLiving\Wl\Appointment\Book\Finish;

use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\Core\a\AGenderSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Appointment\Book\Conflict\Conflict56Model;
use WellnessLiving\Wl\Appointment\Book\Question\QuestionModel;
use WellnessLiving\Wl\Appointment\Edit\EditRangeSid;
use WellnessLiving\Wl\Classes\Tab\TabSid;
use WellnessLiving\Wl\Mode\ModeSid;
use WellnessLiving\Wl\Purchase\Item\WlPurchaseItemSid;
use WellnessLiving\Wl\RsAppointmentEditConflictSid;
use WellnessLiving\Wl\Visit\WlVisitSid;

/**
 * Changes the client of an appointment by ending the original client's visit and booking a new client
 * in one atomic transaction.
 *
 * The visit is ended in one of two ways, which the staff member confirmed ({@link ClientChangeModel::$is_deny}):
 * - an early cancel of a Booked, Pending or Checked-in visit;
 * - a denial of an unanswered booking request, as the denial in the back office does it.
 *
 * An unfinished Book and pay (a system request) is ended by the denial too, whichever way the staff member confirmed:
 * the application cannot tell such a request from a booked visit, and the client has not been told about the booking,
 * so no mail goes to the client.
 *
 * The status of the visit that the staff member saw is sent in {@link ClientChangeModel::$id_visit}. The visit is
 * locked and checked inside the transaction, and when it has another status now, nothing is written.
 *
 * Either both the ending of the visit and the booking succeed, or neither is written.
 *
 * The booking input is the input of {@link FinishMultipleModel} for one client: the same code reads it.
 *
 * @method WlModelRequest post() Changes the client of an appointment in one atomic transaction.  Ends the original client's visit (an early cancel without a fee, or the denial of the request), then books the new client. If the booking fails, the whole transaction is rolled back: neither the ending of the visit nor the booking is committed.  Returns the newly booked appointment data in {@link \Wl\Appointment\Book\Finish\ClientChangeApi::$a_appointment}, {@link \Wl\Appointment\Book\Finish\ClientChangeApi::$a_login_activity_visit}, {@link \Wl\Appointment\Book\Finish\ClientChangeApi::$a_visit} and {@link \Wl\Appointment\Book\Finish\ClientChangeApi::$a_visit_provider}.
 */
class ClientChangeModel extends WlModelAbstract
{
  /**
   * A list of answers for the questions of the booking.
   *
   * 1st dimension - provider index (only `0` is used). 2nd dimension - keys refer to hashes of the questions.
   * Values refer to answers for the questions.
   *
   * @post post
   * @var string[][]
   * @see QuestionModel::$a_question
   */
  public $a_answer = [];

  /**
   * The booked appointments of the new client. Every element is described by
   * {@link FinishMultipleModel::$a_appointment}.
   *
   * <dl>
   *   <dt>string[] `a_uid_staff_list`</dt>
   *   <dd>
   *     The staff members who conduct the appointment, in their order, the main one first. Every element is the
   * user key of a staff member. 
   * One element for an appointment of one staff member, the same as its `uid_staff`. Empty for an asset booking.
   *   </dd>
   * 
   *   <dt>string `dt_date`</dt>
   *   <dd>The date and time of the visit of the appointment, in MySQL format in UTC.</dd>
   * 
   *   <dt>bool `is_wait`</dt>
   *   <dd>
   *     `true` if the visit of the client is on the wait list of the appointment ({@link WlVisitSid::WAIT}), `false`
   * otherwise. Also `false` for a visit that is removed before the answer is made.
   *   </dd>
   * 
   *   <dt>string `k_appointment`</dt>
   *   <dd>The appointment key. </dd>
   * 
   *   <dt>string|null `k_appointment_repeat`</dt>
   *   <dd>
   *     The recurring series of the appointment. 
   * `null` if the appointment is not booked recurringly.
   *   </dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>The location of the appointment. </dd>
   * 
   *   <dt>string|null `k_service`</dt>
   *   <dd>The appointment type, or `null` for an asset booking. </dd>
   * 
   *   <dt>string `k_visit`</dt>
   *   <dd>The visit of the client. </dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>The client of the visit. </dd>
   * </dl>
   * @post result
   * @var array[]
   */
  public $a_appointment = [];

  /**
   * All data required to book the new appointment for the replacement client.
   *
   * It has the form of {@link FinishMultipleModel::$a_book_data} with one element in `a_provider`: the slot (the
   * location, the service or the asset, the duration, the staff member, the date and time, the assets, the add-ons,
   * the virtual link), the Purchase Option, the answers to the conflicts, and `id_class_tab`. A series of the new
   * booking is not allowed.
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
   *             `true` if the appointment repeats monthly on the same date.
   * `false` if the appointment repeats monthly on the same day of the week.
   * `null` if the appointment doesn't repeat monthly.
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
   *       <dt>string[] `a_uid_staff_list`</dt>
   *       <dd>
   *         The staff members who conduct the appointment together, in their order, the main one first.
   * 
   * For an appointment type with several staff members on one appointment. Given, it decides the staff
   * members of the appointment, and `uid_staff`, if it is given too, must be the first of it. A client may
   * give fewer staff members than the appointment type has: the free staff members fill the other places.
   * A staff member may give any number of them, up to 6. Every staff member of the list must provide the
   * appointment type, otherwise the booking is refused with the error `staff-not-service`.
   * A list of 2 or more staff members is refused with the error `staff-multiple-off` while the business
   * cannot book several staff members on one appointment yet.
   * Specify this for appointment bookings only, not for an add-on (`i_provider_parent`), a service bundle,
   * a back-to-back booking, a booking into an existing appointment (`uid_staff_date`) or a reschedule of
   * a range of a recurring series.
   * Omitted or empty if `uid_staff` decides the staff member.
   * An appointment with 2 or more staff members can be rescheduled only with this list: a request with
   * `uid_staff` alone is refused with the error `staff-multiple`.
   *       </dd>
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
   *       <dt>bool `is_pay_now`</dt>
   *       <dd>
   *         `true` if the staff member books and then pays for the booking in the store right after it (Quick Buy).
   * Then a staff member without the privilege to book clients unpaid for a recurring booking gets the
   * sessions of a series of less than 25 sessions that stay unpaid as requests, which are removed after an
   * hour unless they are paid.
   * `false` for a plain booking: then a staff member without the privilege to book clients unpaid for a
   * recurring booking is refused a recurring series that would leave any session that is not free unpaid:
   * with the `recurring-promotion-nx` error for a series of less than 25 sessions, and with the
   * `recurring-visit-count` error for a series of 25 sessions or more, even when the Purchase Option would
   * cover it in full, unless every session is free.
   * For a series of 25 sessions or more only the first session, which is booked at once, can become such
   * a request. 
   * What happens when the field is not sent depends on the mode. In the Elevate staff app
   * ({@link ModeSid::SPA_BACKEND}) it is the same as `true`. In the back office web mode
   * ({@link ModeSid::WEB_BACKEND}) the privilege is not checked at all, and both `true` and `false` work as
   * in the Elevate staff app only when the field is sent. In the other modes the field does not change the
   * booking.
   *       </dd>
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
   *       <dt>string `k_appointment_extend`</dt>
   *       <dd>
   *         The extend of a recurring series: a session of the series, whose end is moved to later. 
   * The new sessions join the same series. `dt_date` is the first new session, in the time zone of the
   * location, and `a_repeat` has only the new end: `id_end` with `i_occurrence`, the new total of the sessions
   * of the series, for a series of a number of sessions (at most 255), or with `dl_end`, the new last day,
   * for a series of a date. Only the end is sent: the day, the time and the staff member of the new sessions
   * are the ones of the series, and `i_period`, `id_period`, `a_week` and `is_month`, if sent, must be the
   * ones of the series. The series must end by a number of sessions or by a date, and must not be cancelled.
   * Payment, Pay with and notifications are the ones of any recurring booking. A series of 25 new sessions
   * or more is finished by a task, as a new series is.
   * Works only in the staff modes, for a new booking of one client who is the client of the series, with
   * exactly one provider: not together with the top-level `k_appointment` or `id_edit_range`. Such a request
   * is refused with the error `extend-access`.
   * The request is refused with the error `extend-series-invalid` (the series is not found, is cancelled or
   * never ends), `extend-client` (the client is not the client of the series), `extend-pattern-changed`
   * (the pattern, the day or the time is not the one of the series), `extend-count-small` (the new total is
   * not more than the series has), `extend-count-limit` (the total is more than 255), `extend-date-invalid`
   * (the date is not after the end of the series, leaves a gap, or the new last day is before the first new
   * session), `extend-date-past` (the first new session is in the past) or `end-invalid` (both
   * `i_occurrence` and `dl_end` are sent, or the end is not the one the series has).
   * The same key, with the same values, is the input of the conflict check
   * {@link Conflict56Model::$k_appointment_extend}.
   * Omitted or empty if the booking does not extend a series.
   *       </dd>
   * 
   *       <dt>string `k_appointment_over`</dt>
   *       <dd>
   *         The answer "Book anyway" to a session that another client has already booked: the appointment of that
   * session that the conflict check returned. 
   * The client is booked as an active visit past the capacity of the session, even when the wait list of the
   * appointment type is on. A client of the wait list who is offered a free spot and has not confirmed it yet
   * keeps the offer. The staff member needs both the privilege to book unavailable staff members and the
   * privilege to book over the capacity, otherwise the booking is refused with the error `over-access`.
   * The booking is refused with the error `session-changed` when the appointment is no longer an appointment
   * of the session with an active visit: it was cancelled or moved, or it has another staff member,
   * appointment type, location or start time.
   * Works only in the staff modes, for a new booking of one appointment: not with `a_repeat`, `k_resource`,
   * `i_provider_parent`, a service bundle, a back-to-back booking or a reschedule (the top-level
   * `k_appointment`), and not together with `k_appointment_wait`. Such a request is refused with the
   * error `session-answer-unsupported`, and a request with both keys with the error `session-answer-double`.
   * A value that is not a key is refused with the error `session-answer-invalid`.
   * Omitted or empty if the staff member does not book the client past the capacity.
   *       </dd>
   * 
   *       <dt>string `k_appointment_wait`</dt>
   *       <dd>
   *         The answer "Add to wait list" to a session that another client has already booked: the appointment of
   * that session that the conflict check returned. 
   * The client is added to the wait list of the session whatever the number of the booked clients is, even
   * when the session still has a free spot. A client of the wait list who is offered a free spot and has not
   * confirmed it yet keeps the offer. The booking is refused with the error:
   * `session-changed` when the appointment is no longer an appointment of the session with an active visit;
   * `wait-off` when the appointment type has no wait list;
   * `wait-client` when the client is already on the wait list of the session;
   * `wait-booked` when the client is already booked for the session;
   * `wait-full` when the wait list of the session has reached its limit, the clients who are offered a free
   * spot included.
   * The client checks are skipped for a walk-in. Works in the same cases as `k_appointment_over`, with the
   * same errors `session-answer-unsupported`, `session-answer-double` and `session-answer-invalid`.
   * Omitted or empty if the staff member does not add the client to the wait list on purpose.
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
   * For a recurring booking, the Purchase Option must cover the first session; it pays the sessions it
   * covers, and the other sessions are booked unpaid.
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
   * On a recurring booking (`a_repeat`), the pass pays only the first session of the series, and the other
   * sessions are booked unpaid.
   * 
   *       </dd>
   * 
   *       <dt>string `k_staff`</dt>
   *       <dd>
   *         The staff member conducting the appointment.
   * Specify this for appointment bookings only.
   * deprecated Use `uid_staff`. Available for legacy allow-list only.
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
   * The difference between this and `k_staff` is that this value must be set only in cases
   * when you want to add customer to an appointment that already exists.
   * Specify this for appointment bookings only.
   * 
   *       </dd>
   * 
   *       <dt>string `uid_staff_date`</dt>
   *       <dd>
   *         The staff member conducting the appointment.
   * The difference between this and `uid_staff` is that this value must be set only in cases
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
   * The activity keys of bookings that have been made.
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
   * The sum paid without tax for each provider, as {@link FinishMultipleModel::$a_paid}. Only `0` is used.
   *
   * @post post
   * @var string[]
   */
  public $a_paid = [];

  /**
   * The list of quiz response keys, as {@link FinishMultipleModel::$a_quiz_response}.
   *
   * @post post
   * @var string[]
   */
  public $a_quiz_response = [];

  /**
   * The visit keys of the newly booked appointments.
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
   * must be empty then. `false` if the new client is the user {@link ClientChangeModel::$uid_new}.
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
   * The location of the new booking. It may differ from the location of the original appointment: the staff member
   * may change any part of the slot before confirming.
   *
   * @post get
   * @var string
   */
  public $k_location = '0';

  /**
   * The visit key of the original visit being ended.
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
   * The user key of the new client to book. Empty for a walk-in.
   *
   * @post get
   * @var string
   */
  public $uid_new = '0';

  /**
   * The user key of the original client whose visit is being ended.
   * For walk-in appointments, this should be empty.
   *
   * @post get
   * @var string
   */
  public $uid_original = '';
}

?>