<?php

namespace WellnessLiving\Wl\Alert;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Api to manage alerts for current user.
 *
 * @method WlModelRequest get() Returns all alerts for the user.  Validates that the user has access to the business, then loads the alert list for the current  user. Additional alert data needed to make alerts tappable is included only when the request  comes from the staff backend. The pinned overdue tasks are loaded only when the client asks for them.
 * @method WlModelRequest post() Sets alerts as already read.  Validates that the user has access to the business and that any provided alert keys are valid,  marks the specified alerts (or all alerts when none are specified) as read, and sends the  updated unread alert count to the client.
 */
class AlertListModel extends WlModelAbstract
{
  /**
   * List of alerts. 
   *
   * <dl>
   *   <dt>int `cid_alert`</dt>
   *
   * 
   *   <dt>string `dtl_create`</dt>
   *   <dd>Date and time in MySQL format, when an alert has been added.</dd>
   * 
   *   <dt>int `i_difference`</dt>
   *   <dd>Quantity of seconds passed from an alert sending.</dd>
   * 
   *   <dt>bool `is_read`</dt>
   *   <dd>Determines whether the alert was read by the user.</dd>
   * 
   *   <dt>string `k_alert`</dt>
   *   <dd>Alert key. </dd>
   * 
   *   <dt>string `k_business`</dt>
   *   <dd>Business key. </dd>
   * 
   *   <dt>string `s_icon_class`</dt>
   *   <dd>Icon class.</dd>
   * 
   *   <dt>string `text_message`</dt>
   *   <dd>Alert message.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Alert title.</dd>
   * 
   *   <dt>string|null `uid_client`</dt>
   *   <dd>
   *     User key associated with this alert. 
   *    `null` if user is walk-in.
   *   </dd>
   * 
   *   <dt>string `url_detail`</dt>
   *   <dd>
   *     A link to detail page related to the alert.
   *    Can be empty if the user had no access to this page at the time the alert was created.
   *   </dd>
   * 
   *   <dt>string `url_logo`</dt>
   *   <dd>Url to user's logo.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_alert_list = [];

  /**
   * List of alert keys to mark as read.
   * `null` to set all alerts as read.
   *
   * @post post
   * @var string[]|null
   */
  public $a_alert_read = null;

  /**
   * The tasks that are pinned to the top of the Alert Center: the open tasks that are overdue by 24 hours or more, the
   * oldest due date first, at most 5. Empty unless {@link AlertListModel::$is_pinned} is set, and for a user who gets no
   * "Task due" alert.
   *
   * <dl>
   *   <dt>string `k_task`</dt>
   *   <dd>Task key. </dd>
   * 
   *   <dt>string `text_assign`</dt>
   *   <dd>
   *     Who the task is assigned to and, when there is one, the client: "Assigned to Alice for Bob". An empty
   *   string when no assignee gets a name.
   *   </dd>
   * 
   *   <dt>string `text_due`</dt>
   *   <dd>
   *     The due date and time in the time zone of the business, as the page of the Task Manager shows a date: "Due
   *   on Mon, Nov 2, 2026 at 10:00am".
   *   </dd>
   * 
   *   <dt>string `text_overdue`</dt>
   *   <dd>How late the task is: "2 days overdue". A pinned task is late 1 day or more.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The name of the task, in full.</dd>
   * 
   *   <dt>string `url_task`</dt>
   *   <dd>
   *     The address of the Task Manager that opens the form of the task, for example
   *   `https://example.com/Wl/Task/Manager.html?is_all=1&k_task=112811`.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_pinned = [];

  /**
   * Whether to return the pinned tasks of {@link AlertListModel::$a_pinned}. `true` to return them, `false` otherwise.
   * Only a client that draws the group asks for it.
   *
   * @get get
   * @var bool
   */
  public $is_pinned = false;

  /**
   * Whether more tasks are pinned than {@link AlertListModel::$a_pinned} has. `true` when there are more, so the client
   * shows the link {@link AlertListModel::$url_pinned_more}, `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_pinned_more = false;

  /**
   * Key of the business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The address of the page with every overdue task, the tab Overdue of the Task Manager, for example
   * `https://example.com/Wl/Task/Manager.html?is_overdue=1`. Empty when {@link AlertListModel::$is_pinned_more} is
   * `false`.
   *
   * @get result
   * @var string
   */
  public $url_pinned_more = '';
}

?>