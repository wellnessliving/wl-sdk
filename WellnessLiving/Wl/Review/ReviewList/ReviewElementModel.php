<?php

namespace WellnessLiving\Wl\Review\ReviewList;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlReviewStatusSid;

/**
 * Returns information about a review.
 *
 * @method WlModelRequest delete() Deletes a review.  Checks that the caller has the required permission, removes the review, and recomputes the best reviews for the associated business location.
 * @method WlModelRequest get() Retrieves information about review item.  Returns the review rating, text, date, author information, reply, and featured status for the specified review.
 */
class ReviewElementModel extends WlModelAbstract
{
  /**
   * Review data:
   *
   * <dl>
   *   <dt>array[] `a_review_staff`</dt>
   *   <dd>
   *     The staff members of the visit whom the review is about, sorted by name. Empty for a review of a location.
   * A staff member of the business or an admin of the project gets the full names, anybody else the names as
   * the business shows the staff members to the clients. Each element:
   *     <dl>
   *       <dt>string `text_staff`</dt>
   *       <dd>The name of the staff member. Empty if the staff member no longer exists.</dd>
   * 
   *       <dt>string `uid_staff`</dt>
   *       <dd>Key of the user of the staff member. </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `dt_add`</dt>
   *   <dd>Date when review was added by user.</dd>
   * 
   *   <dt>float `f_rate`</dt>
   *   <dd>Review rate.</dd>
   * 
   *   <dt>int `id_review_status`</dt>
   *   <dd>Status of the Review. One of {@link WlReviewStatusSid} constants.</dd>
   * 
   *   <dt>bool `is_featured`</dt>
   *   <dd>If `true`, the review is featured. Otherwise, this will be `false`.</dd>
   * 
   *   <dt>bool `is_verify`</dt>
   *   <dd>`true` if review is verified, `false` otherwise.</dd>
   * 
   *   <dt>string|null `k_class`</dt>
   *   <dd>
   *     The class or the event of the visit of the review.  `null` if
   * the review is not of a class or an event.
   *   </dd>
   * 
   *   <dt>string|null `k_service`</dt>
   *   <dd>
   *     The appointment service of the visit of the review.  `null`
   * if the review is not of an appointment service.
   *   </dd>
   * 
   *   <dt>string `text_firstname`</dt>
   *   <dd>Client's first name who added review.</dd>
   * 
   *   <dt>string `text_lastname`</dt>
   *   <dd>Client's last name who added review.</dd>
   * 
   *   <dt>string `text_reply`</dt>
   *   <dd>Staff reply. Can be empty.</dd>
   * 
   *   <dt>string `text_review`</dt>
   *   <dd>Review text.</dd>
   * 
   *   <dt>string `text_business_name`</dt>
   *   <dd>Business name</dd>
   * 
   *   <dt>string `text_response`</dt>
   *   <dd>Word "response".</dd>
   * 
   *   <dt>string `text_service`</dt>
   *   <dd>The title of the class, the event or the appointment service of the review. Empty if the review has none.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>User key.</dd>
   * 
   *   <dt>string `url_logo`</dt>
   *   <dd>User logo.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_review = [];

  /**
   * The key of the business to which the review belongs.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * The review key.
   *
   * @delete get
   * @get get
   * @var string
   */
  public $k_review = '0';

  /**
   * The user key.
   *
   * May be empty in the case of a guest.
   *
   * @get get
   * @var string
   */
  public $uid = '0';
}

?>