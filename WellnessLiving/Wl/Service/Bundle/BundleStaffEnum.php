<?php

namespace WellnessLiving\Wl\Service\Bundle;

/**
 * Who provides the services of a service bundle.
 */
class BundleStaffEnum
{
  /**
   * Every service of the bundle has a staff member of its own.
   */
  const EACH_SERVICE = 2;

  /**
   * One staff member provides every service of the bundle. Only the staff members who provide every service of the
   * bundle are offered.
   */
  const ONE_STAFF = 1;
}

?>