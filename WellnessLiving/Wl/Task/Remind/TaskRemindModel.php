<?php

namespace WellnessLiving\Wl\Task\Remind;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Sends the reminder of one task to the staff of the task now: "Send reminder" of a task in the Elevate app.
 *
 * The reminder is the notification Task reminder, the same one that is sent by the schedule before the due date of the
 * Unlike
 * that action, this one refuses the request with a message for the staff member when the reminder can not be sent to
 * anybody, and does not skip the task in silence.
 *
 * @method WlModelRequest post() Sends the reminder of a task to its staff now.  Every staff member who is assigned to the task and is active in its business gets the notification Task reminder, a completed task included, whether the business turned the notification off or not: the email and the push are always sent, the text message only if the business has it on. Nothing of the task changes, and the result is empty.  The request is refused, and nothing is sent, when the task does not exist (`task-nx`), nobody is assigned to it (`staff-nx`), every staff member of the task is inactive (`staff-inactive`), or no active staff member of the task has an email or a mobile phone (`staff-channel`). A staff member who may not change the task is refused too (`access-task`). <i>The notification goes through a live pattern made for the request ({@link \Wl\Task\Remind\Mail::liveCreate()}). The sending is not a part of a transaction: a sending that fails is not taken back, and the live pattern stays.</i>
 */
class TaskRemindModel extends WlModelAbstract
{
  /**
   * Key of the business in which the staff member works. In a franchise in the flexible travel mode the task may be
   * of another business of the franchise. 
   *
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the task whose staff get the reminder. 
   *
   * @post get
   * @var string
   */
  public $k_task = '';
}

?>