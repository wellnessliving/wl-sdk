<?php

namespace WellnessLiving\Wl\Review;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Flags a review or removes the flag of a review.
 *
 * A staff member flags a review to draw the attention of `WellnessLiving` to it. The flag is set by a staff member who
 * has the privilege to flag reviews and access to the location of the review.
 *
 * @method WlModelRequest post() Flags the review or removes its flag.  The current user must have the privilege to flag reviews and access to the location of the review.
 */
class ReviewFlagModel extends WlModelAbstract
{
  /**
   * Whether the review is flagged.
   *
   * `true` to flag the review, `false` to remove the flag.
   *
   * @post post
   * @var bool
   */
  public $is_flag = true;

  /**
   * Key of the business to which the review belongs.
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the review.
   *
   * @post post
   * @var string
   */
  public $k_review = '';
}

?>