<?php

namespace WellnessLiving\Wl\Login\Search\StaffApp;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Gets a list of clients whose names match a search string.
 *
 * @method WlModelRequest get() Performs access checks and returns a list of users, depending on the search query.  When a search string is provided, returns clients whose name, email or phone matches the query within the specified business. Only active clients are found, unless {@link \Wl\Login\Search\StaffApp\ListApi::$is_inactive} is `true`: then deactivated clients are found too. When the search string is empty, returns recently viewed clients. Each result includes the client's name, email, phone, member ID, user key, and whether the client is active.  The search settings of the request are not saved in the session, so they do not change the client search of the back office.  At a business with Dynamic ID the live dynamic barcode of a client is still matched first. While QUICK Auto Check-In of the current staff member is on, nothing else is matched, unless {@link \Wl\Login\Search\StaffApp\ListApi::$is_auto_check_in_ignore} is `true`.
 */
class ListModel extends WlModelAbstract
{
  /**
   * A list of users matching the search string.
   *
   * The list depends on the search query.
   * If the query is empty, recent users will be returned.
   *
   * Each element is an array with the following keys:
   *
   * <dl>
   *   <dt>bool `is_active`</dt>
   *   <dd>
   *     `true` if the client is an active client of the business, `false` if the client is deactivated there or is
   * not a member of the business.
   *   </dd>
   * 
   *   <dt>string `text_mail`</dt>
   *   <dd>Client's email.</dd>
   * 
   *   <dt>string `text_name_first`</dt>
   *   <dd>Client's first name.</dd>
   * 
   *   <dt>string `text_name_last`</dt>
   *   <dd>Client's last name.</dd>
   * 
   *   <dt>string `text_phone`</dt>
   *   <dd>Client's phone.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The client name.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>The client key. </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_list;

  /**
   * If `true`, then this user can add other users via the Add Client page.
   *
   * @get result
   * @var bool
   */
  public $can_add;

  /**
   * `true` - the search ignores the setting of QUICK Auto Check-In of the current staff member, so at a business with
   * Dynamic ID clients are found by name, email, phone or client ID, and not only by the live dynamic barcode.
   *
   * `false` - the setting is followed: while QUICK Auto Check-In is on, a business with Dynamic ID finds a client by
   * the live dynamic barcode only.
   *
   * @get get
   * @var bool
   */
  public $is_auto_check_in_ignore = false;

  /**
   * `true` - search among whole franchise; `false` - search in specified business only.
   *
   * @get get
   * @var bool
   */
  public $is_franchisee_search_wide = false;

  /**
   * `true` - deactivated clients of the business are found together with the active ones.
   *
   * `false` - only active clients of the business are found.
   *
   * @get get
   * @var bool
   */
  public $is_inactive = false;

  /**
   * The business key number used internally by WellnessLiving.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * The search string. Clients can be matched by name, email or phone.
   *
   * At a business with Dynamic ID the live dynamic barcode of a client is still matched first, see
   * {@link ListModel::$is_auto_check_in_ignore}.
   *
   * @get get
   * @var string
   */
  public $text_search = '';
}

?>