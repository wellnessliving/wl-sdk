<?php

namespace WellnessLiving\Wl\Task\Manager;

/**
 * A view of the Task Manager: whose tasks the list shows.
 *
 * The views panel of the page picks a view. A role is a view of the tasks of the staff members who have that role now,
 * the role itself is given beside the view ({@link TaskManagerFilter::$k_business_role} and
 *
 * Last used ID: 3.
 */
class TaskManagerViewEnum
{
  /**
   * The tasks of every staff member whose tasks the user may see. The default.
   */
  const ALL = 1;

  /**
   * The tasks of the signed-in staff member.
   */
  const MINE = 2;

  /**
   * The tasks of the staff members who have a staff role now.
   */
  const ROLE = 3;
}

?>