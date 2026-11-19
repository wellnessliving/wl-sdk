<?php

namespace WellnessLiving\Wl\Catalog\CatalogList;

use WellnessLiving\Core\Drive\DriveTypeSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\Core\a\AFlagSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Catalog\PurchaseOptionViewSid;
use WellnessLiving\Wl\Coupon\Edit\ActivationSid;
use WellnessLiving\Wl\Coupon\Edit\DurationTypeSid;
use WellnessLiving\Wl\Promotion\Guest\Pass\GuestPassResetTypeSid;
use WellnessLiving\Wl\Purchase\Item\WlPurchaseItemSid;
use WellnessLiving\Wl\Service\ServiceSid;
use WellnessLiving\Wl\WlDurationTypeSid;
use WellnessLiving\Wl\WlProgramSid;
use WellnessLiving\Wl\WlSaleSid;

/**
 * Displays information about a certain item in the store.
 *
 * When using this endpoint, note that the terms "promotion" and "Purchase Option" refer to the same thing.
 *
 * @method WlModelRequest get() Retrieves an information about current sale item.  Used to render the detail view of a single store item (promotion, product, event, or coupon) in the client-facing catalog. Returns everything needed to display the item: price, taxes, images, description, booking restrictions, and available purchase options.
 * @method WlModelRequest post() Displays information about a certain item in the store.  Works exactly as {@link \Wl\Catalog\CatalogList\ElementApi::get()} method. This method is added so that batched item identifiers can be sent in the request body rather than as URL query parameters, avoiding URL length limits.
 */
class ElementModel extends WlModelAbstract
{
  /**
   * The age restriction configuration.
   *
   * Age restrictions for an item apply when they're configured for a specific item and the API is requested from the backend
   * or when age restriction are public. `null` if age restrictions are not set for the item.
   *
   * <dl>
   *   <dt>int `i_age_from`</dt>
   *   <dd>Minimum age for service (years part).</dd>
   * 
   *   <dt>int `i_age_from_month`</dt>
   *   <dd>Minimum age for service (months part).</dd>
   * 
   *   <dt>int `i_age_from_year`</dt>
   *   <dd>Minimum age for service (years part).</dd>
   * 
   *   <dt>int `i_age_to`</dt>
   *   <dd>Maximum age for service (years part).</dd>
   * 
   *   <dt>int `i_age_to_month`</dt>
   *   <dd>Maximum age for service (months part).</dd>
   * 
   *   <dt>int `i_age_to_year`</dt>
   *   <dd>Maximum age for service (years part).</dd>
   * 
   *   <dt>bool `is_age_public`</dt>
   *   <dd>
   *     Is service public even if user does not meet age requirements or not?
   * 
   * `true` - to show service to everyone.
   * `false` - to show service only to users who meet age requirements.
   *   </dd>
   * 
   *   <dt>bool `is_month_enabled`</dt>
   *   <dd>
   *     Whether months are enabled for age restrictions.
   * 
   * `true` - age restrictions can include number of months.
   * `false` - age restrictions can include only years.
   *   </dd>
   * </dl>
   * @get result
   * @post result
   * @var array|null
   */
  public $a_age_restriction;

  /**
   * Additional information specific for the item.
   *
   * The structure may be different depending on the item category.
   *
   * Consider the following examples:
   * * For a product, this contains inventory information.
   * * For a gift card, this contains possible amounts.
   * * For a session pass/membership/package, this contains information about start and stop dates.
   *
   * <dl>
   *   <dt>int[] `a_service_access`</dt>
   *   <dd>
   *     Access to services for a purchase option.
   * Keys are one of the {@link ServiceSid} constants, values are one of the {@link AFlagSid}
   * constants. Set only for relevant purchase option service category.
   * {@link AFlagSid::ON} access to some services.
   * {@link AFlagSid::OFF} no access to services. It can be set only for classes and events.
   * {@link AFlagSid::ALL} access to all services. It can be set only for classes and events.
   * For purchase options with appointments and assets service category status is always {@link AFlagSid::ON}.
   *   </dd>
   * 
   *   <dt>bool `is_renew_public`</dt>
   *   <dd>
   *     This applies only for promotions.
   * `true` - clients can set promotion auto-renew.
   * `false` - clients can't set promotion auto-renew.
   *   </dd>
   * 
   *   <dt>array[] `a_component`</dt>
   *   <dd>
   *     This applies only for coupons. Coupon components information. Each element will contain the following keys:
   *     <dl>
   *       <dt>int `id_program`</dt>
   *       <dd>Program ID. One of {@link WlProgramSid} ID's. Only applies to promotions.</dd>
   * 
   *       <dt>int `id_purchase_item`</dt>
   *       <dd>Purchase item ID. One of {@link WlPurchaseItemSid} ID's.</dd>
   * 
   *       <dt>int `id_sale`</dt>
   *       <dd>Sale ID. One of {@link WlSaleSid} ID's.</dd>
   * 
   *       <dt>string `k_id`</dt>
   *       <dd>The identifier of the item.</dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>The title of the item.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_staff`</dt>
   *   <dd>
   *     This applies to enrollment/event items. Staff list for class periods. Each element contains:
   *     <dl>
   *       <dt>string `k_staff`</dt>
   *       <dd>**DEPRECATED** Legacy staff key.
   * Use `uid_staff` instead.</dd>
   * 
   *       <dt>string `uid_staff`</dt>
   *       <dd>Staff user key. </dd>
   * 
   *       <dt>string `text_family`</dt>
   *       <dd>Staff last name.</dd>
   * 
   *       <dt>string `text_staff`</dt>
   *       <dd>Staff display name.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string|null `dl_expire`</dt>
   *   <dd>
   *     Expiration date, local date in MySQL format. Example: `2027-02-01`.
   * For a coupon: the expiration date of the coupon, `null` if the coupon has no expiration date.
   * For a purchase option: the fixed expiration date. Set only when the duration type is a fixed date
   * (`sid_duration_type` is `date`, see {@link WlDurationTypeSid::DATE}), `null` otherwise.
   *   </dd>
   * 
   *   <dt>string `dl_now`</dt>
   *   <dd>Current date, local date in MySQL format.</dd>
   * 
   *   <dt>string `dl_start`</dt>
   *   <dd>
   *     Date to activate the coupon on, local date in MySQL format.
   *   When `id_activation`=FIXED, this field contains a custom date to activate the coupon on, local date in MySQL format.
   *   </dd>
   * 
   *   <dt>int `i_duration`</dt>
   *   <dd>Number of periods the coupon is active. Type of a period is specified by `id_duration`.</dd>
   * 
   *   <dt>int `id_activation`</dt>
   *   <dd>Type of a coupon activation date specification. One of {@link ActivationSid} constants.</dd>
   * 
   *   <dt>int `id_duration`</dt>
   *   <dd>Duration of a period. A constant from {@link ADurationSid}.</dd>
   * 
   *   <dt>int `id_duration_type`</dt>
   *   <dd>A way to specify a duration. One of {@link DurationTypeSid} constants.</dd>
   * 
   *   <dt>bool `is_price_breakdown`</dt>
   *   <dd>Whether to display individual prices for each item in the package.</dd>
   * 
   *   <dt>bool `is_ticket`</dt>
   *   <dd>This applies to enrollment/event items.
   * `true` if the item is a ticketed event, `false` otherwise.</dd>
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
   * </dl>
   * @get result
   * @post result
   * @var array
   */
  public $a_data;

  /**
   * Information about the discount code:
   *
   * <dl>
   *   <dt>string `f_amount`</dt>
   *   <dd>The fixed amount of the discount.</dd>
   * 
   *   <dt>string `f_percent`</dt>
   *   <dd>The percentage amount of the discount.</dd>
   * 
   *   <dt>int `i_limit`</dt>
   *   <dd>Limitation.</dd>
   * 
   *   <dt>string `k_discount_code`</dt>
   *   <dd>The discount code key.</dd>
   * 
   *   <dt>string `s_discount_code`</dt>
   *   <dd>The discount code value.</dd>
   * </dl>
   * @get get
   * @post get
   * @var array
   */
  public $a_discount_code = [];

  /**
   * Information about promotion guest pass. Empty array if promotion does not have guest pass or
   * guest pass is not enabled.
   *
   * <dl>
   *   <dt>int|null `i_limit`</dt>
   *   <dd>Number of times guest pass can be used per period. `null` for unlimited guest pass.</dd>
   * 
   *   <dt>int|null `i_limit_daily`</dt>
   *   <dd>Number of times guest pass can be used per day. `null` for limited guest pass.</dd>
   * 
   *   <dt>int|null `i_period`</dt>
   *   <dd>Number of periods after which guest pass limits are reset. `null` for unlimited guest pass.</dd>
   * 
   *   <dt>int|null `id_period`</dt>
   *   <dd>
   *     Period type by which guest pass limits are reset. One of the {@link ADurationSid} constants. `null` for unlimited guest pass.
   *   </dd>
   * 
   *   <dt>int|null `id_reset_type`</dt>
   *   <dd>
   *     Type by which guest pass limits are reset. One of {@link GuestPassResetTypeSid} constants.
   *     `null` for unlimited guest pass.
   *   </dd>
   * 
   *   <dt>string `k_promotion_guest`</dt>
   *   <dd>Guest pass promotion key.</dd>
   * 
   *   <dt>string `text_limit`</dt>
   *   <dd>Formatted guest pass limits.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Guest pass promotion title.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array
   */
  public $a_guest_pass = [];

  /**
   * Image information:
   *
   * <dl>
   *   <dt>int `i_height`</dt>
   *   <dd>The height in pixels.</dd>
   * 
   *   <dt>int `i_width`</dt>
   *   <dd>The width in pixels.</dd>
   * 
   *   <dt>bool `is_empty`</dt>
   *   <dd>
   *     `true` - the item has no image (in this case, ignore the other keys of this array).
   * `false` - the item has an image.
   *   </dd>
   * 
   *   <dt>string `s_url`</dt>
   *   <dd>The image URL.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array
   * @deprecated This property is deprecated as it does not support multiple images.
   *  Use {@link ElementModel::$a_image_list} instead.
   */
  public $a_image;

  /**
   * List of images.
   *
   * Keys are index and each element has the same structure as {@link ElementModel::$a_image} field.
   *
   * <dl>
   *   <dt>int `i_height`</dt>
   *   <dd>The height in pixels.</dd>
   * 
   *   <dt>int `i_width`</dt>
   *   <dd>The width in pixels.</dd>
   * 
   *   <dt>bool `is_empty`</dt>
   *   <dd>
   *     `true` - the item has no image (in this case, ignore the other keys of this array).
   * `false` - the item has an image.
   *   </dd>
   * 
   *   <dt>string `s_url`</dt>
   *   <dd>The image URL.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array[]
   */
  public $a_image_list = [];

  /**
   * A list of installment plans. Each element has the following next keys:
   *
   * <dl>
   *   <dt>int `i_count`</dt>
   *   <dd>The number of payments.</dd>
   * 
   *   <dt>int `id_duration`</dt>
   *   <dd>The duration of a single period. One of the {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `i_period`</dt>
   *   <dd>The number of periods specified by `id_period` between individual payments.</dd>
   * 
   *   <dt>string `k_currency`</dt>
   *   <dd>The payment currency Key.</dd>
   * 
   *   <dt>string `k_pay_installment_template`</dt>
   *   <dd>
   *     The key of the installment plan template. 
   *   </dd>
   * 
   *   <dt>string `m_amount`</dt>
   *   <dd>The amount of the installment plan.</dd>
   * 
   *   <dt>string `s_duration`</dt>
   *   <dd>The title of the installment plan.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array[]
   */
  public $a_installment_template;

  /**
   * The list of information pertaining to the specified item.
   *
   * <dl>
   *   <dt>array `a_data`</dt>
   *   <dd>
   *     Contains additional data for the sale item. The same structure as {@link ElementModel::$a_data} has.
   *     <dl>
   *       <dt>int[] `a_service_access`</dt>
   *       <dd>
   *         Access to services for a purchase option.
   * Keys are one of the {@link ServiceSid} constants, values are one of the {@link AFlagSid}
   * constants. Set only for relevant purchase option service category.
   * {@link AFlagSid::ON} access to some services.
   * {@link AFlagSid::OFF} no access to services. It can be set only for classes and events.
   * {@link AFlagSid::ALL} access to all services. It can be set only for classes and events.
   * For purchase options with appointments and assets service category status is always {@link AFlagSid::ON}.
   *       </dd>
   * 
   *       <dt>bool `is_renew_public`</dt>
   *       <dd>
   *         This applies only for promotions.
   * `true` - clients can set promotion auto-renew.
   * `false` - clients can't set promotion auto-renew.
   *       </dd>
   * 
   *       <dt>array[] `a_component`</dt>
   *       <dd>
   *         This applies only for coupons. Coupon components information. Each element will contain the following keys:
   *         <dl>
   *           <dt>int `id_program`</dt>
   *           <dd>Program ID. One of {@link WlProgramSid} ID's. Only applies to promotions.</dd>
   * 
   *           <dt>int `id_purchase_item`</dt>
   *           <dd>Purchase item ID. One of {@link WlPurchaseItemSid} ID's.</dd>
   * 
   *           <dt>int `id_sale`</dt>
   *           <dd>Sale ID. One of {@link WlSaleSid} ID's.</dd>
   * 
   *           <dt>string `k_id`</dt>
   *           <dd>The identifier of the item.</dd>
   * 
   *           <dt>string `text_title`</dt>
   *           <dd>The title of the item.</dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>array[] `a_staff`</dt>
   *       <dd>
   *         This applies to enrollment/event items. Staff list for class periods. Each element contains:
   *         <dl>
   *           <dt>string `k_staff`</dt>
   *           <dd>**DEPRECATED** Legacy staff key.
   * Use `uid_staff` instead.</dd>
   * 
   *           <dt>string `uid_staff`</dt>
   *           <dd>Staff user key. </dd>
   * 
   *           <dt>string `text_family`</dt>
   *           <dd>Staff last name.</dd>
   * 
   *           <dt>string `text_staff`</dt>
   *           <dd>Staff display name.</dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>string|null `dl_expire`</dt>
   *       <dd>
   *         Expiration date, local date in MySQL format. Example: `2027-02-01`.
   * For a coupon: the expiration date of the coupon, `null` if the coupon has no expiration date.
   * For a purchase option: the fixed expiration date. Set only when the duration type is a fixed date
   * (`sid_duration_type` is `date`, see {@link WlDurationTypeSid::DATE}), `null` otherwise.
   *       </dd>
   * 
   *       <dt>string `dl_now`</dt>
   *       <dd>Current date, local date in MySQL format.</dd>
   * 
   *       <dt>string `dl_start`</dt>
   *       <dd>
   *         Date to activate the coupon on, local date in MySQL format.
   *   When `id_activation`=FIXED, this field contains a custom date to activate the coupon on, local date in MySQL format.
   *       </dd>
   * 
   *       <dt>int `i_duration`</dt>
   *       <dd>Number of periods the coupon is active. Type of a period is specified by `id_duration`.</dd>
   * 
   *       <dt>int `id_activation`</dt>
   *       <dd>Type of a coupon activation date specification. One of {@link ActivationSid} constants.</dd>
   * 
   *       <dt>int `id_duration`</dt>
   *       <dd>Duration of a period. A constant from {@link ADurationSid}.</dd>
   * 
   *       <dt>int `id_duration_type`</dt>
   *       <dd>A way to specify a duration. One of {@link DurationTypeSid} constants.</dd>
   * 
   *       <dt>bool `is_price_breakdown`</dt>
   *       <dd>Whether to display individual prices for each item in the package.</dd>
   * 
   *       <dt>bool `is_ticket`</dt>
   *       <dd>This applies to enrollment/event items.
   * `true` if the item is a ticketed event, `false` otherwise.</dd>
   * 
   *       <dt>array[] `a_tickets`</dt>
   *       <dd>
   *         List of ticket options available for booking the event. Empty if the item is not a
   * ticketed event. 
   * Each element contains the following keys:
   *         <dl>
   *           <dt>string `k_ticket_option`</dt>
   *           <dd>
   *             Globally unique identifier of the ticket option. 
   *           </dd>
   * 
   *           <dt>string `m_price`</dt>
   *           <dd>One ticket price.</dd>
   * 
   *           <dt>string `text_title`</dt>
   *           <dd>Ticket option name.</dd>
   *         </dl>
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array `a_guest_pass`</dt>
   *   <dd>
   *     Information about promotion guest pass. The same structure as {@link ElementModel::$a_guest_pass} has.
   *     <dl>
   *       <dt>int|null `i_limit`</dt>
   *       <dd>Number of times guest pass can be used per period. `null` for unlimited guest pass.</dd>
   * 
   *       <dt>int|null `i_limit_daily`</dt>
   *       <dd>Number of times guest pass can be used per day. `null` for limited guest pass.</dd>
   * 
   *       <dt>int|null `i_period`</dt>
   *       <dd>Number of periods after which guest pass limits are reset. `null` for unlimited guest pass.</dd>
   * 
   *       <dt>int|null `id_period`</dt>
   *       <dd>
   *         Period type by which guest pass limits are reset. One of the {@link ADurationSid} constants. `null` for unlimited guest pass.
   *       </dd>
   * 
   *       <dt>int|null `id_reset_type`</dt>
   *       <dd>
   *         Type by which guest pass limits are reset. One of {@link GuestPassResetTypeSid} constants.
   *     `null` for unlimited guest pass.
   *       </dd>
   * 
   *       <dt>string `k_promotion_guest`</dt>
   *       <dd>Guest pass promotion key.</dd>
   * 
   *       <dt>string `text_limit`</dt>
   *       <dd>Formatted guest pass limits.</dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>Guest pass promotion title.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array `a_image`</dt>
   *   <dd>
   *     Contains information about one image connected to a sale item.
   *     <dl>
   *       <dt>array `a_image`</dt>
   *       <dd>
   *         Information about the image.
   *         <dl>
   *           <dt>int `i_height`</dt>
   *           <dd>Height of the variant image.</dd>
   * 
   *           <dt>int `i_height_src`</dt>
   *           <dd>Height of the original image.</dd>
   * 
   *           <dt>int `i_rotate`</dt>
   *           <dd>Rotate.</dd>
   * 
   *           <dt>int `i_width`</dt>
   *           <dd>Width of the variant image.</dd>
   * 
   *           <dt>int `i_width_src`</dt>
   *           <dd>Width of the original image.</dd>
   * 
   *           <dt>int `id_type_src`</dt>
   *           <dd>Type ID of the image. Constant from {@link DriveTypeSid}.</dd>
   * 
   *           <dt>bool `is-resize`</dt>
   *           <dd>`true` if the variant differs from the original, `false` - otherwise.</dd>
   * 
   *           <dt>string `url-thumbnail`</dt>
   *           <dd>URL to download variant (thumbnail) file.</dd>
   * 
   *           <dt>string `url-view`</dt>
   *           <dd>URL to download original file.</dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>int `i_height`</dt>
   *       <dd>Height of the variant image.</dd>
   * 
   *       <dt>int `i_width`</dt>
   *       <dd>Width of the variant image.</dd>
   * 
   *       <dt>bool `is_empty`</dt>
   *       <dd>`true` if the image file does not exist, `false` - otherwise.</dd>
   * 
   *       <dt>string `s_url`</dt>
   *       <dd>Link to the variant file.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_purchase_error`</dt>
   *   <dd>
   *     Purchase errors for this item. The same structure as {@link ElementModel::$a_purchase_error} has.
   *     <dl>
   *       <dt>string `text_code`</dt>
   *       <dd>A machine-readable error code identifying the restriction type.</dd>
   * 
   *       <dt>string `text_field`</dt>
   *       <dd>The field associated with the error. Empty string if not applicable.</dd>
   * 
   *       <dt>string `text_message`</dt>
   *       <dd>A human-readable error message describing the restriction.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_tax`</dt>
   *   <dd>Tax amounts keyed by tax key. The same structure as {@link ElementModel::$a_tax} has.</dd>
   * 
   *   <dt>int `id_purchase_option_view`</dt>
   *   <dd>The Purchase Option view type. One of the {@link PurchaseOptionViewSid} constants.</dd>
   * 
   *   <dt>string `m_discount_code`</dt>
   *   <dd>The discount code amount.</dd>
   * 
   *   <dt>string `m_discount_login`</dt>
   *   <dd>The discount amount for the client type.</dd>
   * 
   *   <dt>string `s_comment`</dt>
   *   <dd>Additional information about the sale item. For example, information about 'introductory offer'.</dd>
   * 
   *   <dt>string `s_price`</dt>
   *   <dd>The price of the sale item in a human-readable format.</dd>
   * 
   *   <dt>string `s_sale`</dt>
   *   <dd>The category title of the sale item.</dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>The title of the sale item.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array[]
   */
  public $a_item;

  /**
   * A list of purchase errors that would prevent this item from being purchased by the current user.
   *
   * Each element represents a server-side validation error. Empty if there are no purchase restrictions
   * or if the request is unauthenticated. Each element has the following structure:
   *
   * <dl>
   *   <dt>string `text_code`</dt>
   *   <dd>A machine-readable error code identifying the restriction type.</dd>
   * 
   *   <dt>string `text_field`</dt>
   *   <dd>The field associated with the error. Empty string if not applicable.</dd>
   * 
   *   <dt>string `text_message`</dt>
   *   <dd>A human-readable error message describing the restriction.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array[]
   */
  public $a_purchase_error = [];

  /**
   * The list of items grouped by sale categories on the store page.
   * Keys refer to sale IDs from {@link WlSaleSid}, and values refer to data to identify an item:
   *
   * <dl>
   *   <dt>int `id_sale`</dt>
   *   <dd>The item category ID. One of the {@link WlSaleSid} constants.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>The primary key of item.</dd>
   * 
   *   <dt>string `k_shop_product_option`</dt>
   *   <dd>
   *     The product option key or `0` for any other cases. 
   *   </dd>
   * </dl>
   * @get get
   * @post get
   * @var array[]
   */
  public $a_sale_id_group = [];

  /**
   * A list of the item's taxes.
   * Keys are tax keys, and values are tax amounts.
   *
   * @get result
   * @post result
   * @var string[]
   */
  public $a_tax;

  /**
   * The client prorate date.
   *
   * This will be `null` in cases where the client prorate date hasn't passed.
   *
   * @get get
   * @post get
   * @var string|null
   */
  public $dl_client_prorate = null;

  /**
   * The price of the sale item.
   *
   * @get result
   * @post result
   * @var string|null
   */
  public $f_price;

  /**
   * The price of the sale item, including tax.
   *
   * @get result
   * @post result
   * @var string|null
   */
  public $f_price_include;

  /**
   * The retail price of the product. This will be empty if this isn't a product.
   *
   * @get result
   * @post result
   * @var string
   */
  public $f_price_retail_product = '';

  /**
   * Full price of event. This will be empty if this isn't an event.
   *
   * @get result
   * @post result
   * @var string
   */
  public $f_price_total_enrollment = '';

  /**
   * The tax amount.
   *
   * @get result
   * @post result
   * @var string|null
   */
  public $f_tax;

  /**
   * The sale item description.
   *
   * @get result
   * @post result
   * @var string|null
   */
  public $html_description;

  /**
   * Special instructions for the sale item.
   *
   * @get result
   * @post result
   * @var string|null
   */
  public $html_special;

  /**
   * The image height in pixels. Specify this value if you need the image to be returned in a specific size.
   * The returned image will have default thumbnail size if this value isn't specified.
   *
   * @get get
   * @post get
   * @var int
   */
  public $i_image_height = 0;

  /**
   * The image width in pixels. Specify this value if you need the image to be returned in a specific size.
   * The returned image will have default thumbnail size if this value isn't specified.
   *
   * @get get
   * @post get
   * @var int
   */
  public $i_image_width = 0;

  /**
   * The promotion image height in pixels. Specify this value if you need the image to be returned in a specific size.
   * The returned image will have default thumbnail size if this value isn't specified.
   *
   * @get get
   * @post get
   * @var int
   */
  public $i_promotion_image_height = 0;

  /**
   * The promotion image width in pixels. Specify this value if you need the image to be returned in a specific size.
   * The returned image will have default thumbnail size if this value isn't specified.
   *
   * @get get
   * @post get
   * @var int
   */
  public $i_promotion_image_width = 0;

  /**
   * The purchase item category ID.
   * One of the {@link WlPurchaseItemSid} constants.
   *
   * @get result
   * @post result
   * @var int
   */
  public $id_purchase_item;

  /**
   * The ID of the item view category. One of the {@link PurchaseOptionViewSid} constants.
   *
   * @get result
   * @post result
   * @var int
   */
  public $id_purchase_option_view;

  /**
   * The ID of item category.
   * One of the {@link WlSaleSid} constants.
   *
   * @get get,result
   * @post get,result
   * @var int
   */
  public $id_sale = 0;

  /**
   * Determines whether the API is called in the backend mode.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_backend = false;

  /**
   * If `true`, the item requires a contract. Otherwise, this will be `false`.
   *
   * @get result
   * @post result
   * @var bool
   */
  public $is_contract;

  /**
   * The business key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '0';

  /**
   * The item key.
   *
   * @get get,result
   * @post get,result
   * @var string
   */
  public $k_id = 0;

  /**
   * The location key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_location = '0';

  /**
   * The product option key.
   *
   * This will be `null` if not set yet.
   *
   * @get get,result
   * @post get,result
   * @var string|null
   */
  public $k_shop_product_option = '';

  /**
   * The discount amount for a discount code.
   *
   * @get result
   * @post result
   * @var string
   */
  public $m_discount_code;

  /**
   * The discount amount for a user's type.
   *
   * @get result
   * @post result
   * @var string
   */
  public $m_discount_login;

  /**
   * The price on the price tag.
   *
   * @get result
   * @post result
   * @var string
   */
  public $m_price;

  /**
   * The price, including taxes.
   *
   * @get result
   * @post result
   * @var string
   */
  public $m_price_include;

  /**
   * The tax amount.
   *
   * @get result
   * @post result
   * @var string
   */
  public $m_tax;

  /**
   * Additional comment(s).
   * For example, information about 'introductory offer'.
   *
   * @get result
   * @post result
   * @var string
   */
  public $s_comment;

  /**
   * The price of the sale item in a human-readable format.
   *
   * @get result
   * @post result
   * @var string|null
   */
  public $s_price;

  /**
   * The category title of the sale item.
   *
   * @get result
   * @post result
   * @var string|null
   */
  public $s_sale;

  /**
   * The sale item title.
   *
   * @get result
   * @post result
   * @var string|null
   */
  public $s_title;

  /**
   * A list of goods to get information for. Every element must contain the next keys:
   * 
   * Note that this must be serialized via JSON.
   *
   * If this field is specified, don't specify any of the following fields:
   * * {@link ElementModel::$id_sale}
   * * {@link ElementModel::$k_id}
   * * {@link ElementModel::$k_shop_product_option}
   *
   * This will be `null` to get information for only one item.
   *
   * <dl>
   *   <dt>int `id_sale`</dt>
   *   <dd>The ID of the item category. One of the {@link WlSaleSid} constants.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>The item key.</dd>
   * 
   *   <dt>string `k_shop_product_option`</dt>
   *   <dd>The product option key. This will be `0` if the item isn't a product.</dd>
   * </dl>
   * @get get
   * @var string|null
   */
  public $text_item = null;

  /**
   * A list of goods to get information for.
   * Same as {@link ElementModel::$text_item}, but for POST requests. Note that this must be serialized via JSON.
   *
   * This will be `null` to get information for only one item.
   *
   * @post post
   * @var string|null
   */
  public $text_item_post = null;

  /**
   * The price on the price tag, with the currency sign.
   *
   * @get result
   * @post result
   * @var string
   */
  public $text_price;

  /**
   * The title of the item category.
   *
   * @get result
   * @post result
   * @var string
   */
  public $text_sale;

  /**
   * The item title.
   *
   * @get result
   * @post result
   * @var string
   */
  public $text_title;

  /**
   * The UID of a customer (user) for whom the purchase is made. This is used in the backend to calculate discounts.
   *
   * @get get
   * @post get
   * @var string
   */
  public $uid_customer = '';

  /**
   * A detailed description.
   *
   * @get result
   * @post result
   * @var string|null
   * @deprecated Use `html_description`.
   */
  public $xml_description;

  /**
   * Special instructions.
   *
   * @get result
   * @post result
   * @var string|null
   * @deprecated Use `html_special`.
   */
  public $xml_special;
}

?>