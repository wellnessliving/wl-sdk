<?php

namespace WellnessLiving\Wl\Social\Share;

use WellnessLiving\Core\ASocialSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Saves data about share post to database.
 * Api usage example:
 * <code>
 *     $o_api = new SocialShareApi();
 *     $o_api->id_share_object = \Wl\Social\Share\ShareObjectSid::PURCHASE;
 *     // Key of the purchase because id_share_object is \Wl\Social\Share\ShareObjectSid::PURCHASE
 *     $o_api->a_key = [$k_purchase_a, $k_purchase_b];
 *     $o_api->id_share_destination = \ASocialSid::FACEBOOK;
 *     $o_api->k_business = $k_business;
 *     $o_api->post();
 *
 *     $url_link = ''; // Example: Wl_Profile_Activity_ElementModel.url_link
 *
 *     // s_secret points specifically to your object that you want to share, so add it to the url.
 *     // In this case url_link stores all purchases for the business,
 *     // and by using s_secret we will get a link to only those purchases we want to share.
 *     $url_facebook_share = 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode($url_link . '&s_secret=' . $o_api->s_secret);
 * </code>
 *
 * @method WlModelRequest post() Saves the share post data and returns the secret key for the shared object.  Records that the user has shared the specified objects (purchases, bookings, locations, or reviews) to a social network, and returns a secret token that can be appended to the destination URL to deep-link directly to the shared items.
 */
class SocialShareModel extends WlModelAbstract
{
  /**
   * The primary keys of the shared objects. Depends on {@link SocialShareModel::$id_share_object}.
   * If {@link SocialShareModel::$id_share_object} is:
   * * {@link ShareObjectSid::BOOK} - each value is key of the visit. 
   * * {@link ShareObjectSid::LOCATION} - each value is key of the location. 
   * * {@link ShareObjectSid::PURCHASE} - each value is key of the purchase. 
   * * {@link ShareObjectSid::REVIEW} - each value is key of the review. 
   *
   * @post post
   * @var string[]
   */
  public $a_key;

  /**
   * The id of the social network.
   *
   * @post post
   * @var int
   * @see ASocialSid
   */
  public $id_share_destination;

  /**
   * The id of type object for share post to social network.
   *
   * @post post
   * @var int
   * @see ShareObjectSid
   */
  public $id_share_object;

  /**
   * Business key.
   *
   * @post post
   * @var string
   */
  public $k_business;

  /**
   * Secret key for access shared object.
   *
   * @post result
   * @var string
   */
  public $s_secret;

  /**
   * User key.
   *
   * Deprecated, the share is always recorded for the current user.
   * Optional, but if passed, it must match the current user, otherwise the request is rejected.
   *
   * @post post
   * @var string
   * @deprecated Do not pass, the current user is used.
   */
  public $uid;
}

?>