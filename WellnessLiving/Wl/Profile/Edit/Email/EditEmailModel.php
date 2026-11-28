<?php

namespace WellnessLiving\Wl\Profile\Edit\Email;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Profile\Edit\EditModel;

/**
 * Checks if a user's email address is already used or changes a user’s login email address.
 *
 * This endpoint is rate limited. If the rate limit is exceeded, it won't return user information.
 *
 * While `get` request allows to check, whether user with the given email exists on the site, `post` allows to add it
 *   to the certain business, if it's not added yet. If client has all required by this business fields filled, it will
 *   be added right away. Otherwise it will add temporary access to this client, and you need to send all necessary fields
 *   with {@link EditModel} endpoint.
 *
 * @deprecated Use {@link EditEmail67Model} instead.
 *
 * @method WlModelRequest get() Checks if specified email address is busy.  Looks up whether the given email is already registered and returns user info, membership  status, staff flags, and password status if found; guest requests are subject to a per-IP  rate limit.
 * @method WlModelRequest post() Adds user to business.  Registers the found user as a member of the specified business. If required profile fields  are missing, grants temporary access until the profile is completed. Sends a welcome  notification once the user is fully registered.
 */
class EditEmailModel extends WlModelAbstract
{
  /**
   * List of business keys where a user is already a member.
   *
   * @get result
   * @var string[]
   */
  public $a_business_member_key = [];

  /**
   * Information about the user who occupies the specified email.
   * This will be empty if the email is free or if the rate limit has been reached.
   * Otherwise, has next keys:
   *
   * <dl>
   *   <dt>string `text_firstname`</dt>
   *   <dd>First name.</dd>
   * 
   *   <dt>string `text_lastname`</dt>
   *   <dd>Last name.</dd>
   * 
   *   <dt>string `text_phone`</dt>
   *   <dd>Phone.</dd>
   * 
   *   <dt>string `url_photo`</dt>
   *   <dd>URL to photo.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_user;

  /**
   * Shows, whether client was registered in the business: `true` if user was added to the business,
   * `false` if staff only received temporary access, because mandatory fields must be specified first.
   *
   * @get result
   * @post result
   * @var bool
   */
  public $is_added = false;

  /**
   * If `true`, the API is being used from backend. Otherwise, this will be `false`.
   *
   * @get get
   * @var bool
   */
  public $is_backend = true;

  /**
   * If `true`, the user who has the specified email is a client or a staff member of a business other than
   * {@link EditEmailModel::$k_business}, `false` - otherwise.
   *
   * The password of such a user can not be set when the user is added as a staff member of
   * {@link EditEmailModel::$k_business}. 
   *
   * @get result
   * @var bool
   */
  public $is_business_foreign = false;

  /**
   * If `true`, user is already a member of current business, `false` - otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_current_member = false;

  /**
   * If `true`, then the number of requests has exceeded the rate limit. Otherwise, this will be `false`.
   *
   * @get result
   * @var bool
   */
  public $is_limit;

  /**
   * If `true`, user, who has the specified email, has password set, `false` - otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_password_set = false;

  /**
   * If `true`, user, who has the specified email, is staff in current business, `false` - otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_staff = false;

  /**
   * If `true`, user, who has the specified email, is staff in any business, `false` - otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_staff_any_business = false;

  /**
   * If `true`, then the specified email is in use. Otherwise, this will be `false`.
   *
   * @get result
   * @var bool
   */
  public $is_use;

  /**
   * The business key where the check must be performed.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '0';

  /**
   * The email address to be checked.
   *
   * @get get
   * @var string
   */
  public $text_mail = '';

  /**
   * The key of user who has the specified email.
   * This will be `0` if the email is free or if the rate limit has been reached.
   *
   * @get result
   * @var string
   */
  public $uid_result;

  /**
   * The key of user whose email will be edited.
   * This will be `0` in the case of a new user creation.
   *
   * @get get
   * @post get
   * @var string
   */
  public $uid_want = '0';
}

?>