<?php

namespace WellnessLiving\Wl\Visit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Returns recent visit statistics for a user at a business.
 *
 * Provides the number of attended visits in the last 30 and 7 days, and the date and location of the last
 *  visit that is not a gym check-in of today.
 *
 * @method WlModelRequest get() Returns recent visit statistics for the user at the business.  Counts attended visits in the last 30 and 7 days and finds the last visit that is not a gym check-in  of today. The day boundaries are computed in the time zone of the location given in  {@link \Wl\Visit\VisitRecentApi::$k_location}.
 */
class VisitRecentModel extends WlModelAbstract
{
  /**
   * Date and time of the last attended visit in UTC, excluding today's gym visits.
   *
   * Empty string if there are no qualifying visits.
   *
   * @get result
   * @var string
   */
  public $dtu_visit_last = '';

  /**
   * Number of attended visits in the last 30 days.
   *
   * The 30-day window starts at the beginning of the day 29 days ago on the clock of the location
   *  given in {@link VisitRecentModel::$k_location} and ends at the end of today on that clock.
   *
   * @get result
   * @var int
   */
  public $i_visit_month = 0;

  /**
   * Number of attended visits in the last 7 days.
   *
   * The 7-day window starts at the beginning of the day 6 days ago on the clock of the location
   *  given in {@link VisitRecentModel::$k_location} and ends at the end of today on that clock.
   *
   * @get result
   * @var int
   */
  public $i_visit_week = 0;

  /**
   * Business key.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * Location key.
   *
   * Used to determine the time zone for the day boundaries.
   *
   * @get get
   * @var string
   */
  public $k_location = '';

  /**
   * Location key of the last attended visit, excluding today's gym visits.
   *
   * Empty string if there are no qualifying visits.
   *
   * @get result
   * @var string
   */
  public $k_location_visit_last = '';

  /**
   * User key.
   *
   * @get get
   * @var string
   */
  public $uid = '';
}

?>