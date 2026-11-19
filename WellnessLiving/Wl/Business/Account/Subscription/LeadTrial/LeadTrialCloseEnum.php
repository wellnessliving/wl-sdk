<?php

namespace WellnessLiving\Wl\Business\Account\Subscription\LeadTrial;

/**
 * Reasons why a five-lead trial was closed.
 */
class LeadTrialCloseEnum
{
  /**
   * The trial was converted to the paid plan after the fifth lead.
   */
  const CONVERT = 1;

  /**
   * The trial was removed.
   */
  const REMOVE = 3;

  /**
   * The trial was replaced by a paid plan chosen by the business.
   */
  const REPLACE = 2;

  /**
   * The trial was used before the table of the trials appeared (the migration of the old data).
   */
  const USED = 4;
}

?>