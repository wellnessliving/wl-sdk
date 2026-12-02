<?php

namespace WellnessLiving\Wl\Classes\Period\Edit;

use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Classes\Period\Modify\ModifyModel;

/**
 * Schedules of a class or of an event: adds new schedules with their sessions, and removes an instance of an event.
 *
 * A schedule is added the same way as the form that adds a schedule in the back office does, with the same checks
 * and the same effects: the clients enrolled in the whole event are booked into the new sessions of a block event, and
 * the business is told of the new sessions as the form tells it. A new instance of a block event is added with its
 * schedules too. An existing schedule is changed or cancelled by {@link ModifyModel}.
 *
 * @method WlModelRequest delete() Removes an instance of an event with all its sessions.  Removes an instance of an event whose enrollment block has another active instance, as the Remove button of the list of the schedules of an event does. The requirements of the visits of the instance pass to another active instance, which is returned. An instance with a visit that is not cancelled is refused with the error `visit-x`, and a class that is not an event and the last active instance of an event with the error `instance-last`. Requires the access to the backend of the business and the right to edit the class or the event.
 * @method WlModelRequest post() Adds schedules of a class or of an event, with their sessions.  Adds a schedule for every day of the week and every start time, as the form that adds a schedule in the back office does, with the same checks and the same effects: the clients enrolled in the whole event are booked into the new sessions of a block event, and the new sessions are promoted by the automations of the business, unless `is_notify_skip` is set. With `is_block_new` a new instance of the event is added, and the schedules are added to it. A schedule of one date on a closed day of the location needs the confirmation `is_confirm`: without it the request is refused with the error `holiday`. Requires the access to the backend of the business and the right to schedule the class; during an import of the schedules the business is refused with the error `import`. Returns the added schedules.
 */
class PeriodEditModel extends WlModelAbstract
{
  /**
   * The added schedules, one for every day of the week and every start time.
   *
   * Each schedule has the following structure: 
   *
   * <dl>
   *   <dt>string `dt_time`</dt>
   *   <dd>The start time of the sessions of the schedule, local, in MySQL format: `18:30:00`.</dd>
   * 
   *   <dt>int `i_day`</dt>
   *   <dd>The day of the week of the sessions. One of {@link ADateWeekSid} constants.</dd>
   * 
   *   <dt>string `k_class_period`</dt>
   *   <dd>Key of the schedule. </dd>
   * </dl>
   * @post result
   * @var array[]
   */
  public $a_class_period = [];

  /**
   * Keys of the schedules of the removed instance. 
   *
   * @delete result
   * @var string[]
   */
  public $a_class_period_remove = [];

  /**
   * Days of the week of the schedules. One of {@link ADateWeekSid} constants each.
   *
   * A schedule is added for every day and every start time of {@link PeriodEditModel::$a_start}. The days must fall
   * between {@link PeriodEditModel::$dl_start} and {@link PeriodEditModel::$dl_end}.
   *
   * @post post
   * @var int[]
   */
  public $a_day = [];

  /**
   * Keys of the assets that the sessions of the schedules take. Each asset is of the location of the schedules and of
   * a kind that the class may take. 
   *
   * @post post
   * @var string[]
   */
  public $a_resource = [];

  /**
   * Staff members who lead the sessions. At least one.
   *
   * Each staff member has the following structure: 
   *
   * <dl>
   *   <dt>string `k_staff_pay`</dt>
   *   <dd>
   *     Key of the pay rate of the staff member for the sessions. A pay rate of this staff member.
   * 
   *   </dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>
   *     Key of the staff member. A staff member of the business who may lead the classes, or the events for an event.
   * 
   *   </dd>
   * </dl>
   * @post post
   * @var array[]
   */
  public $a_staff = [];

  /**
   * Start times of the sessions, with their durations. At least one.
   *
   * Each start time has the following structure: 
   *
   * <dl>
   *   <dt>string `dt_time`</dt>
   *   <dd>The start time of the sessions, local, in MySQL format with zero seconds: `18:30:00`.</dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>
   *     The duration of the sessions in minutes, from 1 to {@link \Wl\Classes\Period\Edit\PeriodEditApi::DURATION_MAX}: the form offers
   * whole hours from 0 to 12 and minutes from 0 to 59.
   *   </dd>
   * </dl>
   * @post post
   * @var array[]
   */
  public $a_start = [];

  /**
   * Keys of the locations from which the clients may book the virtual sessions. Used for a virtual class with
   * {@link PeriodEditModel::$has_virtual_location} set. Each is a location of the business.
   *
   * @post post
   * @var string[]
   */
  public $a_virtual_location = [];

  /**
   * The last date of the schedules, local, in MySQL format: `2026-06-30`.
   *
   * `null` for a schedule of a class without an end. An event always has an end date: for a single date it is equal
   * to {@link PeriodEditModel::$dl_start}.
   *
   * @post post
   * @var string|null
   */
  public $dl_end = null;

  /**
   * The first date of the schedules, local, in MySQL format: `2026-06-01`.
   *
   * @post post
   * @var string
   */
  public $dl_start = '';

  /**
   * The date and the time when the sessions are shown to the clients, local, in MySQL format: `2026-05-25 09:00:00`.
   *
   * `null` to show them at once.
   *
   * @post post
   * @var string|null
   */
  public $dtl_publish = null;

  /**
   * The date and the time when the sessions are hidden from the clients, local, in MySQL format:
   * `2026-07-01 00:00:00`.
   *
   * `null` to not hide them.
   *
   * @post post
   * @var string|null
   */
  public $dtl_unpublish = null;

  /**
   * Whether the clients of other locations, {@link PeriodEditModel::$a_virtual_location}, may book the virtual
   * sessions. Used for a virtual class.
   *
   * @post post
   * @var bool
   */
  public $has_virtual_location = false;

  /**
   * The staff note of the schedules, which the staff sees on the attendance list. 600 visible characters at most.
   * An event has no staff note, and this field is ignored for it.
   *
   * A longer HTML is refused before the sanitizer reads it, because the limit of the visible text is checked only
   * after the cleaning. 16383 characters of 4 bytes of UTF-8 each fill the `blob` column of the note.
   *
   * @post post
   * @var string
   */
  public $html_staff_note = '';

  /**
   * The number of the spots of the sessions that are offered through `WellnessLiving` Promote, with
   * {@link PeriodEditModel::$is_prospect} set. It is not more than the capacity.
   *
   * @post post
   * @var int
   */
  public $i_available = 0;

  /**
   * The capacity of the sessions.
   *
   * `null` to take the capacity of the class, or the capacity of the event that new sessions get.
   *
   * @post post
   * @var int|null
   */
  public $i_capacity = null;

  /**
   * How many periods of {@link PeriodEditModel::$id_repeat} the sessions repeat after: `2` with a week for every other
   * week. A schedule of one date always takes the default.
   *
   * @post post
   * @var int
   */
  public $i_repeat = 1;

  /**
   * The period that the sessions repeat by. One of {@link ADurationSid} constants.
   *
   * @post post
   * @var int
   */
  public $id_repeat = 7;

  /**
   * Whether a new instance of the event {@link PeriodEditModel::$k_class} is added, a copy of it, and the schedules
   * are added to the new instance. Used for an event only.
   *
   * @post post
   * @var bool
   */
  public $is_block_new = false;

  /**
   * Whether the sessions may be booked through `ClassPass`.
   *
   * @post post
   * @var bool
   */
  public $is_class_pass = false;

  /**
   * Whether a schedule of one date on a closed day of the location is confirmed.
   *
   * Without it such a schedule is refused with the error `holiday`, and its message asks whether to schedule.
   *
   * @post post
   * @var bool
   */
  public $is_confirm = false;

  /**
   * Whether the sessions may be booked through `GymPass`.
   *
   * @post post
   * @var bool
   */
  public $is_gym_pass = false;

  /**
   * Whether the new sessions are not promoted to the clients by the automations of the business.
   *
   * @post post
   * @var bool
   */
  public $is_notify_skip = false;

  /**
   * Whether the clients enrolled in the whole event are booked into the new sessions later, by a background task,
   * because there are too many of them.
   *
   * @post result
   * @var bool
   */
  public $is_postpone = false;

  /**
   * Whether a part of the spots of the sessions is offered through `WellnessLiving` Promote, see
   * {@link PeriodEditModel::$i_available}.
   *
   * @post post
   * @var bool
   */
  public $is_prospect = false;

  /**
   * Whether the new instance of the event is added, but it could not be linked to the tuition plan
   * {@link PeriodEditModel::$text_tuition_id}.
   *
   * @post result
   * @var bool
   */
  public $is_tuition_fail = false;

  /**
   * Key of the business. 
   *
   * @delete get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of a class or of an event instance of the business.
   *
   * On POST the schedules are added to it, or, with {@link PeriodEditModel::$is_block_new}, it is the instance that
   * the new instance copies. On DELETE it is the instance to remove: an instance of an event whose block has another
   * active instance. 
   *
   * @delete get
   * @post get
   * @var string
   */
  public $k_class = '';

  /**
   * Key of the new instance of the event, with {@link PeriodEditModel::$is_block_new}.
   *
   * `null` when no instance is added.
   *
   * @post result
   * @var string|null
   */
  public $k_class_new = null;

  /**
   * Key of the instance of the event that took over the requirements of the visits of the removed instance.
   *
   * @delete result
   * @var string|null
   */
  public $k_class_take = null;

  /**
   * Key of the location of the schedules. A location of the business.
   *
   * @post post
   * @var string
   */
  public $k_location = '';

  /**
   * The price of a session for a drop-in.
   *
   * `null` to take the price of the class. The price of a block event is always the price of the event.
   * The column of the price is `decimal(30,2)`, so a longer amount is refused.
   *
   * @post post
   * @var string|null
   */
  public $m_price = null;

  /**
   * The amount that the business gets for a visit booked through `ClassPass`.
   *
   * @post post
   * @var string
   */
  public $m_revenue_class_pass = '0';

  /**
   * The amount that the business gets for a visit booked through `GymPass`.
   *
   * @post post
   * @var string
   */
  public $m_revenue_gym_pass = '0';

  /**
   * The room of the sessions. 1024 characters at most.
   *
   * @post post
   * @var string
   */
  public $s_room = '';

  /**
   * Special instructions for the clients of the sessions. 16384 characters at most.
   *
   * @post post
   * @var string
   */
  public $s_special = '';

  /**
   * Key of the tuition plan that the new instance of the event is linked to, with
   * {@link PeriodEditModel::$is_block_new}. An active plan of the business.
   *
   * An empty string to not link the instance.
   *
   * @post post
   * @var string
   */
  public $text_tuition_id = '';

  /**
   * The link to join the sessions of a virtual class of a service that is not integrated. 1024 characters at most.
   * Another class refuses a link.
   *
   * @post post
   * @var string
   */
  public $url_join = '';
}

?>