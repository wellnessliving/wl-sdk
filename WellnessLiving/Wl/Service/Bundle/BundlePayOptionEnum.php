<?php

namespace WellnessLiving\Wl\Service\Bundle;

/**
 * What a client may pay a service bundle with.
 */
class BundlePayOptionEnum
{
  /**
   * The drop-in rate only. The Purchase Options of the services are not offered.
   */
  const DROP_IN_ONLY = 3;

  /**
   * The drop-in rate or a Purchase Option of the service, at the choice of the client.
   */
  const DROP_IN_OR_PROMOTION = 1;

  /**
   * A Purchase Option of the service only. The drop-in rate is not offered.
   */
  const PROMOTION_ONLY = 2;
}

?>