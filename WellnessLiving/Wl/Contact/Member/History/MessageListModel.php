<?php

namespace WellnessLiving\Wl\Contact\Member\History;

use WellnessLiving\Core\Push\StatusSid;
use WellnessLiving\Core\Sms\SmsStatusSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Contact\ContactSid;
use WellnessLiving\Wl\RsMailHistorySid;
use WellnessLiving\Wl\RsMailSid;

/**
 * Messages that a business sent to one client: the e-mails, the SMS and the push notifications, the newest first.
 *
 * The list is read-only and shows the delivery status of each message. It holds neither the addresses nor the texts
 * of the messages. Contacts logged by hand and inbound SMS are not listed.
 *
 * @method WlModelRequest get() Lists the messages that the business sent to the client in the period.  The list is paged: a page holds {@link \Wl\Contact\Member\History\MessageListApi::PAGE_SIZE} messages, and the page with the number {@link \Wl\Contact\Member\History\MessageListApi::$i_page} is returned, the newest messages first. The messages of the same moment are ordered by the channel. The current user must be a staff member of the business who may see the client report or the profile of the client.
 */
class MessageListModel extends WlModelAbstract
{
  /**
   * Messages of the requested page, the newest first.
   *
   * <dl>
   *   <dt>string `dtu_date`</dt>
   *   <dd>Date and time of the message, in UTC. For a sent e-mail it is the time when the e-mail was sent.</dd>
   * 
   *   <dt>int `id_channel`</dt>
   *   <dd>Channel of the message: e-mail, SMS or push notification. One of {@link ContactSid} constants.</dd>
   * 
   *   <dt>int `id_mail`</dt>
   *   <dd>Type of the message. One of {@link RsMailSid} constants.</dd>
   * 
   *   <dt>int|null `id_mail_history`</dt>
   *   <dd>Status of an e-mail. One of {@link RsMailHistorySid} constants.
   * `null` if the message is not an e-mail.</dd>
   * 
   *   <dt>int|null `id_push_status`</dt>
   *   <dd>
   *     Status of a push notification. One of {@link StatusSid} constants.
   * `null` if the message is not a push notification.
   *   </dd>
   * 
   *   <dt>int|null `id_sms_status`</dt>
   *   <dd>Status of an SMS. One of {@link SmsStatusSid} constants.
   * `null` if the message is not an SMS.</dd>
   * 
   *   <dt>string|null `k_mail_pattern_live`</dt>
   *   <dd>
   *     Key of the campaign that sent the message. `null` if the message was sent without a campaign.
   * 
   *   </dd>
   * 
   *   <dt>string `text_reason`</dt>
   *   <dd>Reason why the message was not delivered. An empty string if there is no such reason.</dd>
   * 
   *   <dt>string `text_status`</dt>
   *   <dd>Title of the status of the message.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Name of the message: the name of the campaign, of the automation or of the notification.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_message = [];

  /**
   * Last day of the period of the messages, in the format `YYYY-MM-DD`, the day included.
   *
   * The days are the days of the business. Required. The period is at most
   *
   * @get get
   * @var string|null
   */
  public $dl_end = null;

  /**
   * First day of the period of the messages, in the format `YYYY-MM-DD`, the day included.
   *
   * The days are the days of the business. Required.
   *
   * @get get
   * @var string|null
   */
  public $dl_start = null;

  /**
   * Number of the messages of the period, the page not applied.
   *
   * `0` while the client
   * has no messages in the period.
   *
   * @get result
   * @var int
   */
  public $i_count = 0;

  /**
   * Number of the page to return, `1` for the first one.
   *
   * A page beyond the end of the list is empty, while {@link MessageListModel::$i_count} still tells how many
   * messages the period has.
   *
   * @get get
   * @var int
   */
  public $i_page = 1;

  /**
   * Key of the business whose messages to list.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the client whose messages to list.
   *
   * @get get
   * @var string
   */
  public $uid = '';
}

?>