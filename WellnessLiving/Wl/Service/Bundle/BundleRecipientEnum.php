<?php

namespace WellnessLiving\Wl\Service\Bundle;

/**
 * Who gets the services of a service bundle.
 */
class BundleRecipientEnum
{
  /**
   * Every service of the bundle is booked for a client of its own, for example a couples massage of two services.
   */
  const EACH_SERVICE = 2;

  /**
   * One person gets every service of the bundle.
   */
  const ONE_PERSON = 1;
}

?>