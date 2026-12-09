<?php

namespace WellnessLiving\Wl\Rank\Category;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Rank\RankElementModel;
use WellnessLiving\Wl\Rank\RankOrderModel;

/**
 * Lists, creates, renames and deletes the belt categories of a business.
 *
 * The list can be used to filter by belts categories in the Belts Report. The belts themselves are saved by
 * {@link RankElementModel} and ordered by {@link RankOrderModel}.
 *
 * @method WlModelRequest delete() Deletes a belt category.  Deletes the category together with all its belts and with the belts of the clients in it. The delete cannot be undone. Returns the deleted belts and the number of the clients who had a belt of the category.
 * @method WlModelRequest get() Gets belts categories list of a business.  Returns the key and the title of every belt category of the business, in no particular order.
 * @method WlModelRequest post() Creates or renames a belt category.  Creates a category when `k_rank_category` is empty, and renames the given category otherwise. The name is saved in the language of the user. Returns the key of the saved category.
 */
class RankCategoryModel extends WlModelAbstract
{
  /**
   * A list of belts categories, keys, and information. Each element is an array with the following information:
   *
   * <dl>
   *   <dt>string `k_rank_category`</dt>
   *   <dd>A belt category key. </dd>
   * 
   *   <dt>string `text_rank_category`</dt>
   *   <dd>Belt category title.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_rank_category_list = [];

  /**
   * The belts that the delete removed with the category. Each element is an array with the following information:
   *
   * <dl>
   *   <dt>string `k_rank`</dt>
   *   <dd>The belt key. </dd>
   * 
   *   <dt>string `text_rank`</dt>
   *   <dd>The belt title.</dd>
   * </dl>
   * @delete result
   * @var array[]
   */
  public $a_rank_delete = [];

  /**
   * The number of the clients who had a belt of the deleted category. The delete removed these belts of the
   * clients.
   *
   * @delete result
   * @var int
   */
  public $i_client_delete = 0;

  /**
   * Business key.
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The belt category key.
   *
   * POST: the category to rename, or `''` to create a category; the key of the saved category is returned.
   * DELETE: the category to delete.
   *
   * @delete get
   * @post get,result
   * @var string
   */
  public $k_rank_category = '';

  /**
   * The name of the belt category, at most 1024 bytes.
   *
   * @post post
   * @var string
   */
  public $text_rank_category = '';
}

?>