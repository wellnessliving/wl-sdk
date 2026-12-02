<?php

namespace WellnessLiving\Wl\Business\Skin;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Page\Backend\Header\ButtonSizeSid;
use WellnessLiving\Wl\Page\Backend\Header\ButtonTypeSid;
use WellnessLiving\Wl\Page\Backend\LeftPanelThemeSid;
use WellnessLiving\Wl\Page\Backend\NavMenuThemeSid;
use WellnessLiving\Wl\RsBusinessPanelSid;

/**
 * Reads and saves the look of the staff back office of a business.
 *
 * These are the settings of the page "Staff Back Office" of the section "Look and Feel" of the setup of a business:
 * the theme and the colors of the top navigation bar, the theme and the colors of the left panel, the style of the
 * left panel on the schedule and of the advanced search, the size and the labels of the buttons of the top
 * navigation bar, the name of the business in the header and the daily tracker of the dashboard. The logo of the
 * business is not a part of this API.
 *
 * @method WlModelRequest get() Returns the look of the staff back office of the business.  Every field of the result has a value: a setting that the business has never changed comes with its default value. The current user needs access to the business and the privilege to edit the look of the staff back office.
 * @method WlModelRequest post() Saves the look of the staff back office of the business.  Only the fields that are sent are changed: a field that is not sent, or is `null`, keeps the value that the business has, and a request that sends no field changes nothing. The result holds the whole look after the change, the same fields that {@link \Wl\Business\Skin\BusinessSkinEditApi::get()} returns. The current user needs access to the business and the privilege to edit the look of the staff back office, and the plan of the business must include the setting of the look.
 */
class BusinessSkinEditModel extends WlModelAbstract
{
  /**
   * Style of the advanced search. One of {@link RsBusinessPanelSid} constants.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_advanced_search = null;

  /**
   * Style of the left panel on the schedule. One of {@link RsBusinessPanelSid} constants.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_business_panel = null;

  /**
   * Size of the icons of the buttons of the top navigation bar. One of {@link ButtonSizeSid} constants.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_header_button_size = null;

  /**
   * Placement of the labels of the buttons of the top navigation bar. One of {@link ButtonTypeSid} constants.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_header_button_type = null;

  /**
   * Theme of the left panel. One of {@link LeftPanelThemeSid} constants.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_left_theme = null;

  /**
   * Theme of the top navigation bar and of the application drawer. One of {@link NavMenuThemeSid} constants.
   *
   * The colors {@link BusinessSkinEditModel::$s_navmenu_backgroundcolor_one} and
   * {@link BusinessSkinEditModel::$s_navmenu_backgroundcolor_two} are used with the custom theme.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_navmenu_theme = null;

  /**
   * Whether the name of the business is shown in the header of the staff back office.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_business_name = null;

  /**
   * Whether the daily tracker of the dashboard shows the upcoming services only.
   *
   * `true` to show the upcoming services only, `false` to show all the services of the day.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_daily_tracker_upcoming = null;

  /**
   * Key of the business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The first background color of the top navigation bar, used with the custom theme of
   * {@link BusinessSkinEditModel::$id_navmenu_theme}. A `#` and six hexadecimal digits, for example `#282828`.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $s_navmenu_backgroundcolor_one = null;

  /**
   * The second background color of the top navigation bar, used with the custom theme of
   * {@link BusinessSkinEditModel::$id_navmenu_theme}. A `#` and six hexadecimal digits, for example `#282828`.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $s_navmenu_backgroundcolor_two = null;

  /**
   * Color of the icons and of the text of the top navigation bar. A `#` and six hexadecimal digits, for example
   * `#ffffff`.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $s_navmenu_icontext_color = null;

  /**
   * Color of the icons and of the text of the left panel. A `#` and six hexadecimal digits, for example `#ffffff`.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $s_page_map_color = null;

  /**
   * Background color of an item of the left panel under the mouse pointer. A `#` and six hexadecimal digits, for
   * example `#282828`.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $s_page_map_colorbackground = null;

  /**
   * Color of the icon and of the text of an item of the left panel under the mouse pointer. A `#` and six
   * hexadecimal digits, for example `#ffffff`.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $s_page_map_hover = null;

  /**
   * Name of the business shown in the header of the staff back office, 256 characters at most. An empty string
   * means that the title of the business is shown.
   *
   * The header uses this name only for a business with one location.
   *
   * The result
   * always has a value.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $text_business_name = null;
}

?>