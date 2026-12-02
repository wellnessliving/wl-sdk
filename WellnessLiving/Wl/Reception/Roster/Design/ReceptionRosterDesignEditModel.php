<?php

namespace WellnessLiving\Wl\Reception\Roster\Design;

use WellnessLiving\Core\Drive\DriveTypeSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Reception\Roster\DirectSid;

/**
 * Saves the settings of the Attendance Web App of a business.
 *
 * The settings are read by {@link ReceptionRosterDesignModel}. Every setting is optional in a request: a setting that is
 * not sent keeps its stored value, so a client may change one setting alone. The logo is not changed here.
 *
 * @method WlModelRequest post() Saves the settings of the Attendance Web App.  The caller must be a staff member with the access to the skin of the business. A setting that is not sent keeps its stored value; the other settings of the business are not changed. The settings are checked as on the page of the Attendance Web App in the back office, and the first refused value stops the request. The result holds the settings as they are saved.
 */
class ReceptionRosterDesignEditModel extends WlModelAbstract
{
  /**
   * Image that is displayed in the Attendance Web App, the same as {@link ReceptionRosterDesignModel::$a_image}.
   *
   * <dl>
   *   <dt>int `i_height`</dt>
   *   <dd>Requested image height.</dd>
   * 
   *   <dt>int `i_height_src`</dt>
   *   <dd>Original image height.</dd>
   * 
   *   <dt>int `i_width`</dt>
   *   <dd>Requested image width.</dd>
   * 
   *   <dt>int `i_width_src`</dt>
   *   <dd>Original image width.</dd>
   * 
   *   <dt>int `id_type_src`</dt>
   *   <dd>
   *     Image type ID. One of {@link DriveTypeSid} constants.
   *  Will be present only for \Core\Drive\Drive images.
   *   </dd>
   * 
   *   <dt>bool `is-resize`</dt>
   *   <dd>Whether image was resized to satisfy specified
   *  `i_width` and `i_height`.</dd>
   * 
   *   <dt>string `url-thumbnail`</dt>
   *   <dd>Url to requested image.</dd>
   * 
   *   <dt>string `url-view`</dt>
   *   <dd>Url to original image.</dd>
   * </dl>
   * @post result
   * @var array
   */
  public $a_image = [];

  /**
   * Whether to hide the profile images of the clients.
   * `true` if the profile images of the clients are hidden, `false` otherwise.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var bool|null
   */
  public $hide_profile_images = null;

  /**
   * Number of seconds of inactivity before the automatic redirect. A positive number.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var int|null
   */
  public $i_attendance_direct_delay = null;

  /**
   * Number of minutes for the client check-in window after a session has started.
   * `0` turns off the check-in to the sessions in progress: {@link ReceptionRosterDesignEditModel::$is_book_open}
   * becomes `false`.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var int|null
   */
  public $i_book_open = null;

  /**
   * Size of the look ahead window of the Attendance Web App, in the units of
   * {@link ReceptionRosterDesignEditModel::$id_book_quick_app}. The window may not be longer than a day.
   * `0` turns the window off: {@link ReceptionRosterDesignEditModel::$is_book_quick_app} becomes `false`, and
   * {@link ReceptionRosterDesignEditModel::$id_book_quick_app} is reset to minutes.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var int|null
   */
  public $i_book_quick_app = null;

  /**
   * Delay in seconds on the confirmation screen of the Attendance Web App before the redirect to the login screen.
   * A positive number.
   *
   * Ignored while the confirmation screen is off ({@link ReceptionRosterDesignEditModel::$show_confirm_screen} is
   * `false`): the stored value is kept then.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var int|null
   */
  public $i_confirm_delay = null;

  /**
   * ID of the action to take on the automatic redirect. One of {@link DirectSid} constants.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var int|null
   */
  public $id_attendance_direct = null;

  /**
   * Unit of time of the look ahead window of the Attendance Web App: minutes or hours.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var int|null
   * @see ADurationSid::HOUR
   * @see ADurationSid::MINUTE
   */
  public $id_book_quick_app = null;

  /**
   * Whether the clients are allowed to check in unpaid.
   * `true` if the clients are allowed to check in unpaid, `false` otherwise.
   *
   * The same setting is used by the business policies and by the Self Check-In.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_attend_free = null;

  /**
   * Whether the clients are allowed to check in to the sessions in progress.
   * `true` if {@link ReceptionRosterDesignEditModel::$i_book_open} is a positive number, `false` otherwise.
   *
   * @post result
   * @var bool
   */
  public $is_book_open = false;

  /**
   * Whether the clients are allowed to check in without a prior booking.
   * `true` if the clients are allowed to check in without a prior booking, `false` otherwise.
   *
   * The same setting is used by the business policies and by the Self Check-In.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var bool|null
   */
  public $is_book_optional = null;

  /**
   * Whether the clients are allowed to check in before a session has started, in the look ahead window.
   * `true` if {@link ReceptionRosterDesignEditModel::$i_book_quick_app} is a positive number, `false` otherwise.
   *
   * @post result
   * @var bool
   */
  public $is_book_quick_app = false;

  /**
   * Key of the business. 
   *
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Code of the background color of the Attendance Web App: a hex code without `#`, for example `b3d2e3`.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var string|null
   */
  public $s_color = null;

  /**
   * Whether to show the name of the business in the Attendance Web App.
   * `true` to show the name of the business, `false` not to show.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var bool|null
   */
  public $show_business_name = null;

  /**
   * Whether to show the confirmation screen in the Attendance Web App.
   * `true` to show the confirmation screen, `false` not to show.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var bool|null
   */
  public $show_confirm_screen = null;

  /**
   * Name of the business to display in the Attendance Web App, 64 characters at most.
   * Saved in the language of the request.
   *
   * `null` keeps the stored value. In the result: the saved value.
   *
   * @post post,result
   * @var string|null
   */
  public $text_business_name = null;
}

?>