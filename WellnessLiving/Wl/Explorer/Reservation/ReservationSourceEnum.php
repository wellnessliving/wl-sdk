<?php

namespace WellnessLiving\Wl\Explorer\Reservation;

/**
 * Source of a reservation that a client made through the application of Explorer.
 *
 * Last used ID: 3.
 */
class ReservationSourceEnum
{
  /**
   * The visit is paid by the program `FitPassport Discovery Pass`.
   */
  const DISCOVERY_PASS = 1;

  /**
   * The visit is paid by the program `FitCircle`.
   */
  const FIT_CIRCLE = 2;

  /**
   * The visit is paid in the ordinary way, as a single class.
   */
  const PAY_PER_CLASS = 3;
}

?>