<?php

namespace WellnessLiving\Wl\Service\Bundle;

/**
 * How the assets of Book-a-Spot are reserved for a service bundle.
 */
class BundleAssetEnum
{
  /**
   * Every service of the bundle books the assets of its own setup, each for its own time.
   */
  const EACH_SERVICE = 1;

  /**
   * The bundle books its own assets once, from the start of its first service to the end of its last service, in
   * place of the assets of every service.
   */
  const SHARED = 2;
}

?>