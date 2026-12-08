<?php

namespace WellnessLiving\Wl\Mail\Pattern\Edit;

use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsMailGroupSid;
use WellnessLiving\Wl\RsMailPageSid;
use WellnessLiving\Wl\RsMailSid;

/**
 * Lists the default notifications of a business on one page, with the state of each one and of its channels.
 *
 * A default notification is a notification type of the pages of the client notifications, of the staff notifications
 * and of the business notifications. The state is the one that the list of the notifications shows. Use
 * {@link MailPatternChannelModel} to change it.
 *
 * @method WlModelRequest get() Lists the default notifications of a business on one page.  Every item gives the notification type, its group, the channels that it has, and the state of the notification and of its channels as the list of the notifications shows it. A business that has not changed a notification gets the state that it sends: the system settings of the notification.
 */
class MailPatternChannelListModel extends WlModelAbstract
{
  /**
   * The notifications of the page.
   *
   * One item for a notification type without variants. For a notification type with variants, one item for each
   * variant of the business; one item for the system variant when the business has none.
   *
   * Every element has the following keys: 
   *
   * <dl>
   *   <dt>bool `has_mail`</dt>
   *   <dd>Whether the notification type has the email channel.</dd>
   * 
   *   <dt>bool `has_push`</dt>
   *   <dd>Whether the notification type has the push channel.</dd>
   * 
   *   <dt>bool `has_sms`</dt>
   *   <dd>Whether the notification type has the SMS channel.</dd>
   * 
   *   <dt>int `i_delay`</dt>
   *   <dd>Delay of the variant, in the units of `id_duration_delay`. Only for a notification type with variants.</dd>
   * 
   *   <dt>int|null `id_duration_delay`</dt>
   *   <dd>
   *     Unit of the delay of the variant. One of {@link ADurationSid} constants. `null` for a variant without a
   * delay. Only for a notification type with variants.
   *   </dd>
   * 
   *   <dt>int `id_mail`</dt>
   *   <dd>The notification type. One of {@link RsMailSid} constants.</dd>
   * 
   *   <dt>int `id_mail_group`</dt>
   *   <dd>The group of the notification on the page. One of {@link RsMailGroupSid} constants.</dd>
   * 
   *   <dt>bool `is_mail`</dt>
   *   <dd>Whether the email channel is shown on. `false` also when the whole notification is off.</dd>
   * 
   *   <dt>bool `is_off`</dt>
   *   <dd>Whether the whole notification is off.</dd>
   * 
   *   <dt>bool `is_push`</dt>
   *   <dd>
   *     Whether the push channel is shown on. `false` also when the whole notification is off, and when the
   * notification type has no push channel.
   *   </dd>
   * 
   *   <dt>bool `is_sms`</dt>
   *   <dd>
   *     Whether the SMS channel is shown on. `false` also when the whole notification is off, when the notification
   * type has no SMS channel, and for a business on trial that has not changed the notification yet.
   *   </dd>
   * 
   *   <dt>string `k_mail_pattern`</dt>
   *   <dd>
   *     Key of the settings of the notification: of the business, or of the system variant that the business
   * sends. Pass it to {@link MailPatternChannelModel} for a notification type with variants. Empty when the
   * business has no settings of its own for a notification type without variants.
   * 
   *   </dd>
   * 
   *   <dt>string `text_mail_group`</dt>
   *   <dd>Title of the group of the notification.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the notification.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_mail = [];

  /**
   * The page of the notifications.
   *
   * `ADMIN_BUSINESS` - the business notifications, `CLIENT_NOTIFICATION` - the client notifications,
   * `STAFF_NOTIFICATION` - the staff notifications.
   *
   * @get get
   * @var int
   * @see RsMailPageSid::ADMIN_BUSINESS
   * @see RsMailPageSid::CLIENT_NOTIFICATION
   * @see RsMailPageSid::STAFF_NOTIFICATION
   */
  public $id_mail_page = 0;

  /**
   * Key of the business.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>