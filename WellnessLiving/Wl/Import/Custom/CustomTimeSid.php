<?php

namespace WellnessLiving\Wl\Import\Custom;

/**
 * List of available time formats.
 *
 * Last used ID: 2
 */
abstract class CustomTimeSid
{
  /**
   * 12 hour time format.
   * `hh:mm:ss (am|pm)`
   */
  const TIME_12H = 1;

  /**
   * 24 hour time format.
   * `hh:mm:ss`
   */
  const TIME_24H = 2;
}

?>