<?php

namespace WellnessLiving\Wl\Review\ReviewList;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Returns a list of review IDs for all reviews for a location. If location is not specified, returns
 * all reviews for all locations in the specified business.
 *
 * Reviews in WellnessLiving apply to specific locations. This endpoint can be used to get the IDs for all reviews or
 * to get a listing that includes all the review data if the `i_page parameter` is set.
 *
 * @method WlModelRequest get() Retrieves a list of reviews.  Returns reviews for the specified location, or all reviews for the business if no location is given, with support for filtering by user, ordering, and pagination.
 */
class ReviewListModel extends WlModelAbstract
{
  /**
   * List of reviews. If passed {@link ReviewListModel::$i_page} then the result will be full, otherwise in result will be keys: `k_review`, `uid`.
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
   *   <dt>bool `can_reply`</dt>
   *   <dd>`true` if can reply to review, `false` otherwise.</dd>
   * 
   *   <dt>string `dl_reply`</dt>
   *   <dd>Date when staff reply to review. Can be empty string if no one replied.</dd>
   * 
   *   <dt>string `dt_add`</dt>
   *   <dd>Date when review added.</dd>
   * 
   *   <dt>float `f_rate`</dt>
   *   <dd>Rate of review.</dd>
   * 
   *   <dt>bool `is_featured`</dt>
   *   <dd>`true` if review is featured, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_verify`</dt>
   *   <dd>`true` if review is verify, `false` otherwise.</dd>
   * 
   *   <dt>string|null `k_class`</dt>
   *   <dd>
   *     The class or the event of the visit of the review.  `null` if
   * the review is not of a class or an event.
   *   </dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>The location key for where the review was left/assigned. </dd>
   * 
   *   <dt>string `k_review`</dt>
   *   <dd>Review key. </dd>
   * 
   *   <dt>string|null `k_service`</dt>
   *   <dd>
   *     The appointment service of the visit of the review.  `null`
   * if the review is not of an appointment service.
   *   </dd>
   * 
   *   <dt>string `s_firstname`</dt>
   *   <dd>First name of user who wrote review.</dd>
   * 
   *   <dt>string `s_lastname`</dt>
   *   <dd>Last name of user who wrote review.</dd>
   * 
   *   <dt>string `s_reply`</dt>
   *   <dd>Reply for review.</dd>
   * 
   *   <dt>string `s_text`</dt>
   *   <dd>Review text.</dd>
   * 
   *   <dt>string `text_city`</dt>
   *   <dd>City from the profile of the user, who left review.</dd>
   * 
   *   <dt>string `text_reply_first`</dt>
   *   <dd>First name of staff who replied of review. Can be empty string if no one replied.</dd>
   * 
   *   <dt>string `text_reply_last`</dt>
   *   <dd>Last name of staff who replied of review. Can be empty string if no one replied.</dd>
   * 
   *   <dt>string `text_role`</dt>
   *   <dd>Staff role who replied of review. Can be empty string if no one replied.</dd>
   * 
   *   <dt>string `text_service`</dt>
   *   <dd>The title of the class, the event or the appointment service of the review. Empty if the review has none.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>User key who wrote review.</dd>
   * 
   *   <dt>string `url_image`</dt>
   *   <dd>Link to the image of the user who wrote review.</dd>
   * 
   *   <dt>string `url_reply_image`</dt>
   *   <dd>Link to the image of the user who replied of review. Can be empty string if no one replied.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_review;

  /**
   * If not specified, this request will return all review keys. If specified, this request will return detailed reviews
   * (10 per page).
   *
   * This will be `null` if you only need to load the keys of the review.
   *
   * @get get
   * @var int|null
   */
  public $i_page = null;

  /**
   * The order in which the review should be arranged. One of the {@link ReviewOrderSid} constants.
   *
   * If not passed use default order {@link ReviewOrderSid::LATEST}.
   *
   * @get get
   * @var int|null
   */
  public $id_order = null;

  /**
   * Business key. If not specified, location key needs to be specified.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the location to show reviews for. If not specified, business key should be specified.
   *
   * @get get
   * @var string
   */
  public $k_location = '';

  /**
   * The user's key. WellnessLiving allows staff to check low-rated reviews before posting them. Staff members can see
   * all reviews. Clients can only see checked reviews.
   *
   * @get get
   * @var string
   */
  public $uid = '';
}

?>