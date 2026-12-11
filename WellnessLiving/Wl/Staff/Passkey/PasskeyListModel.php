<?php

namespace WellnessLiving\Wl\Staff\Passkey;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * List of the passkeys of all active staff members of a business, for the staff members who may manage them.
 *
 * Removing a passkey is done by {@link \Core\Passport\Passkey\PasskeyCredentialApi::delete()}, which checks the same
 * rules again.
 *
 * @method WlModelRequest get() Lists the passkeys of the active staff members of the business.  Only staff members who have passkeys are listed. The list does not depend on whether passkey sign-in is enabled for the business: the passkeys that exist stay visible and removable after the option is turned off. The staff members whose passkeys the signed-in user may not remove are listed too, with `can_remove` set to `false`: the user sees that they exist, and the removal stays refused by {@link \Core\Passport\Passkey\PasskeyCredentialApi::delete()}.
 */
class PasskeyListModel extends WlModelAbstract
{
  /**
   * Active staff members of the business who have at least one active passkey, sorted by name.
   *
   * <dl>
   *   <dt>array[] `a_passkey`</dt>
   *   <dd>
   *     Active passkeys of the staff member, in the order of creation:
   *     <dl>
   *       <dt>string `dtu_create`</dt>
   *       <dd>Date and time when the passkey was registered.</dd>
   * 
   *       <dt>string|null `dtu_last_use`</dt>
   *       <dd>Date and time when the passkey was last used to sign in, or `null` if it was never used.</dd>
   * 
   *       <dt>string `k_passkey_credential`</dt>
   *       <dd>Passkey key. </dd>
   * 
   *       <dt>string `text_device`</dt>
   *       <dd>Name of the passkey.</dd>
   * 
   *       <dt>string `text_provider`</dt>
   *       <dd>
   *         Name of the provider of the authenticator (for example the password manager) in the current language, or
   * an empty string if the provider is not known, which includes the passkeys registered before the provider
   * was recorded.
   *       </dd>
   * 
   *       <dt>string `url_icon_dark`</dt>
   *       <dd>
   *         URL of the icon of the provider for a dark theme, or an empty string if the provider is not known or has
   * no such icon.
   *       </dd>
   * 
   *       <dt>string `url_icon_light`</dt>
   *       <dd>
   *         URL of the icon of the provider for a light theme, or an empty string if the provider is not known or has
   * no such icon.
   *       </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>bool `can_remove`</dt>
   *   <dd>
   *     Whether the signed-in user may remove the passkeys of this staff member.
   * The same rule is applied by the removal itself.
   * 
   *   </dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>Full name of the staff member.</dd>
   * 
   *   <dt>string `text_role`</dt>
   *   <dd>Business role of the staff member, or an empty string if no role is assigned.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>Staff member key. </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_staff = [];

  /**
   * Key of the business whose staff passkeys to list.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>