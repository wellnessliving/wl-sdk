<?php

namespace WellnessLiving\Wl\Staff\Role;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Privilege\ButtonTypeSid;
use WellnessLiving\Wl\RsReportCategorySid;
use WellnessLiving\Wl\WlPrivilegeRoleSid;
use WellnessLiving\Wl\WlPrivilegeSid;

/**
 * Reads and saves one staff role of a business: its title, its description, whether it is active, its permissions and
 * the reports that it may open.
 *
 * A role is a custom role of the business or a default role (for example Front desk). A default role that the business
 * never changed has no key: it is named by its ID, and its first save makes a copy of it in the business, which is the
 * role from then on and is found by the same ID. A role is never deleted: it is turned off, and its staff members move
 * to another role.
 *
 * @method WlModelRequest get() Returns a staff role of a business.  Returns the title, the description, whether the role is active, every permission with its value, the choices of Services and schedules and of Amending forms, and the reports of every report category that the role may open. A default role that the business never changed is returned with its default values. The role is named by its key or, for a default role, by its ID.
 * @method WlModelRequest post() Creates or changes a staff role of a business.  Without the key and the ID of a role, creates a custom role, which is active unless the request says otherwise and must have a title. With the key, changes that role; with the ID of a default role, changes the copy of the default role that the business has, or makes the copy when the business has none. Only the fields that are sent are changed: a permission and a report category that are not sent keep their values. Nothing is saved if a check fails. A role that staff members have is turned off only together with the role to move them to; the staff members who are moved are returned. Returns the key of the saved role.
 */
class StaffRoleElementModel extends WlModelAbstract
{
  /**
   * The permissions of the role.
   *
   * In the result: every permission once, except the ones that {@link StaffRoleElementModel::$id_service_apply} and
   * {@link StaffRoleElementModel::$id_form_amend} store.
   *
   * In a POST request: the permissions to change. A permission that is not sent keeps its value. A change of a
   * permission that the user may not change on the staff role page is refused, and so is a permission turned on that
   * the user does not have, unless the user is an administrator. The permissions that
   * {@link StaffRoleElementModel::$id_service_apply} and {@link StaffRoleElementModel::$id_form_amend} store are refused
   * here.
   *
   * Every item: 
   *
   * <dl>
   *   <dt>int `id_privilege`</dt>
   *   <dd>The permission. One of {@link WlPrivilegeSid} constants.</dd>
   * 
   *   <dt>bool `is_on`</dt>
   *   <dd>`true` if the role grants the permission, `false` if it does not.</dd>
   * </dl>
   * @get result
   * @post post
   * @var array[]
   */
  public $a_privilege = [];

  /**
   * The reports that the role may open, for every report category.
   *
   * In the result: every category. A category of a permission that the role does not have still lists its reports.
   *
   * In a POST request: the categories to change. A category that is not sent keeps its reports. A category that is
   * sent while the role has its permission must have at least one report of the category, unless the category has no
   * report for the business; the reports that the category does not have are left out.
   *
   * Every item: 
   *
   * <dl>
   *   <dt>int[] `a_report_id`</dt>
   *   <dd>The IDs of the reports of the category that the role may open.</dd>
   * 
   *   <dt>int `id_report_category`</dt>
   *   <dd>The report category. One of {@link RsReportCategorySid} constants.</dd>
   * </dl>
   * @get result
   * @post post
   * @var array[]
   */
  public $a_report = [];

  /**
   * The staff members who had the role and were moved to the role of
   * {@link StaffRoleElementModel::$k_business_role_substitute} or
   * {@link StaffRoleElementModel::$id_privilege_role_substitute}, because the role is turned off.
   *
   * Empty when the role stays active, or nobody had the role. Every item: 
   *
   * <dl>
   *   <dt>string `k_staff`</dt>
   *   <dd>Key of the staff member. </dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>Name of the staff member.</dd>
   * </dl>
   * @post result
   * @var array[]
   */
  public $a_staff_move = [];

  /**
   * The choice of Amending forms: which completed forms the staff of the role may amend.
   *
   * {@link ButtonTypeSid::MY} - the forms of their own clients, {@link ButtonTypeSid::CUSTOM} - the forms of the
   * clients of their locations, {@link ButtonTypeSid::ALL} - all the forms.
   *
   * In a POST request: `null` if it is not sent: the choice is kept.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_form_amend = null;

  /**
   * ID of a default role that the business never changed.
   *
   * When the business has a copy of this default role, the copy is the role. When it has none, a POST request makes
   * the copy. Ignored when {@link StaffRoleElementModel::$k_business_role} is sent. `null` when a role is named by its
   * key, or a POST request creates a custom role.
   *
   * @get get
   * @post get
   * @var int|null
   * @see WlPrivilegeRoleSid
   */
  public $id_privilege_role = null;

  /**
   * ID of the default role to move the staff members of the role to, when the role is turned off and that default
   * role was never changed by the business.
   *
   * Ignored when {@link StaffRoleElementModel::$k_business_role_substitute} is sent. `null` if it is not sent.
   *
   * @post post
   * @var int|null
   */
  public $id_privilege_role_substitute = null;

  /**
   * The choice of Services and schedules: whose schedules the staff of the role work with.
   *
   * {@link ButtonTypeSid::MY} - their own schedules, {@link ButtonTypeSid::ALL} - all the schedules,
   * {@link ButtonTypeSid::CUSTOM} - the choice is made for every permission of the schedules apart.
   *
   * In a POST request: `null` if it is not sent: the choice is kept.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_service_apply = null;

  /**
   * Whether the role is active.
   *
   * `true` if the role is active, `false` if it is turned off. To turn off a role that staff members have, send also
   * the role to move them to: {@link StaffRoleElementModel::$k_business_role_substitute} or
   * {@link StaffRoleElementModel::$id_privilege_role_substitute}.
   *
   * In a POST request: `null` if it is not sent: the value is kept, and a new role is active.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_active = null;

  /**
   * Key of the business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the role.
   *
   * `null` when a default role is named by {@link StaffRoleElementModel::$id_privilege_role}, or a POST request creates
   * a custom role.
   *
   * @get get
   * @post get
   * @var string|null
   */
  public $k_business_role = null;

  /**
   * Key of the saved role: the key of the new role when a POST request creates a role or makes the copy of a
   * default role.
   *
   * @post result
   * @var string
   */
  public $k_business_role_save = '';

  /**
   * Key of the role to move the staff members of the role to, when the role is turned off.
   *
   * An active role of the business, not the role itself. `null` if it is not sent.
   *
   * @post post
   * @var string|null
   */
  public $k_business_role_substitute = null;

  /**
   * Description of the role.
   *
   * In a POST request: at most 4128 characters. `null` if it is not sent: the description is kept.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_description = null;

  /**
   * Title of the role.
   *
   * In a POST request: at most 255 characters, the spaces around it are removed, and an empty title is refused.
   * `null` if it is not sent: the title is kept; a new role must have a title.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_title = null;
}

?>