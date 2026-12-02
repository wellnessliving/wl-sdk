<?php

namespace WellnessLiving\Wl\Shop\Category;

use WellnessLiving\Core\Sid\SortOrderSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Edits and removes a category of the store of a business.
 *
 * The staff member needs the privilege to manage the store categories. A category is created and the list of the
 * categories is read by {@link CategoryModel}, the order of the categories is set by {@link CategoryOrderModel}.
 *
 * @method WlModelRequest delete() Removes a store category.  With a substitute category, the products, the discount codes, the Purchase Options and the classes of the removed category are moved to it. Without it, they are only taken out of the removed category. In both cases the result lists the items that were in the removed category. The last category of the business that holds items can not be removed.
 * @method WlModelRequest post() Edits a store category.  Changes the title, the description, the default flag and the sort of the items of a category, or the default flag and the sort of the system "Unassigned" category. Only the values that are sent change, the others are kept. The title and the description are those of the language of the user. Every value is checked before anything is saved.
 */
class CategoryElementModel extends WlModelAbstract
{
  /**
   * Keys of the classes and the events that were in the removed category. With a substitute category they are in
   * that category now, without it they are not in the removed category any more.
   *
   * @delete result
   * @var string[]
   */
  public $a_class = [];

  /**
   * Keys of the discount codes that were in the removed category. With a substitute category they are in that
   * category now, without it they are not in the removed category any more.
   *
   * @delete result
   * @var string[]
   */
  public $a_coupon = [];

  /**
   * The custom order of the items of the category, the first item first. Sent only together with
   * {@link CategoryElementModel::$id_sort} equal to {@link ShopCategorySortSid::CUSTOM}, and required then.
   *
   * Each element is the key of an item and the ID of its table, joined by a colon: `12345:776`. The tables are
   * `776` for a product, `977` for a discount code, `239` for a Purchase Option and `224` for a class or an event
   * . Every
   * item belongs to the business, an item is given once, and the list holds 256 items at most
   * . The items are not required to be in the category.
   *
   * `null` to keep the current sort of the items.
   *
   * @post post
   * @var string[]|null
   */
  public $a_order = null;

  /**
   * Keys of the Purchase Options that were in the removed category. With a substitute category they are in that
   * category now, without it they are not in the removed category any more.
   *
   * @delete result
   * @var string[]
   */
  public $a_promotion = [];

  /**
   * Keys of the products that were in the removed category. With a substitute category they are in that category
   * now, without it they are not in the removed category any more.
   *
   * @delete result
   * @var string[]
   */
  public $a_shop_product = [];

  /**
   * The direction of the sort of the items of the category.
   *
   * Required with every {@link CategoryElementModel::$id_sort} except the custom sort, where it may be sent or not and
   * is kept as sent. Sent only together with {@link CategoryElementModel::$id_sort}.
   *
   * `null` to keep the current sort of the items.
   *
   * @post post
   * @var int|null
   * @see SortOrderSid
   */
  public $id_order = null;

  /**
   * How the items of the category are sorted.
   *
   * The custom sort needs {@link CategoryElementModel::$a_order}, the other sorts need
   * {@link CategoryElementModel::$id_order}.
   *
   * `null` to keep the current sort of the items.
   *
   * @post post
   * @var int|null
   * @see ShopCategorySortSid
   */
  public $id_sort = null;

  /**
   * Whether the category is selected by default when a client opens the store.
   *
   * `null` to keep the current value.
   *
   * @post post
   * @var bool|null
   */
  public $is_default = null;

  /**
   * `true` to edit the system "Unassigned" category, the one that holds the items without a category. It has no key,
   * so {@link CategoryElementModel::$k_shop_category} is not sent then, and only its default flag and its sort may be
   * changed. `false` to edit the category of {@link CategoryElementModel::$k_shop_category}.
   *
   * @post get
   * @var bool
   */
  public $is_unassigned = false;

  /**
   * Key of the business that the category belongs to. 
   *
   * @delete get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the category to edit or to remove. The result of an edit repeats it. 
   *
   * `null` when the system "Unassigned" category is edited ({@link CategoryElementModel::$is_unassigned}).
   *
   * @delete get
   * @post get,result
   * @var string|null
   */
  public $k_shop_category = null;

  /**
   * Key of the category to move the items of the removed category to. An item that is in both categories stays in
   * this one. 
   *
   * `null` to move nothing: the items are then only taken out of the removed category.
   *
   * @delete get
   * @var string|null
   */
  public $k_shop_category_substitute = null;

  /**
   * New description of the category in the language of the user, 10240 characters at most. An empty string clears
   * the description.
   *
   * `null` to keep the current description.
   *
   * @post post
   * @var string|null
   */
  public $text_description = null;

  /**
   * New title of the category in the language of the user, 100 characters at most. Leading and trailing spaces are
   * removed, and the title may not be empty.
   *
   * `null` to keep the current title.
   *
   * @post post
   * @var string|null
   */
  public $text_title = null;
}

?>