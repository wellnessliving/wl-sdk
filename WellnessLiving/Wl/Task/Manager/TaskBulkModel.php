<?php

namespace WellnessLiving\Wl\Task\Manager;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Task\TaskStatusSid;

/**
 * The actions of the Task Manager on many tasks at once: mark complete, edit, send a reminder, delete.
 *
 * Every method takes the keys of the tasks the staff member selected and works with them in one transaction: either all
 * of them are changed, or none. A task that someone removed after the staff member selected it is skipped and counted
 * in {@link TaskBulkModel::$i_skip}; the request is refused as a whole when any selected task is not allowed to the staff
 * member. What is not done in the transaction (the scheduled tasks, the log, the search index and the push to the open
 * pages) is done once the transaction is committed.
 *
 * @method WlModelRequest delete() Removes the tasks that the staff member selected.  Removes them all or none (the same removal as {@link \Wl\Task\Edit\EditApi::delete()} does for one task, the series of a repeat that is left empty goes too). A task that someone removed already is skipped and counted in `i_skip`. <i>The rows are removed in one transaction, and what follows it (the scheduled tasks, the log, the index of the client and the push to the open pages) runs once the transaction is committed.</i>
 * @method WlModelRequest post() Sends the notification Task reminder to the staff of the selected tasks, now.  Every staff member who is assigned to a selected task and is active in its business gets it, a completed task included, and it is sent whether the business turned the notification off or not: the email and the push are always sent, the text message only if the business has it on. A staff member keeps the choice of their own profile. A task that has nobody to remind, and a task that someone removed already, are skipped and counted in `i_skip`. Nothing of the task changes. <i>The notification goes through a live pattern made for the request (WL-75267). The sending is not a part of a transaction: a sending that fails is not taken back, and the live patterns stay.</i>
 * @method WlModelRequest put() Changes the tasks that the staff member selected.  Sets the status, the due date and time, the client and the staff of every selected task: a field that is not given keeps the value that the task has. The status alone is the "Mark complete" of the page when it is {@link \Wl\Task\TaskStatusSid::COMPLETE}: a task of a repeat "when this one is completed" makes its next task, as {@link \Wl\Task\Edit\EditApi::put()} does for one task; with the status alone a task that has the status already is not changed, and is skipped and counted in `i_skip`, as a task that someone removed already is. A new due date of a task of a repeat follows the rules of the repeat, and a staff member who gets a task gets the notification and the alert of a new task. <i>The repeat is WL-75185.</i>
 */
class TaskBulkModel extends WlModelAbstract
{
  /**
   * Keys of the selected tasks, each at most once, no more than 100: the largest size of a page of the Task Manager.
   *
   * @delete get
   * @post get
   * @put get
   * @var string[]
   */
  public $a_k_task = [];

  /**
   * The new due date of the tasks, in the time zone of the business, as `2026-12-31`. For `put`; `null` to keep the date
   * of every task, and then the time of the day is kept or changed alone by `tl_due`.
   *
   * @put post
   * @var string|null
   */
  public $dl_due = null;

  /**
   * How many of the selected tasks the request changed (or removed, or reminded of).
   *
   * @delete result
   * @post result
   * @put result
   * @var int
   */
  public $i_done = 0;

  /**
   * How many of the selected tasks the request skipped: a task that someone removed after the staff member selected
   * it, for the reminder a task that has nobody assigned to it, and for the status alone a task that has the status
   * already (nothing is changed in it). `i_done` and `i_skip` together make the number of the selected tasks.
   *
   * @delete result
   * @post result
   * @put result
   * @var int
   */
  public $i_skip = 0;

  /**
   * The new status of the tasks, one of {@link TaskStatusSid} constants. For `put`; {@link TaskStatusSid::COMPLETE}
   * with nothing else given is the "Mark complete" of the page. A task that already has the status keeps it.
   *
   * @put post
   * @var int|null
   */
  public $id_task_status = null;

  /**
   * Whether `put` takes the client off the tasks ("No client"). Not given together with `uid`.
   *
   * @put post
   * @var bool
   */
  public $is_client_clear = false;

  /**
   * Key of the business of the Task Manager. In a franchise in the flexible travel mode the tasks of the other
   * businesses of the franchise may be selected too.
   *
   * @delete get
   * @post get
   * @put get
   * @var string
   */
  public $k_business = '';

  /**
   * The new due time of the tasks, in the time zone of the business, as `09:30:00`. For `put`; `null` to keep the time
   * of every task.
   *
   * @put post
   * @var string|null
   */
  public $tl_due = null;

  /**
   * Key of the client to put to the tasks. For `put`; `null` to keep the client of every task. Not given together
   * with `is_client_clear`.
   *
   * @put post
   * @var string|null
   */
  public $uid = null;

  /**
   * Key of the staff member to assign the tasks to. For `put`; `null` to keep the staff of every task. The task gets
   * the staff member instead of the one it had: a task has one.
   *
   * @put post
   * @var string|null
   */
  public $uid_staff = null;
}

?>