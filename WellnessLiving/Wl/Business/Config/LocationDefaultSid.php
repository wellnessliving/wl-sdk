<?php

namespace WellnessLiving\Wl\Business\Config;

/**
 * Actual only for staff's account view when staff members must select a location at checkout
 * .
 * Location to be selected in the online store by default.
 * It is used in Setup -> Store configuration -> Store Settings.
 *
 * Last used id: 3.
 */
class LocationDefaultSid
{
  /**
   * No location is selected by default.
   *
   * @title no location
   */
  const BLANK = 1;

  /**
   * The client's home location is selected by default.
   *
   * @title the client's home location
   */
  const CLIENT = 3;

  /**
   * The staff's home location is selected by default.
   *
   * @title the staff member's current location
   */
  const STAFF = 2;
}

?>