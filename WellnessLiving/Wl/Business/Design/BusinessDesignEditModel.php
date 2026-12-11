<?php

namespace WellnessLiving\Wl\Business\Design;

use WellnessLiving\Core\AImageRepeatSid;
use WellnessLiving\Core\Drive\ImageUpload\ImageUploadTemporaryModel;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Schedule\Design\StaffNameSid;
use WellnessLiving\Wl\Schedule\Design\WeekDaySid;
use WellnessLiving\Wl\Schedule\ScheduleList\ShowDurationSid;

/**
 * Saves the design of the Client Web App of a business: the look that the clients see when they book.
 *
 * These are the settings of the page "Client Web App" of the setup of a business: the layout, the logo and the colors
 * of the header, the background image, the settings of the schedule, the sharing options, the website domains, and
 * the IDs of Meta Pixel, Google Analytics and Google Tag Manager with the settings of the Meta Conversions API. The
 * design is read by {@link BusinessDesignModel}.
 *
 * @method WlModelRequest post() Saves the design of the Client Web App of the business.  Only the fields that are sent are changed: a field that is not sent, or is `null`, keeps the value that the business has. The checks are the ones of the page "Client Web App" of the setup of the business: besides the format of each field, the position of the logo must fit the layout, every website domain must be a valid domain name, the crop of an uploaded image must fit the image, and a container of Google Tag Manager must be published. A stored value that does not pass these checks has to be sent anew. The result holds the whole design after the change, under the names that {@link \Wl\Business\Design\BusinessDesignApi} uses. The current user needs the privilege to edit the design of the Client Web App in the business.
 */
class BusinessDesignEditModel extends WlModelAbstract
{
  /**
   * Website domains of the business, for example `example.com`.
   *
   * Each domain becomes an allowed origin over `http` and over `https` of the React applications, for example
   * `https://example.com`. A domain that is removed from the list stays an allowed origin. A leading `*.` is kept
   * (`*.example.com` covers all the subdomains), and a domain that comes twice is saved once. An empty list removes
   * all the domains.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string[]|null
   */
  public $a_website_domains = null;

  /**
   * Whether the clients see only the sessions of today and of the days to come.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $hide_past_days = null;

  /**
   * How the background image is repeated. One of {@link AImageRepeatSid} constants.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var int|null
   */
  public $id_background_repeat = null;

  /**
   * Layout of the header. One of {@link RsPageFrontendHeaderLayoutSid} constants.
   *
   * The logo may be in the center only in the layouts {@link RsPageFrontendHeaderLayoutSid::RIGHT} and
   * {@link RsPageFrontendHeaderLayoutSid::TOP}, see {@link BusinessDesignEditModel::$id_logo_position}.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var int|null
   */
  public $id_layout = null;

  /**
   * Position of the logo in the header. One of {@link RsBusinessDesignLogoPositionSid} constants.
   *
   * {@link RsBusinessDesignLogoPositionSid::CENTER} is refused with the layouts
   * {@link RsPageFrontendHeaderLayoutSid::BOTTOM} and {@link RsPageFrontendHeaderLayoutSid::LEFT} of
   * {@link BusinessDesignEditModel::$id_layout}.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var int|null
   */
  public $id_logo_position = null;

  /**
   * Style of the logo in the header. One of {@link RsBusinessDesignLogoStyleSid} constants.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var int|null
   */
  public $id_logo_style = null;

  /**
   * How the duration of a service is shown on the schedule. One of {@link ShowDurationSid} constants.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var int|null
   */
  public $id_show_duration = null;

  /**
   * How the name of a staff member is shown on the schedule. One of {@link StaffNameSid} constants.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var int|null
   */
  public $id_show_staff_name = null;

  /**
   * The first day of the week of the schedule. One of {@link WeekDaySid} constants.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var int|null
   */
  public $id_start_day = null;

  /**
   * Whether the capacity of an appointment and the number of the clients booked for it are shown.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_appointment_capacity = null;

  /**
   * Whether the clients may check in by themselves in the Client Web App and in the Achieve Web App.
   *
   * A setting of the business that this API does not change.
   *
   * @post result
   * @var bool
   */
  public $is_attend_self = false;

  /**
   * Whether the clients may check in through the Attendance Web App.
   *
   * A setting of the business that this API does not change.
   *
   * @post result
   * @var bool
   */
  public $is_attend_self_reception = false;

  /**
   * Whether the background image is shown.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_background_image = null;

  /**
   * Whether the capacity of a class and the number of the clients booked for it are shown.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_class_capacity = null;

  /**
   * Whether the quick filter of the classes is shown.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_class_quick = null;

  /**
   * Whether only the available spots of a class are shown.
   *
   * `true` to show only the available spots, for example "3 spots left"; `false` to show the available spots and the
   * capacity, for example "3 spots left of 10".
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_class_spot_only = null;

  /**
   * Whether the business has an access token of the Meta Conversions API.
   *
   * The token itself is never returned, see {@link BusinessDesignEditModel::$s_fb_capi_access_token}.
   *
   * @post result
   * @var bool
   */
  public $is_fb_capi_access_token = false;

  /**
   * Whether all the locations are selected on the schedule by default.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_location_all = null;

  /**
   * Whether the clients may check in through the Self Check-In Kiosk.
   *
   * A setting of the business that this API does not change.
   *
   * @post result
   * @var bool
   */
  public $is_self_reception = false;

  /**
   * Whether the clients may share a service on Facebook.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_share_facebook = null;

  /**
   * Whether the clients may share a service on Twitter.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_share_twitter = null;

  /**
   * Whether the lifetime totals of the visits of a client are shown.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_show_lifetime_visit_totals = null;

  /**
   * Whether the name of the business is shown in the header.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_show_name = null;

  /**
   * Key of the business.
   *
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Background color of the page. Six hexadecimal digits without `#`, for example `302b63`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_background = null;

  /**
   * Color of the header. Six hexadecimal digits without `#`, for example `053742`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_header = null;

  /**
   * Color of the border of the menu. Six hexadecimal digits without `#`, for example `02272f`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_menu_border = null;

  /**
   * Color of an item of the menu. Six hexadecimal digits without `#`, for example `a2dbfa`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_menu_element = null;

  /**
   * Color of an item of the menu under the mouse pointer. Six hexadecimal digits without `#`, for example `053742`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_menu_hover = null;

  /**
   * Background color of an item of the menu under the mouse pointer. Six hexadecimal digits without `#`, for example
   * `a2dbfa`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_menu_hover_background = null;

  /**
   * Color of an item of the menu that is pressed. Six hexadecimal digits without `#`, for example `053742`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_menu_press = null;

  /**
   * Color of the name of the business in the header. Six hexadecimal digits without `#`, for example `ffffff`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_name = null;

  /**
   * Color of the submenu. Six hexadecimal digits without `#`, for example `39a2db`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_submenu = null;

  /**
   * Color of an item of the submenu. Six hexadecimal digits without `#`, for example `ffffff`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_submenu_element = null;

  /**
   * Color of an item of the submenu under the mouse pointer. Six hexadecimal digits without `#`, for example
   * `ffffff`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_submenu_hover = null;

  /**
   * Color of an item of the submenu that is pressed. Six hexadecimal digits without `#`, for example `ffffff`.
   *
   * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color_submenu_press = null;

  /**
   * Command for the background image.
   *
   * `delete` removes the image. `upload` with the parameters of the crop saves the image that was uploaded before by
   * {@link ImageUploadTemporaryModel}, with `s_class`=`RsBusinessDesignBackgroundLogo` and `k_id` equal to the key of
   * the business, in the same session. The parameters are the left offset, the top offset, the width, the height
   * and the angle of the rotation, separated by spaces, for example `upload 0 0 1200 400 0`.
   *
   * `null` keeps the image that the business has.
   *
   * @post post
   * @var string|null
   */
  public $s_command_background = null;

  /**
   * Command for the logo shown in the header.
   *
   * `delete` removes the logo. `upload` with the parameters of the crop saves the image that was uploaded before by
   * {@link ImageUploadTemporaryModel}, with `s_class`=`RsBusinessDesignFrontendLogo` and `k_id` equal to the key of
   * the business, in the same session. The parameters are the left offset, the top offset, the width, the height
   * and the angle of the rotation, separated by spaces, for example `upload 0 0 300 300 0`.
   *
   * `null` keeps the logo that the business has.
   *
   * @post post
   * @var string|null
   */
  public $s_command_logo = null;

  /**
   * Access token of the Meta Conversions API, 255 characters at most.
   *
   * The token is never returned: the result tells only whether the business has one, by
   * {@link BusinessDesignEditModel::$is_fb_capi_access_token}. An empty string removes the token.
   *
   * `null` keeps the token that the business has.
   *
   * @post post
   * @var string|null
   */
  public $s_fb_capi_access_token = null;

  /**
   * Test event code of the Meta Conversions API, 255 characters at most. It is used to check the events in the
   * Events Manager of Meta. An empty string if it is not used.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_fb_capi_test_event_code = null;

  /**
   * ID of Meta Pixel: 15 to 20 digits, for example `123456789012345`. An empty string turns the tracking off.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_fb_pixel_id = null;

  /**
   * ID of Google Analytics: a measurement ID, for example `G-AB12CD34EF`, or an old tracking ID, for example
   * `UA-1234567-1`. An empty string turns the tracking off.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_ga_tracking_id = null;

  /**
   * ID of the container of Google Tag Manager, for example `GTM-AB12CD3`. An empty string turns the tracking off.
   *
   * The container must be published: Google Tag Manager is asked for it at every save while the ID is not empty.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_gtm_container_id = null;

  /**
   * Whether the days without services are shown on the schedule.
   *
   * `null` in a request keeps the value that the business has. The result always has a value.
   *
   * @post post,result
   * @var bool|null
   */
  public $show_days_no_services = null;

  /**
   * URL of the background image. `null` if the business has no background image.
   *
   * @post result
   * @var string|null
   */
  public $url_background = null;

  /**
   * URL of the logo shown in the header. The main logo of the business if the header has no logo of its own. `null`
   * if the business has no logo at all.
   *
   * @post result
   * @var string|null
   */
  public $url_logo = null;
}

?>