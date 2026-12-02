<?php

namespace WellnessLiving\Wl\Shop\Supplier\Edit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Creates, edits and removes a supplier of the store of a business.
 *
 * @method WlModelRequest delete() Removes a supplier.  Removes the supplier of the business and its contact people. A supplier that a product of the store uses is not removed. The removal cannot be undone.
 * @method WlModelRequest post() Creates or edits a supplier.  Creates a new supplier of the business when no supplier key is sent, and edits the supplier otherwise. An edit changes only the fields that are sent and keeps the stored values of the others. The name and the note are saved in the language of the request. Returns the key of the saved supplier in the field `k_shop_supplier`.
 */
class SupplierEditModel extends WlModelAbstract
{
  /**
   * The contact people of the supplier, a list. Each element is an array with the following fields: 
   *
   * A sent list replaces all the contact people of the supplier: an empty list removes them all, and an element whose
   * fields are all empty is skipped. `null` keeps the stored contact people of an edited supplier, and gives a new
   * supplier none.
   *
   * <dl>
   *   <dt>string `s_fax`</dt>
   *   <dd>The fax number, a valid phone number of at most 1024 bytes. An empty string when it is not sent.</dd>
   * 
   *   <dt>string `s_mail`</dt>
   *   <dd>The email address, a valid one. An empty string when it is not sent.</dd>
   * 
   *   <dt>string `s_name`</dt>
   *   <dd>The name of the contact person, at most 1024 bytes. An empty string when it is not sent.</dd>
   * 
   *   <dt>string `s_phone`</dt>
   *   <dd>The phone number, a valid one. An empty string when it is not sent.</dd>
   * </dl>
   * @post post
   * @var array[]|null
   */
  public $a_contact = null;

  /**
   * Whether the supplier is active.
   *
   * `null` keeps the stored value of an edited supplier, and makes a new supplier active.
   *
   * @post post
   * @var bool|null
   */
  public $is_active = null;

  /**
   * The key of the business that the supplier belongs to.
   *
   * @delete get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the city of the supplier. The country and the region of the supplier are the ones of this city.
   *
   * An empty string removes the city of an edited supplier. `null` keeps the stored city of an edited supplier, and
   * gives a new supplier no city.
   *
   * @post post
   * @var string|null
   */
  public $k_city = null;

  /**
   * The key of the supplier to edit or to remove.
   *
   * {@link \Wl\Shop\Supplier\Edit\SupplierEditApi::delete()} requires
   * the key.
   *
   * {@link \Wl\Shop\Supplier\Edit\SupplierEditApi::post()} returns the key of the saved supplier in this field: the key of the new supplier
   * when a supplier is created.
   *
   * @delete get
   * @post get,result
   * @var string|null
   */
  public $k_shop_supplier = null;

  /**
   * The address of the supplier, at most 512 characters.
   *
   * `null` keeps the stored address of an edited supplier, and gives a new supplier an empty one.
   *
   * @post post
   * @var string|null
   */
  public $text_address = null;

  /**
   * The note about the supplier, in the language of the request, at most 10240 characters.
   *
   * `null` keeps the stored note of an edited supplier, and gives a new supplier an empty one.
   *
   * @post post
   * @var string|null
   */
  public $text_note = null;

  /**
   * The postal code of the supplier, at most 128 characters.
   *
   * `null` keeps the stored postal code of an edited supplier, and gives a new supplier an empty one.
   *
   * @post post
   * @var string|null
   */
  public $text_postal = null;

  /**
   * The name of the supplier, in the language of the request. The spaces at its start and at its end are removed,
   * and the rest is at most 1024 characters.
   *
   * Required for a new supplier. `null` keeps the stored name of an edited supplier.
   *
   * @post post
   * @var string|null
   */
  public $text_title = null;

  /**
   * The URL of the website of the supplier, at most 1024 characters, for example `https://example.com/`.
   *
   * `null` keeps the stored URL of an edited supplier, and gives a new supplier an empty one.
   *
   * @post post
   * @var string|null
   */
  public $url_site = null;
}

?>