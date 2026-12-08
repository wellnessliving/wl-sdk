<?php

namespace WellnessLiving\Wl\Resource\Schedule\Edit;

use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Edits and deletes one period of the available or unavailable time of an asset.
 *
 * @method WlModelRequest delete() Deletes the period of the asset.  Deletes the period {@link \Wl\Resource\Schedule\Edit\EditApi::$k_resource_period} of an asset, or only the part of it within the range {@link \Wl\Resource\Schedule\Edit\EditApi::$dt_range_start} - {@link \Wl\Resource\Schedule\Edit\EditApi::$dt_range_end}: the parts before and after the range stay. The bookings of the asset within the deleted time are cancelled. If there are such bookings and {@link \Wl\Resource\Schedule\Edit\EditApi::$is_confirm} is not set, nothing is deleted, and the bookings are returned in {@link \Wl\Resource\Schedule\Edit\EditApi::$a_booking}, so that the user can confirm the call.
 * @method WlModelRequest put() Edits the period of the asset.  Changes the dates, the times, the note or the asset of the period {@link \Wl\Resource\Schedule\Edit\EditApi::$k_resource_period}; only the fields that are sent are changed. A change of the times, the note or the asset applies to the whole period, or only to the range {@link \Wl\Resource\Schedule\Edit\EditApi::$dt_range_start} - {@link \Wl\Resource\Schedule\Edit\EditApi::$dt_range_end}: the parts of the period before and after the range stay as they are. If {@link \Wl\Resource\Schedule\Edit\EditApi::$is_remove} is set, the bookings that the change impacts are cancelled; if there are such bookings and {@link \Wl\Resource\Schedule\Edit\EditApi::$is_confirm} is not set, nothing is saved, and the bookings are returned in {@link \Wl\Resource\Schedule\Edit\EditApi::$a_booking}, so that the user can confirm the call.
 */
class EditModel extends WlModelAbstract
{
  /**
   * The clients booked to the appointments of the asset that the change impacts.
   *
   * For a call that cancels the bookings (DELETE, or PUT with {@link EditModel::$is_remove} set), these bookings are
   * cancelled when the change is saved. For PUT without {@link EditModel::$is_remove}, the bookings stay as they are.
   *
   * Each element is one client of one appointment: 
   *
   * <dl>
   *   <dt>string `dt_start_local`</dt>
   *   <dd>Start of the appointment, in the time zone of its location, in MySQL format.</dd>
   * 
   *   <dt>bool `is_book`</dt>
   *   <dd>`true` if the client is booked, `false` if the client already attended.</dd>
   * 
   *   <dt>string `k_appointment`</dt>
   *   <dd>Key of the appointment. </dd>
   * 
   *   <dt>string `text_mail`</dt>
   *   <dd>Email of the client. Empty if the current user may not see the details of the clients.</dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>Full name of the client.</dd>
   * 
   *   <dt>string `text_phone`</dt>
   *   <dd>Cell phone of the client. Empty if the current user may not see the details of the clients.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>Key of the client. </dd>
   * </dl>
   * @delete result
   * @put result
   * @var array[]
   */
  public $a_booking = [];

  /**
   * The periods of the asset that the change inserted or updated, as they are after the change.
   *
   * Empty if nothing was saved, see {@link EditModel::$is_save}.
   *
   * Each element is one period: 
   *
   * <dl>
   *   <dt>string|null `dt_end_date`</dt>
   *   <dd>Last date of the period, in MySQL format. `null` if the period has no end date.</dd>
   * 
   *   <dt>string `dt_end_time`</dt>
   *   <dd>End time of the period, in MySQL format.</dd>
   * 
   *   <dt>string `dt_start_date`</dt>
   *   <dd>First date of the period, in MySQL format.</dd>
   * 
   *   <dt>string `dt_start_time`</dt>
   *   <dd>Start time of the period, in MySQL format.</dd>
   * 
   *   <dt>int `i_day`</dt>
   *   <dd>Day of the week of the period. One of {@link ADateWeekSid} constants.</dd>
   * 
   *   <dt>bool `is_work`</dt>
   *   <dd>`true` if the asset is available in this period, `false` if it is unavailable.</dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>Key of the location of the period. </dd>
   * 
   *   <dt>string `k_resource`</dt>
   *   <dd>Key of the asset of the period. </dd>
   * 
   *   <dt>string `k_resource_period`</dt>
   *   <dd>Key of the period. </dd>
   * 
   *   <dt>string `text_note`</dt>
   *   <dd>Note of the period.</dd>
   * </dl>
   * @delete result
   * @put result
   * @var array[]
   */
  public $a_resource_period = [];

  /**
   * Keys of the periods of the asset that the change deleted.
   *
   * Empty if nothing was saved, see {@link EditModel::$is_save}.
   *
   * @delete result
   * @put result
   * @var string[]
   */
  public $a_resource_period_remove = [];

  /**
   * New last date of the period, in MySQL format.
   *
   * Ignored if {@link EditModel::$is_eternal} is `true`.
   * `null` to keep the last date as it is. An empty string is refused: send {@link EditModel::$is_eternal} as `true`
   * to remove the last date.
   *
   * @put post
   * @var string|null
   */
  public $dt_end_date = null;

  /**
   * New end time of the period, in MySQL format.
   *
   * `null` to keep the end time as it is.
   *
   * @put post
   * @var string|null
   */
  public $dt_end_time = null;

  /**
   * Last date of the range of dates to which the change applies, in MySQL format.
   *
   * The part of the period after this date stays as it is.
   * Must be sent together with {@link EditModel::$dt_range_start}. Empty to apply the change to the whole period.
   *
   * @delete get
   * @put get
   * @var string
   */
  public $dt_range_end = '';

  /**
   * First date of the range of dates to which the change applies, in MySQL format.
   *
   * The part of the period before this date stays as it is.
   * Must be sent together with {@link EditModel::$dt_range_end}. Empty to apply the change to the whole period.
   *
   * @delete get
   * @put get
   * @var string
   */
  public $dt_range_start = '';

  /**
   * New first date of the period, in MySQL format.
   *
   * `null` to keep the first date as it is.
   *
   * @put post
   * @var string|null
   */
  public $dt_start_date = null;

  /**
   * New start time of the period, in MySQL format.
   *
   * `null` to keep the start time as it is.
   *
   * @put post
   * @var string|null
   */
  public $dt_start_time = null;

  /**
   * Whether the bookings that the change cancels may be cancelled.
   *
   * `true` to save the change and cancel the bookings.
   * `false` to save nothing if the change cancels bookings, and to return them in {@link EditModel::$a_booking}.
   *
   * @delete get
   * @put get
   * @var bool
   */
  public $is_confirm = false;

  /**
   * Whether the period has no end date.
   *
   * `true` to remove the end date of the period.
   * `false` to give the period an end date: {@link EditModel::$dt_end_date}, or the current end date of the period.
   * `null` to keep the end date as it is, or to set {@link EditModel::$dt_end_date} if it is sent.
   *
   * @put post
   * @var bool|null
   */
  public $is_eternal = null;

  /**
   * Whether the clients whose bookings the change cancels or changes are informed by email.
   *
   * `true` to send an email, `false` not to send it.
   *
   * @delete get
   * @put get
   * @var bool
   */
  public $is_inform_mail = false;

  /**
   * Whether the clients whose bookings the change cancels or changes are informed by SMS.
   *
   * `true` to send an SMS, `false` not to send it.
   *
   * @delete get
   * @put get
   * @var bool
   */
  public $is_inform_sms = false;

  /**
   * Whether the bookings that the change impacts are cancelled.
   *
   * `true` to cancel the bookings, see also {@link EditModel::$is_confirm}.
   * `false` to keep the bookings as they are.
   *
   * @put post
   * @var bool
   */
  public $is_remove = false;

  /**
   * Whether the change was saved.
   *
   * `true` if the change was saved.
   * `false` if nothing was saved, because the change cancels the bookings listed in {@link EditModel::$a_booking}
   * and {@link EditModel::$is_confirm} is not set.
   *
   * @delete result
   * @put result
   * @var bool
   */
  public $is_save = false;

  /**
   * Key of the business of the asset.
   *
   * @delete get
   * @put get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the asset to which the period is moved.
   *
   * The asset must be active, belong to the business {@link EditModel::$k_business} and to the location of the
   * period. `null` to keep the asset as it is.
   *
   * @put post
   * @var string|null
   */
  public $k_resource = null;

  /**
   * Key of the period to edit or delete.
   *
   * @delete get
   * @put get
   * @var string
   */
  public $k_resource_period = '';

  /**
   * New note of the period.
   *
   * `null` to keep the note as it is. An empty string removes the note.
   *
   * @put post
   * @var string|null
   */
  public $text_note = null;
}

?>