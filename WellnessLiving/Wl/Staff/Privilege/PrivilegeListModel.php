<?php

namespace WellnessLiving\Wl\Staff\Privilege;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlPrivilegeRoleSid;
use WellnessLiving\Wl\WlPrivilegeSid;

/**
 * Can return list of admin or staff privileges and the staff role of a user in a business.
 *
 * The signed-in user can check their own privileges. A `WellnessLiving` administrator can check the privileges of any
 * user. A staff member with the {@link WlPrivilegeSid::STAFF_ROLE_EDIT} privilege in the business can check the
 * privileges of another active staff member of the same business.
 *
 * @method WlModelRequest get() Returns the list of privileges and the staff role of the user in the given business.  Returns the access profile of the user for the given business: staff privileges by ID, named admin privileges, a flag indicating super-admin status, and the staff role of the user in the business.  The API can be called: * by the signed-in user, to check their own privileges; * by a `WellnessLiving` administrator <i>(the admin privilege `wl.appointment.book.unavailable`)</i>, to check   the privileges of any user; * by a staff member with the {@link \Wl\Privilege\PrivilegeSid::STAFF_ROLE_EDIT} privilege in the business, to check the   privileges of another active staff member of the same business.  The named admin privileges are returned only when the user checks their own privileges, and are empty otherwise.
 */
class PrivilegeListModel extends WlModelAbstract
{
  /**
   * List of privileges, if user is administrator.
   *
   * There is no certain list of admin privileges, as they are name-based.
   * If you need to check access to certain place contact WellnessLiving integration team.
   *
   * @get result
   * @var array<string, string>
   */
  public $a_privilege_passport = [];

  /**
   * List of privileges, if the given user is a staff member in the give business.
   *
   * @get result
   * @var int[]
   * @see WlPrivilegeSid
   */
  public $a_privilege_staff = [];

  /**
   * ID of the default staff role of the user in the business.
   *
   * `null` if the user has no staff role in the business, or no default role is set for it.
   *
   * @get result
   * @var int|null
   * @see WlPrivilegeRoleSid
   */
  public $id_privilege_role = null;

  /**
   * Whether this user is a super-administrator because he is a studio staff member.
   *
   * `true`, if this user is a super administrator because he is a studio staff member.
   * Super administrators have all privileges.
   *
   * `false` if this is an ordinary user.
   *
   * @get result
   * @var bool
   */
  public $is_admin = false;

  /**
   * Key of business to get privileges for.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * Key of the staff role that the business set for the user.
   *
   * `null` if the user has no staff role in the business, or has a default role that the business has not changed.
   *
   * @get result
   * @var string|null
   */
  public $k_business_role = null;

  /**
   * Title of the staff role of the user in the business.
   *
   * The title that the business set for the role, or the title of the default role if the business set none.
   *
   * `null` if the user has no staff role in the business, or the role has no title.
   *
   * @get result
   * @var string|null
   */
  public $text_business_role = null;

  /**
   * User key to get privileges for.
   *
   * @get get
   * @var string
   */
  public $uid = '0';
}

?>