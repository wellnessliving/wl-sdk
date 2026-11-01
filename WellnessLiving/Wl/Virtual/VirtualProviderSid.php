<?php

namespace WellnessLiving\Wl\Virtual;

/**
 * List of possible value of virtual integrations.
 *
 * Last used ID: 4.
 */
class VirtualProviderSid
{
  /**
   * The service is delivered in person.
   *
   * Never stored in the table of virtual services and never offered as a separate card.
   */
  const IN_PERSON = 4;

  /**
   * Virtual integration non implemented.
   */
  const NON_INTEGRATED = 2;

  /**
   * Staff call the client at the number given at booking.
   *
   * Available for appointments only.
   */
  const PHONE_CALL = 3;

  /**
   * Virtual Zoom service integration.
   */
  const ZOOM = 1;
}

?>