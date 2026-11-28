<?php

namespace WellnessLiving\Wl\Achieve\PushPrompt;

/**
 * What the client did with the prompt about notifications.
 *
 * @method static PushPromptAnswerEnum idEid(int $id)
 */
class PushPromptAnswerEnum
{
  /**
   * The client agreed: pressed `Turn on notifications` in the explainer, or opened the settings from the settings
   * prompt.
   *
   * @title Agreed
   */
  const ACCEPT = 1;

  /**
   * The client closed the prompt without choosing.
   *
   * @title Dismissed
   */
  const DISMISS = 3;

  /**
   * The client pressed `Not now` in the explainer.
   *
   * @title Not now
   */
  const LATER = 2;
}

?>