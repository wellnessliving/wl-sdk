<?php

namespace WellnessLiving\Wl\Login\Mail;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * An endpoint to check if an email address is used by member of a business.
 *
 * With {@link MailUseModel::$is_any_business} it checks instead whether the email address is used by any account of
 * `WellnessLiving`, whatever the business.
 *
 * @method WlModelRequest get() Checks if specified user exists in specified business.  Accepts a business key and an email address, validates both, and returns `true` if a user with that email is an active member of the business. Requests are rate-limited per IP unless the caller has the required privilege.  With {@link \Wl\Login\Mail\MailUseApi::$is_any_business} set to `true`, the membership in the business is not checked: only {@link \Wl\Login\Mail\MailUseApi::$is_use} is returned, `true` if the email address is used by an account of `WellnessLiving` that is not a virtual user. The business key is still required and validated, and the same rate limit applies.
 */
class MailUseModel extends WlModelAbstract
{
  /**
   * Whether to check the use of the email address by any account of `WellnessLiving` instead of the membership in
   * the business.
   *
   * `true` to fill only {@link MailUseModel::$is_use}, `false` to fill {@link MailUseModel::$is_exists} and
   * {@link MailUseModel::$uid_use}.
   *
   * @get get
   * @var bool
   */
  public $is_any_business = false;

  /**
   * If `true`, the user with the specified email address exists in specified business. Otherwise, this will
   * be `false`.
   *
   * `null` if {@link MailUseModel::$is_any_business} is `true`.
   *
   * @get result
   * @var bool|null
   */
  public $is_exists;

  /**
   * Whether the email address is used by an account of `WellnessLiving` that is not a virtual user, in any business
   * or in none.
   *
   * `true` if such an account exists, `false` otherwise. `null` if {@link MailUseModel::$is_any_business} is `false`.
   *
   * @get result
   * @var bool|null
   */
  public $is_use = null;

  /**
   * The business for which the email address search is being performed.
   *
   * @get get
   * @var string
   */
  public $k_business;

  /**
   * The email address to check for.
   *
   * @get get
   * @var string
   */
  public $text_mail;

  /**
   * Key of the user who using email within the business.
   *
   * `null` if the user is not found, if the current user can not see the profile of that user within the business,
   * or if {@link MailUseModel::$is_any_business} is `true`.
   *
   * @get result
   * @var string|null
   */
  public $uid_use = null;
}

?>