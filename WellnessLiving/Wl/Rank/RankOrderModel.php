<?php

namespace WellnessLiving\Wl\Rank;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Rank\Category\RankCategoryModel;

/**
 * Saves the order of the belts of a category.
 *
 * The belts are saved by {@link RankElementModel}, and their categories by
 * {@link RankCategoryModel}.
 *
 * @method WlModelRequest post() Saves the new order of the active belts of a category.  `a_rank` must hold every active belt of the category, and nothing else. The error `data-wrong` means an empty list or category, `category-wrong` means a category that is not of the business, and `data-outdated` means a list that is not the list of the active belts of the category: the client shows an old list and must load it again.
 */
class RankOrderModel extends WlModelAbstract
{
  /**
   * The keys of all the active belts of the category, in their new order.
   *
   * @post post
   * @var string[]
   */
  public $a_rank = [];

  /**
   * Business key.
   *
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the category of the belts.
   *
   * @post get
   * @var string
   */
  public $k_rank_category = '';
}

?>