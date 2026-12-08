<?php

namespace WellnessLiving\Wl\Log\Service;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Mode\ModeSid;

/**
 * Adds an entry of Edit Log that a microservice writes about one of its entities.
 *
 * This is a restricted functionality: only the applications of the group {@link ApiApplicationGroup::WL_LOG_SERVICE}
 * may call it. If you need it, contact the support of the company.
 *
 * The title,
 * the fields, their types and the values come in the request, and the fields are stored once for the log class: a field
 * is added when a request names it first, and it is never removed.
 *
 * @method WlModelRequest post() Adds an entry to Edit Log.  Adds an entry of Edit Log about a change of an entity of a microservice: the title, the old and the new values of the fields. The fields that the entry uses are described in the request and are stored for the log class. This is a restricted functionality, available to the applications of the microservices only.
 */
class LogServiceElementModel extends WlModelAbstract
{
  /**
   * The fields that the entry uses.
   *
   * A field is described once for the log class: a name that is new is added after the existing ones, and for a name
   * that exists the title and the translations are overwritten. The type of a field never changes. A field is one
   * structure: 
   *
   * <dl>
   *   <dt>array<string, array> `a_label`</dt>
   *   <dd>
   *     The words that the values of the field are shown by. The key is the identifier of a word: lowercase Latin
   * letters, digits and underscores, begins with a letter, 64 characters at most. The value is: 
   * The words are stored for the field and merged by the identifier: a word is added or overwritten, and never
   * removed. The identifiers that a type takes: `on` and `off` for {@link LogServiceTypeEnum::BOOL} ("On" and
   * "Off" without them), `empty` for {@link LogServiceTypeEnum::TEXT_LIST} (the text of an empty list, nothing
   * without it), and any identifier for {@link LogServiceTypeEnum::OPTION}, one for each option; the other types
   * take none.
   *     <dl>
   *       <dt>array<string, string> `a_title_translation`</dt>
   *       <dd>Translations of the word, as `a_title_translation` of the request describes them.</dd>
   * 
   *       <dt>string `text_label`</dt>
   *       <dd>The word in English, 1 to 255 characters.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array<string, string> `a_title_translation`</dt>
   *   <dd>Translations of the title of the field, as `a_title_translation` of the request describes them.</dd>
   * 
   *   <dt>int `id_type`</dt>
   *   <dd>Type of the value of the field. One of {@link LogServiceTypeEnum} cases.</dd>
   * 
   *   <dt>string `s_field`</dt>
   *   <dd>
   *     Name of the field: lowercase Latin letters, digits and underscores, begins with a letter, 64 characters at most.
   *   </dd>
   * 
   *   <dt>string `text_field`</dt>
   *   <dd>Title of the field in English.</dd>
   * </dl>
   * @post post
   * @var array[]
   */
  public $a_field = [];

  /**
   * Translations of the title of the entry.
   *
   * The key is the sid of a language, the two letters of its code in lower case, for example `ru`; the value is the
   * title in that language. A reader sees the title in the language of their account where it is given, and in
   * English otherwise.
   *
   * @post post
   * @var array<string, string>
   */
  public $a_title_translation = [];

  /**
   * The new values of the fields after the change: the key is the name of a field, the value fits the type of the
   * field. A field that has no value is left out. Empty for a deleted entity.
   *
   * @post post
   * @var array<string, mixed>
   */
  public $a_value_new = [];

  /**
   * The old values of the fields before the change: the key is the name of a field, the value fits the type of the
   * field. A field that had no value is left out. Empty for a created entity.
   *
   * @post post
   * @var array<string, mixed>
   */
  public $a_value_old = [];

  /**
   * CID of the log class of the entity.
   *
   * @post post
   * @var int
   */
  public $cid_log = 0;

  /**
   * The source of the change. One of {@link ModeSid} constants: the Source column of Edit Log shows it.
   *
   * `0` (the default): {@link ModeSid::API} for a change of a user, {@link ModeSid::SYSTEM} for a change without an
   * actor.
   *
   * @post post
   * @var int
   */
  public $id_mode = 0;

  /**
   * The IP address, IPv4 or IPv6, of the person who made the change: the IP column of Edit Log shows it.
   *
   * Empty (the default): the address of the server that sends the request.
   *
   * @post post
   * @var string
   */
  public $ip_actor = '';

  /**
   * Key of the business whose entity has changed. 
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * Title of the entry in English.
   *
   * @post post
   * @var string
   */
  public $text_title = '';

  /**
   * Key of the user who made the change: a staff member, a client or anybody else. Empty for a change that the system made.
   *
   * @post post
   * @var string
   */
  public $uid_actor = '';
}

?>