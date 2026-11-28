<?php

namespace WellnessLiving\Wl\Visit\Kiosk;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Finds the client by a value scanned at the staff check-in kiosk.
 *
 * The value is a member ID, or a dynamic barcode when the business uses them. When the business uses QR codes, the
 * value may also be the QR code of the client, `text_barcode|tu_qr_issued|30`: the member ID or the dynamic barcode,
 * the Unix time at which the QR code was issued, and its window of 30 seconds. Works in the session of a staff member
 * with access to the location and the privilege to see the profiles of the clients; no key of a kiosk is needed.
 * The value is sent only in the body of the request, so that it does not get into the addresses and the logs of
 * them.
 *
 * @method WlModelRequest post() Finds the client by a scanned value.  The result is one of: <ul>   <li>the client is found: the key, the name and the photo of the client;</li>   <li>no client that the staff member may see matches the value;</li>   <li>the member ID of the client is inactive;</li>   <li>the dynamic barcode has expired, or the 30 seconds of the QR code have passed;</li>   <li>the business uses QR codes, and the value contains `|` but is not a well-formed QR code.</li> </ul> At a business that uses QR codes, a value without `|` is found as at a business that does not use them. Only one client is returned: there is no list of the candidates.
 */
class ScanModel extends WlModelAbstract
{
  /**
   * Result of the scan.
   *
   * One of {@link ScanResultSid} constants.
   *
   * @post result
   * @var int
   */
  public $id_scan_result = 0;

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
   * First name of the client.
   *
   * `null` if no client is found.
   *
   * @post result
   * @var string|null
   */
  public $text_name_first = null;

  /**
   * Last name of the client.
   *
   * `null` if no client is found.
   *
   * @post result
   * @var string|null
   */
  public $text_name_last = null;

  /**
   * The scanned value: a member ID or a dynamic barcode, for example `100245`.
   *
   * When the business uses QR codes, also the QR code of the client, `text_barcode|tu_qr_issued|30`, for example
   * `100245|1795000000|30`. The symbols that are not letters or digits are cut from both ends.
   *
   * @post post
   * @var string
   */
  public $text_scan = '';

  /**
   * Key of the client.
   *
   * `null` if no client is found. 
   *
   * @post result
   * @var string|null
   */
  public $uid = null;

  /**
   * Address of the photo of the client, for example `https://example.com/photo.jpg`.
   *
   * `null` if no client is found.
   *
   * @post result
   * @var string|null
   */
  public $url_photo = null;
}

?>