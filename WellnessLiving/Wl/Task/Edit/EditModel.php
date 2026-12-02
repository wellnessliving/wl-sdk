<?php

namespace WellnessLiving\Wl\Task\Edit;

use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Task\Repeat\TaskRepeatEndEnum;
use WellnessLiving\Wl\Task\Repeat\TaskRepeatModeEnum;
use WellnessLiving\Wl\Task\Repeat\TaskRepeatMonthEnum;
use WellnessLiving\Wl\Task\Repeat\TaskRepeatOrderEnum;
use WellnessLiving\Wl\Task\Repeat\TaskRepeatUnitEnum;
use WellnessLiving\Wl\Task\TaskStatusSid;

/**
 * Point to add edit or delete task.
 *
 * @method WlModelRequest delete() Removes task.  Deletes the task record, removes any pending due-date reminder, reindexes search data for  the previously assigned client, logs the removal, and notifies the task channel so that  connected clients refresh their task list.  If the task carries the rule of a repeat, the repeat ends with it. <i>The rule goes with the task, its scheduled task is removed, and the series of the repeat is removed too when no other task is left in it.</i>
 * @method WlModelRequest get() Returns data for task edit form.  Loads the task and fills the response fields the edit form needs: assigned staff, due date  and time, status, location, title, client, and description.
 * @method WlModelRequest post() Adds or changes task.  Validates the submitted task data, saves it in a transaction, reindexes search data for the  previously and newly assigned clients, logs the change, sends an assignment notification  email to newly assigned staff, and notifies the task channel.  When a task is added, every staff member gets a task of their own, all of them saved in one transaction: either  all the tasks are created, or none. When a task is edited, exactly one staff member is given. Inactive staff  members, and staff members the current user may not assign a task to, are refused; a staff member who is  already assigned to the edited task may stay there. The keys of the saved tasks are returned in `a_k_task`.  A save that sets the task to Completed, where the task repeats "when this one is completed", makes the next task  of the repeat, and its key is returned in `k_task_next`. The repeat of the saved task as `get()` would show it  is returned in `is_repeat`.
 * @method WlModelRequest put() Changes task status or assigns a client to the task.  Updates the task status, the client of the task, or both, logs the change, and notifies the task channel so that connected clients refresh their task list. The status is changed when {@link \Wl\Task\Edit\EditApi::$id_task_status} is given, and the client when {@link \Wl\Task\Edit\EditApi::$uid} is given. At least one of them must be given. The client of the task is set when it has none, or replaced; it cannot be cleared. Changing the client sends no alert, no notification and no reminder, and does not touch the reminder or the due date of the task: <i>only the client of the task is written, not the task as {@link \Wl\Task\Edit\EditApi::post()} saves it.</i> The staff member must be allowed to edit the task to change the client.  If the task is set to Completed and repeats "when this one is completed", the next task of the repeat is made, and its staff are notified as of any new task; its key is returned in `k_task_next`. A status other than Completed, and a task that was Completed already, make nothing. <i>The next task is made in the same transaction as the status.</i>  Access: staff with the privilege to see all tasks and the staff member the task is assigned to; others get `access`.
 */
class EditModel extends WlModelAbstract
{
  /**
   * Keys of the tasks saved by the request.
   *
   * When a task is added, the task of every staff member of {@link EditModel::$a_uid_staff}, in that order; the
   * first of them is also returned in {@link EditModel::$k_task}. When a task is edited, the edited task alone.
   *
   * @post result
   * @var string[]
   */
  public $a_k_task = [];

  /**
   * Days of the week of a repeat by weeks on a schedule, each one of {@link ADateWeekSid}.
   * Empty if the repeat is not by weeks, or if the task does not repeat.
   *
   * @get result
   * @post post
   * @var int[]
   */
  public $a_repeat_day_week = [];

  /**
   * List of staff keys assigned to task.
   *
   * Empty array means not set.
   *
   * When a task is added, every staff member gets a task of their own. When a task is edited, exactly one staff
   * member is given.
   *
   * @get result
   * @post post
   * @var string[]
   * @deprecated Use {@link EditModel::$a_uid_staff} instead.
   */
  public $a_staff = [];

  /**
   * List of staff user IDs assigned to task.
   *
   * Empty array means not set.
   *
   * When a task is added, every staff member gets a task of their own. When a task is edited, exactly one staff
   * member is given.
   *
   * @get result
   * @post post
   * @var string[]
   */
  public $a_uid_staff = [];

  /**
   * Due date.
   *
   * @get result
   * @post post
   * @var string
   */
  public $dl_due = '';

  /**
   * Last day, in the time zone of the business, on which the next task is still made, in the MySQL format.
   * `null` if the repeat does not end by a date. Set when {@link EditModel::$id_repeat_end} is {@link TaskRepeatEndEnum::DATE}.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $dl_repeat_end = null;

  /**
   * Day of the month, 1 to 31, of a repeat by months on a day.
   * `null` if the repeat is not by months on a day. A month that has fewer days gets its last day.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $i_repeat_day_month = null;

  /**
   * Total number of tasks of the series, the first one included, after which no task is made.
   * `null` if the repeat does not end by a count. Set when {@link EditModel::$id_repeat_end} is {@link TaskRepeatEndEnum::COUNT}.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $i_repeat_end_count = null;

  /**
   * The number of units of the repeat, 1 to 99: every 2 weeks on a schedule, or the gap after the task is completed.
   * `null` if the task does not repeat.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $i_repeat_every = null;

  /**
   * Number of the weekday in the month of a repeat by months on a weekday: one of {@link TaskRepeatOrderEnum}, 1 to
   * 4, or 5 for the last one. `null` if the repeat is not by months on a weekday.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $i_repeat_month_order = null;

  /**
   * How the series of repeating tasks ends, one of {@link TaskRepeatEndEnum}.
   * `null` if the task does not repeat.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_repeat_end = null;

  /**
   * When the next task is made, one of {@link TaskRepeatModeEnum}.
   * `null` if the task does not repeat.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_repeat_mode = null;

  /**
   * How a repeat by months chooses the day, one of {@link TaskRepeatMonthEnum}.
   * `null` if the repeat is not by months on a schedule.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_repeat_month = null;

  /**
   * Day of the week of a repeat by months on a weekday, one of {@link ADateWeekSid}.
   * `null` if the repeat is not by months on a weekday.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_repeat_month_weekday = null;

  /**
   * Unit of the repeat, one of {@link TaskRepeatUnitEnum}.
   * `null` if the task does not repeat.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_repeat_unit = null;

  /**
   * Task status.
   *
   * `null` means not set.
   *
   * @get result
   * @post post
   * @put post
   * @var int|null
   * @see TaskStatusSid
   */
  public $id_task_status = null;

  /**
   * Whether the task repeats. The other properties of the repeat are read only if it is `true`.
   * On a save, `null` leaves the repeat of the task as it is, and `false` turns it off.
   *
   * After a save it is the repeat of the saved task as {@link \Wl\Task\Edit\EditApi::get()} would show it: `true` if the task or
   * its series has a rule, `false` otherwise. For a post that adds the task for several staff members, it is the
   * repeat of the first task, the one of {@link EditModel::$k_task}.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_repeat = null;

  /**
   * Whether the task had a repeat when the client read it.
   *
   * Optional. An older task of a series shows the rule of the series, and a request that turns the repeat off stops
   * the series only when the client says it read the task with the repeat on. `null` if the client does not send it:
   * then a turn-off on an older task is refused with the code `repeat-series-open`.
   *
   * @post post
   * @var bool|null
   */
  public $is_repeat_open = null;

  /**
   * Business key.
   *
   * `null` means not set.
   *
   * @delete get
   * @get get
   * @post get
   * @put get
   * @var string|null
   */
  public $k_business = null;

  /**
   * Location key.
   *
   * `null` means not set.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $k_location = null;

  /**
   * Task key.
   *
   * `null` means not set.
   *
   * @delete get
   * @get get
   * @post get,result
   * @put get
   * @var string|null
   */
  public $k_task = null;

  /**
   * Key of the next task of the repeat, made because this request completed a task that repeats "when this one is
   * completed". 
   *
   * `null` if the request completed no task, the task does not repeat that way, or no next task was made (the series
   * has ended, or the occurrence was skipped). Set by {@link \Wl\Task\Edit\EditApi::post()} and {@link \Wl\Task\Edit\EditApi::put()}; for a post
   * that adds the task for several staff members, it is the next task of the first of them, the one of
   * {@link EditModel::$k_task}.
   *
   * @post result
   * @put result
   * @var string|null
   */
  public $k_task_next = null;

  /**
   * Task title.
   *
   * @get result
   * @post post
   * @var string
   */
  public $text_title = '';

  /**
   * Due time.
   *
   * @get result
   * @post post
   * @var string
   */
  public $tl_due = '';

  /**
   * Client's uid for whom connected task.
   *
   * `null` means not set. When a task is changed by {@link \Wl\Task\Edit\EditApi::put()}, the client to assign to the task: the task
   * gets this client, or its client is replaced by this one. `null` there leaves the client of the task as it is.
   *
   * @get result
   * @post post
   * @put post
   * @var string|null
   */
  public $uid = null;

  /**
   * Task description.
   *
   * @get result
   * @post post
   * @var string
   */
  public $xml_description = '';
}

?>