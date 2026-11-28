<?php

namespace WellnessLiving\Wl\Profile\Edit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Model to change user's password.
 *
 * @method WlModelRequest post() Saves new password for user.  Changes the user's password after verifying the current one, enforcing complexity and  length rules, and sends a password-change notification email. The old password check can  be skipped by staff with the appropriate access level.  The password of another person is changed by staff only within the business  {@link \Wl\Profile\Edit\EditPasswordApi::$k_business}, where the business allows staff to modify passwords and the person is a  client of this business only (in a franchise, of the franchisor and this franchisee only, and not a staff  member); without a business, only by an administrator of WellnessLiving. The password of an administrator is  changed by nobody but the administrator themself.
 */
class EditPasswordModel extends WlModelAbstract
{
  /**
   * Checks if the current password is required or not to update the password.
   *
   * @post post
   * @var bool
   */
  public $is_old_password_required = true;

  /**
   * The key ID of business where actions take place.
   * Business is necessary for mail sending only.
   *
   * @post post
   * @var string
   */
  public $k_business = '0';

  /**
   * The confirmation of new password.
   *
   * @post post
   * @var string
   */
  public $s_password_confirm = '';

  /**
   * The new password.
   *
   * @post post
   * @var string
   */
  public $s_password_new = '';

  /**
   * The old password.
   *
   * @post post
   * @var string
   */
  public $s_password_old = '';

  /**
   * The user key.
   *
   * @post post
   * @var string
   */
  public $uid = '0';
}

?>