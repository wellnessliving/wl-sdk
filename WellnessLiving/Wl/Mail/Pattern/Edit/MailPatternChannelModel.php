<?php

namespace WellnessLiving\Wl\Mail\Pattern\Edit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsMailFormSid;
use WellnessLiving\Wl\RsMailSid;

/**
 * Turns a default notification of a business, or one of its channels, on or off.
 *
 * A default notification is a notification type of the pages of the client notifications, of the staff notifications
 * and of the business notifications. A business that has never changed a notification sends it as the system
 * settings say; the first change gives the business its own settings of the notification, which start from the
 * system settings.
 *
 * @method WlModelRequest post() Turns a default notification of a business, or one of its channels, on or off.  Changes one setting: the whole notification or one channel. The other channels stay as they are stored. A channel changed while the whole notification is off stays shown off until the notification is turned on. A request that does not change the stored setting saves nothing and returns the state.  Turning the SMS channel on may need a confirmation of the user, see `is_sms_need_attention`.  Returns the state of the notification as the list of the notifications shows it.
 */
class MailPatternChannelModel extends WlModelAbstract
{
  /**
   * The notification type.
   *
   * One of {@link RsMailSid} constants. It must be a type of the pages of the client notifications, of the staff
   * notifications or of the business notifications.
   *
   * @post post
   * @var int
   */
  public $id_mail = 0;

  /**
   * What to turn on or off.
   *
   * `ALL` - the whole notification, `MAIL` - the email channel, `PUSH` - the push channel, `SMS` - the SMS channel.
   * A channel that the notification type does not have is not accepted.
   *
   * @post post
   * @var int
   * @see RsMailFormSid::ALL
   * @see RsMailFormSid::MAIL
   * @see RsMailFormSid::PUSH
   * @see RsMailFormSid::SMS
   */
  public $id_mail_form = 0;

  /**
   * `true` to turn on, `false` to turn off.
   *
   * @post post
   * @var bool
   */
  public $is_active = false;

  /**
   * Whether the email channel is shown on.
   *
   * `false` also when the whole notification is off.
   *
   * @post result
   * @var bool
   */
  public $is_mail = false;

  /**
   * Whether the whole notification is off.
   *
   * @post result
   * @var bool
   */
  public $is_off = false;

  /**
   * Whether the push channel is shown on.
   *
   * `false` also when the whole notification is off, and when the notification type has no push channel.
   *
   * @post result
   * @var bool
   */
  public $is_push = false;

  /**
   * Whether the SMS channel is shown on.
   *
   * `false` also when the whole notification is off, when the notification type has no SMS channel, and for a
   * business on trial that has not changed the notification yet.
   *
   * @post result
   * @var bool
   */
  public $is_sms = false;

  /**
   * Whether the user has confirmed turning the SMS channel on.
   *
   * Read only when the SMS channel is turned on. See {@link MailPatternChannelModel::$is_sms_need_attention}.
   *
   * @post post
   * @var bool
   */
  public $is_sms_confirm = false;

  /**
   * Whether turning the SMS channel on needs a confirmation of the user.
   *
   * `true` when the text of the SMS is longer than one message or holds a variable, so that it may be charged as
   * several messages, and {@link MailPatternChannelModel::$is_sms_confirm} is `false`. Nothing is saved then: send
   * the request again with {@link MailPatternChannelModel::$is_sms_confirm} set to `true` after the user agrees.
   *
   * @post result
   * @var bool
   */
  public $is_sms_need_attention = false;

  /**
   * Key of the business.
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the settings of the notification.
   *
   * On the input: key of the variant of the notification, as {@link MailPatternChannelListModel} gives it. Required
   * for a notification type with variants and not read for other types.
   *
   * On the output: key of the settings of the notification of the business. Empty when the business has no
   * settings of its own for the notification, because nothing was saved.
   *
   * @post post,result
   * @var string
   */
  public $k_mail_pattern = '';
}

?>