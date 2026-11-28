<?php

namespace WellnessLiving\Wl\Task\Repeat;

/**
 * How a series that repeats by months chooses the day of the month.
 *
 * Last used ID: 2
 *
 * @method static TaskRepeatMonthEnum|null idEid(int $id)
 */
class TaskRepeatMonthEnum
{
  /**
   * A day of the month, such as the 15th.
   */
  const DAY = 1;

  /**
   * A weekday of the month, such as the second Tuesday or the last Friday.
   */
  const WEEKDAY = 2;
}

?>