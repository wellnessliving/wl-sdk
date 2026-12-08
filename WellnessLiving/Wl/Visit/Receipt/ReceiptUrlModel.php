<?php

namespace WellnessLiving\Wl\Visit\Receipt;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Gives the links to print the receipt of a visit and to open it as a PDF file.
 *
 * The links open the receipt without a login, so that an application signed in through the API can open them in a
 * browser. Each link works for one hour and opens the receipt of one visit as the staff member who asked for it.
 *
 * @method WlModelRequest get() Gives the links to the receipt of a visit.  The caller must be signed in as a staff member who has access to the business and may see the profile of the client of the visit. A visit of a walk-in client gets the links too.  The links open the receipt without a login for one hour <i>({@link \Wl\Visit\Receipt\ReceiptSecret::TIMEOUT} seconds, the page is {@link \Wl\Visit\Receipt\ReceiptController})</i>. The receipt shows what the caller may see: the diagnostic billing codes are shown only to a staff member who may assign billing codes. Each opening of a link is saved as a view of the receipt by the caller. When a link is opened, the access of the caller is checked again, so a link given to a staff member who has lost the access since does not open the receipt. Whoever has a link opens the receipt until the link expires, so a link is given only to the person who asked for it.  Errors, by their codes: <ul>   <li>`access-uid`: nobody is signed in.</li>   <li>`id-empty`, `id-invalid`, `id-nx`: the key of the business or of the visit is empty, has a wrong form or     does not exist; the field of the error names the key.</li>   <li>`access-business`: the caller has no access to the business.</li>   <li>`access-profile`: the caller may not see the profile of the client of the visit.</li> </ul>
 */
class ReceiptUrlModel extends WlModelAbstract
{
  /**
   * Key of the business in which the visit is located.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * Key of the visit whose receipt the links open.
   *
   * @get get
   * @var string
   */
  public $k_visit = '0';

  /**
   * Link that opens the receipt of the visit as a PDF file, without a login.
   *
   * Example of the end of the link:
   * `.../Wl/Visit/Receipt/Receipt.html?is_pdf=1&k_business=7&k_visit=11&s_secret=1767225600-0f3a...&uid_secret=13`.
   *
   * @get result
   * @var string
   */
  public $url_pdf = '';

  /**
   * Link that opens the receipt of the visit as a page to print, without a login.
   *
   * Example of the end of the link:
   * `.../Wl/Visit/Receipt/Receipt.html?k_business=7&k_visit=11&s_secret=1767225600-0f3a...&uid_secret=13`.
   *
   * @get result
   * @var string
   */
  public $url_print = '';
}

?>