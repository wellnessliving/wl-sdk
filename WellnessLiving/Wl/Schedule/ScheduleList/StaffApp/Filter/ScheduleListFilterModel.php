<?php

namespace WellnessLiving\Wl\Schedule\ScheduleList\StaffApp\Filter;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlServiceSid;

/**
 * Information about saved templates of schedule filters.
 *
 * @method WlModelRequest get() Gets list of schedule filters available for given user.  Returns the user's own filters together with public filters saved for the business, skipping  filters restricted to locations the user cannot access. Filter configurations are stored in  "mirror" format (deselected elements); this method converts them into the actual list of  selected classes, events, locations, assets, services, and staff members expected by the client.  The selected staff members are returned in `a_uid_staff` by their user keys, and only those who  are staff members of the business. The deprecated `a_staff` repeats them by their staff keys.
 */
class ScheduleListFilterModel extends WlModelAbstract
{
  /**
   * List of schedule filters.
   * Keys - filters IDs; 
   * Values - sub arrays with next keys:
   *
   * <dl>
   *   <dt>array `a_config`</dt>
   *   <dd>
   *     Configurations of filter chapters. If configuration of filter chapter is empty, there are no limits from this chapter.
   *     <dl>
   *       <dt>string[] `a_class`</dt>
   *       <dd>Classes. </dd>
   * 
   *       <dt>string[] `a_event`</dt>
   *       <dd>Events. </dd>
   * 
   *       <dt>string[] `a_location`</dt>
   *       <dd>Locations. </dd>
   * 
   *       <dt>string[] `a_resource`</dt>
   *       <dd>Assets. </dd>
   * 
   *       <dt>string[] `a_service`</dt>
   *       <dd>Appointment services. </dd>
   * 
   *       <dt>string[] `a_staff`</dt>
   *       <dd>
   *         Staff members, by their staff keys. Deprecated, use `a_uid_staff` instead.
   * 
   *       </dd>
   * 
   *       <dt>int[] `a_type`</dt>
   *       <dd>Service types. Constants of {@link WlServiceSid} class (excluding {@link WlServiceSid::VISIT}).</dd>
   * 
   *       <dt>string[] `a_uid_staff`</dt>
   *       <dd>
   *         Staff members, by their user keys. Only the staff members of the business are listed.
   * 
   *       </dd>
   * 
   *       <dt>bool `is_staff_all`</dt>
   *       <dd>`true` to show all staff members.
   * `false` to show only staff members from `a_uid_staff` field.</dd>
   * 
   *       <dt>bool `is_staff_available`</dt>
   *       <dd>`true` to show only available staff members; `false` to show any staff member.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>bool `can_edit`</dt>
   *   <dd>`true` - filter may be changed by given user; `false` - otherwise.</dd>
   * 
   *   <dt>bool `is_default`</dt>
   *   <dd>`true` - filter is default for given user; `false` - otherwise.</dd>
   * 
   *   <dt>bool `is_public`</dt>
   *   <dd>`true` - filter is public; `false` - filter is private.</dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>Filter title.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_filter;

  /**
   * Business key.
   *
   * @delete get
   * @get get
   * @post get
   * @put get
   * @var string
   */
  public $k_business = null;

  /**
   * User key.
   *
   * @delete get
   * @get get
   * @post get
   * @put get
   * @var string
   */
  public $uid = null;
}

?>