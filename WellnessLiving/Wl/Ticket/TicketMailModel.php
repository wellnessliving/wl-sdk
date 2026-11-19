<?php

namespace WellnessLiving\Wl\Ticket;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Sends the tickets of a purchase by email, once again or to an address that the staff has typed.
 *
 * The email is the confirmation of the order of tickets: the tickets with their QR codes, the number of the order and
 * its total. It is sent to the email of the order, or of the client of the order, or to the address that is sent with
 * the request, for example for a walk-in who gave no email at the sale. The address is not saved with the order.
 *
 * @method WlModelRequest post() Sends the tickets of the purchase.  Only a staff member with the store sell privilege, or a user who can access the profile of the client of the order, may send. The email goes to `text_mail` when it is sent; otherwise, if the order has a client, to the email of the account of the client; otherwise to the email of the order. After the request `text_mail` holds the address the tickets were sent to.  The code of the exception tells the client what has happened:<ul>   <li>`access`: nobody is signed in, or the user has neither the store sell privilege nor access to the profile     of the client of the order. For a user who cannot sell, this code is also returned when the purchase has no     tickets, so that they cannot learn which purchases have tickets.</li>   <li>`order-nx`: the purchase has no order of tickets. Returned only to a user who can sell.</li>   <li>`mail-invalid`: `text_mail` is not a valid email.</li>   <li>`mail-nx`: no address was sent, and the order has no email to send to (no email of the client of the     order, no email of the order).</li> </ul>
 */
class TicketMailModel extends WlModelAbstract
{
  /**
   * Business key.
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the purchase the tickets were bought with.
   *
   * @post post
   * @var string
   */
  public $k_purchase = '';

  /**
   * Email to send the tickets to.
   *
   * Empty to send them to the email of the order, or of the client of the order. After the request it holds the
   * address the tickets were sent to.
   *
   * @post post,result
   * @var string
   */
  public $text_mail = '';
}

?>