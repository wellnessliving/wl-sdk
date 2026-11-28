<?php

namespace WellnessLiving\Wl;

/**
 * List of possible pay roles.
 *
 * Last used ID: 6.
 */
abstract class RsStaffPaySid
{
  /**
   * `Pay Per Client` pay role.
   */
  const CLIENT = 1;

  /**
   * `Commission` pay role.
   */
  const COMMISSION = 2;

  /**
   * `Pay Per Event` pay role.
   */
  const EVENT = 3;

  /**
   * `Hourly` pay role.
   */
  const HOUR = 4;

  /**
   * `Pay Per Client Range` pay role.
   */
  const RANGE = 5;

  /**
   * `Tiered Pay Per Client Range` pay role.
   */
  const TIERED_RANGE = 6;
}

?>