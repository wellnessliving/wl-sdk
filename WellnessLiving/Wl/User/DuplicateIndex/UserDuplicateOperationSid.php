<?php

namespace WellnessLiving\Wl\User\DuplicateIndex;

/**
 * Operation list to analyze duplicate clients.
 */
class UserDuplicateOperationSid
{
  /**
   * User field contains `n` similar symbols.
   */
  const CONTAIN = 1;

  /**
   * User field ends with `n` similar symbols.
   */
  const END = 2;

  /**
   * User field starts with `n` similar symbols.
   */
  const START = 3;
}

?>