<?php

namespace WellnessLiving\Wl\Login\Type;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Retrieves information about login types.
 *
 * A login type is basically a client type.
 * This information can be used to filter clients by their client type in the All Clients Report.
 *
 * @method WlModelRequest get() Gets a login types list of a business.  Returns all client types configured for the specified business, each with its key, title, client type ID, priority, predefined kind, and a deprecated membership flag. If `is_franchisor` is `true`, returns the combined login types of all franchisees under the franchisor business.
 */
class LoginTypeModel extends WlModelAbstract
{
  /**
   * A list of login types, keys, and information. Each element is an array with the following information:
   *
   * <dl>
   *   <dt>int|null `i_priority`</dt>
   *   <dd>
   *     The rank of the login type among the login types with the same `id_client_type`. A higher value ranks
   * higher: when several login types fit a client, the client gets the one with the highest rank.
   * If `is_franchisor` is `true`, the ranks compare only within the login types of one franchisee.
   * `null` for the predefined login types other than {@link SystemSid::ACTIVE}.
   *   </dd>
   * 
   *   <dt>int `id_client_type`</dt>
   *   <dd>Client Type ID. One of {@link ClientTypeSid} constants.</dd>
   * 
   *   <dt>int|null `id_login_type_system`</dt>
   *   <dd>
   *     The predefined kind of the login type. One of {@link SystemSid} constants.
   * `null` for a custom login type, created by the business.
   *   </dd>
   * 
   *   <dt>bool `is_member`</dt>
   *   <dd>
   *     Deprecated Use `id_client_type` instead.
   * It will be `1` if the record contains a type of member.
   * It will be `0` if record contains some other type of client.
   * It will be `null` if the record contains some type of prospect.
   *   </dd>
   * 
   *   <dt>string `k_login_type`</dt>
   *   <dd>The login type key.</dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>The name of the login type.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Same as `s_title` offset.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_login_type_list = [];

  /**
   * If `true`, this `k_business` is a franchisor, and login types of all franchisees should be returned.
   *
   * @get get
   * @var bool
   */
  public $is_franchisor = false;

  /**
   * The business key used internally by WellnessLiving.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>