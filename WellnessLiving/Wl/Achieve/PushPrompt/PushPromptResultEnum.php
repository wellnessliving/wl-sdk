<?php

namespace WellnessLiving\Wl\Achieve\PushPrompt;

/**
 * What the system dialog about notifications answered after the prompt.
 *
 * The push plugin of the mobile application reports only whether notifications are enabled, so a denial that the app
 * could not wait for is {@link PushPromptResultEnum::UNKNOWN}.
 *
 * @method static PushPromptResultEnum idEid(int $id)
 */
class PushPromptResultEnum
{
  /**
   * The client denied the permission, and the app saw it.
   *
   * @title Denied
   */
  const DENIED = 3;

  /**
   * Notifications are enabled after the request.
   *
   * @title Granted
   */
  const GRANTED = 2;

  /**
   * The system dialog was not requested: the client did not agree, or only the settings of the device were opened.
   *
   * @title No request
   */
  const NONE = 1;

  /**
   * The answer of the client was not known when the app stopped waiting, or no dialog was shown at all.
   *
   * @title Unknown
   */
  const UNKNOWN = 4;
}

?>