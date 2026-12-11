<?php

namespace WellnessLiving\Wl\Appointment\Repeat;

/**
 * The state of a row of the record of a date that was not booked, or of a series that stopped booking.
 *
 * A row is listed for staff in one of the three states. A row that is dismissed or resolved is not counted by the alerts.
 *
 * @method static RepeatSkipStateEnum idEid(int $id)
 */
class RepeatSkipStateEnum
{
  /**
   * Staff dismissed the row: it was dealt with another way. It is a record only and has no restore.
   */
  const DISMISSED = 3;

  /**
   * Nobody has dealt with the row yet.
   */
  const NEED_ACTION = 1;

  /**
   * The date was booked again, by Rebook or by another appointment of the client at the same day; or a series was
   * replaced by a new one.
   */
  const RESOLVED = 2;
}

?>