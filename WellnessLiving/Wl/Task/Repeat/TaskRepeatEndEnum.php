<?php

namespace WellnessLiving\Wl\Task\Repeat;

/**
 * How a series of repeating tasks ends.
 *
 * Last used ID: 3
 *
 * @method static TaskRepeatEndEnum|null idEid(int $id)
 */
class TaskRepeatEndEnum
{
  /**
   * The series ends after a set number of tasks, the first one included.
   */
  const COUNT = 3;

  /**
   * No task is made after a set day.
   */
  const DATE = 2;

  /**
   * The series never ends.
   */
  const NEVER = 1;
}

?>