<?php

namespace WellnessLiving\Wl\Appointment\Repeat\Skip;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Dismiss of the dates that were not booked ("Don't rebook"), and the undo of it.
 *
 * Only the rows of the business of the request change: a key of another business is ignored and is not counted. Who may do it is
 *
 * It is `@sdk -`: the API is called by the panel of the staff web app of this project only.
 *
 * @method WlModelRequest delete() Gives a dismissed row back to the state that needs action.
 * @method WlModelRequest post() Dismisses the rows.
 */
class SkipDismissModel extends WlModelAbstract
{
  /**
   * Keys of the rows to dismiss.
   *
   * @post get
   * @var string[]
   */
  public $a_skip = [];

  /**
   * Number of the rows that were dismissed.
   *
   * @post result
   * @var int
   */
  public $i_dismiss = 0;

  /**
   * Whether the row is back to the state that needs action.
   *
   * @delete result
   * @var bool
   */
  public $is_undo = false;

  /**
   * Key of the business.
   *
   * @delete get
   * @post get
   * @var string
   */
  public $k_business = '0';

  /**
   * Key of the row to give back.
   *
   * @delete get
   * @var string
   */
  public $k_skip = '0';
}

?>