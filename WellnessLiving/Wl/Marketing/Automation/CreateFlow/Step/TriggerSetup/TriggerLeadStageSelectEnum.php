<?php

namespace WellnessLiving\Wl\Marketing\Automation\CreateFlow\Step\TriggerSetup;

/**
 * Lead stage selection mode of the trigger that watches the time a client stays in a lead stage.
 *
 * A mode of a type covers the stages of that type which the business adds later as well, so the trigger is not edited
 * when a new stage appears.
 */
class TriggerLeadStageSelectEnum
{
  /**
   * Trigger watches every stage of the type Lost.
   */
  const LEAD_STAGE_ANY_LOST = 3;

  /**
   * Trigger watches every stage of the type Open.
   */
  const LEAD_STAGE_ANY_OPEN = 1;

  /**
   * Trigger watches every stage of the type Won.
   */
  const LEAD_STAGE_ANY_WON = 2;

  /**
   * Trigger watches the stages that the owner has selected one by one.
   */
  const LEAD_STAGE_SPECIFIC = 4;
}

?>