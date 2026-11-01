<?php

namespace WellnessLiving\Wl\Zoom;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Api intended to release zoom user from being used by business.
 *
 * @method WlModelRequest put() Releases a Zoom license used by a business.  Makes the Zoom license free for other meetings and ends the meeting that runs on this license, if there is one. A license that belongs to the business can be released only by a staff member of this business. A system license can be released by a staff member of the business that uses it or by a system administrator.
 */
class ZoomUserReleaseModel extends WlModelAbstract
{
  /**
   * Business key which currently use zoom user.
   *
   * @put get
   * @var string
   */
  public $k_business_use;

  /**
   * Zoom user ID.
   *
   * @put post
   * @var string
   */
  public $s_user_id;
}

?>