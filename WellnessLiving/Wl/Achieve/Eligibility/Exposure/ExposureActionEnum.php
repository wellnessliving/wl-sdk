<?php

namespace WellnessLiving\Wl\Achieve\Eligibility\Exposure;

use WellnessLiving\Wl\Achieve\Eligibility\Api\ExposureModel;

/**
 * What the Achieve widget reports about a health offer, for the exposure-recording API (WL-95593, D9).
 *
 * The identifier (a number), not the case name, crosses the API border ({@link ExposureModel}): the widget sends
 * `id_action`.
 *
 * @method static ExposureActionEnum idEid(int $id)
 */
class ExposureActionEnum
{
  /**
   * The offer was shown to the client. Raises the exposure count.
   *
   * @title Offer shown
   */
  const SHOWN = 1;

  /**
   * The client closed the slide-out. Starts the slide-out hide window.
   *
   * @title Slide-out closed
   */
  const SLIDEOUT_CLOSE = 2;
}

?>