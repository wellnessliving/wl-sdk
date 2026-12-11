<?php

namespace WellnessLiving\Core\Passport\Passkey;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Manages the signed-in staff member's own passkey credentials, for the account-settings UI, and the credentials of
 * another user where the project configuration allows it.
 *
 * @method WlModelRequest delete() Revokes one of the signed-in user's passkey credentials.  Deletes the row of the credential. The audit of the removal is the entry of the sign-in log written by `PassportPasskey::logWrite()`, not the row. A credential of another user can be revoked only if {@link \Core\Passport\Passkey\PasskeyConfigAbstract::checkManage()} allows it.
 * @method WlModelRequest get() Lists the user's registered passkey credentials.  Includes credentials revoked before revoking started to delete the row.
 * @method WlModelRequest put() Renames one of the signed-in user's own passkey credentials.  Saves the new name as it is entered, even if another passkey of the user has the same name, so no number is added. A passkey of another user cannot be renamed, whatever the project configuration allows to manage. The rename is not written to the sign-in log: the log has only the entries of adding and removing a passkey.
 */
class PasskeyCredentialModel extends WlModelAbstract
{
  /**
   * List of the signed-in user's registered passkey credentials.
   *
   * <dl>
   *   <dt>string `dtu_create`</dt>
   *   <dd>Date and time when this credential was registered.</dd>
   * 
   *   <dt>string|null `dtu_last_use`</dt>
   *   <dd>Date and time when this credential was last used to sign in, or `null` if never used.</dd>
   * 
   *   <dt>int `id_device_type`</dt>
   *   <dd>One of {@link PasskeyDeviceTypeEnum} values.</dd>
   * 
   *   <dt>int `id_status`</dt>
   *   <dd>One of {@link PasskeyCredentialStatusEnum} values.</dd>
   * 
   *   <dt>bool `is_backed_up`</dt>
   *   <dd>`true` if the credential is currently backed up.</dd>
   * 
   *   <dt>string `k_passkey_credential`</dt>
   *   <dd>Credential key. </dd>
   * 
   *   <dt>string `s_credential_id`</dt>
   *   <dd>
   *     `WebAuthn` credential ID, base64url encoded without padding. Clients pass it to the signal methods of
   *  `WebAuthn` (for example `PublicKeyCredential.signalUnknownCredential()`) after the credential is revoked,
   *  so the device deletes its copy of the passkey.
   *   </dd>
   * 
   *   <dt>string `s_user_handle`</dt>
   *   <dd>
   *     `WebAuthn` user handle (`user.id`) stored with the passkey on the device, base64url encoded without padding.
   *  The same for every credential of the user, and equal to {@link PasskeyCredentialModel::$s_user_handle}.
   *   </dd>
   * 
   *   <dt>string `text_device`</dt>
   *   <dd>
   *
   *   </dd>
   * 
   *   <dt>string `text_provider`</dt>
   *   <dd>
   *     Name of the provider of the authenticator (for example the password manager) in the current language, or an
   *  empty string if the provider is not known, which includes the passkeys registered before the provider was
   *  recorded. Unlike `text_device` it is not changed by the user.
   *   </dd>
   * 
   *   <dt>string `url_icon_dark`</dt>
   *   <dd>
   *     URL of the icon of the provider for a dark theme, or an empty string if the provider is not known or has no
   *  such icon.
   *   </dd>
   * 
   *   <dt>string `url_icon_light`</dt>
   *   <dd>
   *     URL of the icon of the provider for a light theme, or an empty string if the provider is not known or has no
   *  such icon.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_credential = [];

  /**
   * JSON-encoded structure with any additional information required by the project-specific
   * passkey configuration class, for example `k_business` in `Wl`.
   *
   * Needed to list, to rename and to revoke passkeys, the own ones included, because the project configuration decides who may
   * manage them; empty only if the project configuration requires no additional information.
   *
   * @delete get
   * @get get
   * @put get
   * @var string
   */
  public $json_context = '';

  /**
   * Key of the credential to revoke or to rename.
   *
   * Only used to revoke or to rename a credential.
   *
   * @delete get
   * @put get
   * @var string
   */
  public $k_passkey_credential = '';

  /**
   * Relying Party ID of the passkeys, the `rpId` the `WebAuthn` signal methods need.
   *
   * Filled when listing the credentials. The same for every credential and for every client of the environment.
   *
   * @get result
   * @var string
   */
  public $s_rp_id = '';

  /**
   * `WebAuthn` user handle (`user.id`) of the listed user, base64url encoded without padding.
   *
   * Filled when listing the credentials, even if the list is empty, so a client can find and delete the passkeys it
   * stores for this user that were revoked elsewhere (by another staff member, on another device).
   *
   * @get result
   * @var string
   */
  public $s_user_handle = '';

  /**
   * New name of the credential, 1 to 50 characters, without the spaces at the beginning and at the end.
   *
   * Only used to rename a credential. It is saved as it is entered, even if another passkey of the user has the
   * same name.
   *
   * @put post
   * @var string
   */
  public $text_device = '';

  /**
   * Key of the user whose passkey credentials to manage. `'0'` or empty string to use the
   * currently signed-in user.
   *
   * @delete get
   * @get get
   * @var string
   */
  public $uid = '';
}

?>