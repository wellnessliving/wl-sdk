<?php

namespace WellnessLiving\Wl\Session;

use WellnessLiving\Core\Locale\LocaleSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Business\Account\Subscription\Achieve\AchieveSubscriptionSid;
use WellnessLiving\Wl\Business\Account\Subscription\Base\BaseSubscriptionSid;
use WellnessLiving\Wl\Business\Account\Subscription\MarketingSuite\MarketingSuiteSubscriptionSid;
use WellnessLiving\Wl\Business\Franchise\FranchiseSwitchSid;
use WellnessLiving\Wl\Business\Franchise\Travel\TravelModeSid;
use WellnessLiving\Wl\RsCurrencySid;
use WellnessLiving\Wl\RsPlaceSid;

/**
 * Returns information about current session environment (business ID, user information, etc.).
 *
 * @method WlModelRequest get() Returns current session environment.  Determines the current business, location, and user for the session, taking into account the  application type, franchise settings, and multi-datacenter routing, and returns the resulting  environment data used to bootstrap the client application.
 * @method WlModelRequest put() Saves current location of business for current user.  Switches the current business and location for the session, forwarding the request to another  data center when the target business is hosted elsewhere.
 */
class EnvironmentModel extends WlModelAbstract
{
  /**
   * List of businesses which are available in given application.
   * `null` for default application.
   *
   * @get result
   * @var string[]|null
   */
  public $a_business;

  /**
   * List of businesses keys, which are connected to franchise.
   * `null` if current business is not part of franchise.
   *
   * @get result
   * @var string[]|null
   */
  public $a_business_franchise_all;

  /**
   * List of business franchisee keys.
   * Can be limited by levels to which a user can view/access in frontend. See {@link FranchiseSwitchSid}.
   * `null` if current business is not part of franchise or if 'Allow clients to switch between franchise locations' is OFF.
   *
   * @get result
   * @var string[]|null
   */
  public $a_business_franchisee;

  /**
   * Payment alert data. `null` if user is not logged or none businesses are available for user, or if it's not backend.
   * Otherwise, contains data: 
   *
   * <dl>
   *   <dt>int `i_duration`</dt>
   *   <dd>
   *     Time left in seconds. `null` if business account is not created
   * or if service interruption dates aren't specified.
   *   </dd>
   * 
   *   <dt>bool `is_alert`</dt>
   *   <dd>Determines whether to show an alert. Alert should be shown only once per session.</dd>
   * 
   *   <dt>bool `is_churn`</dt>
   *   <dd>Determines whether the business is churned.</dd>
   * 
   *   <dt>string `url_billing`</dt>
   *   <dd>Link to business billing page on the web.</dd>
   * </dl>
   * @get result
   * @var array|null
   */
  public $a_payment_alert = null;

  /**
   * Settings of splash screen customization for business:
   *
   * `null` if splash screen in not customized for business.
   *
   * <dl>
   *   <dt>array `a_background`</dt>
   *   <dd>
   *     Background image.
   *     <dl>
   *       <dt>int `i_height`</dt>
   *       <dd>Actual height of thumbnail image.</dd>
   * 
   *       <dt>int `i_height_src`</dt>
   *       <dd>Height of original image.</dd>
   * 
   *       <dt>int `i_rotate`</dt>
   *       <dd>Angle on which image was rotated compared to the original.</dd>
   * 
   *       <dt>int `i_width`</dt>
   *       <dd>Actual width of thumbnail image.</dd>
   * 
   *       <dt>int `i_width_src`</dt>
   *       <dd>Width of original image.</dd>
   * 
   *       <dt>bool `is-resize`</dt>
   *       <dd>Whether thumbnail is a resized variant of original image. If `false`, `url-thumbnail`
   * equals `url-view`.</dd>
   * 
   *       <dt>string `url-view`</dt>
   *       <dd>URL to original image in file storage.</dd>
   * 
   *       <dt>string `url-thumbnail`</dt>
   *       <dd>
   *         URL to resized and rotated image in file storage. If the original is larger than
   * the specified dimensions, a thumbnail is created and its link is returned. Otherwise,
   * the link to the original image is returned here.
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array `a_gradient`</dt>
   *   <dd>
   *     Background color.
   *     <dl>
   *       <dt>int `i_height`</dt>
   *       <dd>Actual height of thumbnail image.</dd>
   * 
   *       <dt>int `i_height_src`</dt>
   *       <dd>Height of original image.</dd>
   * 
   *       <dt>int `i_rotate`</dt>
   *       <dd>Angle on which image was rotated compared to the original.</dd>
   * 
   *       <dt>int `i_width`</dt>
   *       <dd>Actual width of thumbnail image.</dd>
   * 
   *       <dt>int `i_width_src`</dt>
   *       <dd>Width of original image.</dd>
   * 
   *       <dt>bool `is-resize`</dt>
   *       <dd>Whether thumbnail is a resized variant of original image. If `false`, `url-thumbnail`
   * equals `url-view`.</dd>
   * 
   *       <dt>string `url-view`</dt>
   *       <dd>URL to original image in file storage.</dd>
   * 
   *       <dt>string `url-thumbnail`</dt>
   *       <dd>
   *         URL to resized and rotated image in file storage. If the original is larger than
   * the specified dimensions, a thumbnail is created and its link is returned. Otherwise,
   * the link to the original image is returned here.
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array `a_image`</dt>
   *   <dd>
   *     Logo image.
   *     <dl>
   *       <dt>int `i_height`</dt>
   *       <dd>Actual height of thumbnail image.</dd>
   * 
   *       <dt>int `i_height_src`</dt>
   *       <dd>Height of original image.</dd>
   * 
   *       <dt>int `i_rotate`</dt>
   *       <dd>Angle on which image was rotated compared to the original.</dd>
   * 
   *       <dt>int `i_width`</dt>
   *       <dd>Actual width of thumbnail image.</dd>
   * 
   *       <dt>int `i_width_src`</dt>
   *       <dd>Width of original image.</dd>
   * 
   *       <dt>bool `is-resize`</dt>
   *       <dd>Whether thumbnail is a resized variant of original image. If `false`, `url-thumbnail`
   * equals `url-view`.</dd>
   * 
   *       <dt>string `url-view`</dt>
   *       <dd>URL to original image in file storage.</dd>
   * 
   *       <dt>string `url-thumbnail`</dt>
   *       <dd>
   *         URL to resized and rotated image in file storage. If the original is larger than
   * the specified dimensions, a thumbnail is created and its link is returned. Otherwise,
   * the link to the original image is returned here.
   *       </dd>
   *     </dl>
   *   </dd>
   * </dl>
   * @get result
   * @var array|null
   */
  public $a_splash_screen;

  /**
   * Local date with time now in current location {@link EnvironmentModel::$k_location}.
   *
   * @get result
   * @var string
   */
  public $dtl_now;

  /**
   * Whether exists form to confirm during registration process.
   *
   * @get result
   * @var bool
   */
  public $has_form_quiz;

  /**
   * `true` if the "home" page is turned on for the current business; `false` otherwise.
   * The home page is turned on by default for a business without an active paid Achieve plan (free Achieve).
   * With a paid plan it is turned off by default, and it is turned on only by a saved navigation.
   *
   * @get result
   * @var bool
   */
  public $has_home;

  /**
   * Whether the merchant is configured for the client's home location or for business {@link EnvironmentModel::$k_business}.
   *
   * @get result
   * @var bool
   */
  public $has_merchant;

  /**
   * Currency ID. One of {@link RsCurrencySid} constants.
   *
   * @get result
   * @var string
   */
  public $id_currency;

  /**
   * Business locale. One of {@link LocaleSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_locale;

  /**
   * Current place ID. One of {@link RsPlaceSid} constants. For the Application is determined by the template. For the Web version of the site is determined by the current session.
   *
   * @get result
   * @var int
   */
  public $id_place;

  /**
   * Achieve subscription plan ID.
   *
   * One of {@link AchieveSubscriptionSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_plan_achieve;

  /**
   * Base subscription plan ID.
   *
   * @get result
   * @var int
   * @see BaseSubscriptionSid
   */
  public $id_plan_base;

  /**
   * Marketing subscription plan ID.
   *
   * @get result
   * @var int
   * @see MarketingSuiteSubscriptionSid
   */
  public $id_plan_marketing;

  /**
   * Current travel mode ID in business.
   *
   * `null` if travel mode is disabled.
   *
   * @get result
   * @var int|null
   * @see TravelModeSid
   */
  public $id_travel_mode = null;

  /**
   * Whether AI agent chat (CAASI) is available for current business.
   * * `true` if chat is available
   * * `false` if chat is not available
   *
   * @get result
   * @var bool
   */
  public $is_aiagent_chat = false;

  /**
   * Determines current business has custom application. If `true` application has custom application, `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_application_custom;

  /**
   * `true` if user must be redirected to billing page to enter credit card; `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_billing_required;

  /**
   * `true` if clients must sign in to book an appointment; `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_booking_appointment_authorize;

  /**
   * `true` if user must be redirected from booking page to billing page to enter credit card;
   *   `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_booking_required_billing;

  /**
   * Determines if a business has multiple locations.
   *
   * @get result
   * @var bool
   */
  public $is_business_location_multiple;

  /**
   * `true` id profile details can be shared with the new location while adding a client that already has an existing
   *   profile in franchise, `false` - otherwise.
   *
   * * `null` if not franchise.
   *
   * @get result
   * @var bool|null
   */
  public $is_client_profile_share;

  /**
   * If clients are allowed to select a date and time, then the available asset while asset booking.
   *
   * @get result
   * @var bool
   */
  public $is_client_select_date_asset;

  /**
   * `true` - user has unassigned contract(s); `false` - otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_contract;

  /**
   * `true` is allowed relationship to display, `false` - otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_family_relation_display_client;

  /**
   * `true` - if business is franchisor; `false` - otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_franchisor;

  /**
   * `true` to use page of geographical search of locations (possible for franchise case only); `false` to use simple select of locations from list.
   *
   * @get result
   * @var bool
   */
  public $is_location_geo;

  /**
   * `true` if a guest of a custom application has selected a location and `k_location` is that selected location;
   * `false` if `k_location` was chosen by the server, because nothing is selected, or if the user is signed in.
   *
   * A client uses this flag to show a location as selected only when the guest has really selected it.
   *
   * @get result
   * @var bool
   */
  public $is_location_guest = false;

  /**
   * `true` - in backend application user must be redirected to location selection; `false` - otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_location_redirect;

  /**
   * `true` if user must be redirected to profile page to enter mandatory fields; `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_profile_required;

  /**
   * Indicates whether to obtain customer required information such as required profile data and waiver. Mostly used for selenium tests running purposes to avoid creating profile filled with required
   * information. If `true` all required information must be obtained before client will be allowed to use application, `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_request_required_information;

  /**
   * `true` if you want the API to switch to staff back office; `false` otherwise.
   *
   * @put post
   * @var bool
   */
  public $is_staff = false;

  /**
   * `true` if user is traveler; `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_traveller;

  /**
   * `true` if it is required to sign online waiver, `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_waiver_required;

  /**
   * Key of business to be set as current.
   *
   * @get result
   * @put post
   * @var string
   */
  public $k_business = '0';

  /**
   * Not `null` for franchise application only.
   *
   * @get result
   * @var string|null
   */
  public $k_business_franchisor;

  /**
   * Currency key.
   *
   * @get result
   * @var string
   */
  public $k_currency;

  /**
   * Key of location to be set as current.
   *
   * @get result
   * @put post
   * @var string
   */
  public $k_location = '0';

  /**
   * Application ID.
   *
   * @get get
   * @put get
   * @var string
   */
  public $s_application_id = '0';

  /**
   * Key to check session in a case of business change.
   *
   * @put post
   * @var string
   */
  public $s_business_change = '';

  /**
   * Country code for business locale {@link LocaleSid} constants.
   *
   * @get result
   * @var string
   */
  public $text_country_code = '';

  /**
   * Current user key. `null` if user is not signed in.
   *
   * @get result
   * @var string|null
   */
  public $uid;

  /**
   * Business login URL.
   *
   * `null` if user is not logged in or none businesses are available for user.
   *
   * @get result
   * @var string|null
   */
  public $url_login = '';
}

?>