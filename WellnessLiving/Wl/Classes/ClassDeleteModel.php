<?php

namespace WellnessLiving\Wl\Classes;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Deletes a class or an event of a business.
 *
 * @method WlModelRequest delete() Deletes a class or an event.  The class or the event and all its schedules are marked as removed, the reward prizes that give it for free are removed, the points of the clients who claimed such a prize are returned, and the staff notes of the class, its schedules and its sessions are deleted. No client is emailed. The delete is refused while any visit of the class or the event (a booking or a place on the wait list) is not cancelled. A class or an event that is already deleted is refused as one that does not exist, so a repeated call deletes nothing. Returns what the delete removed or changed.
 */
class ClassDeleteModel extends WlModelAbstract
{
  /**
   * The keys of the schedules of the class or the event that this call removed, an empty list if it had none. A
   * schedule that was removed before the call is not in the list. 
   *
   * @delete result
   * @var string[]
   */
  public $a_class_period = [];

  /**
   * The claimed prizes of the clients whose points are returned, because the reward prize that they claimed is
   * removed. An empty list if there are none. Each element has the following structure: 
   *
   * <dl>
   *   <dt>int `i_score`</dt>
   *   <dd>The points returned to the client.</dd>
   * 
   *   <dt>string `k_login_prize`</dt>
   *   <dd>The key of the claimed prize. </dd>
   * 
   *   <dt>string `k_reward_prize`</dt>
   *   <dd>
   *     The key of the removed reward prize that the client claimed. One of the prizes of
   * {@link ClassDeleteModel::$a_reward_prize}. 
   *   </dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>The key of the client. </dd>
   * </dl>
   * @delete result
   * @var array[]
   */
  public $a_point_refund = [];

  /**
   * The reward prizes that give the class or the event for free and are removed with it, an empty list if there
   * are none. Each element has the following structure: 
   *
   * <dl>
   *   <dt>string `k_reward_prize`</dt>
   *   <dd>The key of the removed reward prize. </dd>
   * 
   *   <dt>string `text_description`</dt>
   *   <dd>The description of the removed reward prize.</dd>
   * </dl>
   * @delete result
   * @var array[]
   */
  public $a_reward_prize = [];

  /**
   * The number of the deleted staff notes: the default note of the class, the notes of its schedules and the notes
   * of its sessions.
   *
   * @delete result
   * @var int
   */
  public $i_staff_note = 0;

  /**
   * `true` if the deleted item is an event, `false` if it is a class.
   *
   * @delete result
   * @var bool
   */
  public $is_event = false;

  /**
   * The key of the business of the class or the event. 
   *
   * @delete get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the class or the event to delete. 
   *
   * @delete get
   * @var string
   */
  public $k_class = '';
}

?>