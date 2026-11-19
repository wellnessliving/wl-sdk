<?php

namespace WellnessLiving\Thoth\PayProcessor\CyberSource;

/**
 * How the device data collection of the Payer Authentication ended in the browser of a payer.
 *
 * Last used ID: 3
 */
class CsPaCollectionEnum
{
  /**
   * The frame of the collection reported a successful end of this session.
   */
  const COMPLETED = 1;

  /**
   * The frame of the collection reported anything else.
   */
  const FAILED = 2;

  /**
   * The frame of the collection reported nothing in the time that the page waits for it.
   */
  const TIMEOUT = 3;
}

?>