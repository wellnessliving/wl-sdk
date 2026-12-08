<?php

namespace WellnessLiving\Wl\Ticket;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Returns the contract of one order of the check-in list: the terms and conditions of the event that the order was
 * sold with, and the decision on them.
 *
 * The text of the contract is the copy saved at the sale, not the current terms of the event: the terms of the event
 * can change after the sale. The status, its time and the staff member who skipped the contract are the same as in the
 * order of the check-in list, {@link TicketListModel::$a_order}.
 *
 * The access is the same as for the check-in list ({@link TicketListModel}): a staff member with access to the
 * business, access to the location of the session and the attendance privilege for the session. The access to the
 * sales report is not needed. The errors are `access-backend`, `class-period-nx`, `access-location`, `access`,
 *
 * @method WlModelRequest get() Returns the contract of an order of the check-in list.  Returns the status of the contract, the time of the decision, the staff member who skipped the contract, and the text of the contract: the copy saved at the sale, not the current terms of the event. The access is the same as for the check-in list: a staff member with access to the business, access to the location of the session and the attendance privilege for the session; the access to the sales report is not needed. Errors (`UserException`): `access-backend` if the user has no staff session or no access to the business; `class-period-nx` if the session does not exist in the business; `access-location` if the staff member has no access to the location of the session; `access` if the staff member has no attendance privilege for the session; `ticket-nx` if the session is not a session of a ticketed event; `ticket-hide` if ticketed events are turned off for the business; `order-nx` if the order has no ticket of the session that is not removed.
 */
class TicketContractModel extends WlModelAbstract
{
  /**
   * Time of the decision on the contract, in the local time of the location of the session, MySQL format.
   *
   * For an agreed contract, the time when the buyer agreed. For a skipped contract, the time when the order was
   * bought: the contract is skipped at the sale, and the time of the skip is not kept. `null` if the contract is not
   * required.
   *
   * @get result
   * @var string|null
   */
  public $dtl_contract = null;

  /**
   * Text of the contract that the order was sold with, ready for the output to a page.
   *
   * It is the copy saved at the sale: a later change of the terms of the event does not change it. `null` if the
   * contract is not required.
   *
   * @get result
   * @var string|null
   */
  public $html_contract = null;

  /**
   * Status of the contract of the order. One of {@link TicketContractStatusEnum} cases: `1` the buyer agreed, `2`
   * the staff member who made the sale skipped the contract, `3` the event had no terms when the order was sold, so
   * the contract is not required.
   *
   * A contract skipped at the sale and agreed later is agreed.
   *
   * @get result
   * @var int
   */
  public $id_contract_status = 0;

  /**
   * Business key.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the class period of the session that the check-in list is open for.
   *
   * @get get
   * @var string
   */
  public $k_class_period = '';

  /**
   * Number of the order: key of the purchase the tickets were bought with, the same as `k_purchase` of
   * {@link TicketListModel::$a_order}.
   *
   * The order must have a ticket of the class period that is not removed.
   *
   * @get get
   * @var string
   */
  public $k_purchase = '';

  /**
   * Full name of the staff member who skipped the contract: the user who was signed in at the sale.
   *
   * The name is read from the account of the staff member when the contract is loaded, so it follows a later change
   * of the name. `null` if the contract is not skipped, or if the account of the staff member is deleted.
   *
   * @get result
   * @var string|null
   */
  public $text_contract_skip_staff = null;

  /**
   * Number of the order, the same as {@link TicketContractModel::$k_purchase}.
   *
   * @get result
   * @var string
   */
  public $text_order_number = '';

  /**
   * Name of the event, with no date in it. The current name of the event, not the one at the sale. `null` if the
   * contract is not required.
   *
   * @get result
   * @var string|null
   */
  public $text_title = null;
}

?>