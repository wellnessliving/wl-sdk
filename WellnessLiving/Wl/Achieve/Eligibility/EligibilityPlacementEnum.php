<?php

namespace WellnessLiving\Wl\Achieve\Eligibility;

/**
 * Where a health-offer eligibility answer will be used (WL-95593).
 *
 * The placement changes which suppression rules apply: the slide-out-closed period applies to the slide-out only
 * (Part E, requirement 1), promotional-push consent applies to a promotional send only (Part E, requirement 2), and
 * the home-page card is persistent with no exposure limit.
 *
 * @method static EligibilityPlacementEnum idEid(int $id)
 * @method static EligibilityPlacementEnum sidEid(string $sid)
 */
class EligibilityPlacementEnum
{
  /**
   * The persistent card under the client's bookings on the Achieve home page.
   *
   * @title Home page card
   */
  const HOME_CARD = 1;

  /**
   * A promotional send (a push notification), with no business the client is currently viewing.
   *
   * @title Promotional send
   */
  const PROMOTIONAL_SEND = 2;

  /**
   * The slide-out shown over the booking confirmation after a booking.
   *
   * @title Post-booking slide-out
   */
  const SLIDE_OUT = 3;
}

?>