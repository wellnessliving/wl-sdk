<?php

namespace WellnessLiving\Wl\Profile\PurchaseList;

use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Login\Promotion\Attendance\RestrictionCalculateSid;
use WellnessLiving\Wl\Purchase\Item\WlPurchaseItemSid;
use WellnessLiving\Wl\WlActivationSid;
use WellnessLiving\Wl\WlCommissionTypeSid;
use WellnessLiving\Wl\WlDurationTypeSid;
use WellnessLiving\Wl\WlPrivilegeSid;
use WellnessLiving\Wl\WlProgramTypeSid;
use WellnessLiving\Wl\WlSaleSid;

/**
 * Gets the details of a specified purchase.
 *
 * This endpoint may require different IDs to be specified for different types of purchases. The IDs required for a
 * specific item will be the same IDs returned from the {@link PurchaseListModel} endpoint.
 *
 * @method WlModelRequest get() Retrieves information about 1 purchase item.  Loads the full details of a single purchase item for display on the client profile, including pricing, discounts, taxes, refunds, and current status. The item can be identified by purchase item key, redemption code, or login promotion key.
 */
class PurchaseListElementModel extends WlModelAbstract
{
  /**
   * A list of components. This won't be empty if this purchase element is a package or a coupon.
   * In the case of a package, every element has keys:
   *
   * <dl>
   *   <dt>string `k_enrollment_book`</dt>
   *   <dd>The booking enrollment key.</dd>
   * 
   *   <dt>string `k_login_product`</dt>
   *   <dd>The key referencing the product a user purchased.</dd>
   * 
   *   <dt>string `k_login_promotion`</dt>
   *   <dd>The key of a user's Purchase Option.</dd>
   * 
   *   <dt>string `k_session_pass`</dt>
   *   <dd>The key of a user's session pass.</dd>
   * </dl>
   * 
   * <dl>
   *   <dt>int `id_purchase_item`</dt>
   *   <dd>Purchase item type. One of {@link WlPurchaseItemSid} constants.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>ID of the item. Will be different for different {@link WlPurchaseItemSid} constants.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the coupon component.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_component = [];

  /**
   * An array containing information about the image of the purchased item. Every element has the following keys:
   * 
   * `null` in a case when the item has no logo.
   *
   * <dl>
   *   <dt>int `i_height`</dt>
   *   <dd>The height of the image.</dd>
   * 
   *   <dt>int `i_width`</dt>
   *   <dd>The width of the image.</dd>
   * 
   *   <dt>bool `is_empty`</dt>
   *   <dd>If `true`, then the purchased item doesn't have an image. If `false`, then the item has an image.</dd>
   * </dl>
   * @get result
   * @var array|null
   */
  public $a_logo;

  /**
   * This field is used only for promotions. It contains restrictions that will apply to bookings made with
   * this promotion. Every element has the following keys:
   * This will be an empty array for other purchased items.
   *
   * <dl>
   *   <dt>int `i_limit`</dt>
   *   <dd>The number of sessions that may be booked during this period.</dd>
   * 
   *   <dt>int `i_remain`</dt>
   *   <dd>The number of sessions that remain available.</dd>
   * 
   *   <dt>string `text_date`</dt>
   *   <dd>The name of the period type.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_restrict;

  /**
   * The detailed calculation log of the visit limits of the purchase option: the same numbers as the "Detailed
   * calculation log" of the passes and memberships of the client profile. The log is computed as of today's date in
   * the time zone of the purchase option. There is one element for every visit limit of the purchase option, and
   * every element has the following keys: 
   *
   * This is an empty array if the item is not a purchase option, if the purchase option has no visit limit, or if
   * the current user is not a staff member of {@link PurchaseListElementModel::$k_business} with the privilege to view
   * the purchases of the clients ({@link WlPrivilegeSid::PURCHASE_VIEW}) and access to the profile of the client there.
   * So it is empty as well if {@link PurchaseListElementModel::$k_business} is not given or is not the business of the
   * purchase.
   *
   * <dl>
   *   <dt>array[] `a_list`</dt>
   *   <dd>
   *     The periods of the visit limit. Every element has the following keys:
   *     <dl>
   *       <dt>string `dl_end`</dt>
   *       <dd>The last day of the period, a local date in MySQL format, for example `2026-12-31`.</dd>
   * 
   *       <dt>string `dl_start`</dt>
   *       <dd>The first day of the period, a local date in MySQL format, for example `2026-12-01`.</dd>
   * 
   *       <dt>int `i_add`</dt>
   *       <dd>The number of visits added for the period according to the number of its active days.</dd>
   * 
   *       <dt>int `i_day_active`</dt>
   *       <dd>The number of active days of the period: the days of the period that are not on hold.</dd>
   * 
   *       <dt>int `i_day_total`</dt>
   *       <dd>The total number of days of the period.</dd>
   * 
   *       <dt>int `i_rollup`</dt>
   *       <dd>The number of visits of the period that can be rolled over to the next period.</dd>
   * 
   *       <dt>int `i_rollup_total`</dt>
   *       <dd>The accumulated number of rolled-over visits at the start of the period.</dd>
   * 
   *       <dt>int `i_use`</dt>
   *       <dd>The number of visits used in the period.</dd>
   * 
   *       <dt>bool `is_hold`</dt>
   *       <dd>`true` if the period has days on hold: `i_day_total` is greater than `i_day_active`. `false` otherwise.</dd>
   * 
   *       <dt>bool `is_today`</dt>
   *       <dd>`true` if today's date is within the period. `false` otherwise.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>int `i_limit`</dt>
   *   <dd>The number of visits that the client can use in a period.</dd>
   * 
   *   <dt>int `i_period`</dt>
   *   <dd>The length of a period in the units of `id_duration`: "every n" units.</dd>
   * 
   *   <dt>int `id_calculate`</dt>
   *   <dd>
   *     How the periods are calculated: by the calendar, or by the payment cycles of the membership.
   * One of {@link RestrictionCalculateSid} constants.
   *   </dd>
   * 
   *   <dt>int `id_duration`</dt>
   *   <dd>The unit of a period. One of {@link ADurationSid} constants.</dd>
   * 
   *   <dt>bool `is_reconcile_visit`</dt>
   *   <dd>`true` if unpaid visits are paid off when the visit limit resets. `false` otherwise.</dd>
   * 
   *   <dt>bool `is_roll_over_expire`</dt>
   *   <dd>`true` if rolled-over visits expire. `false` otherwise.</dd>
   * 
   *   <dt>bool `is_roll_over_hold`</dt>
   *   <dd>`true` if the client can use rolled-over visits during a hold. `false` otherwise.</dd>
   * 
   *   <dt>bool `is_visit_conversion`</dt>
   *   <dd>`true` if the visits can be used after the purchase option expires. `false` otherwise.</dd>
   * 
   *   <dt>string `text_calculate`</dt>
   *   <dd>The title of `id_calculate`.</dd>
   * 
   *   <dt>string `text_duration`</dt>
   *   <dd>The title of `id_duration`.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_restrict_log = [];

  /**
   * The list of taxes paid for the purchased item. Every element has the following fields:
   *
   * <dl>
   *   <dt>string `f_tax_discount`</dt>
   *   <dd>The amount of tax.</dd>
   * 
   *   <dt>string `s_tax`</dt>
   *   <dd>The name of the tax.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_tax;

  /**
   * This is `true` only if the purchased item is a promotion and the user can control the renewal of the promotion.
   * Otherwise, this will be `false`.
   *
   * @get result
   * @var bool
   */
  public $can_renew;

  /**
   * The cancellation date of the promotion. Only available if the item is a promotion and has been canceled.
   *
   * @get result
   * @var string
   */
  public $dl_cancel = '';

  /**
   * The expiration date of the promotion. Only available if the item is a promotion.
   *
   * @get result
   * @var string
   */
  public $dl_end;

  /**
   * The local date of the purchase in MySQL format.
   *
   * @get result
   * @var string
   */
  public $dl_purchase;

  /**
   * The local date in MySQL format when the promotion will be renewed automatically next time.
   * It is the day after {@link PurchaseListElementModel::$dl_end}, the same date as "Next Auto-Renewal" of the
   * staff back office.
   * Only available if the item is a promotion that renews automatically.
   *
   * `null` if the item is not a promotion, does not renew automatically or has no end date.
   *
   * @get result
   * @var string|null
   */
  public $dl_renew_next = null;

  /**
   * The local date in MySQL format when mail about purchasing was sent (or will be sent) to the user.
   * This won't be empty only for gift cards.
   *
   * @get result
   * @var string
   */
  public $dl_send;

  /**
   * The start date of the promotion. Only available if the item is a promotion.
   *
   * @get result
   * @var string
   */
  public $dl_start;

  /**
   * The local date in MySQL format when the purchase option first started, before any renewal.
   * Only available if the item is a promotion.
   *
   * For a purchase option that was never renewed, this is the same as {@link PurchaseListElementModel::$dl_start}
   * unless its start date was moved later.
   *
   * `null` if the purchase option has not started yet (for example, a pass before its first visit) or if the item
   * is not a promotion.
   *
   * @get result
   * @var string|null
   */
  public $dl_start_first = null;

  /**
   * The local date of cancellation in MySQL format. Only available if the item is a membership.
   *
   * @get result
   * @var string
   */
  public $dt_cancel;

  /**
   * The end date of the promotion hold. This is used only for promotions on hold.
   * This value may be empty if the hold is eternal.
   *
   * @get result
   * @var string
   */
  public $dt_hold_end;

  /**
   * The start date of the promotion hold. Only available if the item is a promotion and on hold.
   *
   * @get result
   * @var string
   */
  public $dt_hold_start;

  /**
   * The purchase date of the purchased item. This is given in UTC in MySQL format.
   *
   * @get result
   * @var string
   */
  public $dt_purchase;

  /**
   * The date in MySQL format when gift card was redeemed. Only available if the item is a gift card.
   *
   * @get result
   * @var string
   */
  public $dt_redeem;

  /**
   * The date and time of the last edit of the edited copy of the purchase option, in UTC in MySQL format, for example
   * `2026-12-09 20:28:07`.
   *
   * `null` if the purchase option is not an edited copy ({@link PurchaseListElementModel::$is_edited} is not `true`),
   * or if the time of the edit is not known. Also `null` if the item is not a purchase option, or if the current user
   * is not a staff member of {@link PurchaseListElementModel::$k_business} with the privilege
   * {@link WlPrivilegeSid::PURCHASE_VIEW} (see {@link PurchaseListElementModel::$is_edited}).
   *
   * @get result
   * @var string|null
   */
  public $dtu_edit = null;

  /**
   * The percentage value of the discount for the client type. This will be empty if a discount wasn't applied.
   *
   * @get result
   * @var float
   */
  public $f_discount_login_type_percent;

  /**
   * The description of the purchased item.
   *
   * @get result
   * @var string
   */
  public $html_description;

  /**
   * The number of sessions remaining for a promotion. This value is used only for promotions. This value will be `0` if
   * the purchased item isn't a promotion or if there are no remaining sessions.
   *
   * @get result
   * @var int
   */
  public $i_book;

  /**
   * Displays the number of minutes of sessions that were booked by this promotion. This isn't `0` only for promotions.
   *
   * @get result
   * @var int
   */
  public $i_book_duration;

  /**
   * The number of purchased items bought at the time of purchase.
   * This will be `0` for purchase items obtained via a redemption code or as a result of an import.
   *
   * @get result
   * @var int
   */
  public $i_buy;

  /**
   * The number of days notice before the client is able to set cancel date.
   *
   * @get result
   * @var int
   */
  public $i_client_cancel_notice_days;

  /**
   * The percentage value of the discount given by a reward prize. This will be `0` if a discount wasn't applied.
   *
   * @get result
   * @var int
   */
  public $i_discount_count;

  /**
   * The duration of the promotion. The measurement unit is `id_duration`. This field is only added for promotions.
   *
   * @get result
   * @var int
   */
  public $i_duration;

  /**
   * Image Height in pixels. Please specify this value if you need purchase image to be returned in specific size.
   * In case this value is not specified returned image will have default purchase size.
   *
   * @get get
   * @var int
   */
  public $i_image_height = 0;

  /**
   * Image Width in pixels. Please specify this value if you need purchase image to be returned in specific size.
   * In case this value is not specified returned image will have default purchase size.
   *
   * @get get
   * @var int
   */
  public $i_image_width = 0;

  /**
   * The number of bookings left with this promotion. This value is used only for non-sequential promotions.
   *
   * @get result
   * @var int
   */
  public $i_left;

  /**
   * The number of visits that can be made with this promotion. This value is used only for promotions.
   *
   * @get result
   * @var int
   */
  public $i_limit;

  /**
   * The interval duration of the regular payments. This value is used only for membership-type promotions.
   *
   * @get result
   * @var int
   */
  public $i_payment_period;

  /**
   * The number of remaining bookings for the promotion. This is used only for promotions.
   *
   * @get result
   * @var int
   */
  public $i_remain;

  /**
   * The number of minutes remaining for the promotion.
   * This is used only for promotions that work with a limited number of minutes.
   *
   * @get result
   * @var int
   */
  public $i_remain_duration;

  /**
   * Displays how many times promotion was updated. This isn't `0` only for promotions.
   *
   * @get result
   * @var int
   */
  public $i_renew;

  /**
   * The number of visits that were attended for the promotion. This is used only for promotions.
   *
   * @get result
   * @var int
   */
  public $i_use;

  /**
   * The number of minutes the user has already used with this purchase of this promotion. This isn't `0` only for promotions.
   *
   * @get result
   * @var int
   */
  public $i_use_duration;

  /**
   * The activation mode. One of the {@link WlActivationSid} constants. This field is only added for promotions.
   *
   * @get result
   * @var int
   */
  public $id_activation;

  /**
   * The type of discount given via a reward prize. One of the {@link WlCommissionTypeSid} constants. This will be empty
   * if this discount wasn't applied.
   *
   * @get result
   * @var int
   */
  public $id_discount_commission_type;

  /**
   * The type of duration for the promotion. This is used only for membership-type promotions. This determines
   * whether the promotion lasts indefinitely, has a fixed duration, or ends on a specific date. The measurement unit
   * for key `i_payment_period`. One of the {@link WlDurationTypeSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_duration;

  /**
   * The ID of the promotion program. This is used only for promotions.
   * The measurement unit for key `i_payment_period`. The ID of promotion program type.
   * One of the {@link WlProgramTypeSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_program_type;

  /**
   * The ID of the purchase item type. The measurement unit for key `i_payment_period`.
   * The ID of purchase item type. One of the {@link WlPurchaseItemSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_purchase_item;

  /**
   * The ID of the sale category. One of the constants {@link WlSaleSid}.
   *
   * @get result
   * @var int
   */
  public $id_sale;

  /**
   * If `true`, then the purchase item is active. If `false`, then the purchase item isn't active.
   *
   * @get result
   * @var bool
   */
  public $is_active;

  /**
   * Whether the purchase item is asset.
   *
   * @get result
   * @var bool
   */
  public $is_asset;

  /**
   * If `true`, then a promotion is pending cancellation. Otherwise, this will be `false`.
   *
   * @get result
   * @var bool
   */
  public $is_cancel_pending = false;

  /**
   * If `true`, then a promotion can be canceled by a client. Otherwise, this will be `false`.
   *
   * @get result
   * @var bool
   */
  public $is_client_cancel_allow;

  /**
   * If `true`, then the purchased item is a component of another purchase item, as is the case of a package.
   * If `false`, then the purchased item isn't a component of another purchase item.
   *
   * @get result
   * @var bool
   */
  public $is_component;

  /**
   * If `true`, then this promotion will be converted to a different promotion after it expires. If `false`, then the
   * promotion won't be converted to a different promotion after it expires. This can only be true for certain
   * promotions.
   *
   * @get result
   * @var bool
   */
  public $is_convert;

  /**
   * `true` if the purchase option of the client is an edited copy: its settings were changed for this client alone,
   * and {@link PurchaseListElementModel::$k_promotion_base} is the purchase option of the business it was copied from.
   * `false` if the client holds the purchase option of the business as it is, also after an edited copy was reset to
   * it.
   *
   * `null` if the item is not a purchase option (a pass, a membership, a package or a purchase option inside a
   * package), if {@link PurchaseListElementModel::$k_business} is not given or is not the business of the purchase, or
   * if the current user is not a staff member of that business with the privilege {@link WlPrivilegeSid::PURCHASE_VIEW}
   * and access to the profile of the client there. In these cases {@link PurchaseListElementModel::$dtu_edit},
   * {@link PurchaseListElementModel::$k_promotion}, {@link PurchaseListElementModel::$k_promotion_base} and
   * {@link PurchaseListElementModel::$uid_edit} are `null` too.
   *
   * @get result
   * @var bool|null
   */
  public $is_edited = null;

  /**
   * `true` if the purchase item is an event; `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_event;

  /**
   * This is `true` only if the purchased item is a promotion that has expired. Otherwise, this will be `false`
   * in all other cases.
   *
   * @get result
   * @var bool
   */
  public $is_expire;

  /**
   * This is `true` only if the purchased item is a promotion and has been placed on hold.
   * Otherwise, this is `false` in all other cases.
   *
   * @get result
   * @var bool
   */
  public $is_hold;

  /**
   * If `true`, then the usage of this purchased item is disabled.
   * If `false`, then the usage of this purchased item is enabled.
   *
   * @get result
   * @var bool
   */
  public $is_limit;

  /**
   * If `true`, then the discount was applied for the member type.
   * If `false`, then the discount was applied for the pass holder type.
   * If `null`, then the discount was applied for the prospect type. This won't be `null` only if a discount based
   * on a client type was applied.
   *
   * @get result
   * @var bool|null
   */
  public $is_login_type_member;

  /**
   * If `true`, then the gift card email notification will be sent to the receiver. This is `true` only if the
   * purchased item is a gift card. Otherwise, this will be `false` in all other cases.
   *
   * @get result
   * @var bool
   */
  public $is_mail;

  /**
   * If `true`, then the gift card email notification has been sent. This can only be `true` if the purchased item
   * is a gift card. Otherwise, this will be `false` in all other cases.
   *
   * @get result
   * @var bool
   */
  public $is_past;

  /**
   * This is `true` if the gift card has been redeemed.
   * This can only be `true` if the purchased item is a gift card. Otherwise, this will be `false` in all other cases.
   *
   * @get result
   * @var bool
   */
  public $is_redeem;

  /**
   * This is `true` if the promotion is auto-renewable. This can only be `true` if the purchased item is a promotion.
   * Otherwise, this will be `false` in all other cases.
   *
   * @get result
   * @var bool
   */
  public $is_renew;

  /**
   * This is `true` if the promotion has been transferred. This can only be true if the purchased item is a promotion.
   * This is `false` if the promotion hasn't been transferred or in all other cases.
   *
   * @get result
   * @var bool
   */
  public $is_transfer;

  /**
   * The business key. Used with {@link PurchaseListElementModel::$k_session_pass} variable and
   * also with gift card components.
   *
   * The fields of the edited copy of the purchase option ({@link PurchaseListElementModel::$is_edited} and the fields
   * it names) are given only when this is the business of the purchase.
   *
   * It is also required to get {@link PurchaseListElementModel::$a_restrict_log}: the log is given only if this is the
   * business of the purchase.
   *
   * @get get
   * @var string|null
   */
  public $k_business = null;

  /**
   * The ID of the redemption code used to obtain the item. This should be specified only for items obtained via
   * redemption code (not for ordinary purchases or for purchased promotions without purchases).
   * This will be `null` if not set yet.
   *
   * @get get
   * @var string
   */
  public $k_code = '0';

  /**
   * The key of the redemption code. This value will not be `0` if the purchased item is obtained via a redemption
   * code or if it's a component of a package obtained via a redemption code.
   *
   * @get result
   * @var string
   */
  public $k_code_result;

  /**
   * The key of the currency used to make the purchase.
   *
   * @get result
   * @var string
   */
  public $k_currency;

  /**
   * The key of an entirely booked event. This must be specified if the purchased item is a whole event
   * and part of a package.
   *
   * @get get
   * @var string
   */
  public $k_enrollment_book = '0';

  /**
   * The key of the item. This can correspond to one of many values depending on {@link PurchaseListElementModel::$id_sale}.
   *
   * @get result
   * @var string
   */
  public $k_id = '0';

  /**
   * The key of a purchased product. This must be specified if the purchased item is a product and part of a package.
   *
   * @get get
   * @var string
   */
  public $k_login_product = '0';

  /**
   * The key of the user's promotion. This should only be specified for promotions given without a purchase.
   * This isn't for ordinary purchases or for promotions obtained via redemption codes. This will be `null` if not set yet.
   *
   * @get get
   * @var string
   */
  public $k_login_promotion = '0';

  /**
   * The key of the purchased promotion. This won't be `0` only for promotions.
   *
   * @get result
   * @var string
   */
  public $k_login_promotion_result;

  /**
   * The key of the purchase option that the client holds in this purchase. If the purchase option was edited for
   * this client alone, this is the key of the edited copy.
   *
   * `null` if the item is not a purchase option, or if the current user is not a staff member of
   * {@link PurchaseListElementModel::$k_business} with the privilege {@link WlPrivilegeSid::PURCHASE_VIEW}
   * (see {@link PurchaseListElementModel::$is_edited}).
   *
   * @get result
   * @var string|null
   */
  public $k_promotion = null;

  /**
   * The key of the purchase option of the business that the edited copy
   * {@link PurchaseListElementModel::$k_promotion} was made from.
   *
   * `null` if the purchase option is not an edited copy ({@link PurchaseListElementModel::$is_edited} is not `true`).
   * Also `null` if the item is not a purchase option, or if the current user is not a staff member of
   * {@link PurchaseListElementModel::$k_business} with the privilege {@link WlPrivilegeSid::PURCHASE_VIEW}
   * (see {@link PurchaseListElementModel::$is_edited}).
   *
   * @get result
   * @var string|null
   */
  public $k_promotion_base = null;

  /**
   * The key of the purchased item. This should be specified only for ordinary purchases
   * and not for purchases obtained via redemption codes or as a result of an old import.
   *
   * @get get
   * @var string
   */
  public $k_purchase_item = '0';

  /**
   * The key of the whole purchase, including the given purchased item.
   *
   * @get result
   * @var string
   */
  public $k_purchase_result;

  /**
   * The ID of the makeup session used to attend an event.
   *
   * This must be specified if the purchase item is a component of a package and a whole event booking.
   * And only for items which aren't components of package.
   *
   * @get get
   * @var string
   */
  public $k_session_pass = '0';

  /**
   * The cost of the purchased item.
   *
   * @get result
   * @var string
   */
  public $m_cost_item;

  /**
   * The total cost of the purchase, including taxes and fees.
   *
   * @get result
   * @var string
   */
  public $m_cost_total;

  /**
   * The amount of the discount via prize. This will be empty if this discount wasn't applied.
   *
   * @get result
   * @var string
   */
  public $m_discount_amount;

  /**
   * The amount of the discount for the client type. This value will be empty if the discount wasn't applied.
   *
   * @get result
   * @var string
   */
  public $m_discount_login_type_amount;

  /**
   * The amount of the manual discount. This will be empty if this discount wasn't applied.
   *
   * @get result
   * @var string
   */
  public $m_discount_manual;

  /**
   * The amount to pay for each payment period. This is used only for promotions with the membership program type.
   *
   * @get result
   * @var string
   */
  public $m_period_price;

  /**
   * The source price of item.
   *
   * @get result
   * @var string
   */
  public $m_price;

  /**
   * The amount refunded. This will be `0` if there are no refunds.
   *
   * @get result
   * @var string
   */
  public $m_refund;

  /**
   * Cancellation fee amount.
   *
   * `null` if no need charge fee.
   *
   * @get result
   * @var string|null
   */
  public $m_terminate_fee = null;

  /**
   * The redemption code. This value is used only if the purchase is bought via a redemption code.
   *
   * @get result
   * @var string
   */
  public $s_code;

  /**
   * The code to redeem the gift card. This isn't empty only for gift cards.
   *
   * This can be auto-generated or custom (entered manually by the staff member during purchase).
   * The max length is 20 characters, including numbers and letters.
   *
   * @get result
   * @var string
   */
  public $s_gift_code;

  /**
   * The name of gift recipient. This isn't empty only for gift cards.
   *
   * @get result
   * @var string
   */
  public $s_gift_recipient;

  /**
   * The name of the staff member who disabled the usage of the purchased item.
   * This will be empty if the purchased item is enabled.
   *
   * @get result
   * @var string
   */
  public $s_limit_actor;

  /**
   * The email address to which the gift card was sent. This is used only for gift cards.
   *
   * @get result
   * @var string
   */
  public $s_mail;

  /**
   * The test of the message sent to the gift card recipient. This is used only for gift cards.
   * This will be empty if an email notification shouldn't be sent.
   *
   * @get result
   * @var string
   */
  public $s_message;

  /**
   * The name of the user who paid for this purchase.
   *
   * @get result
   * @var string
   */
  public $s_payer;

  /**
   * The title of the converted promotion. This value is used only for promotions that must be converted to another
   * promotion after expiration.
   *
   * @get result
   * @var string
   */
  public $s_promotion_convert;

  /**
   * The purchase ID number as it appears on the receipt. This value will also include the leading 0s for the ID number.
   *
   * @get result
   * @var string
   */
  public $s_purchase;

  /**
   * The name of the user who paid for this purchase.
   *
   * @get result
   * @var string
   */
  public $s_recipient;

  /**
   * The name of the sender. This value is used only for gift cards.
   *
   * @get result
   * @var string
   */
  public $s_sender;

  /**
   * The name of the purchased item.
   *
   * @get result
   * @var string
   */
  public $s_title;

  /**
   * The string ID of the purchased item. This ID may be used to change the view of the purchased item.
   *
   * @get result
   * @var string
   */
  public $sid_value;

  /**
   * Expire conditions for the purchased item (only for promotion).
   *
   * @get result
   * @var string
   */
  public $text_expire = '';

  /**
   * Text describing guest passes available for the purchased promotion.
   *
   * @get result
   * @var string
   */
  public $text_guest_pass = '';

  /**
   * The full name of the user who pays for this purchase option instead of the default payer of its holder.
   * `null` if the item is not a purchase option, the purchase option is billed to the default payer,
   * or the payer cannot be resolved.
   *
   * @get result
   * @var string|null
   */
  public $text_promotion_payer = null;

  /**
   * The key of the user who made the last edit of the edited copy of the purchase option.
   *
   * `null` if the purchase option is not an edited copy ({@link PurchaseListElementModel::$is_edited} is not `true`),
   * or if the user of the edit is not known. Also `null` if the item is not a purchase option, or if the current user
   * is not a staff member of {@link PurchaseListElementModel::$k_business} with the privilege
   * {@link WlPrivilegeSid::PURCHASE_VIEW} (see {@link PurchaseListElementModel::$is_edited}).
   *
   * @get result
   * @var string|null
   */
  public $uid_edit = null;

  /**
   * The key of the user who paid for this purchase.
   * `null` in a case when there was no money transaction.
   *
   * @get result
   * @var string|null
   */
  public $uid_payer;

  /**
   * The key of the user who pays for this purchase option instead of the default payer of its holder.
   * `null` under the same conditions as {@link PurchaseListElementModel::$text_promotion_payer}.
   *
   * @get result
   * @var string|null
   */
  public $uid_promotion_payer = null;

  /**
   * The key of the user who paid for this purchase.
   *
   * @get result
   * @var string
   */
  public $uid_recipient;
}

?>