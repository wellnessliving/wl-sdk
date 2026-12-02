<?php

namespace WellnessLiving\Wl\Classes\StaffNote;

/**
 * Places a staff note shown for a class session can come from.
 *
 * Last used ID: 4.
 *
 * @method static StaffNoteLayerEnum idEid(int $id)
 * @method static StaffNoteLayerEnum sidEid(string $sid)
 */
class StaffNoteLayerEnum
{
  /**
   * The default note of the class, shown by every session of the class that has no other note.
   *
   * @title Class
   */
  const CLASS_DEFAULT = 4;

  /**
   * There is no note to show.
   *
   * @title None
   */
  const NONE = 1;

  /**
   * The note of the schedule of the session, shown by every session of the schedule that has no note of its own.
   *
   * @title Schedule
   */
  const SCHEDULE = 3;

  /**
   * The note of the session itself, even an empty one.
   *
   * @title Session
   */
  const SESSION = 2;
}

?>