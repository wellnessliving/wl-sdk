<?php

namespace WellnessLiving\Wl\Catalog\CatalogList;

use WellnessLiving\Core\Sid\SortOrderSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Shop\Category\ShopCategorySortSid;
use WellnessLiving\Wl\WlSaleSid;

/**
 * Displays information about store items.
 *
 * @method WlModelRequest get() Retrieves a list of all sale items.  Used to render the full client-facing store catalog for a business. Returns all purchasable items - promotions, products, events, and coupons - merged across the business's categories. The separate de-duplicated list and category list support both the flat and category-tabbed views.  With `is_visitor` and without `uid`, the events are the ones a visitor who is not signed in gets.  In the paged mode, when `i_last` is set or `a_item` is not empty, the items are read from a list cached for 10 minutes, filtered and sorted by `a_filter`, and one page of them is returned with the categories of the sidebar; or the items of `a_item` are looked up.  POST does the same with `a_filter_post` and `a_item_post`, sent in the body of the request.
 * @method WlModelRequest post() Retrieves a list of all sale items, with the filter and the items to look up sent in the body of the request.  Works exactly as {@link \Wl\Catalog\CatalogList\ListApi::get()} method. This method exists so that the filter and the sort of the paged mode ({@link \Wl\Catalog\CatalogList\ListApi::$a_filter_post}) and the items to look up ({@link \Wl\Catalog\CatalogList\ListApi::$a_item_post}) can be sent in the body of the request instead of the URL, which avoids the limit of the length of the URL. They replace {@link \Wl\Catalog\CatalogList\ListApi::$a_filter} and {@link \Wl\Catalog\CatalogList\ListApi::$a_item}, which are not read from a POST request; the other inputs stay in the URL.
 */
class ListModel extends WlModelAbstract
{
  /**
   * Arguments from direct purchase link, which can give additional access to products, which are available
   * only by such link.
   *
   * <dl>
   *   <dt>int `id_sale`</dt>
   *   <dd>Type of the item from {@link WlSaleSid}.</dd>
   * 
   *   <dt>bool `is_product`</dt>
   *   <dd>
   *     `true` if `k_id` value is product key, `false` if `k_id` value is product option key.
   *      Optional. Default value is `false`.
   *   </dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>Key of item.</dd>
   * </dl>
   * @get get
   * @post get
   * @var array
   */
  public $a_direct_link = [];

  /**
   * Filter and sort of the paged mode. Read only when {@link ListModel::$i_last} is set or {@link ListModel::$a_item}
   * is not empty. Every key is optional: 
   *
   * <dl>
   *   <dt>int[] `a_sale_id`</dt>
   *   <dd>
   *     Sale types to show. One of {@link WlSaleSid} constants each. Empty to show all the types.
   * The catalog is considered empty when this filter leaves nothing, see {@link ListModel::$is_catalog_empty}.
   *   </dd>
   * 
   *   <dt>array[] `a_schema`</dt>
   *   <dd>
   *     The categories and the items a widget is configured to show. Empty to show everything. An item is shown
   * when one of its categories is listed here with `is_all` set, or with the item in its `a_item`. The
   * sidebar of {@link ListModel::$a_shop_category} lists only these categories. Each element has the following
   * keys:
   *     <dl>
   *       <dt>array[] `a_item`</dt>
   *       <dd>
   *         The items of the category to show. Each element has the following keys:
   *         <dl>
   *           <dt>int `id_sale`</dt>
   *           <dd>
   *             Sale type of the item. One of {@link WlSaleSid} constants. Any type of a purchase option matches
   * any other type of a purchase option.
   *           </dd>
   * 
   *           <dt>string `k_id`</dt>
   *           <dd>Key of the item, as `k_id` of {@link ListModel::$a_product}.</dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>bool `is_all`</dt>
   *       <dd>`true` to show all the items of the category, `false` to show only the items of `a_item`.</dd>
   * 
   *       <dt>string `k_shop_category`</dt>
   *       <dd>
   *         Key of the category. `0` for the items without a category. An element whose key is not a category of
   * the business (a category of another business, or a deleted one) is skipped. A schema that has no
   * element left acts as an empty one.
   * 
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array `a_settings`</dt>
   *   <dd>
   *     The items a widget is configured to show, by their types. When at least one of the keys below is set,
   * an item is shown only when the key of its type is set and holds its `k_id`; a type whose key is not set
   * or is empty is not shown at all. The keys:
   *     <dl>
   *       <dt>string[] `a_coupon`</dt>
   *       <dd>Keys of the gift cards to show, as `k_id` of {@link ListModel::$a_product}.</dd>
   * 
   *       <dt>string[] `a_event`</dt>
   *       <dd>Keys of the events to show, as `k_id` of {@link ListModel::$a_product}.</dd>
   * 
   *       <dt>string[] `a_product`</dt>
   *       <dd>Keys of the products to show, as `k_id` of {@link ListModel::$a_product}.</dd>
   * 
   *       <dt>string[] `a_promotion`</dt>
   *       <dd>Keys of the purchase options to show, as `k_id` of {@link ListModel::$a_product}.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_shop_category`</dt>
   *   <dd>
   *     Categories to show the items of. `0` for the items without a category. Empty to not filter by category.
   * A key that is not a category of the business (a category of another business, or a deleted one) is
   * skipped, and a list that has no key left acts as an empty one. Not used when `is_category_default` is
   * `true`.
   * 
   *   </dd>
   * 
   *   <dt>int `id_order`</dt>
   *   <dd>
   *     Sort order. One of {@link SortOrderSid} constants. Empty for the default order of the sort: ascending for
   * the name and the price, descending for the date. Not used by the custom sort.
   *   </dd>
   * 
   *   <dt>int `id_sort`</dt>
   *   <dd>
   *     Sort of the items. One of {@link ShopCategorySortSid} constants. Empty for the custom sort, the order of
   * the catalog. Equal items are ordered by `k_id`, then by `id_sale`.
   *   </dd>
   * 
   *   <dt>bool `is_application_hide`</dt>
   *   <dd>`true` to leave out the items hidden from the application, `false` to show them.</dd>
   * 
   *   <dt>bool `is_category_default`</dt>
   *   <dd>
   *     `true` to show only the items of the default categories of the sidebar, or all the items when the
   * sidebar has no default category. `false` to use `a_shop_category`.
   *   </dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>
   *     Location to show the items of. Empty to show the items of all the locations.
   * 
   *   </dd>
   * 
   *   <dt>string `text_search`</dt>
   *   <dd>Text to search in the titles of the items. Empty to not search.</dd>
   * </dl>
   * @get get
   * @var array
   */
  public $a_filter = [];

  /**
   * Filter and sort of the paged mode for a POST request: the same keys with the same meaning as
   * {@link ListModel::$a_filter}, sent in the body of the request instead of the URL, so that a long filter is not
   * limited by the length of the URL.
   *
   * <dl>
   *   <dt>int[] `a_sale_id`</dt>
   *   <dd>
   *     Sale types to show. One of {@link WlSaleSid} constants each. Empty to show all the types.
   * The catalog is considered empty when this filter leaves nothing, see {@link ListModel::$is_catalog_empty}.
   *   </dd>
   * 
   *   <dt>array[] `a_schema`</dt>
   *   <dd>
   *     The categories and the items a widget is configured to show. Empty to show everything. An item is shown
   * when one of its categories is listed here with `is_all` set, or with the item in its `a_item`. The
   * sidebar of {@link ListModel::$a_shop_category} lists only these categories. Each element has the following
   * keys:
   *     <dl>
   *       <dt>array[] `a_item`</dt>
   *       <dd>
   *         The items of the category to show. Each element has the following keys:
   *         <dl>
   *           <dt>int `id_sale`</dt>
   *           <dd>
   *             Sale type of the item. One of {@link WlSaleSid} constants. Any type of a purchase option matches
   * any other type of a purchase option.
   *           </dd>
   * 
   *           <dt>string `k_id`</dt>
   *           <dd>Key of the item, as `k_id` of {@link ListModel::$a_product}.</dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>bool `is_all`</dt>
   *       <dd>`true` to show all the items of the category, `false` to show only the items of `a_item`.</dd>
   * 
   *       <dt>string `k_shop_category`</dt>
   *       <dd>
   *         Key of the category. `0` for the items without a category. An element whose key is not a category of
   * the business (a category of another business, or a deleted one) is skipped. A schema that has no
   * element left acts as an empty one.
   * 
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array `a_settings`</dt>
   *   <dd>
   *     The items a widget is configured to show, by their types. When at least one of the keys below is set,
   * an item is shown only when the key of its type is set and holds its `k_id`; a type whose key is not set
   * or is empty is not shown at all. The keys:
   *     <dl>
   *       <dt>string[] `a_coupon`</dt>
   *       <dd>Keys of the gift cards to show, as `k_id` of {@link ListModel::$a_product}.</dd>
   * 
   *       <dt>string[] `a_event`</dt>
   *       <dd>Keys of the events to show, as `k_id` of {@link ListModel::$a_product}.</dd>
   * 
   *       <dt>string[] `a_product`</dt>
   *       <dd>Keys of the products to show, as `k_id` of {@link ListModel::$a_product}.</dd>
   * 
   *       <dt>string[] `a_promotion`</dt>
   *       <dd>Keys of the purchase options to show, as `k_id` of {@link ListModel::$a_product}.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_shop_category`</dt>
   *   <dd>
   *     Categories to show the items of. `0` for the items without a category. Empty to not filter by category.
   * A key that is not a category of the business (a category of another business, or a deleted one) is
   * skipped, and a list that has no key left acts as an empty one. Not used when `is_category_default` is
   * `true`.
   * 
   *   </dd>
   * 
   *   <dt>int `id_order`</dt>
   *   <dd>
   *     Sort order. One of {@link SortOrderSid} constants. Empty for the default order of the sort: ascending for
   * the name and the price, descending for the date. Not used by the custom sort.
   *   </dd>
   * 
   *   <dt>int `id_sort`</dt>
   *   <dd>
   *     Sort of the items. One of {@link ShopCategorySortSid} constants. Empty for the custom sort, the order of
   * the catalog. Equal items are ordered by `k_id`, then by `id_sale`.
   *   </dd>
   * 
   *   <dt>bool `is_application_hide`</dt>
   *   <dd>`true` to leave out the items hidden from the application, `false` to show them.</dd>
   * 
   *   <dt>bool `is_category_default`</dt>
   *   <dd>
   *     `true` to show only the items of the default categories of the sidebar, or all the items when the
   * sidebar has no default category. `false` to use `a_shop_category`.
   *   </dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>
   *     Location to show the items of. Empty to show the items of all the locations.
   * 
   *   </dd>
   * 
   *   <dt>string `text_search`</dt>
   *   <dd>Text to search in the titles of the items. Empty to not search.</dd>
   * </dl>
   * @post post
   * @var array
   */
  public $a_filter_post = [];

  /**
   * Items to look up by their keys. When not empty, {@link ListModel::$a_product} holds the found items in the order
   * of this list, without paging, search, category filter and sort. Items that are not found are left out.
   *
   * Each element has the following keys: 
   *
   * <dl>
   *   <dt>int `id_sale`</dt>
   *   <dd>Sale type of the item. One of {@link WlSaleSid} constants. Not needed for a product option.</dd>
   * 
   *   <dt>bool `is_promotion`</dt>
   *   <dd>`true` to find a purchase option by `k_id` whatever its sale type is, `false` otherwise.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>
   *     Key of the item, as `k_id` of {@link ListModel::$a_product}. Not needed for a product option.
   *   </dd>
   * 
   *   <dt>string `k_shop_product_option`</dt>
   *   <dd>
   *     Key of a product option. When set, the product of this option is found, and the other keys are not used.
   * 
   *   </dd>
   * </dl>
   * @get get
   * @var array[]
   */
  public $a_item = [];

  /**
   * Items to look up by their keys, for a POST request: the same elements with the same meaning as
   * {@link ListModel::$a_item}, sent in the body of the request instead of the URL, so that a long list is not
   * limited by the length of the URL.
   *
   * <dl>
   *   <dt>int `id_sale`</dt>
   *   <dd>Sale type of the item. One of {@link WlSaleSid} constants. Not needed for a product option.</dd>
   * 
   *   <dt>bool `is_promotion`</dt>
   *   <dd>`true` to find a purchase option by `k_id` whatever its sale type is, `false` otherwise.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>
   *     Key of the item, as `k_id` of {@link ListModel::$a_product}. Not needed for a product option.
   *   </dd>
   * 
   *   <dt>string `k_shop_product_option`</dt>
   *   <dd>
   *     Key of a product option. When set, the product of this option is found, and the other keys are not used.
   * 
   *   </dd>
   * </dl>
   * @post post
   * @var array[]
   */
  public $a_item_post = [];

  /**
   * The list of all sale items (de-duplicated). In the paged mode, only the items of the page or the found
   * items, see {@link ListModel::$i_last} and {@link ListModel::$a_item}. Each element has the following keys: 
   *
   * <dl>
   *   <dt>string[] `a_location`</dt>
   *   <dd>
   *     The list of location keys where the sale item is available.
   * 
   *   </dd>
   * 
   *   <dt>string[] `a_shop_category`</dt>
   *   <dd>Shop category keys the item belongs to.
   * </dd>
   * 
   *   <dt>array `a_ticket_inventory`</dt>
   *   <dd>
   *     How many tickets can be sold for the event and how many of those are still available. Empty if the
   * item is not a ticketed event. 
   * Returned for items with `id_sale` equal to {@link WlSaleSid::ENROLLMENT} only.
   *     <dl>
   *       <dt>int `i_capacity`</dt>
   *       <dd>Total number of tickets that can be sold for the event.</dd>
   * 
   *       <dt>int `i_order_limit`</dt>
   *       <dd>Maximum number of tickets that can be ordered in one purchase. `0` if there is no limit.</dd>
   * 
   *       <dt>int `i_remain`</dt>
   *       <dd>Number of tickets still available to sell. `0` if the event is sold out.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_tickets`</dt>
   *   <dd>
   *     List of ticket options available for booking the event. Empty if the item is not a
   * ticketed event. 
   * Each element contains the following keys:
   *     <dl>
   *       <dt>string `k_ticket_option`</dt>
   *       <dd>
   *         Globally unique identifier of the ticket option. 
   *       </dd>
   * 
   *       <dt>string `m_price`</dt>
   *       <dd>One ticket price.</dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>Ticket option name.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `dtu_create`</dt>
   *   <dd>UTC creation date of the item in MySQL format.</dd>
   * 
   *   <dt>string `f_price`</dt>
   *   <dd>The item price.</dd>
   * 
   *   <dt>bool `hide_application`</dt>
   *   <dd>`true` if the item should be hidden from the application, `false` otherwise.</dd>
   * 
   *   <dt>int `id_sale`</dt>
   *   <dd>The sale category ID. One of the {@link WlSaleSid} constants.</dd>
   * 
   *   <dt>bool `is_direct`</dt>
   *   <dd>`true` if the item was accessed via a direct purchase link, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_introductory`</dt>
   *   <dd>`true` if the item is an introductory offer, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_ticket`</dt>
   *   <dd>
   *     `true` if the item is a ticketed event, `false` otherwise.
   * Returned for items with `id_sale` equal to {@link WlSaleSid::ENROLLMENT} only.
   *   </dd>
   * 
   *   <dt>bool `is_ticket_guest_allowed`</dt>
   *   <dd>
   *     `true` if a client can buy tickets without creating an account. `false` if the item is not a
   * ticketed event.
   * Returned for items with `id_sale` equal to {@link WlSaleSid::ENROLLMENT} only.
   *   </dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>The item key.</dd>
   * 
   *   <dt>string `k_shop_category`</dt>
   *   <dd>
   *     The primary shop category key for this item entry.
   * 
   *   </dd>
   * 
   *   <dt>string `s_key`</dt>
   *   <dd>The unique string key identifying the item (product key combined with its DB SID).</dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>The item title.</dd>
   * 
   *   <dt>string `url_catalog`</dt>
   *   <dd>Direct URL to the catalog view page for this item.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array[]
   */
  public $a_product = [];

  /**
   * The list of products to show with duplicates.
   *
   * Products have their own order within every shop category, and they can be related to several categories.
   * As a design decision, products are sorted in the backend using duplicates for every category.
   * Empty in the paged mode, see {@link ListModel::$i_last} and {@link ListModel::$a_item}.
   *
   * <dl>
   *   <dt>string[] `a_location`</dt>
   *   <dd>
   *     The list of location keys where the sale item is available.
   * 
   *   </dd>
   * 
   *   <dt>string[] `a_shop_category`</dt>
   *   <dd>Shop category keys the item belongs to.
   * </dd>
   * 
   *   <dt>array `a_ticket_inventory`</dt>
   *   <dd>
   *     How many tickets can be sold for the event and how many of those are still available. Empty if the
   * item is not a ticketed event. 
   * Returned for items with `id_sale` equal to {@link WlSaleSid::ENROLLMENT} only.
   *     <dl>
   *       <dt>int `i_capacity`</dt>
   *       <dd>Total number of tickets that can be sold for the event.</dd>
   * 
   *       <dt>int `i_order_limit`</dt>
   *       <dd>Maximum number of tickets that can be ordered in one purchase. `0` if there is no limit.</dd>
   * 
   *       <dt>int `i_remain`</dt>
   *       <dd>Number of tickets still available to sell. `0` if the event is sold out.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_tickets`</dt>
   *   <dd>
   *     List of ticket options available for booking the event. Empty if the item is not a
   * ticketed event. 
   * Each element contains the following keys:
   *     <dl>
   *       <dt>string `k_ticket_option`</dt>
   *       <dd>
   *         Globally unique identifier of the ticket option. 
   *       </dd>
   * 
   *       <dt>string `m_price`</dt>
   *       <dd>One ticket price.</dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>Ticket option name.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `dtu_create`</dt>
   *   <dd>UTC creation date of the item in MySQL format.</dd>
   * 
   *   <dt>string `f_price`</dt>
   *   <dd>The item price.</dd>
   * 
   *   <dt>bool `hide_application`</dt>
   *   <dd>`true` if the item should be hidden from the application, `false` otherwise.</dd>
   * 
   *   <dt>int `id_sale`</dt>
   *   <dd>The sale category ID. One of the {@link WlSaleSid} constants.</dd>
   * 
   *   <dt>bool `is_direct`</dt>
   *   <dd>`true` if the item was accessed via a direct purchase link, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_introductory`</dt>
   *   <dd>`true` if the item is an introductory offer, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_ticket`</dt>
   *   <dd>
   *     `true` if the item is a ticketed event, `false` otherwise.
   * Returned for items with `id_sale` equal to {@link WlSaleSid::ENROLLMENT} only.
   *   </dd>
   * 
   *   <dt>bool `is_ticket_guest_allowed`</dt>
   *   <dd>
   *     `true` if a client can buy tickets without creating an account. `false` if the item is not a
   * ticketed event.
   * Returned for items with `id_sale` equal to {@link WlSaleSid::ENROLLMENT} only.
   *   </dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>The item key.</dd>
   * 
   *   <dt>string `k_shop_category`</dt>
   *   <dd>
   *     The primary shop category key for this item entry.
   * 
   *   </dd>
   * 
   *   <dt>string `s_key`</dt>
   *   <dd>The unique string key identifying the item (product key combined with its DB SID).</dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>The item title.</dd>
   * 
   *   <dt>string `url_catalog`</dt>
   *   <dd>Direct URL to the catalog view page for this item.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array
   */
  public $a_product_duplicate;

  /**
   * Categories of the sidebar of the paged mode, sorted by their order. Only the categories that have items
   * after the filters `a_sale_id`, `a_schema`, `a_settings`, `is_application_hide` and `k_location` of
   * {@link ListModel::$a_filter}, with the category `0` when there are items without a category. Returned only
   * when {@link ListModel::$i_last} is `0`, empty otherwise.
   *
   * Each element has the following keys: 
   *
   * <dl>
   *   <dt>int `i_order`</dt>
   *   <dd>Order of the category in the sidebar.</dd>
   * 
   *   <dt>bool `is_default`</dt>
   *   <dd>`true` if the category is selected by default, `false` otherwise.</dd>
   * 
   *   <dt>string `k_shop_category`</dt>
   *   <dd>
   *     Key of the category. `0` for the system category of the items without a category.
   * 
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the category.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array[]
   */
  public $a_shop_category = [];

  /**
   * Offset of the page: the number of the items shown before it. `0` for the first page.
   *
   * `null` to return all the items at once in {@link ListModel::$a_product} and {@link ListModel::$a_product_duplicate},
   * unless {@link ListModel::$a_item} is not empty. When set, {@link ListModel::$a_product} holds one page of the
   * items, filtered and sorted by {@link ListModel::$a_filter}.
   *
   * @get get
   * @post get
   * @var int|null
   */
  public $i_last = null;

  /**
   * Number of the items in a page of the paged mode. See {@link ListModel::$i_last}.
   *
   * @get get
   * @post get
   * @var int
   */
  public $i_limit = 20;

  /**
   * Whether the catalog of the paged mode has no items at all.
   *
   * `true` if no item is left after the filters `a_sale_id`, `a_schema`, `a_settings` and `is_application_hide`
   * of {@link ListModel::$a_filter}, `false` otherwise. The category, the search and `k_location` of the filter
   * do not change it. Always `false` when the paged mode is not used.
   *
   * @get result
   * @post result
   * @var bool
   */
  public $is_catalog_empty = false;

  /**
   * `true` to consider the requirement to have a credit card for booking
   * (this requirement can be set in business settings)
   * `false` to ignore it.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_credit_card_check = true;

  /**
   * Whether there are more items after the page of the paged mode.
   *
   * `true` if more items follow the page, `false` if the page is the last one, if the items were looked up by
   * {@link ListModel::$a_item} or if the paged mode is not used.
   *
   * @get result
   * @post result
   * @var bool
   */
  public $is_load_more = false;

  /**
   * Whether to return the events as the store shows them to a visitor who is not signed in.
   *
   * `true` to not check the events against the signed-in user: the card on file, the booking rules, the flag of
   * the location and the restrictions are checked as for a visitor. Used only when {@link ListModel::$uid} is
   * empty; a given {@link ListModel::$uid} is still used.
   * `false` to check the events against {@link ListModel::$uid}, or against the signed-in user when
   * {@link ListModel::$uid} is empty.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_visitor = false;

  /**
   * The business key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '0';

  /**
   * The key of a location. If `0`, all products in the business are retrieved.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_location = '0';

  /**
   * The key of user.
   *
   * @get get
   * @post get
   * @var string
   */
  public $uid = '0';
}

?>