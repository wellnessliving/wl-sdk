<?php

namespace WellnessLiving\Wl\Appointment\Repeat;

/**
 * The problem of a damaged ongoing recurring series, as the one-time list for support names it.
 *
 * The list is made by {@link RepeatDamageTool}; a series may have several problems. The kind of the problem
 * "Ended by a single cancel: nothing booked ahead" of the task is not here on purpose: a cancelled series with nothing
 * booked ahead can not be told from the cancel of the whole series by staff, so it is never listed.
 *
 * @method static RepeatDamageEnum idEid(int $id)
 */
class RepeatDamageEnum
{
  /**
   * The series is not cancelled and booked a single visit only, so its background booking failed.
   */
  const BACKGROUND_FAILED = 2;

  /**
   * The dates inside the booked range of the series have no visit.
   */
  const DATES_MISSING = 8;

  /**
   * The series was imported and no run of the monthly task ever booked after the import.
   */
  const IMPORT_NEVER_BOOKED = 3;

  /**
   * The monthly task stopped, so nothing is booked ahead.
   */
  const MONTHLY_STOPPED = 4;

  /**
   * The service of the series was deleted.
   */
  const SERVICE_DELETED = 7;

  /**
   * The series was ended by a single cancel, and visits are still booked ahead.
   */
  const SINGLE_CANCEL = 1;

  /**
   * The staff member of the series was removed.
   */
  const STAFF_REMOVED = 6;

  /**
   * The booking horizon of the business is longer than two months, and this series is booked less than 30 days ahead.
   */
  const UNDER_30_DAYS = 5;
}

?>