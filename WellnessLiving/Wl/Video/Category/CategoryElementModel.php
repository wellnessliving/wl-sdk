<?php

namespace WellnessLiving\Wl\Video\Category;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Saves video categories.
 *
 * @method WlModelRequest delete() Deletes the specified video category.  Permanently removes the video category and its localized CMS records. Cannot be deleted if the category is currently configured as the cloud recording destination for the business.
 * @method WlModelRequest get() Returns the data for the specified video category.  Returns the title, sort order, access restriction flags (by login type and member group), and whether this category is designated as the cloud recording destination for the business.
 * @method WlModelRequest put() Creates or updates a video category.  Saves the category title and access restriction settings. When no category key is supplied, a new category is created; when an existing key is supplied, that category is updated. On an update, each access restriction flag and list that the request does not send keeps its stored value. A category key that is not a category of the business is refused, and nothing is saved. Requires backend access with the video library management privilege.
 */
class CategoryElementModel extends WlModelAbstract
{
  /**
   * A list of client and member types who can access videos from the category.
   *
   * `null` if a request to save the category does not send this list: an update then keeps the stored list of the
   * category, and a new category gets no types.
   *
   * @get result
   * @put post
   * @var string[]|null
   */
  public $a_login_type;

  /**
   * A list of member groups who can access videos from the category.
   *
   * `null` if a request to save the category does not send this list: an update then keeps the stored list of the
   * category, and a new category gets no member groups.
   *
   * @get result
   * @put post
   * @var string[]|null
   */
  public $a_member_group;

  /**
   * The category's placement in the business's list of categories.
   *
   * @get result
   * @var int
   */
  public $i_order;

  /**
   * This will be `true` if the video category is for cloud session recordings. Otherwise, this will be `false`.
   *
   * @get result
   * @put post
   * @var bool
   */
  public $is_cloud_recording = false;

  /**
   * This will be `true` if some client or member types can grant access to the video category. Otherwise, this will be
   * `false`.
   *
   * `null` if a request to save the category does not send this flag: an update then keeps the stored flag of the
   * category, and a new category is saved with `false`.
   *
   * @get result
   * @put post
   * @var bool|null
   */
  public $is_login_type;

  /**
   * This will be `true` if some member groups can grant access to the video category.
   * Otherwise, this will be `false` if no member groups can grant access to the video category.
   *
   * `null` if a request to save the category does not send this flag: an update then keeps the stored flag of the
   * category, and a new category is saved with `false`.
   *
   * @get result
   * @put post
   * @var bool|null
   */
  public $is_member_group;

  /**
   * The business key.
   *
   * @delete get
   * @get get
   * @put get
   * @var string
   */
  public $k_business;

  /**
   * The category key.
   *
   * @delete get
   * @get get,result
   * @put get,result
   * @var string
   */
  public $k_video_category;

  /**
   * The category name.
   *
   * @get result
   * @put post
   * @var string
   */
  public $text_title;
}

?>