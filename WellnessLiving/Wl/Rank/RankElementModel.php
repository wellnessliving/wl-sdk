<?php

namespace WellnessLiving\Wl\Rank;

use WellnessLiving\Core\Drive\ImageUpload\ImageUploadTemporaryModel;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Rank\Category\RankCategoryModel;

/**
 * Creates and edits a belt.
 *
 * The categories of the belts are managed by {@link RankCategoryModel}, and the order of the belts
 * by {@link RankOrderModel}.
 *
 * @method WlModelRequest post() Creates or edits a belt.  Creates a belt in the category `k_rank_category` when `k_rank` is empty, and edits the belt `k_rank` otherwise. An edit changes only the fields that the request sends. The name and the description are saved in the language of the user. Returns the key of the saved belt.
 */
class RankElementModel extends WlModelAbstract
{
  /**
   * The visit conditions of the belt: the belt requires the visits of these conditions when `is_class_attend` is
   * `true`. Each element is an array with the following information:
   *
   * The stored conditions that the list does not hold are deleted. `null` if the request does not send this field:
   * an edit keeps the stored conditions, and a create saves no conditions.
   *
   * <dl>
   *   <dt>string[] `a_class`</dt>
   *   <dd>
   *     The keys of the classes to visit. Empty or absent means any class.
   * 
   *   </dd>
   * 
   *   <dt>int `i_visit`</dt>
   *   <dd>The number of the visits to the classes. A whole positive number, not more than 65535.</dd>
   * 
   *   <dt>string|null `k_rank_group`</dt>
   *   <dd>
   *     The key of a stored condition of this belt, to change it. Empty, `null` or absent for a new condition.
   * 
   *   </dd>
   * </dl>
   * @post post
   * @var array[]|null
   */
  public $a_condition = null;

  /**
   * The number of the periods that a client must hold the previous belt to get this belt. Used when `is_duration` is
   * `true`. A whole positive number, not more than 2147483647, whatever `is_duration` is.
   *
   * `null` if the request does not send this field: an edit keeps the stored number, and a create saves `1`.
   *
   * @post post
   * @var int|null
   */
  public $i_duration = null;

  /**
   * The period of `i_duration`.
   *
   * `null` if the request does not send this field: an edit keeps the stored period, and a create saves days.
   *
   * @post post
   * @var int|null
   * @see ADurationSid::DAY
   * @see ADurationSid::MONTH
   * @see ADurationSid::YEAR
   */
  public $id_duration = null;

  /**
   * `true` if the belt is active, `false` otherwise.
   *
   * `null` if the request does not send this field: an edit keeps the stored value, and a create makes an active
   * belt.
   *
   * @post post
   * @var bool|null
   */
  public $is_active = null;

  /**
   * `true` if the belt requires the visits of `a_condition`, `false` otherwise.
   *
   * `null` if the request does not send this field: an edit keeps the stored value, and a create saves `false`.
   *
   * @post post
   * @var bool|null
   */
  public $is_class_attend = null;

  /**
   * `true` if the belt requires the time of `i_duration` and `id_duration`, `false` otherwise.
   *
   * `null` if the request does not send this field: an edit keeps the stored value, and a create saves `false`.
   *
   * @post post
   * @var bool|null
   */
  public $is_duration = null;

  /**
   * Business key.
   *
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The belt key.
   *
   * The belt to edit, or `''` to create a belt; the key of the saved belt is returned.
   *
   * @post get,result
   * @var string
   */
  public $k_rank = '';

  /**
   * The key of the category of the belt.
   *
   * Required to create a belt. The category of a belt does not change: an edit may send the category of the belt or
   * `''`.
   *
   * @post get
   * @var string
   */
  public $k_rank_category = '';

  /**
   * Command for the image of the belt.
   *
   * `delete` removes the image. `upload` with the parameters of the crop saves the image that was uploaded before by
   * {@link ImageUploadTemporaryModel}, with `s_class`=`RsRankLogo` and `k_id` equal to the key of the belt, or `new`
   * for a new belt, in the same session. The parameters are the left offset, the top offset, the width, the height
   * and the angle of the rotation, separated by spaces, for example `upload 0 0 300 300 0`.
   *
   * `''` keeps the image that the belt has. At most 255 bytes.
   *
   * @post post
   * @var string
   */
  public $s_command = '';

  /**
   * The description of the belt, at most 10240 characters. `''` removes the description.
   *
   * `null` if the request does not send this field: an edit keeps the stored description, and a create saves no
   * description.
   *
   * @post post
   * @var string|null
   */
  public $text_description = null;

  /**
   * The name of the belt, at most 255 bytes.
   *
   * Required to create a belt. `null` if the request does not send this field: an edit keeps the stored name.
   *
   * @post post
   * @var string|null
   */
  public $text_rank = null;
}

?>