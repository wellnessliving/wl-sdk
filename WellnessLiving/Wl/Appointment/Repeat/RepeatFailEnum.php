<?php

namespace WellnessLiving\Wl\Appointment\Repeat;

/**
 * The failure of a whole endless recurring series: the booking of its dates stopped on a system error.
 *
 * The value is kept in the column `id_
 * The value 4 is only for a series with a number of visits or an end date. The words of every failure are shown to
 * staff by the alert of the report of the dates that were not booked.
 *
 * @method static RepeatFailEnum idEid(int $id)
 */
class RepeatFailEnum
{
  /**
   * The background booking of a new series of 25 or more dates failed, and the rest of its dates are booked again.
   */
  const BACKGROUND_FAILED = 2;

  /**
   * The retry of the rest of the dates failed too, so the rest waits for the next monthly run.
   */
  const RETRY_FAILED = 3;

  /**
   * The retry of the rest of the dates failed too, and the series is not endless: the monthly run does not take such a
   * series, so staff rebook the dates by hand.
   */
  const RETRY_FAILED_FINITE = 4;

  /**
   * The monthly run stopped before it finished, and the rest of its dates are booked again.
   */
  const RUN_STOPPED = 1;
}

?>