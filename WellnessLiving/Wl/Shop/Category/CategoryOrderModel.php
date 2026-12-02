<?php

namespace WellnessLiving\Wl\Shop\Category;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Sets the order of the categories of the store of a business.
 *
 * The staff member needs the privilege to manage the store categories.
 *
 * @method WlModelRequest post() Sets the order of the store categories.  The given categories come first, in the given order. The categories of the business that are not given, the inactive ones among them, follow in their current order, so a list of all the categories sets the whole order and a shorter list moves the given categories to the top. The system "Unassigned" category is not ordered: it is always the last one, and it has no key to give.
 */
class CategoryOrderModel extends WlModelAbstract
{
  /**
   * Keys of the store categories of the business in the new order, the first category first.
   *
   * @post post
   * @var string[]
   */
  public $a_shop_category = [];

  /**
   * Key of the business whose store categories are ordered. 
   *
   * @post get
   * @var string
   */
  public $k_business = '';
}

?>