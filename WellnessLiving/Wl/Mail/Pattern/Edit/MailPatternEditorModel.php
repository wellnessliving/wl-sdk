<?php

namespace WellnessLiving\Wl\Mail\Pattern\Edit;

use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsMailCopySid;
use WellnessLiving\Wl\RsMailSid;

/**
 * API that reads and edits the template of one notification that the clients of a business get by email, SMS and
 * push notification.
 *
 * The template is the one of the whole business: the templates of a location are not read and not changed. A
 * notification type that has one template in a business is given by its type alone. A notification type that may
 * have several templates in a business is given by the key of one of them; a template of the system of such a type is
 * not changed by an edit, its copy for the business is created instead.
 *
 * @method WlModelRequest get() Reads the template of one notification of a business.  Returns every field that a POST request changes, as the template stores it. When the business has no template of its own, the result holds the template that the business uses now: the template of the system or the default one, with the name and the address of the business as the sender.  A notification type that may have several templates in one business is read by the key of one of them. The caller is a system administrator, or a staff member of the business with the privilege to manage the emails of the marketing.
 * @method WlModelRequest post() Changes the template of one notification of a business.  A field that is not sent, or is `null`, keeps its stored value. The checks are the ones of the editor of the templates: the subject, the HTML, the SMS and the push notification that are turned on must not be empty, the texts must fit their limits, the delay and the settings must be valid for the notification type, and the client types and the client groups must be of the business. A field that the notification type does not have is refused.  When the business has no template of its own, the template is created from the template that the business uses now. A template of the system of a notification type that may have several templates is copied for the business. The result holds the saved template.  The business needs a paid plan of the level Standard or higher, and it must not be in its trial. The caller is a system administrator, or a staff member of the business with the privilege to manage the emails of the marketing.
 */
class MailPatternEditorModel extends WlModelAbstract
{
  /**
   * The settings of the notification type to change. Keys are the names of the settings, as
   * {@link MailPatternEditorModel::$a_template} returns them in `a_config`; a setting that is not sent keeps its value.
   *
   * A setting whose name starts with `a_` is a list. The setting `a_before` is the list of the reminders, each an
   * array with the integer `i_before` and the unit `id_duration_delay` (one of the constants `MINUTE`, `HOUR` and
   * `DAY` of {@link ADurationSid}). Any other setting is a string; `true` and `false` are taken as `'1'` and `'0'`.
   *
   * `null` to keep all the settings.
   *
   * @post post
   * @var array<string, mixed>|null
   */
  public $a_config = null;

  /**
   * The client types to whom the notification is sent, when {@link MailPatternEditorModel::$is_login_type} is
   * `true`. Each item is the key of an active client type of the business.
   *
   * `null` to keep the stored list.
   *
   * @post post
   * @var string[]|null
   */
  public $a_login_type = null;

  /**
   * The client groups to whom the notification is sent, when {@link MailPatternEditorModel::$is_member_group} is
   * `true`. Each item is the key of a client group of the business.
   *
   * `null` to keep the stored list.
   *
   * @post post
   * @var string[]|null
   */
  public $a_member_group = null;

  /**
   * The template as it is stored, after the change for a POST request: 
   *
   * <dl>
   *   <dt>array<string, mixed> `a_config`</dt>
   *   <dd>
   *     The settings of the notification type: keys are the names of the settings, values are their values. A
   * setting that the template does not store has its default value. See
   * {@link MailPatternEditorModel::$a_config} for the form of the values.
   *   </dd>
   * 
   *   <dt>string[] `a_login_type`</dt>
   *   <dd>The keys of the client types to whom the notification is sent.</dd>
   * 
   *   <dt>string[] `a_member_group`</dt>
   *   <dd>The keys of the client groups to whom the notification is sent.</dd>
   * 
   *   <dt>int `i_delay`</dt>
   *   <dd>The delay of the sending, in the units of `id_duration_delay`.</dd>
   * 
   *   <dt>int `id_duration_delay`</dt>
   *   <dd>The unit of the delay. One of {@link ADurationSid} constants. `0` if the delay has no unit.</dd>
   * 
   *   <dt>int `id_mail_copy_business`</dt>
   *   <dd>
   *     How a copy of the email is sent to the business. One of {@link RsMailCopySid} constants. `0` if no copy
   * is sent.
   *   </dd>
   * 
   *   <dt>int `id_mail_copy_staff`</dt>
   *   <dd>
   *     How a copy of the email is sent to the staff member. One of {@link RsMailCopySid} constants. `0` if no
   * copy is sent.
   *   </dd>
   * 
   *   <dt>bool `is_login_type`</dt>
   *   <dd>`true` if the notification is sent only to the client types of `a_login_type`.</dd>
   * 
   *   <dt>bool `is_mail`</dt>
   *   <dd>`true` if the notification is sent by email.</dd>
   * 
   *   <dt>bool `is_member_group`</dt>
   *   <dd>`true` if the notification is sent only to the client groups of `a_member_group`.</dd>
   * 
   *   <dt>bool `is_push`</dt>
   *   <dd>`true` if the notification is sent as a push notification.</dd>
   * 
   *   <dt>bool `is_sms`</dt>
   *   <dd>`true` if the notification is sent by SMS.</dd>
   * 
   *   <dt>string `s_business_mail`</dt>
   *   <dd>The addresses that get the copy of the email for the business.</dd>
   * 
   *   <dt>string `s_business_name`</dt>
   *   <dd>The name of the sender of the email.</dd>
   * 
   *   <dt>string `s_business_reply`</dt>
   *   <dd>The address to which the client replies.</dd>
   * 
   *   <dt>string `s_describe`</dt>
   *   <dd>The description of the notification.</dd>
   * 
   *   <dt>string `s_html`</dt>
   *   <dd>The HTML of the email.</dd>
   * 
   *   <dt>string `s_push`</dt>
   *   <dd>The text of the push notification.</dd>
   * 
   *   <dt>string `s_sms`</dt>
   *   <dd>The text of the SMS.</dd>
   * 
   *   <dt>string `s_subject`</dt>
   *   <dd>The subject of the email.</dd>
   * 
   *   <dt>string `s_text`</dt>
   *   <dd>The plain text of the email.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array
   */
  public $a_template = [];

  /**
   * The delay of the sending, in the units of {@link MailPatternEditorModel::$id_duration_delay}.
   *
   * `null` to keep the stored delay.
   *
   * @post post
   * @var int|null
   */
  public $i_delay = null;

  /**
   * The unit of the delay. One of {@link ADurationSid} constants. `0` if the delay has no unit.
   *
   * `null` to keep the stored unit.
   *
   * @post post
   * @var int|null
   */
  public $id_duration_delay = null;

  /**
   * The notification type. One of {@link RsMailSid} constants.
   *
   * Only a notification that the clients get is accepted: the notifications of the staff and of the automated
   * marketing are refused.
   *
   * `null` when it is not passed: the request is then refused.
   *
   * @get get
   * @post get
   * @var int|null
   */
  public $id_mail = null;

  /**
   * How a copy of the email is sent to the business. One of {@link RsMailCopySid} constants. `0` if no copy is
   * sent.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var int|null
   */
  public $id_mail_copy_business = null;

  /**
   * How a copy of the email is sent to the staff member. One of {@link RsMailCopySid} constants. `0` if no copy is
   * sent.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var int|null
   */
  public $id_mail_copy_staff = null;

  /**
   * `true` if the notification is sent only to the client types of {@link MailPatternEditorModel::$a_login_type},
   * `false` if it is not limited by the client type.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var bool|null
   */
  public $is_login_type = null;

  /**
   * `true` if the notification is sent by email, `false` otherwise.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var bool|null
   */
  public $is_mail = null;

  /**
   * `true` if the notification is sent only to the client groups of {@link MailPatternEditorModel::$a_member_group},
   * `false` if it is not limited by the client group.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var bool|null
   */
  public $is_member_group = null;

  /**
   * `true` if the notification is sent as a push notification, `false` otherwise.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var bool|null
   */
  public $is_push = null;

  /**
   * `true` to apply the change also to the notifications that are already planned to be sent, `false` to apply it
   * only to the notifications planned after the change.
   *
   * `true` is accepted only for a template that the business already has, of a notification type that allows it.
   *
   * @post post
   * @var bool
   */
  public $is_send_affected = false;

  /**
   * `true` if the notification is sent by SMS, `false` otherwise.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var bool|null
   */
  public $is_sms = null;

  /**
   * `true` if the business agrees that the SMS of the notification may cost more: it is longer than one SMS or has
   * variables. `false` if the business did not agree: the change is then refused when the SMS may cost more and the
   * business pays for such messages.
   *
   * @post post
   * @var bool
   */
  public $is_sms_confirm = false;

  /**
   * Key of the business whose template is read or changed.
   *
   * `null` when it is not passed: the request is then refused.
   *
   * @get get
   * @post get
   * @var string|null
   */
  public $k_business = null;

  /**
   * Key of the template.
   *
   * Required for a notification type that may have several templates in one business: the key of a template of the
   * business, or of a template of the system, whose copy for the business is then read and changed. For any other
   * notification type it is either `null` or the key of the template of the business.
   *
   * @get get
   * @post get
   * @var string|null
   */
  public $k_mail_pattern = null;

  /**
   * Key of the template of the business that holds {@link MailPatternEditorModel::$a_template}.
   *
   * `null` if the business has no template of its own yet: the result then holds the template that the business
   * uses now.
   *
   * @get result
   * @post result
   * @var string|null
   */
  public $k_mail_pattern_business = null;

  /**
   * The addresses that get the copy of the email for the business, separated by commas.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var string|null
   */
  public $s_business_mail = null;

  /**
   * The name of the sender of the email.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var string|null
   */
  public $s_business_name = null;

  /**
   * The address to which the client replies.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var string|null
   */
  public $s_business_reply = null;

  /**
   * The description of the notification. Accepted only from a user who edits the templates of the system. At most
   * 65535 bytes.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var string|null
   */
  public $s_describe = null;

  /**
   * The HTML of the email. A change of the HTML clears the design of the email made in the visual editor.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var string|null
   */
  public $s_html = null;

  /**
   * The text of the push notification.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var string|null
   */
  public $s_push = null;

  /**
   * The text of the SMS.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var string|null
   */
  public $s_sms = null;

  /**
   * The subject of the email.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var string|null
   */
  public $s_subject = null;

  /**
   * The plain text of the email. At most 102400 bytes.
   *
   * `null` to keep the stored value.
   *
   * @post post
   * @var string|null
   */
  public $s_text = null;
}

?>