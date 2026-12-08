<?php

namespace WellnessLiving\Wl\Shop\Product\Edit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsShopProductUnitSid;
use WellnessLiving\Wl\Shop\Product\PurchaseRestrictionSid;

/**
 * Reads, creates, edits and deletes a product of the store of a business.
 *
 * @method WlModelRequest delete() Deletes a product.  Deletes a product of the business that was never sold, together with its options and its links to packages, gift cards, discount codes, add-ons, QUICK buy, forms, automations and bulk billing batches. Returns the removed links in the field `a_delete_link`. The delete cannot be undone.
 * @method WlModelRequest get() Returns a product.  Returns the product in the field `a_product`, or the values of a new product when no product key is sent. The stock is returned for the locations that the user may edit.
 * @method WlModelRequest post() Creates or edits a product.  Creates a new product of the business when no product key is sent, and edits the product otherwise. An edit changes only the keys of `a_product` that are sent and keeps the stored values of the others. The checks are the ones of the page of a product. Returns the key of the saved product in the field `k_shop_product_save`, and the packages from which a switched off product was removed in the field `a_package_remove`.
 */
class ProductEditModel extends WlModelAbstract
{
  /**
   * The links of the deleted product that were removed together with it. A kind of links that the product did not
   * have is absent: 
   *
   * <dl>
   *   <dt>array[] `a_addon`</dt>
   *   <dd>
   *     The appointment types that offered the product as an add-on. Each element:
   *     <dl>
   *       <dt>string `k_service`</dt>
   *       <dd>The key of the appointment type. </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the appointment type, in the language of the request.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_appointment`</dt>
   *   <dd>
   *     The booked appointments that held the product as an add-on. Each element:
   *     <dl>
   *       <dt>string `dtu_date`</dt>
   *       <dd>The date and time of the appointment, in UTC.</dd>
   * 
   *       <dt>string `k_appointment`</dt>
   *       <dd>The key of the appointment. </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_automation`</dt>
   *   <dd>
   *     The automations that used the product. Each element:
   *     <dl>
   *       <dt>string `k_automation`</dt>
   *       <dd>
   *         The key of the automation. 
   *       </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the automation.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_class`</dt>
   *   <dd>
   *     The classes that offered the product for a QUICK buy. Each element:
   *     <dl>
   *       <dt>string `k_class`</dt>
   *       <dd>The key of the class. </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the class, in the language of the request.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_coupon`</dt>
   *   <dd>
   *     The gift cards that included the product. Each element:
   *     <dl>
   *       <dt>string `k_coupon`</dt>
   *       <dd>The key of the gift card. </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the gift card, in the language of the request.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_discount_code`</dt>
   *   <dd>
   *     The discount codes that applied to the product. Each element:
   *     <dl>
   *       <dt>string `k_discount_code`</dt>
   *       <dd>The key of the discount code. </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the discount code, in the language of the request.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_package`</dt>
   *   <dd>
   *     The packages that included the product. Each element:
   *     <dl>
   *       <dt>string `k_promotion`</dt>
   *       <dd>The key of the package. </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the package, in the language of the request.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_purchase_batch`</dt>
   *   <dd>
   *     The bulk billing batches that included the product. Each element:
   *     <dl>
   *       <dt>string `k_purchase_batch`</dt>
   *       <dd>
   *         The key of the bulk billing batch. 
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_quiz`</dt>
   *   <dd>
   *     The forms that were required for the product. Each element:
   *     <dl>
   *       <dt>string `k_quiz`</dt>
   *       <dd>The key of the form. </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the form, in the language of the request.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_resource`</dt>
   *   <dd>
   *     The assets that offered the product for a QUICK buy. Each element:
   *     <dl>
   *       <dt>string `k_resource`</dt>
   *       <dd>The key of the asset. </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the asset, in the language of the request.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_service`</dt>
   *   <dd>
   *     The appointment types that offered the product for a QUICK buy. Each element:
   *     <dl>
   *       <dt>string `k_service`</dt>
   *       <dd>The key of the appointment type. </dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the appointment type, in the language of the request.</dd>
   *     </dl>
   *   </dd>
   * </dl>
   * @delete result
   * @var array
   */
  public $a_delete_link = [];

  /**
   * The packages from which the product was removed because the save switched it off. Empty when the product is
   * new, stays active or no package included it. Each element: 
   *
   * <dl>
   *   <dt>string `k_promotion`</dt>
   *   <dd>The key of the package. </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The title of the package, in the language of the request.</dd>
   * </dl>
   * @post result
   * @var array[]
   */
  public $a_package_remove = [];

  /**
   * The product.
   *
   * {@link \Wl\Shop\Product\Edit\ProductEditApi::post()} takes the same keys, and every
   * key may be left out: a key that is not sent keeps the stored value of an edited product, and takes the value
   * So the result of {@link \Wl\Shop\Product\Edit\ProductEditApi::get()} may
   * be sent back with the changed keys only. A value that the user may not change is refused only when it differs
   * from the stored one. 
   *
   * <dl>
   *   <dt>string[] `a_group_only`</dt>
   *   <dd>
   *     The keys of the member groups whose clients may buy the product when `id_restriction` is
   * {@link PurchaseRestrictionSid::TYPE}.
   * 
   *   </dd>
   * 
   *   <dt>array[] `a_option`</dt>
   *   <dd>
   *     The options of the product, in the order of `i_order`. A product of one option has one. A sent list is the
   * full list of the options: a saved option that is left out is removed, and an option without
   * `k_shop_product_option` is created. Each element:
   *     <dl>
   *       <dt>array[] `a_addon`</dt>
   *       <dd>
   *         The appointment types that offer the option as an add-on. Not sent: the stored add-ons of the option
   * stay. Each element:
   *         <dl>
   *           <dt>int `i_duration`</dt>
   *           <dd>The time that the add-on adds to the appointment, in minutes, from 0 to 779.</dd>
   * 
   *           <dt>bool `is_active`</dt>
   *           <dd>Whether the add-on is offered. Not sent: `true`.</dd>
   * 
   *           <dt>string `k_service`</dt>
   *           <dd>The key of the appointment type. </dd>
   * 
   *           <dt>string `m_amount`</dt>
   *           <dd>The price that the add-on adds to the appointment, not negative.</dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>array[] `a_inventory`</dt>
   *       <dd>
   *         The stock of the option at the locations that the user may edit. The stock at other locations is not
   * returned and stays as it is. Each element:
   *         <dl>
   *           <dt>int `i_current`</dt>
   *           <dd>The number of items in stock. May be negative.</dd>
   * 
   *           <dt>int `i_reorder`</dt>
   *           <dd>The number of items in stock at which the option is to be reordered.</dd>
   * 
   *           <dt>string `k_location`</dt>
   *           <dd>
   *             The key of the location. `0` for the stock of a product that does not track the stock.
   * 
   *           </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>string `f_price`</dt>
   *       <dd>The price.</dd>
   * 
   *       <dt>string `f_price_discount`</dt>
   *       <dd>The discount price. Used only when `is_discount` is set.</dd>
   * 
   *       <dt>string `f_weight`</dt>
   *       <dd>The weight, in the unit of `id_unit`. Saved only for a product that is shipped.</dd>
   * 
   *       <dt>string `f_wholesale`</dt>
   *       <dd>The cost.</dd>
   * 
   *       <dt>int `i_order`</dt>
   *       <dd>The position of the option among the options. Not sent for a new option: its place in the list.</dd>
   * 
   *       <dt>int `id_unit`</dt>
   *       <dd>
   *         The unit of the weight. One of the {@link RsShopProductUnitSid} constants. Saved only for a product
   * that is shipped.
   *       </dd>
   * 
   *       <dt>bool `is_discount`</dt>
   *       <dd>Whether the option is sold at the discount price. Only a product of one option has a discount.</dd>
   * 
   *       <dt>string `k_shop_product_option`</dt>
   *       <dd>
   *         The key of the option. An empty string for an option that is not saved yet.
   * 
   *       </dd>
   * 
   *       <dt>string `s_title`</dt>
   *       <dd>The title of the option, in the language of the request. Required for a product of several options.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_quick_buy_class`</dt>
   *   <dd>
   *     The keys of the classes that offer the product for a QUICK buy. 
   *   </dd>
   * 
   *   <dt>string[] `a_quick_buy_service`</dt>
   *   <dd>
   *     The keys of the appointment types that offer the product for a QUICK buy.
   * 
   *   </dd>
   * 
   *   <dt>string[] `a_shop_category`</dt>
   *   <dd>
   *     The keys of the categories of the store of the product. 
   *   </dd>
   * 
   *   <dt>array[] `a_staff_rate`</dt>
   *   <dd>
   *     The commissions of the active staff members for the sales of the product. Each element:
   *     <dl>
   *       <dt>string `k_staff_pay`</dt>
   *       <dd>The key of the pay rate. </dd>
   * 
   *       <dt>string `uid_staff`</dt>
   *       <dd>The key of the user of the staff member. </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_tag`</dt>
   *   <dd>
   *     The revenue categories of the product. Each element:
   *     <dl>
   *       <dt>bool `is_primary`</dt>
   *       <dd>Whether the category is the primary one.</dd>
   * 
   *       <dt>string `k_tag`</dt>
   *       <dd>The key of the revenue category. </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_tax`</dt>
   *   <dd>
   *     The keys of the taxes of the product. A new product has the taxes of the business that have a rate when the
   * business charges taxes on products. 
   *   </dd>
   * 
   *   <dt>string[] `a_type_only`</dt>
   *   <dd>
   *     The keys of the client types whose clients may buy the product when `id_restriction` is
   * {@link PurchaseRestrictionSid::TYPE}. 
   *   </dd>
   * 
   *   <dt>bool `hide_application`</dt>
   *   <dd>Whether the product is hidden in the application. Only an administrator may change it.</dd>
   * 
   *   <dt>int `id_restriction`</dt>
   *   <dd>Who may buy the product. One of the {@link PurchaseRestrictionSid} constants.</dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>Whether the product is active. A product that is switched off is removed from all the packages.</dd>
   * 
   *   <dt>bool `is_component`</dt>
   *   <dd>Whether the product may be a component of a package only.</dd>
   * 
   *   <dt>bool `is_inventory`</dt>
   *   <dd>Whether the stock of the product is tracked.</dd>
   * 
   *   <dt>bool `is_multiple`</dt>
   *   <dd>Whether the product has several options.</dd>
   * 
   *   <dt>bool `is_online_sell`</dt>
   *   <dd>Whether the product is sold online.</dd>
   * 
   *   <dt>bool `is_quick_buy`</dt>
   *   <dd>Whether the product is offered for a QUICK buy.</dd>
   * 
   *   <dt>bool `is_ship`</dt>
   *   <dd>Whether the product is shipped.</dd>
   * 
   *   <dt>bool `is_track`</dt>
   *   <dd>
   *     Whether the purchased quantity of the product is shown on the profile of a client. May be changed only when
   * the business shows the purchased quantity of products.
   *   </dd>
   * 
   *   <dt>string `k_shop_supplier`</dt>
   *   <dd>
   *     The key of the supplier of the product. An empty string for none.
   * 
   *   </dd>
   * 
   *   <dt>string `s_barcode`</dt>
   *   <dd>The barcode, unique in the business, at most 15 characters.</dd>
   * 
   *   <dt>string `s_description`</dt>
   *   <dd>The description, in the language of the request. Only staff who may create products may change it.</dd>
   * 
   *   <dt>string `s_manufacture`</dt>
   *   <dd>The manufacturer, at most 255 bytes.</dd>
   * 
   *   <dt>string `s_sku`</dt>
   *   <dd>The SKU, at most 255 bytes.</dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>
   *     The title, in the language of the request, from 3 to 100 characters. Only staff who may create products may
   * change it.
   *   </dd>
   * </dl>
   * @get result
   * @post post
   * @var array
   */
  public $a_product = [];

  /**
   * The key of the business of the product.
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the product.
   *
   * `null` for {@link \Wl\Shop\Product\Edit\ProductEditApi::get()} returns the values of a new product, and for
   *
   * @delete get
   * @get get
   * @post get
   * @var string|null
   */
  public $k_shop_product = null;

  /**
   * The key of the saved product: the key of the new product when a product is created.
   *
   * @post result
   * @var string
   */
  public $k_shop_product_save = '';
}

?>