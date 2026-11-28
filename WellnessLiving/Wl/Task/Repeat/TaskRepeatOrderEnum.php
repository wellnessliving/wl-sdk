<?php

namespace WellnessLiving\Wl\Task\Repeat;

/**
 * Number of the weekday in a month for a repeat by months on a weekday, such as the second Tuesday.
 *
 * Last used ID: 5
 *
 * @method static TaskRepeatOrderEnum|null idEid(int $id)
 */
class TaskRepeatOrderEnum
{
  /**
   * The first weekday of the month.
   */
  const FIRST = 1;

  /**
   * The fourth weekday of the month.
   */
  const FOURTH = 4;

  /**
   * The last weekday of the month: the fourth or the fifth one.
   */
  const LAST = 5;

  /**
   * The second weekday of the month.
   */
  const SECOND = 2;

  /**
   * The third weekday of the month.
   */
  const THIRD = 3;
}

?>