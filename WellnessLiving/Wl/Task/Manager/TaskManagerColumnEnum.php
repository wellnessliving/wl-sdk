<?php

namespace WellnessLiving\Wl\Task\Manager;

/**
 * A column of the table of the Task Manager.
 *
 * A staff member shows, hides and orders the columns in the panel "Columns" of the page; the shown columns in their
 *
 * Last used ID: 7.
 */
class TaskManagerColumnEnum
{
  /**
   * The client of the task.
   */
  const CLIENT = 2;

  /**
   * The staff member who created the task.
   */
  const CREATE = 5;

  /**
   * The date and the time when the task was created. Hidden by default.
   */
  const DATE_ADD = 7;

  /**
   * The date and the time when the task is due.
   */
  const DUE = 4;

  /**
   * The staff member the task is assigned to.
   */
  const STAFF = 3;

  /**
   * The status of the task.
   */
  const STATUS = 6;

  /**
   * The name and the description of the task. Always shown: a row without it cannot be read.
   */
  const TASK = 1;
}

?>