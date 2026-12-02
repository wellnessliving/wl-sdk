<?php

namespace WellnessLiving\Wl\Classes\Tab;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Order of the Book Now tabs of a business.
 *
 * The order is the one in which the Book Now page shows its tabs. It is written the same way as the page of the
 * settings of the Book Now tabs writes it .
 *
 * @method WlModelRequest post() Sets the order of the Book Now tabs of a business.  The list replaces the whole saved order of the business: the tabs that are not in the list are shown after the listed ones, and an empty list returns the default order. Every custom tab of the list must be a tab of the business, a hidden one too. The user needs the privilege to edit the design of the business <i>({@link \RsBusinessDesignEdit::can()})</i>. The result is the saved order.
 */
class TabOrderModel extends WlModelAbstract
{
  /**
   * The tabs in their new order: the first one is shown first.
   *
   * The tabs of the business that are not in the list are shown after the listed ones. An empty list removes the
   * saved order, and the tabs are shown in the default order.
   *
   * Each element has the next structure: 
   *
   * <dl>
   *   <dt>int|null `id_class_tab`</dt>
   *   <dd>
   *     The system tab. One of {@link TabSid} constants.
   * `null` for a custom tab: the value is not read when `k_class_tab` is not empty.
   *   </dd>
   * 
   *   <dt>string|null `k_class_tab`</dt>
   *   <dd>
   *     The key of the custom tab. `null` for a system tab.
   * 
   *   </dd>
   * </dl>
   * @post post,result
   * @var array[]
   */
  public $a_tab = [];

  /**
   * The business key.
   *
   * @post get
   * @var string
   */
  public $k_business = '';
}

?>