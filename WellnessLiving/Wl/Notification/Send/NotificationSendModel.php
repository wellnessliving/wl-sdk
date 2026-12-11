<?php

namespace WellnessLiving\Wl\Notification\Send;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsMailSid;

/**
 * An endpoint that allows to send notifications to users of the certain business or location.
 *
 * This endpoint is available only for user with a special privilege. If you want to use this endpoint, contact
 * with WellnessLiving support first.
 *
 * @method WlModelRequest post() Schedules or immediately sends a notification to clients of the specified business or location.  Validates the business, optional location, and notification ID, then either dispatches the notification immediately or schedules it at the UTC date and time provided in `$dtu_send` (must be within 7 days). Optionally restricts recipients to specific UIDs via `$s_uid`. Requires the `rs.profile` privilege.  <p>Besides, API returns an error (`sid_exception`) when:</p> <ul>   <li>`uid-conflict`: {@link \Wl\Notification\Send\NotificationSendApi::$s_uid} is empty, but {@link \Wl\Notification\Send\NotificationSendApi::$a_data} has     `uid`;</li>   <li>`notification-unavailable`: the notification cannot be sent for the business (it is disabled, the business     is a lost customer, or no delivery channel works);</li>   <li>`recipient-empty`: {@link \Wl\Notification\Send\NotificationSendApi::$s_uid} is empty and the business or location has no active     clients;</li>   <li>`recipient-invalid`: a UID of {@link \Wl\Notification\Send\NotificationSendApi::$s_uid} is not an active client of the business;   </li>   <li>`recipient-syntax`: a UID of {@link \Wl\Notification\Send\NotificationSendApi::$s_uid} is not a key;</li>   <li>`recipient-many`: {@link \Wl\Notification\Send\NotificationSendApi::$s_uid} has more than 1000 UIDs     ({@link \Wl\Notification\Send\NotificationSendApi::RECIPIENT_MAX}).</li> </ul>
 */
class NotificationSendModel extends WlModelAbstract
{
  /**
   * Custom array with information which can be used to generate notification.
   *
   * Use {@link NotificationInfoModel} for more information about available fields.
   *
   * The field `uid` must be empty when {@link NotificationSendModel::$s_uid} is empty: recipients are set by {@link NotificationSendModel::$s_uid}.
   *
   * @post post
   * @var array
   */
  public $a_data = [];

  /**
   * Date and time in UTC, when notification should be sent. Empty string means to send immediately.
   *
   * If date and time are set, it should be reasonable. If it's too far in the future, API returns an error.
   *
   * @post post
   * @var string
   */
  public $dtu_send = '';

  /**
   * ID of the notification. See {@link RsMailSid}.
   *
   * Contact with WellnessLiving support to get the list of available notifications.
   *
   * @post post
   * @var int
   */
  public $id_notification = 0;

  /**
   * Key of the business where notification should be sent.
   *
   * @post post
   * @var string
   */
  public $k_business = '0';

  /**
   * Key of the location.
   * If it's not empty, only clients from this location will get notification.
   * `null` to not limit recipients with a certain location.
   *
   * @post post
   * @var string|null
   */
  public $k_location = null;

  /**
   * List of UIDs joined with comma, if notification should be sent to certain recipients.
   * Empty string means to send to all clients of the business or location with proper subscription level.
   *
   * Every UID must be an active client of the business, otherwise API returns an error.
   *
   * @post post
   * @var string
   */
  public $s_uid = '';
}

?>