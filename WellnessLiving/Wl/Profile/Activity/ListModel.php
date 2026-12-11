<?php

namespace WellnessLiving\Wl\Profile\Activity;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Login\WlLoginActivityTypeSid;

/**
 * Returns a list of client activities.
 *
 * @method WlModelRequest get() Retrieves a list of activity items to show in user profile, optionally of one group of types and with details.  Returns the client's activity history for the specified business, filtered by an optional date range and an optional group of activity types. Requires profile-view access and respects activity-type visibility rules for the requesting user. On request, also returns the details of every listed item: its date, type, object and description.
 */
class ListModel extends WlModelAbstract
{
  /**
   * An array listing client activities, where each activity is provided as an ID number.
   *
   * The order of items in this array is the order in which the elements should be displayed.
   *
   * @get result
   * @var string[]
   */
  public $a_activity;

  /**
   * The details of the activities of {@link ListModel::$a_activity}: one row for each of them, in the same order.
   *
   * Empty if {@link ListModel::$is_detail} is `false` or {@link ListModel::$a_activity} is empty. Each row: 
   *
   * <dl>
   *   <dt>string `dtu_date`</dt>
   *   <dd>
   *     The date and time of the activity in UTC in MySQL format, for example `2026-03-29 14:03:01`. The same value
   *   as {@link ElementModel::$dt_date_gmt} gives for this activity.
   *   </dd>
   * 
   *   <dt>int `id_type`</dt>
   *   <dd>The type of the activity. One of {@link WlLoginActivityTypeSid} constants.</dd>
   * 
   *   <dt>string|null `k_id`</dt>
   *   <dd>
   *     Key of the object of the activity, for example the class of a cancel of a class. `null` if the activity has
   *   no object. 
   *   </dd>
   * 
   *   <dt>string `k_login_activity`</dt>
   *   <dd>Key of the activity. </dd>
   * 
   *   <dt>string `text_message`</dt>
   *   <dd>
   *     The description of the activity: what was done and by whom, the same text that
   *   {@link ElementModel::$s_message} gives for this activity. Empty if the activity is corrupted and its
   *   description can not be made.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_activity_detail = [];

  /**
   * Ending date of the date range. Optional.
   *
   * This is local business timezone date. This day is included in the result.
   *
   * @get get
   * @var string
   */
  public $dl_end = '';

  /**
   * Starting date of the date range. Optional.
   *
   * This is local business timezone date. This day is included in the result.
   *
   * @get get
   * @var string
   */
  public $dl_start = '';

  /**
   * The group of the types of the activities to list. One of {@link LoginActivityFilterSid} constants.
   *
   * Only the activities of the types of this group are listed, among the types that the current user may see.
   * `0` to list the activities of every type that the current user may see.
   *
   * @get get
   * @var int
   */
  public $id_login_activity_filter = 0;

  /**
   * Whether to return the details of the listed activities in {@link ListModel::$a_activity_detail}.
   *
   * `true` to return them, `false` to return the keys of the activities in {@link ListModel::$a_activity} alone.
   *
   * @get get
   * @var bool
   */
  public $is_detail = false;

  /**
   * The key of the business to show information for.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * The key of the client to show information for.
   *
   * @get get
   * @var string
   */
  public $uid = '0';
}

?>