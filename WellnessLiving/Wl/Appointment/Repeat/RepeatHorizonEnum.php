<?php

namespace WellnessLiving\Wl\Appointment\Repeat;

/**
 * How many months ahead an ongoing recurring appointment series is booked.
 *
 * The value is the number of months. It is the value of the option {@link \Wl\Business\Config\Option\RecurringHorizonOption}
 * of a business: the monthly run books the series up to its date plus this number of months. The default is
 * {@link RepeatHorizonEnum::MONTH_12}.
 *
 * @method static RepeatHorizonEnum idEid(int $id)
 */
class RepeatHorizonEnum
{
  /**
   * Book 1 month ahead.
   */
  const MONTH_1 = 1;

  /**
   * Book 10 months ahead.
   */
  const MONTH_10 = 10;

  /**
   * Book 11 months ahead.
   */
  const MONTH_11 = 11;

  /**
   * Book 12 months ahead.
   */
  const MONTH_12 = 12;

  /**
   * Book 2 months ahead.
   */
  const MONTH_2 = 2;

  /**
   * Book 3 months ahead.
   */
  const MONTH_3 = 3;

  /**
   * Book 4 months ahead.
   */
  const MONTH_4 = 4;

  /**
   * Book 5 months ahead.
   */
  const MONTH_5 = 5;

  /**
   * Book 6 months ahead.
   */
  const MONTH_6 = 6;

  /**
   * Book 7 months ahead.
   */
  const MONTH_7 = 7;

  /**
   * Book 8 months ahead.
   */
  const MONTH_8 = 8;

  /**
   * Book 9 months ahead.
   */
  const MONTH_9 = 9;
}

?>