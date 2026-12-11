<?php

namespace WellnessLiving\Wl\Ticket;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Catalog\Cart\CartModel;

/**
 * Returns all tickets and orders of one session of a ticketed event: the data of the check-in list.
 *
 * The whole session is returned at once, without pagination. Cancelled tickets are returned too. Tickets of one order
 * go one after another, in order of their positions. Orders go from the most recent purchase to the oldest one, and
 * tickets follow the same order of orders.
 *
 * Tickets are linked with orders by {@link TicketListModel::$a_ticket} `k_purchase`.
 *
 * Nothing in the answer allows to restore a QR code of a ticket.
 *
 * @method WlModelRequest get() Returns tickets and orders of the session.  Returns every ticket of the session, cancelled ones included, the orders they belong to, the counters of the session, and the data needed to show the session: its name, location, start and end. Requires access of the current staff member to the business.
 */
class TicketListModel extends WlModelAbstract
{
  /**
   * Location of the session. Has the next structure: 
   *
   * <dl>
   *   <dt>string `k_location`</dt>
   *   <dd>Location key.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the location.</dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_location = [];

  /**
   * Orders of the session, from the most recent purchase to the oldest one. Every item has the next structure: 
   *
   * <dl>
   *   <dt>array[] `a_type`</dt>
   *   <dd>
   *     Ticket types of the order, not counting cancelled tickets. Every item has the next structure:
   *     <dl>
   *       <dt>int `i_count`</dt>
   *       <dd>Number of not cancelled tickets of this type in the order.</dd>
   * 
   *       <dt>string `k_ticket_option`</dt>
   *       <dd>Key of the ticket type.</dd>
   * 
   *       <dt>string `text_title`</dt>
   *       <dd>Name of the ticket type.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string|null `dtl_contract`</dt>
   *   <dd>
   *     Time of the decision on the contract, in the local time of the location like `dtl_purchase`, MySQL
   * format. For an agreed contract, the time when the buyer agreed. For a skipped contract, the time when the
   * order was bought: the contract is skipped at the sale, and the time of the skip is not kept. `null` if the
   * contract is not required.
   *   </dd>
   * 
   *   <dt>string `dtl_purchase`</dt>
   *   <dd>Time when the order was bought, in the local time of the location, MySQL format.</dd>
   * 
   *   <dt>bool `has_terms_agree`</dt>
   *   <dd>
   *     `true` if the buyer agreed to the terms and conditions of the event. `false` if the terms were skipped,
   * or if the event has no terms.
   *   </dd>
   * 
   *   <dt>int `i_attend`</dt>
   *   <dd>Number of tickets of the order that are checked in.</dd>
   * 
   *   <dt>int `i_ticket`</dt>
   *   <dd>Number of tickets in the order, cancelled ones included.</dd>
   * 
   *   <dt>int `id_contract_status`</dt>
   *   <dd>
   *     Status of the contract of the order: the terms and conditions of the event that the order was sold with.
   * One of {@link TicketContractStatusEnum} cases: `1` the buyer agreed, `2` the staff member who made the sale
   * skipped the contract, `3` the event had no terms when the order was sold, so the contract is not required.
   * A contract skipped at the sale and agreed later is agreed. A refund does not change the status.
   *   </dd>
   * 
   *   <dt>bool `is_email`</dt>
   *   <dd>`true` if the buyer has an email address on file. `false` for a guest.</dd>
   * 
   *   <dt>bool `is_guest`</dt>
   *   <dd>
   *     `true` if the order was bought by a guest, who has no profile. In this case `text_name` is the name the
   * guest gave with the order.
   *   </dd>
   * 
   *   <dt>string `k_purchase`</dt>
   *   <dd>Number of the order: key of the purchase the tickets were bought with. Key of the purchase.</dd>
   * 
   *   <dt>string `m_discount`</dt>
   *   <dd>
   *     Discounts applied to the tickets of the order, with the currency {@link TicketListModel::$k_currency}.
   * `0` if there are none. Decimal string.
   *   </dd>
   * 
   *   <dt>string `m_refund`</dt>
   *   <dd>
   *     Amount refunded for the tickets of the order, with the currency {@link TicketListModel::$k_currency}.
   * Decimal string.
   *   </dd>
   * 
   *   <dt>string `m_subtotal`</dt>
   *   <dd>
   *     Amount of the tickets of the order before discounts, with the currency
   * {@link TicketListModel::$k_currency}. It is counted the same way as the subtotal of the cart
   * ({@link CartModel::$m_subtotal}): it does not include the taxes in a locale where taxes are
   * added to the prices, and includes them in a locale where taxes are included in the prices. Not net of
   * refunds. Decimal string. Always `m_subtotal - m_discount + m_tax = m_total + m_refund` where taxes are added
   * to the prices, and `m_subtotal - m_discount = m_total + m_refund` where taxes are included in the prices.
   *   </dd>
   * 
   *   <dt>string `m_surcharge`</dt>
   *   <dd>Surcharge taken for the purchase of the order. `0` if there is none. Decimal string.</dd>
   * 
   *   <dt>string `m_tax`</dt>
   *   <dd>
   *     Taxes of the tickets of the order, with the currency {@link TicketListModel::$k_currency}. Decimal string.
   *   </dd>
   * 
   *   <dt>string `m_total`</dt>
   *   <dd>
   *     Total paid for the tickets of the order after discounts and with taxes, net of refunds, with the currency
   * {@link TicketListModel::$k_currency}. The surcharge of the purchase is not included, see `m_surcharge`.
   * Decimal string.
   *   </dd>
   * 
   *   <dt>string|null `text_contract_skip_staff`</dt>
   *   <dd>
   *     Full name of the staff member who skipped the contract, see `uid_contract_skip`. The name is read from the
   * account of the staff member when the list is loaded, so it follows a later change of the name. `null` if the
   * contract is not skipped, or if the account of the staff member is deleted.
   *   </dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>Full name of the buyer. For a guest, the name given at the time of the order. Empty if a guest gave
   * none.</dd>
   * 
   *   <dt>string|null `uid`</dt>
   *   <dd>Key of the buyer, for the link to the profile. `null` for a guest.</dd>
   * 
   *   <dt>string|null `uid_contract_skip`</dt>
   *   <dd>
   *     Key of the staff member who skipped the contract: the user who was signed in at the sale. `null` if the
   * contract is not skipped, or if the account of the staff member is deleted.
   * 
   *   </dd>
   * 
   *   <dt>string `url_pdf`</dt>
   *   <dd>
   *     Link to the PDF file with the tickets of the order for the event of the list, not for its other instances.
   * The browser opens the file, it does not save it. .
   *   </dd>
   * 
   *   <dt>string `url_viewer`</dt>
   *   <dd>
   *     Link to the page with the tickets of the order for the event of the list, not for its other instances, to
   * view and print them. .
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_order = [];

  /**
   * Staff members of the session, who lead it. Every item has the next structure: 
   *
   * <dl>
   *   <dt>string `text_name`</dt>
   *   <dd>Full name of the staff member.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>Key of the staff member.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_staff = [];

  /**
   * Tickets of the session, cancelled ones included. Every item has the next structure: 
   *
   * <dl>
   *   <dt>string|null `dtl_attend`</dt>
   *   <dd>
   *     Time of the check-in, in the local time of the location, MySQL format. `null` if the ticket is not
   * checked in.
   *   </dd>
   * 
   *   <dt>string|null `dtl_cancel`</dt>
   *   <dd>
   *     Time of the cancellation, in the local time of the location, MySQL format. `null` if the ticket is not
   * cancelled.
   *   </dd>
   * 
   *   <dt>int `i_order`</dt>
   *   <dd>Position of the ticket in the order, starting from 1.</dd>
   * 
   *   <dt>int `i_order_size`</dt>
   *   <dd>Number of tickets in the order, cancelled ones included.</dd>
   * 
   *   <dt>bool `is_attend`</dt>
   *   <dd>Whether the ticket is checked in. A cancelled ticket is never checked in.</dd>
   * 
   *   <dt>bool `is_cancel`</dt>
   *   <dd>Whether the ticket is cancelled: voided, or refunded with the seat returned.</dd>
   * 
   *   <dt>bool `is_paid`</dt>
   *   <dd>
   *     Whether the ticket is paid. `false` if it was reserved to be paid at the door: its session pass is not tied
   * to a purchase item. A cancelled ticket cannot be paid.
   *   </dd>
   * 
   *   <dt>bool `is_refund`</dt>
   *   <dd>
   *     Whether something was refunded for the ticket, see `m_refund`. Unlike `is_cancel`, a refunded ticket can
   * stay active.
   *   </dd>
   * 
   *   <dt>string `k_purchase`</dt>
   *   <dd>Order of the ticket, see {@link TicketListModel::$a_order}.</dd>
   * 
   *   <dt>string `k_ticket_item`</dt>
   *   <dd>Key of the ticket, the one {@link TicketScanModel} takes.</dd>
   * 
   *   <dt>string `k_ticket_option`</dt>
   *   <dd>Key of the ticket type.</dd>
   * 
   *   <dt>string `m_refund`</dt>
   *   <dd>
   *     Amount refunded for this ticket. The refunds of the purchase item of the ticket. If several tickets share
   * one purchase item, the refunds of the item are split equally between its cancelled tickets. `0` if nothing
   * was refunded. Decimal string, in the currency {@link TicketListModel::$k_currency}.
   *   </dd>
   * 
   *   <dt>string `m_price`</dt>
   *   <dd>
   *     Price of the ticket: how much was paid for it, not net of refunds. Decimal string, in the currency
   * {@link TicketListModel::$k_currency}. The paid amount of the purchase item of the ticket divided by the number
   * of tickets bought with it.
   *   </dd>
   * 
   *   <dt>string `text_holder`</dt>
   *   <dd>
   *     Full name of the holder of the ticket: the person who has claimed it. Empty if nobody has claimed the
   * ticket.
   *   </dd>
   * 
   *   <dt>string `text_ticket_code`</dt>
   *   <dd>
   *     Number of the ticket: its short code in the format for displaying, for example `4829-1736`. Empty if the
   * ticket has no short code.
   *   </dd>
   * 
   *   <dt>string `text_type`</dt>
   *   <dd>Name of the ticket type.</dd>
   * 
   *   <dt>string `url_pdf`</dt>
   *   <dd>
   *     Link to the PDF file with this ticket only. The browser opens the file, it does not save it. 
   *   </dd>
   * 
   *   <dt>string `url_viewer`</dt>
   *   <dd>
   *     Link to the page with this ticket for view and print.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_ticket = [];

  /**
   * Ticket types of the event, including the ones with nothing sold. Hidden types are listed only if a ticket of
   * the type is in the session. Every item has the next structure: 
   *
   * <dl>
   *   <dt>string `k_ticket_option`</dt>
   *   <dd>Key of the ticket type.</dd>
   * 
   *   <dt>string `m_price`</dt>
   *   <dd>
   *     Price of one ticket of the type, with the currency {@link TicketListModel::$k_currency}. Decimal string.
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Name of the ticket type.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_ticket_option = [];

  /**
   * Whether the current user may refund a purchase in the business, by the same check as the refund panel. A staff
   * member needs access to the business and the privilege to refund transactions. A WL admin needs the
   * `wl.pay.refund` privilege.
   *
   * @get result
   * @var bool
   */
  public $can_refund = false;

  /**
   * Whether the current user may sell in the store of the business for staff, where tickets of the session are
   * sold. A staff member needs the privilege to sell in the store. A WL admin always may.
   *
   * Unlike {@link TicketListModel::$is_sell}, it does not depend on free seats or on the time of the session.
   *
   * @get result
   * @var bool
   */
  public $can_sell = false;

  /**
   * End of the session, in the local time of the location, MySQL format.
   *
   * @get result
   * @var string
   */
  public $dtl_end = '';

  /**
   * Start of the session, in the local time of the location, MySQL format.
   *
   * @get result
   * @var string
   */
  public $dtl_start = '';

  /**
   * Start of the session, in UTC, MySQL format.
   *
   * @get get
   * @var string
   */
  public $dtu_start = '';

  /**
   * Number of tickets of the session that are checked in.
   *
   * @get result
   * @var int
   */
  public $i_attend = 0;

  /**
   * Number of tickets that can be sold for the event.
   *
   * @get result
   * @var int
   */
  public $i_capacity = 0;

  /**
   * Number of tickets sold for the session, not counting cancelled ones.
   *
   * Counts tickets, not buyers.
   *
   * @get result
   * @var int
   */
  public $i_sold = 0;

  /**
   * Whether the session has ended.
   *
   * @get result
   * @var bool
   */
  public $is_past = false;

  /**
   * Whether the current user can see the sales report, by the same check as the page of the sales report: a WL admin
   * always can, a staff member needs the privilege to view the sales report. Money fields are always returned, the
   * client hides them when this is `false`.
   *
   * @get result
   * @var bool
   */
  public $is_sales_report = false;

  /**
   * Whether tickets of the session can still be sold: there are free seats, and the session has not ended.
   *
   * @get result
   * @var bool
   */
  public $is_sell = false;

  /**
   * Business key.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the class period the session belongs to.
   *
   * @get get
   * @var string
   */
  public $k_class_period = '';

  /**
   * Key of the currency of all amounts of the answer.
   *
   * @get result
   * @var string
   */
  public $k_currency = '';

  /**
   * Total paid for the tickets of the session, net of refunds. Decimal string, in the currency
   * {@link TicketListModel::$k_currency}.
   *
   * @get result
   * @var string
   */
  public $m_total = '0';

  /**
   * Name of the event, with no date in it.
   *
   * @get result
   * @var string
   */
  public $text_title = '';

  /**
   * Link to book the event of the session directly. Empty: the event is not shown on any tab.
   *
   * @get result
   * @var string
   */
  public $url_booking = '';

  /**
   * Link to the checkout page of the event of the session.
   *
   * @get result
   * @var string
   */
  public $url_checkout = '';
}

?>