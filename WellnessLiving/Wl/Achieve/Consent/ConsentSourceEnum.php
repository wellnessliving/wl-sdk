<?php

namespace WellnessLiving\Wl\Achieve\Consent;

/**
 * Screens of the Achieve app where an account holder gives an answer to a consent prompt.
 *
 * @method static ConsentSourceEnum idEid(int $id)
 */
class ConsentSourceEnum
{
  /**
   * The prompt on the home screen.
   *
   * @title Prompt
   */
  const PROMPT = 1;

  /**
   * The row of the consent in the notification settings.
   *
   * @title Notification settings
   */
  const SETTINGS = 2;
}

?>