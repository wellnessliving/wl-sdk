<?php

namespace WellnessLiving\Wl\Mail\Campaign;

use WellnessLiving\Core\Push\StatusSid;
use WellnessLiving\Core\Sms\SmsStatusSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Contact\ContactSid;
use WellnessLiving\Wl\RsMailHistorySid;

/**
 * Recipients of a campaign: each e-mail, SMS and push notification that the campaign sent, with its delivery status.
 *
 * The list is read-only. It holds neither the addresses nor the texts of the messages. The messages of the campaign
 * that were not sent yet to anybody are not listed.
 *
 * @method WlModelRequest get() Lists the messages that the campaign sent and the delivery status of each one.  The list is paged: a page holds {@link \Wl\Mail\Campaign\CampaignRecipientListApi::PAGE_SIZE} messages, and the page with the number {@link \Wl\Mail\Campaign\CampaignRecipientListApi::$i_page} is returned, the newest messages first. The messages of the same moment are ordered by the recipient. An e-mail that was sent to an address without a user is not listed. The current user must be a staff member of the business, and the plan of the business must give the access to the campaigns.
 */
class CampaignRecipientListModel extends WlModelAbstract
{
  /**
   * Messages of the campaign on the requested page, the newest first.
   *
   * <dl>
   *   <dt>string `dtu_date`</dt>
   *   <dd>Date and time of the message record, in UTC.</dd>
   * 
   *   <dt>int `id_channel`</dt>
   *   <dd>Channel of the message: e-mail, SMS or push notification. One of {@link ContactSid} constants.</dd>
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
   *   <dt>string `text_name`</dt>
   *   <dd>Full name of the recipient. An empty string if the user does not exist any more.</dd>
   * 
   *   <dt>string `text_reason`</dt>
   *   <dd>Reason why the message was not delivered. An empty string if there is no such reason.</dd>
   * 
   *   <dt>string `text_status`</dt>
   *   <dd>Title of the status of the message.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>Key of the recipient.
   * </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_recipient = [];

  /**
   * Number of the messages of the campaign, the page not applied.
   *
   * `0` while
   * the campaign sent no message.
   *
   * @get result
   * @var int
   */
  public $i_count = 0;

  /**
   * Number of the page to return, `1` for the first one.
   *
   * A page beyond the end of the list is empty, while {@link CampaignRecipientListModel::$i_count} still tells how
   * many messages the campaign has.
   *
   * @get get
   * @var int
   */
  public $i_page = 1;

  /**
   * Key of the business of the campaign.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the campaign whose recipients to list.
   *
   * @get get
   * @var string
   */
  public $k_mail_pattern_live = '';
}

?>