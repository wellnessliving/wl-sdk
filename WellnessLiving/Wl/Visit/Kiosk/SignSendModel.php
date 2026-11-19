<?php

namespace WellnessLiving\Wl\Visit\Kiosk;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Profile\Alert\AlertModel;

/**
 * Sends a client an email with a document to sign, from the staff check-in kiosk.
 *
 * The document is the waiver of the business that the client has not signed, or one contract of a purchase that the
 * client has not signed. The email is the same copy of the document that the profile of the client sends. Works in
 * the session of a staff member with access to the location and the privilege to see the profile of the client; no
 * key of a kiosk is needed.
 *
 * @method WlModelRequest post() Sends the client an email with the waiver or the contract that the client has not signed.  Without {@link \Wl\Visit\Kiosk\SignSendApi::$k_purchase_item} the waiver of the business is sent, if the business requires a waiver and the client has not signed it. With it, the contract of that purchase item is sent, if it is a contract of the business that the client has not signed. The email is the copy of the document that the profile of the client sends, without a date of signing. A normal answer means that the email is queued; the email address is not returned.  The checks go in this order, and the code of a refusal tells which of them has failed: <ul>   <li>`access-backend`: no session of a staff member, or no access to the business;</li>   <li>`access`: no access to the location or to the client;</li>   <li>`sign-none`: the client has no such document to sign;</li>   <li>`mail-nx`: the client has no email address.</li> </ul>
 */
class SignSendModel extends WlModelAbstract
{
  /**
   * Business key.
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the location of the kiosk.
   *
   * @post post
   * @var string
   */
  public $k_location = '';

  /**
   * Key of the purchase item whose contract is sent: the `k_purchase_item` of a contract alert of the client
   * ({@link AlertModel::$a_alert}).
   *
   * `null` to send the waiver of the business. 
   *
   * @post post
   * @var string|null
   */
  public $k_purchase_item = null;

  /**
   * Key of the client.
   *
   * @post post
   * @var string
   */
  public $uid = '';
}

?>