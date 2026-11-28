<?php

namespace WellnessLiving\Wl\Task\Repeat;

/**
 * When the next task of a series is made.
 *
 * Last used ID: 2
 *
 * @method static TaskRepeatModeEnum|null idEid(int $id)
 */
class TaskRepeatModeEnum
{
  /**
   * The next task is made when the current one is completed.
   */
  const COMPLETED = 2;

  /**
   * The next task is made on the due date of the current one, whether it is done or not.
   */
  const SCHEDULE = 1;
}

?>