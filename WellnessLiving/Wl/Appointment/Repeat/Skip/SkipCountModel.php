<?php

namespace WellnessLiving\Wl\Appointment\Repeat\Skip;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * The number of the dates that need action, for the badge of the panel: the dates of the series that goes on and the stopped series
 * apart.
 *
 * It is `@sdk -`: the API is called by the panel of the staff web app of this project only.
 *
 * @method WlModelRequest get() Counts the rows that need action.
 */
class SkipCountModel extends WlModelAbstract
{
  /**
   * Number of the dates of the series that goes on, that need action.
   *
   * @get result
   * @var int
   */
  public $i_date = 0;

  /**
   * Number of the stopped series that need action.
   *
   * @get result
   * @var int
   */
  public $i_series = 0;

  /**
   * Key of the business.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';
}

?>