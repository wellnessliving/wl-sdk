<?php

namespace WellnessLiving\Wl\Achieve\Consent;

/**
 * Answers that an account holder gives to a consent prompt.
 *
 * An account holder who was never asked has no record at all, so there is no case for "no answer".
 *
 * @method static ConsentStatusEnum idEid(int $id)
 */
class ConsentStatusEnum
{
  /**
   * The account holder said no.
   *
   * @title Declined
   */
  const DECLINED = 2;

  /**
   * The account holder said yes.
   *
   * @title Granted
   */
  const GRANTED = 1;
}

?>