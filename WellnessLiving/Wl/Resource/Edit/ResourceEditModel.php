<?php

namespace WellnessLiving\Wl\Resource\Edit;

use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Business\Policy\BusinessPolicyWaitListPromotionEnum;
use WellnessLiving\Wl\Resource\Image\ImageIconSid;
use WellnessLiving\Wl\Resource\Image\ImageShapeSid;
use WellnessLiving\Wl\Resource\Image\ImageSid;
use WellnessLiving\Wl\RsVisitActionSid;
use WellnessLiving\Wl\Schedule\Page\WlVisitNoteSid;
use WellnessLiving\Wl\Service\AgeRestrictionStatusSid;
use WellnessLiving\Wl\Service\Edit\PromotionAvailableModeSid;
use WellnessLiving\Wl\Service\ServicePriceSid;
use WellnessLiving\Wl\Service\ServiceRequireSid;

/**
 * Reads, creates, edits and removes a bookable asset with all its settings: the location, the quantity, the prices of
 * the booking and the booking policies.
 *
 * The same settings as the page of the back office that edits an asset, with the same checks and the same effects.
 *
 * @method WlModelRequest delete() Removes the asset.  The asset is removed with every record of it: its bookings, its working hours, its records in the purchase options, the discount codes and the bundles. An asset used by an active service, by a class session that is not over, or reserved for a session that is not over, is not removed; nor is an asset bought in a purchase. Returns the count of the records of each kind that were removed with the asset.
 * @method WlModelRequest get() Returns the settings of the asset.  For a new asset (`k_resource` is `'0'`) returns the settings that a new asset of the category `k_resource_type` starts with, with the booking policies of the business.
 * @method WlModelRequest post() Creates or edits the asset.  Saves the sent settings over the saved ones (over the settings of a new asset when `k_resource` is `'0'`), with the checks and the effects of the page of the back office that edits an asset. While the booking is off, the prices, the purchase rule, the deposit, the taxes and the booking interval are kept and checked as they are. Returns the key of the saved asset.
 */
class ResourceEditModel extends WlModelAbstract
{
  /**
   * Count of the records of the removed asset that were removed with it.
   *
   * Each count is the count of the records that existed right before the removal: 
   *
   * <dl>
   *   <dt>int `i_bundle`</dt>
   *   <dd>Records of the asset in the bundles of services.</dd>
   * 
   *   <dt>int `i_busy`</dt>
   *   <dd>Records of the use of the asset by bookings.</dd>
   * 
   *   <dt>int `i_class_tab`</dt>
   *   <dd>Records of the asset in the Book Now tabs.</dd>
   * 
   *   <dt>int `i_discount_code`</dt>
   *   <dd>Records of the asset in the discount codes.</dd>
   * 
   *   <dt>int `i_drop_in`</dt>
   *   <dd>Records of the asset in the drop-in purchases.</dd>
   * 
   *   <dt>int `i_makeup_policy`</dt>
   *   <dd>Records of the asset in the make-up policy of the business.</dd>
   * 
   *   <dt>int `i_promotion`</dt>
   *   <dd>Records of the asset in the purchase options.</dd>
   * 
   *   <dt>int `i_session_pass`</dt>
   *   <dd>Session passes of the asset.</dd>
   * 
   *   <dt>int `i_shop_product`</dt>
   *   <dd>Records of the QUICK buy products of the asset.</dd>
   * 
   *   <dt>int `i_work_period`</dt>
   *   <dd>Records of the working hours of the asset.</dd>
   * </dl>
   * @delete result
   * @var array
   */
  public $a_delete = [];

  /**
   * Settings of the asset.
   *
   * For an asset of an off-site venue category
   *  it returns only `i_quantity`, `is_active`, `k_city`,
   * `k_location`, `s_description`, `s_title`, `text_address`, `text_guide` and `text_postal`; the keys in brackets
   * are absent then.
   *
   * {@link \Wl\Resource\Edit\ResourceEditApi::post()} takes any part of the settings: a key that is not sent keeps its saved value,
   * or the value of a new asset. A `null` value takes the default value of the setting. An asset of an off-site
   * venue category takes only its own settings.
   *
   * While the booking is off (`is_book` is `false`), the prices, the purchase rule, the deposit, the taxes and the
   * booking interval are kept as they are; the other settings of the booking are cleared, as on the page.
   *
   * The settings: 
   *
   * <dl>
   *   <dt>string[] `a_class_tab`</dt>
   *   <dd>
   *     Keys of the Book Now tabs of the assets in which the asset is shown. `'0'` is the default tab of the assets
   * of the business. 
   *   </dd>
   * 
   *   <dt>array[] `a_member_group_book_window`</dt>
   *   <dd>
   *     Booking windows of the member groups, while `is_member_group_book_window` is set. The keys are the keys of
   * the member groups ; each value:
   *     <dl>
   *       <dt>int `i_book_future`</dt>
   *       <dd>Clients of the group may book at most this time before the start of a session.</dd>
   * 
   *       <dt>int `id_book_future`</dt>
   *       <dd>Unit of `i_book_future`. One of {@link ADurationSid} constants.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array[] `a_period`</dt>
   *   <dd>
   *     Booking durations and their prices. The keys are the durations in minutes; each value:
   *     <dl>
   *       <dt>int `id_price`</dt>
   *       <dd>Kind of the price. One of {@link ServicePriceSid} constants.</dd>
   * 
   *       <dt>string `m_price`</dt>
   *       <dd>Price of the duration. `0.00` for a free duration.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_search_tag`</dt>
   *   <dd>Keys of the search tags of the asset. </dd>
   * 
   *   <dt>string[] `a_shop_product`</dt>
   *   <dd>
   *     Keys of the QUICK buy products of the asset, while `is_quick_buy` is set.
   * 
   *   </dd>
   * 
   *   <dt>array[] `a_tag`</dt>
   *   <dd>
   *     Revenue categories of the asset, while the booking is on. The keys are the keys of the categories
   * ; each value:
   *     <dl>
   *       <dt>bool `is_primary`</dt>
   *       <dd>`true` if the category is the primary one, `false` otherwise.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_tax`</dt>
   *   <dd>
   *     Keys of the taxes of the booking, while `is_tax_enable` is set.
   * 
   *   </dd>
   * 
   *   <dt>string `f_deposit`</dt>
   *   <dd>
   *     Deposit of the booking, while `id_service_require` is {@link ServiceRequireSid::ADVANCE}. A percent of
   * the price while `is_deposit_percent` is set, an amount otherwise.
   *   </dd>
   * 
   *   <dt>bool `hide_application`</dt>
   *   <dd>
   *     `true` if the asset is hidden in the mobile application, `false` otherwise. Changed by an administrator
   * only.
   *   </dd>
   * 
   *   <dt>int|null `i_age_from_month`</dt>
   *   <dd>Months of the minimum age of a client. `null` if not set.</dd>
   * 
   *   <dt>int|null `i_age_from_year`</dt>
   *   <dd>Years of the minimum age of a client. `null` if not set.</dd>
   * 
   *   <dt>int|null `i_age_to_month`</dt>
   *   <dd>Months of the maximum age of a client. `null` if not set.</dd>
   * 
   *   <dt>int|null `i_age_to_year`</dt>
   *   <dd>Years of the maximum age of a client. `null` if not set.</dd>
   * 
   *   <dt>int `i_angle`</dt>
   *   <dd>
   *     Rotation of the shape in degrees, from 0 to 359, while `id_image` is {@link ImageSid::SHAPE}.
   *   </dd>
   * 
   *   <dt>int `i_book_before`</dt>
   *   <dd>Clients must book at least this time before the start of a session.</dd>
   * 
   *   <dt>int `i_book_future`</dt>
   *   <dd>Clients may book at most this time before the start of a session.</dd>
   * 
   *   <dt>int `i_book_open`</dt>
   *   <dd>Minutes after the start of a session in which a client may check in.</dd>
   * 
   *   <dt>int `i_book_quick`</dt>
   *   <dd>Look ahead window of the staff.</dd>
   * 
   *   <dt>int `i_book_quick_app`</dt>
   *   <dd>Look ahead window of the clients.</dd>
   * 
   *   <dt>int `i_cancel`</dt>
   *   <dd>Clients must cancel at least this time before a session to avoid a penalty.</dd>
   * 
   *   <dt>int `i_grace_period`</dt>
   *   <dd>Time after a booking in which a client may cancel it without a penalty.</dd>
   * 
   *   <dt>int `i_interval`</dt>
   *   <dd>Booking interval in minutes. `0` for the custom interval of `i_interval_hour` and `i_interval_minute`.</dd>
   * 
   *   <dt>int `i_interval_hour`</dt>
   *   <dd>Hours of the custom booking interval.</dd>
   * 
   *   <dt>int `i_interval_minute`</dt>
   *   <dd>Minutes of the custom booking interval.</dd>
   * 
   *   <dt>int `i_padding_after_hour`</dt>
   *   <dd>Hours of the time the asset is blocked after each booking, while `is_padding` is set.</dd>
   * 
   *   <dt>int `i_padding_after_minute`</dt>
   *   <dd>Minutes of the time the asset is blocked after each booking, while `is_padding` is set.</dd>
   * 
   *   <dt>int `i_padding_before_hour`</dt>
   *   <dd>Hours of the time the asset is blocked before each booking, while `is_padding` is set.</dd>
   * 
   *   <dt>int `i_padding_before_minute`</dt>
   *   <dd>Minutes of the time the asset is blocked before each booking, while `is_padding` is set.</dd>
   * 
   *   <dt>int `i_promote`</dt>
   *   <dd>Time before a session when a client is moved from the wait list to the active list.</dd>
   * 
   *   <dt>int `i_promote_fastest_response`</dt>
   *   <dd>Time before a session in which the clients of the wait list are notified.</dd>
   * 
   *   <dt>int `i_promote_require_confirm`</dt>
   *   <dd>Time in which a client must confirm the move from the wait list to the active list.</dd>
   * 
   *   <dt>int `i_quantity`</dt>
   *   <dd>Count of the units of the asset, from 1 to 1024.</dd>
   * 
   *   <dt>int `i_service_virtual_auto_start`</dt>
   *   <dd>Minutes before a virtual session when it starts automatically.</dd>
   * 
   *   <dt>int `i_visit`</dt>
   *   <dd>Count of the visits of a purchase option that a booking takes, while `is_visit_multiple` is set.</dd>
   * 
   *   <dt>int `i_wait_list_limit`</dt>
   *   <dd>The maximum count of the clients in the wait list, while `is_wait_list_limit` is set.</dd>
   * 
   *   <dt>int|null `id_age_restrict`</dt>
   *   <dd>Kind of the age restriction. One of {@link AgeRestrictionStatusSid} constants. `null` if not set.</dd>
   * 
   *   <dt>int `id_book_before`</dt>
   *   <dd>Unit of `i_book_before`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_book_future`</dt>
   *   <dd>Unit of `i_book_future`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_book_quick`</dt>
   *   <dd>Unit of `i_book_quick`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_book_quick_app`</dt>
   *   <dd>Unit of `i_book_quick_app`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_cancel`</dt>
   *   <dd>Unit of `i_cancel`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_grace_period`</dt>
   *   <dd>Unit of `i_grace_period`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_image`</dt>
   *   <dd>Kind of the image of the asset. One of {@link ImageSid} constants.</dd>
   * 
   *   <dt>int `id_image_icon`</dt>
   *   <dd>
   *     Icon of the asset, while `id_image` is {@link ImageSid::ICON}. One of {@link ImageIconSid} constants.
   *   </dd>
   * 
   *   <dt>int `id_image_shape`</dt>
   *   <dd>
   *     Shape of the asset, while `id_image` is {@link ImageSid::SHAPE}. One of {@link ImageShapeSid} constants.
   *   </dd>
   * 
   *   <dt>int `id_note`</dt>
   *   <dd>Kind of the notes of the visits. One of {@link WlVisitNoteSid} constants. `0` if not set.</dd>
   * 
   *   <dt>int `id_promote`</dt>
   *   <dd>Unit of `i_promote`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_promote_fastest_response`</dt>
   *   <dd>Unit of `i_promote_fastest_response`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_promote_require_confirm`</dt>
   *   <dd>Unit of `i_promote_require_confirm`. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>int `id_promotion_mode`</dt>
   *   <dd>Which purchase options are offered. One of {@link PromotionAvailableModeSid} constants.</dd>
   * 
   *   <dt>int `id_service_require`</dt>
   *   <dd>What a client must pay to book. One of {@link ServiceRequireSid} constants.</dd>
   * 
   *   <dt>int `id_visit_action`</dt>
   *   <dd>Status given to a booking by default. One of {@link RsVisitActionSid} constants.</dd>
   * 
   *   <dt>int `id_wait_list_promotion`</dt>
   *   <dd>
   *     How the clients of the wait list are promoted. One of {@link BusinessPolicyWaitListPromotionEnum} cases.
   *   </dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>`true` if the asset is active, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_age_public`</dt>
   *   <dd>`true` if the age restriction is shown to the clients, `false` otherwise.</dd>
   * 
   *   <dt>bool|null `is_age_restrict`</dt>
   *   <dd>`true` if the age restriction is on, `false` otherwise. `null` for a new asset.</dd>
   * 
   *   <dt>bool `is_apply_already_scheduled`</dt>
   *   <dd>
   *     `true` to apply the cancellation policy to the bookings that exist already, `false` otherwise. Not saved:
   *
   *   </dd>
   * 
   *   <dt>bool `is_attend_auto`</dt>
   *   <dd>`true` if the clients are checked in automatically, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_attend_free`</dt>
   *   <dd>`true` if an unpaid client may check in, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_attend_self`</dt>
   *   <dd>`true` if the clients may check in themselves, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_attend_self_reception`</dt>
   *   <dd>`true` if the clients may check in through the attendance web application, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_auto_charge_promotion`</dt>
   *   <dd>`true` if a client promoted from the wait list is charged automatically, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_birthday_update_require`</dt>
   *   <dd>
   *     `true` to make the birthday of a client required while the age restriction is on, `false` otherwise. Not
   *
   *   </dd>
   * 
   *   <dt>bool `is_book`</dt>
   *   <dd>`true` if the asset may be booked apart from the services, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_book_client`</dt>
   *   <dd>`true` if the clients may book the asset themselves, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_book_for_guest`</dt>
   *   <dd>`true` if the clients may book the asset for a guest, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_book_open`</dt>
   *   <dd>`true` if a client may check in to a session in progress, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_client_notification`</dt>
   *   <dd>`true` if the clients get the reminders of their bookings, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_config`</dt>
   *   <dd>`true` if the asset has booking policies of its own, `false` if it takes those of the business.</dd>
   * 
   *   <dt>bool `is_deposit_percent`</dt>
   *   <dd>`true` if `f_deposit` is a percent of the price, `false` if it is an amount.</dd>
   * 
   *   <dt>bool `is_enable_client_cancel`</dt>
   *   <dd>`true` if the clients may cancel their bookings, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_enable_grace_period`</dt>
   *   <dd>`true` if `i_grace_period` is on, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_member_group_book_window`</dt>
   *   <dd>`true` if `a_member_group_book_window` is on, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_padding`</dt>
   *   <dd>`true` if the asset is blocked before and after each booking, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_prevent_booking`</dt>
   *   <dd>`true` if a client with a negative balance may not book, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_promote_waive_penalty`</dt>
   *   <dd>
   *     `true` if a client promoted from the wait list after the late cancellation period started gets no penalty,
   * `false` otherwise.
   *   </dd>
   * 
   *   <dt>bool `is_quick_buy`</dt>
   *   <dd>`true` if the asset offers QUICK buy products, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_reconcile_auto`</dt>
   *   <dd>`true` if the unpaid visits are reconciled at the check-in, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_request_free`</dt>
   *   <dd>`true` if a requested booking is paid after the staff approves it, `false` if before.</dd>
   * 
   *   <dt>bool `is_select`</dt>
   *   <dd>`true` if a client selects the unit of the asset on the layout, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_self_reception`</dt>
   *   <dd>`true` if the clients may check in through the self check-in kiosk, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_service_virtual_auto_start`</dt>
   *   <dd>`true` if a virtual session starts automatically, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_single_buy`</dt>
   *   <dd>`true` if a single session may be bought, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_single_default`</dt>
   *   <dd>`true` if a single session is the default purchase option, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_staff_confirm`</dt>
   *   <dd>`true` if the staff must approve a booking, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_staff_notification`</dt>
   *   <dd>`true` if the staff get the reminders of the bookings, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_tax_enable`</dt>
   *   <dd>`true` if `a_tax` is on, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_visit_multiple`</dt>
   *   <dd>`true` if a booking takes `i_visit` visits of a purchase option, `false` if one visit.</dd>
   * 
   *   <dt>bool `is_wait`</dt>
   *   <dd>`true` if the wait list is on, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_wait_list_limit`</dt>
   *   <dd>`true` if `i_wait_list_limit` is on, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_wait_list_unpaid`</dt>
   *   <dd>`true` if a client of the wait list does not pay, `false` otherwise.</dd>
   * 
   *   <dt>string `k_city`</dt>
   *   <dd>City of an off-site venue. `'0'` if not set. </dd>
   * 
   *   <dt>string|null `k_class_tab`</dt>
   *   <dd>
   *     Key of the Book Now tab of the asset, while the booking is on. `null` if not set.
   * 
   *   </dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>
   *     Key of the location of the asset. The only location of the business when it has one.
   * 
   *   </dd>
   * 
   *   <dt>string|null `k_promotion_default`</dt>
   *   <dd>
   *     Key of the default purchase option. `null` if not set.
   * 
   *   </dd>
   * 
   *   <dt>string `s_color`</dt>
   *   <dd>Colors of the background and of the border in the calendar, separated by a space.</dd>
   * 
   *   <dt>string `s_color_custom`</dt>
   *   <dd>
   *     Color of the background in the calendar, used when `s_color` is empty. Not saved:
   *
   *   </dd>
   * 
   *   <dt>string `s_description`</dt>
   *   <dd>Description of the asset.</dd>
   * 
   *   <dt>string `s_select_prompt`</dt>
   *   <dd>Prompt of the selection of a unit, while `is_select` is set. 256 characters at most.</dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>Title of the asset. From 1 to 256 characters.</dd>
   * 
   *   <dt>string `text_address`</dt>
   *   <dd>Address of an off-site venue. 1024 characters at most.</dd>
   * 
   *   <dt>string `text_guide`</dt>
   *   <dd>Second line of the address of an off-site venue. 1024 characters at most.</dd>
   * 
   *   <dt>string `text_postal`</dt>
   *   <dd>Postal code of an off-site venue. 32 characters at most.</dd>
   * </dl>
   * @get result
   * @post post
   * @var array
   */
  public $a_resource = [];

  /**
   * Key of the business of the asset. 
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the asset. `'0'` for a new asset. 
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_resource = '0';

  /**
   * Key of the saved asset. The key of the new asset when an asset is created.
   *
   * @post result
   * @var string
   */
  public $k_resource_save = '';

  /**
   * Key of the category of a new asset. Not used for a saved asset.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_resource_type = '0';
}

?>