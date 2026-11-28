<?php

namespace WellnessLiving\Wl\Login\Agree;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Saves the user's agreement to the online waiver.
 *
 * @method WlModelRequest get() Returns text of business liability release if business has liability release and if user did not agree to this liability release.  Accepts the business key and the user key, validates both, and returns the rendered HTML of the liability release contract if one is configured and the user has not yet agreed to it. If the user has already agreed, the response will have an empty `html_contract` field.
 * @method WlModelRequest post() Saves the user's agreement to the online waiver.  Accepts the user's base64-encoded signature image and an optional electronic-signature consent flag, validates both, records the agreement date and signature in the database, and sends a waiver confirmation notification.  The agreement also records who signed the waiver for the user. Nobody is recorded when the user signs themselves. A relative of the user who signs the waiver is recorded as the signer, and `uid_sign` is ignored. Otherwise (a staff member or an administrator signs the waiver) the main contact sent in `uid_sign` is recorded, and nobody when `uid_sign` is empty; the request is refused when that main contact is not a relative of the user in the business.
 */
class AgreeModel extends WlModelAbstract
{
  /**
   * Formatted text of business liability release. Not empty if the business has a liability release and if the user did not agree to this liability release.
   *
   * @get result
   * @var string
   */
  public $html_contract = '';

  /**
   * `false` if the user has not agreed to use Electronic Signatures,
   * `true` if the user has agreed to use Electronic Signatures,
   * `null` otherwise.
   *
   * @post post
   * @var bool|null
   */
  public $is_agree = null;

  /**
   * The key of business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '0';

  /**
   * The base64-encoded user's signature image from the signature pad as a PNG file.
   *
   * @post post
   * @var string
   */
  public $s_signature = '';

  /**
   * The user's key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $uid = '0';

  /**
   * Key of the main contact who signs the waiver for the user.
   *
   * Read only when the current user is neither the user nor a relative of the user (a staff member or an
   * administrator signs the waiver at the kiosk). Must be a relative of the user in the business. `null` or an empty
   * value to record no signer. When the current user is a relative of the user, the current user is recorded as the
   * signer, and this value is ignored. 
   *
   * @post post
   * @var string|null
   */
  public $uid_sign = null;
}

?>