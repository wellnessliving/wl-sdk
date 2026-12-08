<?php

namespace WellnessLiving\Wl\Staff\PayRate;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsStaffPaySid;
use WellnessLiving\Wl\WlCommissionTypeSid;
use WellnessLiving\Wl\WlPrivilegeSid;

/**
 * List of staff pay rates for the business.
 *
 * @method WlModelRequest get() Loads the list of staff pay rates for the business.  When both `uid_staff` and `id_staff_pay` are given, returns the pay rates of that type  available to the specified staff member at the given location. Otherwise, returns the  full business pay-rate list. Applications outside the legacy allow-list do not receive  the `k_staff` field in the result. A user with the {@link \Wl\Privilege\PrivilegeSid::STAFF_PAY_ALL} privilege in the  business also gets the settings of each pay rate and the services that are assigned it.
 */
class ListModel extends WlModelAbstract
{
  /**
   * Pay rate list:
   *
   * <dl>
   *   <dt>array `a_data`</dt>
   *   <dd>
   *     The settings of the pay rate, as they were saved with the pay rate.
   * Returned only when the current user has the {@link WlPrivilegeSid::STAFF_PAY_ALL} privilege in the business.
   * An empty array if the pay rate is not found any more.
   * The keys depend on `id_staff_pay`: each key below is present only for the types of pay rates that use it,
   * and the settings may also hold other keys that were sent when the pay rate was saved:
   *     <dl>
   *       <dt>array[] `a_range`</dt>
   *       <dd>
   *         The ranges of the count of clients of a range pay rate. Each range:
   *         <dl>
   *           <dt>string `f_rate`</dt>
   *           <dd>Sum to pay per client in this range.</dd>
   * 
   *           <dt>int `i_from`</dt>
   *           <dd>The first count of clients of the range.</dd>
   * 
   *           <dt>int `i_to`</dt>
   *           <dd>The last count of clients of the range.</dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>string `f_bonus`</dt>
   *       <dd>Bonus per client above `i_client` clients. Paid when `is_bonus` is set.</dd>
   * 
   *       <dt>string `f_cap`</dt>
   *       <dd>The maximum amount paid for a session. Applied when `is_cap` is set.</dd>
   * 
   *       <dt>string `f_cap_day`</dt>
   *       <dd>The maximum amount paid per day. Applied when `is_cap_day` is set.</dd>
   * 
   *       <dt>string `f_client`</dt>
   *       <dd>Base rate per client.</dd>
   * 
   *       <dt>string `f_empty`</dt>
   *       <dd>Rate for a session without clients. Paid when `is_empty` is set.</dd>
   * 
   *       <dt>string `f_rate`</dt>
   *       <dd>Base rate: per session, per hour or the commission, depending on `id_staff_pay`.</dd>
   * 
   *       <dt>int `i_client`</dt>
   *       <dd>The count of clients above which `f_bonus` is paid.</dd>
   * 
   *       <dt>int `id_commission_type`</dt>
   *       <dd>Type of the commission. One of {@link WlCommissionTypeSid} constants.</dd>
   * 
   *       <dt>bool `is_bonus`</dt>
   *       <dd>Whether the bonus `f_bonus` is paid.</dd>
   * 
   *       <dt>bool `is_cap`</dt>
   *       <dd>Whether the cap `f_cap` is applied.</dd>
   * 
   *       <dt>bool `is_cap_day`</dt>
   *       <dd>Whether the cap per day `f_cap_day` is applied.</dd>
   * 
   *       <dt>bool `is_empty`</dt>
   *       <dd>Whether a session without clients is paid by `f_empty`.</dd>
   * 
   *       <dt>bool `is_rate`</dt>
   *       <dd>Whether the base rate `f_rate` is paid.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string[] `a_service`</dt>
   *   <dd>
   *     Keys of the services that are assigned this pay rate. 
   * Returned only when the current user has the {@link WlPrivilegeSid::STAFF_PAY_ALL} privilege in the business.
   * A service is listed only where this pay rate is set for the staff member in the settings of the service.
   *   </dd>
   * 
   *   <dt>int `id_staff_pay`</dt>
   *   <dd>Pay rate type, one of {@link RsStaffPaySid} constants.</dd>
   * 
   *   <dt>bool `is_commission_default`</dt>
   *   <dd>Whether commission pay rate used as default for staff with `k_staff`.</dd>
   * 
   *   <dt>bool `is_default`</dt>
   *   <dd>Whether pay rate used as default for staff with `k_staff`.</dd>
   * 
   *   <dt>bool `is_hour_default`</dt>
   *   <dd>Whether hourly pay rate used as default for staff with `k_staff`.</dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>
   *     Location key.
   * 
   * This is a location where pay rate can be used for a staff staff load.
   * If empty then pay rate can be used in any location. Used only for pay
   * rates with `id_staff_pay`={@link RsStaffPaySid::HOUR} and `is_report`=1.
   *   </dd>
   * 
   *   <dt>string `k_staff`</dt>
   *   <dd>
   *     
   * Staff key. 
   * <b>Deprecated</b> Returned only for applications from legacy allow-list. Use `uid_staff`.
   *   </dd>
   * 
   *   <dt>string `k_staff_pay`</dt>
   *   <dd>Pay rate key. </dd>
   * 
   *   <dt>string `text_staff`</dt>
   *   <dd>Name of staff member.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Pay rate title.</dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>Staff user key. </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_pay_rate;

  /**
   * Pay rate type. One of {@link RsStaffPaySid} constants.
   *
   * @get get
   * @var int
   */
  public $id_staff_pay = 0;

  /**
   * ID of business.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * Location key to get list of pay rates for special location.
   *
   * Empty value if list of pay rates for all locations should be returned.
   *
   * @get get
   * @var string
   */
  public $k_location = '';

  /**
   * 
   * Staff key.
   *
   * @get get
   * @var string
   * @deprecated It's necessary to use `uid_staff`.
   */
  public $k_staff = '';

  /**
   * Staff user ID.
   *
   * @get get
   * @var string
   */
  public $uid_staff = '';
}

?>