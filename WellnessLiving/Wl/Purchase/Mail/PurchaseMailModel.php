<?php

namespace WellnessLiving\Wl\Purchase\Mail;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Emails a receipt for a purchase.
 *
 * @method WlModelRequest post() Sends mail message with list of purchased items for specified purchase.  Validates the caller's access to the purchase and sends a receipt email to the appropriate recipient (staff member or client), recording the action in the mail history log.  A guest, who is not signed in, can ask for the receipt of the purchase that the guest has just made: the email goes to the address that the guest gave when buying, at most three emails for one purchase. Then the error `access` means that the session of the guest knows nothing of the purchase (the purchase was made in another session, or more than an hour ago), `access-purchase` that the guest gave no email, and `mail-limit` that the three emails are sent already. {@link \Wl\Purchase\Mail\PurchaseMailApi::$is_send_force} does not apply to the anonymous visitor. The receipt of a guest is not sent, and the call still succeeds and uses one of the three emails, when the receipt email is turned off in the business, when the business has no email address, or when the payment is not confirmed yet.  A signed-in user who can sell in the business where a purchase of a guest was made can ask for its receipt too, with no limit of emails. Another signed-in user gets `access-purchase`.
 */
class PurchaseMailModel extends WlModelAbstract
{
  /**
   * Determines whether mail sending should be forced.
   *
   * @post post
   * @var bool
   */
  public $is_send_force = false;

  /**
   * The key of the purchase.
   *
   * @post post
   * @var string
   */
  public $k_purchase = '';
}

?>