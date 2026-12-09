<?php

namespace WellnessLiving\Wl\Review;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Changes the status of a featured review.
 *
 * @method WlModelRequest post() Updates the featured status of the given review for the business.  If featuring the review, unfeatures the currently featured review of the business and marks the specified review as featured; if unfeaturing, clears the featured flag of the given review alone. Only a published review can be featured, besides the one that is featured already, for which nothing is written. The current user must have the privilege to manage client reviews and access to the location of the review.  A business has one featured review, not a location: a staff member who may manage the reviews of one location alone replaces the featured review of another location as well and gets its key in {@link \Wl\Review\ReviewFeatureApi::$k_review_replace}.
 */
class ReviewFeatureModel extends WlModelAbstract
{
  /**
   * Determines if the review is featured.
   *
   * @post post
   * @var bool
   */
  public $is_featured = true;

  /**
   * The business key.
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * The review key.
   *
   * @post post
   * @var string
   */
  public $k_review = '';

  /**
   * Key of the review that was featured before this call and is not featured now.
   *
   * Empty string if no review of the business was featured before, if it is the review of this call, or if the call
   * stops featuring.
   *
   * @post result
   * @var string
   */
  public $k_review_replace = '';
}

?>