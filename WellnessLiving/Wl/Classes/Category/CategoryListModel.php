<?php

namespace WellnessLiving\Wl\Classes\Category;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Lists the categories of the classes and of the events of a business.
 *
 * For the widgets and the applications of the business, and for the staff backend (the drop-downs of Marketing): the
 * request must be signed in, and the user must be a staff member or a client of the business, or an administrator of
 * the system. There is no open public list of the names of the categories (product, 2026-10-27). 
 *
 * @method WlModelRequest get() Returns the categories of classes and of events of a business.  Every class and every event of a business belongs to one of its categories. Classes and events have separate lists of categories: `is_event` tells the kind of each category. The list has no counts and no other settings of the setup page.
 */
class CategoryListModel extends WlModelAbstract
{
  /**
   * The categories of the business: first the categories of classes, then the categories of events, each kind in the
   * order that the business set. Each element: 
   *
   * <dl>
   *   <dt>int `i_order`</dt>
   *   <dd>Position of the category in the list of its kind, from `1`.</dd>
   * 
   *   <dt>bool `is_event`</dt>
   *   <dd>`true` for a category of events, `false` for a category of classes.</dd>
   * 
   *   <dt>string `k_classes_category`</dt>
   *   <dd>Key of the category. </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Name of the category in the language of the request, or in the nearest language that has one.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_category = [];

  /**
   * Key of the business.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>