<?php

namespace WellnessLiving\Wl\Achieve\PushPrompt;

/**
 * What showed the prompt about notifications to the client.
 *
 * @method static PushPromptTriggerEnum idEid(int $id)
 */
class PushPromptTriggerEnum
{
  /**
   * The explainer shown after the first booking that the client made in this install of the app.
   *
   * @title After the first booking
   */
  const BOOKING = 1;

  /**
   * The explainer shown at the third launch of the app without a booking.
   *
   * @title After three launches
   */
  const LAUNCHES = 2;

  /**
   * The prompt that leads a client who denied the permission to the settings of the device.
   *
   * @title Settings prompt
   */
  const SETTINGS = 3;
}

?>