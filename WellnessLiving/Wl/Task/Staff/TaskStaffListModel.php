<?php

namespace WellnessLiving\Wl\Task\Staff;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlPrivilegeRoleSid;

/**
 * The staff roles and the staff members of a business, for the assignment of tasks.
 *
 * The list serves two places of a client:
 * <ul>
 *   <li>the picker of the staff members of a new task, which shows the staff members with both `is_active` and
 *     `is_assignable`;</li>
 *   <li>the filter of the staff members of the list of tasks, which shows everybody.</li>
 * </ul>
 *
 * In a franchise with the flexible travel mode the staff members of all the businesses of the franchise are listed.
 * The roles are those of the current business only.
 *
 * @method WlModelRequest get() Returns the staff roles and the staff members of the business, for the assignment of tasks.  Lists every role of the business that is not removed, and every staff member whose account is not removed, with the flags that tell whether the staff member is active and whether the current user may assign a new task to the staff member. In a franchise with the flexible travel mode the staff members of all the businesses of the franchise are listed; such a staff member who does not work in the current business has no role.  The current user must be able to add tasks or to see all the tasks of the business.
 */
class TaskStaffListModel extends WlModelAbstract
{
  /**
   * The staff roles of the business, in the order of the setup of the business.
   *
   * A role that is removed is not listed. A role without staff members is listed.
   *
   * Each element has the following structure: 
   *
   * <dl>
   *   <dt>string[] `a_uid_staff`</dt>
   *   <dd>
   *     Keys of the users of the staff members who have this role, in the order of `a_staff`, active or not. An
   * empty array if nobody has the role. 
   *   </dd>
   * 
   *   <dt>int|null `id_privilege_role`</dt>
   *   <dd>
   *     The system role. One of {@link WlPrivilegeRoleSid} constants. `null` for a role of the business that is
   * not based on a system role.
   *   </dd>
   * 
   *   <dt>string|null `k_business_role`</dt>
   *   <dd>
   *     Key of the role of the business. `null` for a system role that the business has not changed.
   * 
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the role.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_role = [];

  /**
   * The staff members whose accounts are not removed, sorted by name.
   *
   * Each element has the following structure: 
   *
   * <dl>
   *   <dt>int|null `id_privilege_role`</dt>
   *   <dd>
   *     The system role of the role of the staff member in the current business. One of
   * {@link WlPrivilegeRoleSid} constants. `null` if the staff member has no role in the current business, or
   * the role is not based on a system role.
   *   </dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>
   *     `true` if the staff member is active, `false` otherwise. The activity is the one in the current business;
   * for a staff member who does not work in the current business, the one in the first business of the
   * franchise where the staff member works.
   *   </dd>
   * 
   *   <dt>bool `is_assignable`</dt>
   *   <dd>`true` if the current user may assign a new task to the staff member, `false` otherwise.</dd>
   * 
   *   <dt>string|null `k_business_role`</dt>
   *   <dd>
   *     Key of the role of the business of the staff member in the current business. `null` if the staff member
   * has no role in the current business, or the role is a system role that the business has not changed.
   * 
   *   </dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>Full name of the staff member.</dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>Key of the user of the staff member. </dd>
   * 
   *   <dt>string `url_image`</dt>
   *   <dd>
   *     URL of the photo of the staff member, for example `https://example.com/staff.jpg`. An empty string if the
   * staff member has no photo.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_staff = [];

  /**
   * Business key.
   *
   * `null` means not set.
   *
   * @get get
   * @var string|null
   */
  public $k_business = null;
}

?>