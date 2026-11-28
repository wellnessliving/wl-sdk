<?php

namespace WellnessLiving\Wl\Profile\Waiver;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Entry point to get list of subscribed waivers.
 *
 * @method WlModelRequest get() Gets list of subscribed waivers.  Validates the business and the user, then checks that the current user has access to view  the profile. When the business belongs to a franchise that shares waivers across all  franchise locations, waivers are loaded from the franchisor business instead. Each waiver  includes the local and UTC agreement dates, the rendered contract text, the IP address used  to sign, whether the signature is old, the user who signed it for the client, and a link to  the signature image, along with the minor age configured for parent or guardian consent.
 */
class WaiverModel extends WlModelAbstract
{
  /**
   * List of subscribed waivers. Every element has next keys:
   *
   * <dl>
   *   <dt>string `dt_agree_local`</dt>
   *   <dd>Agreement date in business timezone.</dd>
   * 
   *   <dt>string `dt_agree_utc`</dt>
   *   <dd>Agreement date in UTC.</dd>
   * 
   *   <dt>string `html_contract`</dt>
   *   <dd>Contract text.</dd>
   * 
   *   <dt>string `ip_agree`</dt>
   *   <dd>IP address from which agreement was done.</dd>
   * 
   *   <dt>bool `is_agree`</dt>
   *   <dd>`true` if the waiver is signed, `false` if the agreement has no date of the signature.</dd>
   * 
   *   <dt>bool `is_old`</dt>
   *   <dd>
   *     `true` if this signature no longer counts: the waiver of the business was edited or replaced after it, or a
   * relation of the user was removed while the waiver had been signed by a relative. `false` if the signature
   * is actual.
   *   </dd>
   * 
   *   <dt>string `s_name`</dt>
   *   <dd>
   *     Full name of the user who signed the waiver, as plain text and not escaped. It is the name of the user to get
   * information for, if he signed the waiver himself.
   *   </dd>
   * 
   *   <dt>string `text_sign_for`</dt>
   *   <dd>
   *     Full name of the user to get information for, as plain text and not escaped, if a relative signed the waiver
   * on his behalf. Empty if the user signed the waiver himself.
   *   </dd>
   * 
   *   <dt>string|null `uid_sign`</dt>
   *   <dd>
   *     Key of the user who signed the waiver for this user, for example the parent of a minor.
   * `null` if no signer is recorded: the user signed the waiver themselves.
   * 
   *   </dd>
   * 
   *   <dt>string `url_signature`</dt>
   *   <dd>URL to agreement signature.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_waiver;

  /**
   * Age of minor which documents can be signed by parent or legal guardian.
   *
   * @get result
   * @var int
   */
  public $i_minor_age;

  /**
   * Business to get information for.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * User to get information for.
   *
   * @get get
   * @var string
   */
  public $uid = '0';
}

?>