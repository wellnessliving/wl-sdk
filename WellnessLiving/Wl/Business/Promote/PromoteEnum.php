<?php

namespace WellnessLiving\Wl\Business\Promote;

/**
 * List of possible systems for promote.
 */
class PromoteEnum
{
  /**
   * Promote to Class Pass system.
   *
   * This promotion allows businesses to offer services via Class Pass platform.
   */
  const CP = 3;

  /**
   * Promote to Explorer.
   *
   * This promotion allows businesses to be listed in the Explorer directory.
   */
  const EXPLORER = 1;

  /**
   * Promote to the program `FitCircle` of Explorer.
   *
   * This promotion allows a location to offer its classes to small groups of clients who book together on Explorer.
   * It can be on only while {@link PromoteEnum::EXPLORER} is on for the location.
   */
  const FIT_CIRCLE = 8;

  /**
   * Promote to the program `FitPassport Discovery Pass` of Explorer.
   *
   * This promotion allows a location to offer a free class to new clients who come through Explorer.
   * It can be on only while {@link PromoteEnum::EXPLORER} is on for the location.
   */
  const FIT_PASSPORT = 7;

  /**
   * Promote to Google.
   *
   * This promotion allows businesses to offer services via Reserve with Google platform.
   */
  const RWG = 2;

  /**
   * Promote to Spivi system.
   *
   * This promotion allows businesses to offer services via Spivi platform.
   */
  const SPIVI = 5;

  /**
   * Promote to the Virtual.
   *
   * This promotion allows businesses to offer virtual services.
   */
  const VIRTUAL = 6;

  /**
   * Promote to Welllhub system.
   *
   * This promotion allows businesses to offer services via Wellhub platform.
   */
  const WELLHUB = 4;
}

?>