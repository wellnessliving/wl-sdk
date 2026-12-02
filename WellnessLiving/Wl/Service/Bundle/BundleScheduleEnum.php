<?php

namespace WellnessLiving\Wl\Service\Bundle;

/**
 * The shape of the scheduling of a service bundle: how the services of the bundle are placed in the time.
 */
class BundleScheduleEnum
{
  /**
   * The services follow one another, in the order of the bundle, with an optional gap between two of them.
   */
  const BACK_TO_BACK = 1;

  /**
   * The services start together, at the same time, each with a staff member of its own.
   */
  const SAME_TIME = 2;
}

?>