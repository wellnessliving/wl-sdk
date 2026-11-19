<?php

namespace WellnessLiving\Wl\Task\Manager;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * The settings of the table of the Task Manager of the signed-in staff member: the shown columns in their order and
 * the size of a page.
 *
 * Each staff member keeps their own settings in each business, so the view of one person never changes the screen of
 * another.
 *
 * @method WlModelRequest get() Returns the settings of the table of the Task Manager of the signed-in staff member.  Gives the shown columns in their order and the size of a page that the staff member chose in the business, or the defaults when they changed nothing: every column but Date created, and 25 tasks a page.
 * @method WlModelRequest put() Saves the settings of the table of the Task Manager of the signed-in staff member.  Saves the shown columns in their order, or sets them back to the default, and the size of a page. A setting that is not given stays as it is. The settings are kept per staff member and business.
 */
class TaskManagerOptionModel extends WlModelAbstract
{
  /**
   * The shown columns in their order. One of {@link TaskManagerColumnEnum} cases each, as IDs.
   *
   * The answer of `get` always holds the column Task. For `put`: `null` to keep the columns as they are; the column
   * Task is added first when the list does not have it, because it is always shown.
   *
   * @get result
   * @put post
   * @var int[]|null
   */
  public $a_column = null;

  /**
   * How many tasks a page of the table has: 25, 50 or 100.
   *
   * The answer of `get` always holds it. For `put`: `null` to keep the size as it is.
   *
   * @get result
   * @put post
   * @var int|null
   */
  public $i_page_size = null;

  /**
   * Whether `put` sets the columns and their order back to the default. `a_column` is not given then.
   *
   * @put post
   * @var bool|null
   */
  public $is_reset = null;

  /**
   * Key of the business whose Task Manager the settings belong to. 
   *
   * @get get
   * @put get
   * @var string
   */
  public $k_business = '';
}

?>