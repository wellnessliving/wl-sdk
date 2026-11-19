<?php

namespace WellnessLiving\Wl\Task\Manager;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Report\Filter\TaskLocation\TaskLocationSid;
use WellnessLiving\Wl\Task\TaskStatusSid;

/**
 * The list of the tasks of the Task Manager for the signed-in staff member: one page of the tasks, the counts of the
 * tabs and what the filters of the page offer.
 *
 * The page asks it on every change of its search, filters, sort or page. The status of a task is changed by
 *
 * @method WlModelRequest get() Returns one page of the tasks of the Task Manager.  Gives the tasks that the signed-in staff member may see in the business, searched, filtered, sorted and cut into pages, with the counts of the tabs and the staff members the staff filter offers. A staff member without the privilege "All tasks" sees only the tasks assigned to them. In a franchise in the flexible travel mode the tasks of every location are listed, and the filter of the location picks the staff of the home location (the default), of the other locations or of every location.
 */
class TaskManagerListModel extends WlModelAbstract
{
  /**
   * How many tasks each tab of the page has: 
   *
   * A count follows the staff filter and not the search or the other filters.
   *
   * <dl>
   *   <dt>int `i_all`</dt>
   *   <dd>Every task the user may see.</dd>
   * 
   *   <dt>int `i_complete`</dt>
   *   <dd>The tasks that are completed.</dd>
   * 
   *   <dt>int `i_future`</dt>
   *   <dd>The tasks that are not completed: to do and in progress.</dd>
   * 
   *   <dt>int `i_today`</dt>
   *   <dd>The tasks due today, in the time zone of the business.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_count = [];

  /**
   * The tasks of the page, in the order of the sort: 
   *
   * <dl>
   *   <dt>string `dtl_add`</dt>
   *   <dd>The date and the time when the task was created, in the time zone of the business, MySQL format.</dd>
   * 
   *   <dt>string `dtl_due`</dt>
   *   <dd>The date and the time when the task is due, in the time zone of the business, MySQL format.</dd>
   * 
   *   <dt>string `html_description`</dt>
   *   <dd>The description of the task, made into HTML from the visual editor. An empty string without one.</dd>
   * 
   *   <dt>int `id_task_status`</dt>
   *   <dd>The status of the task. One of {@link TaskStatusSid} constants.</dd>
   * 
   *   <dt>string `k_business`</dt>
   *   <dd>
   *     Key of the business of the task: the business of the request, or another location of a franchise in the
   * flexible travel mode. 
   *   </dd>
   * 
   *   <dt>string `k_task`</dt>
   *   <dd>Task key. </dd>
   * 
   *   <dt>string `text_add`</dt>
   *   <dd>The date and the time when the task was created, as the page shows it: "Fri, Dec 30, 2022 at 3:00 pm".</dd>
   * 
   *   <dt>string `text_client_mail`</dt>
   *   <dd>The email of the client. An empty string when the task has no client or the client has no email.</dd>
   * 
   *   <dt>string `text_client_member`</dt>
   *   <dd>The ID of the client in the business. An empty string when the task has no client or the client has none.</dd>
   * 
   *   <dt>string `text_client_name`</dt>
   *   <dd>The full name of the client. An empty string when the task has no client.</dd>
   * 
   *   <dt>string `text_client_phone`</dt>
   *   <dd>
   *     The cell phone of the client, formatted. An empty string when the task has no client or the client has no
   * cell phone.
   *   </dd>
   * 
   *   <dt>string `text_create`</dt>
   *   <dd>Who created the task. An empty string when the task keeps no author.</dd>
   * 
   *   <dt>string `text_due`</dt>
   *   <dd>The date and the time when the task is due, as the page shows it: "Fri, Dec 30, 2022 at 3:00 pm".</dd>
   * 
   *   <dt>string `text_staff`</dt>
   *   <dd>
   *     The full name of the staff member the task is assigned to. An empty string when that user is no staff member
   * of the business of the task.
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The name of the task.</dd>
   * 
   *   <dt>string|null `uid`</dt>
   *   <dd>
   *     Key of the client of the task. `null` when the task has no client. 
   *   </dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>Key of the user the task is assigned to. </dd>
   * 
   *   <dt>string `url_client_photo`</dt>
   *   <dd>
   *     The address of the photo of the client. An empty string when the task has no client or the client has no
   * photo.
   *   </dd>
   * 
   *   <dt>string `url_client_profile`</dt>
   *   <dd>The address of the profile of the client. An empty string when the task has no client.</dd>
   * 
   *   <dt>string `url_edit`</dt>
   *   <dd>The address of the form that edits the task.</dd>
   * 
   *   <dt>string `url_staff`</dt>
   *   <dd>
   *     The address of the profile of the staff member the task is assigned to, as the old report linked it. An
   * empty string when that user is no staff member of the business of the page: a staff member of another
   * location of a franchise has no profile here.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_row = [];

  /**
   * The staff members that the staff filter offers, sorted by the name: 
   *
   * <dl>
   *   <dt>string `text_name`</dt>
   *   <dd>The full name of the staff member.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>Key of the staff member. </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_staff = [];

  /**
   * The locations of the staff members whose tasks are shown, for a franchise in the flexible travel mode. One of
   * {@link TaskLocationSid} constants each.
   * `null` to show the tasks of the staff of the home location, which is the default in that mode; both locations to
   * show every location. Ignored outside that mode.
   *
   * @get get
   * @var int[]|null
   */
  public $a_task_location = null;

  /**
   * The statuses of the tasks to show. One of {@link TaskStatusSid} constants each.
   * `null` to show the tasks of every status.
   *
   * @get get
   * @var int[]|null
   */
  public $a_task_status = null;

  /**
   * Keys of the staff members whose tasks are shown. 
   * `null` to show the tasks of every staff member the user may see.
   *
   * @get get
   * @var string[]|null
   */
  public $a_uid_staff = null;

  /**
   * Whether the signed-in user may add tasks.
   *
   * @get result
   * @var bool
   */
  public $can_add = false;

  /**
   * Whether the signed-in user may edit the tasks. Without it the user only changes their status.
   *
   * @get result
   * @var bool
   */
  public $can_edit = false;

  /**
   * The last day of the due dates of the shown tasks, in the time zone of the business, MySQL format.
   * `null` for no limit.
   *
   * @get get
   * @var string|null
   */
  public $dl_due_end = null;

  /**
   * The first day of the due dates of the shown tasks, in the time zone of the business, MySQL format.
   * `null` for no limit.
   *
   * @get get
   * @var string|null
   */
  public $dl_due_start = null;

  /**
   * Today in the time zone of the business, MySQL format: the day of the tab "Due today".
   *
   * @get result
   * @var string
   */
  public $dl_today = '';

  /**
   * The number of the page, from 1. The first page when it is not given.
   *
   * @get get
   * @var int|null
   */
  public $i_page = null;

  /**
   * How many tasks a page has: 25, 50 or 100. 25 when it is not given.
   *
   * @get get
   * @var int|null
   */
  public $i_page_size = null;

  /**
   * How many tasks the selection has over every page.
   *
   * @get result
   * @var int
   */
  public $i_total = 0;

  /**
   * The column that sorts the list. One of {@link TaskManagerColumnEnum} cases but Date created.
   * `null` to sort by the due date.
   *
   * @get get
   * @var int|null
   */
  public $id_column_sort = null;

  /**
   * The tab of the page that the filters of the status and of the date make. One of {@link ManagerTabSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_tab = 0;

  /**
   * Whether the list is sorted in the reverse order: Z to A, newest first.
   * `null` for the direct order.
   *
   * @get get
   * @var bool|null
   */
  public $is_sort_desc = null;

  /**
   * Whether the page offers the filter of the location: a franchise in the flexible travel mode.
   *
   * @get result
   * @var bool
   */
  public $is_task_location = false;

  /**
   * Key of the business of the page. 
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * The text to search in the names of the tasks and in the names, the emails and the keys of their clients.
   * `null` not to search.
   *
   * @get get
   * @var string|null
   */
  public $text_search = null;

  /**
   * The address of the form that adds a task.
   *
   * @get result
   * @var string
   */
  public $url_add = '';
}

?>