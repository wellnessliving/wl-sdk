<?php

namespace WellnessLiving\Wl\Appointment\Cancel;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Business\Policy\ChargeSid;
use WellnessLiving\Wl\RsMailSid;
use WellnessLiving\Wl\Visit\VisitStatusModel;
use WellnessLiving\Wl\Visit\WlVisitSid;

/**
 * Data for appointment cancellation confirm.
 *
 * @method WlModelRequest get() Returns data for appointment cancellation confirm.  Validates access to the appointment and business, then loads the notification pattern,  cancellation status, and blame or fee information for the appointment being cancelled. For  recurring appointments, also loads the date range and the list of individual appointments  available for cancellation.
 * @method WlModelRequest post() Cancels appointment.  Validates access to the appointment and business, then saves the notification pattern for the  cancellation. For recurring appointments, cancels every appointment in the selected date  range through an asynchronous visit change, optionally records the cancellation reason, and  removes the repeat-generation task when an entire endless series is cancelled. For a single  appointment, delegates the cancellation to {@link \Wl\Visit\VisitStatusApi::post()}.
 */
class ConfirmModel extends WlModelAbstract
{
  /**
   * Information about the appointment.
   *
   * `null` in case of cancellation of single appointment. Otherwise a list of the recurring
   *  appointments within the selected date range: 
   *
   * <dl>
   *   <dt>string `dtl_start`</dt>
   *   <dd>Appointment start date.</dd>
   * 
   *   <dt>string `k_appointment`</dt>
   *   <dd>Appointment key. </dd>
   * 
   *   <dt>string `text_staff`</dt>
   *   <dd>Staff name.</dd>
   * </dl>
   * @get result
   * @post get
   * @var array|null
   */
  public $a_appointment_list = null;

  /**
   * The Make-up pass section of the cancellation: the make-up pass that an early or a late cancel of the visit may
   * issue under the Make-up Passes policy of the business. 
   *
   * `null` if there is no section: the policy is off, the visit does not qualify, the cancel is recurring, or the
   * status is not an early or a late cancel. Given also without a status (`id_visit` is `0`, the status is chosen
   * later): the section is the same for both statuses. 
   *
   * <dl>
   *   <dt>bool `can_override`</dt>
   *   <dd>
   *     `true` if the current user may choose whether to issue the pass: the user has the privilege "Override make-up
   * passes" or is an administrator. `false` if `is_makeup_issue` accepts only the default of the policy: to issue
   * the pass for an early cancel when `is_limit` and `is_maximum` are `false`, not to issue it otherwise.
   *   </dd>
   * 
   *   <dt>int `i_active`</dt>
   *   <dd>The number of the active make-up passes that the policy issued to the client.</dd>
   * 
   *   <dt>bool `is_limit`</dt>
   *   <dd>`true` if the client has reached the purchase limit of the pass: no pass can be issued.</dd>
   * 
   *   <dt>bool `is_maximum`</dt>
   *   <dd>
   *     `true` if the client already holds the maximum number of active make-up passes of the policy: by default no
   * pass is issued then.
   *   </dd>
   * 
   *   <dt>string `text_expire`</dt>
   *   <dd>
   *     The sentence of the expiry of the pass, for example "It expires on Nov 5, 2026.". An empty string if the end
   * is not known before the pass is issued.
   *   </dd>
   * 
   *   <dt>string `text_maximum`</dt>
   *   <dd>
   *     The sentence of the client at the maximum, for example "Jane already has 2 active make-up passes, which is
   * the maximum.". An empty string if the client is not at the maximum.
   *   </dd>
   * 
   *   <dt>string `text_name_first`</dt>
   *   <dd>The first name of the client who receives the pass.</dd>
   * 
   *   <dt>string `text_promotion`</dt>
   *   <dd>The title of the Purchase Option that is issued as the pass.</dd>
   * </dl>
   * @get result
   * @var array|null
   */
  public $a_makeup = null;

  /**
   * Information for sending an appointment cancellation notification.
   *
   * All keys are optional. A key that is not provided keeps the template's value.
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
  public $a_notification = [];

  /**
   * End date of period for appointments cancellation.
   *
   * `null` in case of cancellation of single appointment.
   *
   * @get get,result
   * @post get
   * @var string|null
   */
  public $dl_end = null;

  /**
   * Start date of period for appointments cancellation.
   *
   * `null` in case of cancellation of single appointment.
   *
   * @get get,result
   * @post get
   * @var string|null
   */
  public $dl_start = null;

  /**
   * Max date of period for appointments cancellation.
   *
   * `null` in case of cancellation of single appointment.
   *
   * @get result
   * @post get
   * @var string|null
   */
  public $dtl_max = null;

  /**
   * Min date of period for appointments cancellation.
   *
   * `null` in case of cancellation of single appointment.
   *
   * @get result
   * @post get
   * @var string|null
   */
  public $dtl_min = null;

  /**
   * Amount to be charged for the user.
   *
   * `null` if specified visit is not the blame, according business late cancel and no shows rules.
   *
   * @get result
   * @var string|null
   */
  public $html_fee_amount = null;

  /**
   * Count of selected appointments during recurring appointments cancellation.
   *
   * `null` in case of cancellation of single appointment.
   *
   * @get result
   * @var int|null
   */
  public $i_appointment_selected = null;

  /**
   * Type of the blame, one of {@link ChargeSid} constants.
   *
   * `0` means blame is not configured.
   *
   * @get result
   * @var int
   */
  public $id_charge = 0;

  /**
   * Cancelling status. One of {@link WlVisitSid} constants.
   * Zero when status is choosing on form (opening form from schedule list view).
   *
   * @get get
   * @post get
   * @var int
   */
  public $id_visit = 0;

  /**
   * Is it recurring appointment cancellation for specific appointments.
   * `true` - for specific appointments; `false` - appointments going forward.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_appointment_specific = false;

  /**
   * A staff decision to charge or not charge a penalty when a customer meets late cancel/no-show requirements.
   *
   * @post get
   * @var bool
   */
  public $is_charge_fee = true;

  /**
   * Is mail notification should be sent by default.
   *
   * @get result
   * @post get
   * @var bool
   */
  public $is_inform_mail;

  /**
   * Is push notification should be sent by default.
   *
   * @get result
   * @post get
   * @var bool
   */
  public $is_inform_push;

  /**
   * Is SMS notification should be sent by default.
   *
   * @get result
   * @post get
   * @var bool
   */
  public $is_inform_sms;

  /**
   * The choice about the make-up pass of the cancellation: `true` to issue the make-up pass, `false` not to issue
   * it. The same as {@link VisitStatusModel::$is_makeup_issue}.
   *
   * `null` to cancel without make-up passes, as when `a_makeup` of the GET request is `null`. A choice is accepted
   * only for an early or a late cancel (`id_visit`), never for a recurring cancel, which never issues a pass.
   *
   * Without the privilege "Override make-up passes", which an administrator always has (`can_override` of `a_makeup`
   * is `false`), only the default of the policy is accepted, except that a choice to issue the pass for a client at
   * the maximum is accepted and issues no pass. The choice to issue the pass is refused when the visit no longer
   * qualifies or the client has reached the purchase limit of the pass.
   *
   * @post post
   * @var bool|null
   */
  public $is_makeup_issue = null;

  /**
   * Is it recurring appointment cancellation.
   *
   * `false` in case of cancellation of single appointment.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_recurring = false;

  /**
   * Key of the cancelling appointment.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_appointment = '';

  /**
   * Key of the business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Location key of cancelling appointment.
   *
   * @get result
   * @var string
   */
  public $k_location;

  /**
   * Key of the live mail pattern.
   *
   * @post get
   * @var string
   */
  public $k_mail_pattern_live = '';

  /**
   * Key of the service of appointment.
   * 'null' when cancelling asset booking.
   *
   * @get result
   * @var string|null
   */
  public $k_service;

  /**
   * Key of the visit to cancel.
   * Empty when visit key not known (opening form from schedule list view).
   *
   * @get get,result
   * @post get
   * @var string
   */
  public $k_visit = '';

  /**
   * Amount to be charged for the user.
   *
   * `null` if specified visit is not the blame, according business late cancel and no shows rules.
   *
   * @get result
   * @post get
   * @var string|null
   */
  public $m_fee_amount = null;

  /**
   * Notification to be sent. One of {@link RsMailSid} constants.
   *
   * @get result
   * @var string
   */
  public $sid_mail;

  /**
   * Name of client which appointment is cancelling.
   *
   * @get result
   * @var string
   */
  public $text_client_name;

  /**
   * Cancelling reason.
   *
   * @post get
   * @var string
   */
  public $text_reason = '';

  /**
   * Cancelling status name.
   *
   * @get result
   * @var string
   */
  public $text_status;

  /**
   * Appointment title.
   *
   * `null` in case of cancellation of single appointment.
   *
   * @get result
   * @var string|null
   */
  public $text_title = null;
}

?>