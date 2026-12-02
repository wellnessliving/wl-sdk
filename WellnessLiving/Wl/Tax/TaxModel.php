<?php

namespace WellnessLiving\Wl\Tax;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Returns tax information for a business, and creates, edits and removes a sales tax of a business.
 *
 * Creating, editing and removing a tax needs the same access as the Store settings page: the privilege to edit the
 * Store settings, and an account of the business that includes this tool.
 *
 * @method WlModelRequest delete() Removes a sales tax of a business.  The tax is marked as removed, the same way as the Store settings page removes a tax: it is no longer applied to the purchase options, the products and the services of the business. The other taxes of the business are not changed. A tax of another business, or a tax that is already removed, is refused.
 * @method WlModelRequest get() Returns the title for the specified tax.  Returns the human-readable display name for the given tax record. Throws if the tax key is invalid or if the tax has been marked as removed.
 * @method WlModelRequest post() Creates or changes a sales tax of a business.  A new tax is created when {@link \Wl\Tax\TaxApi::$k_tax} is `''` or `'0'`: then the name, the value, the type and the locations are required. For an existing tax, every field that is not sent keeps its stored value. The rules are the ones of the Store settings page: the name is required, 64 characters at most and unique among the active taxes of the business; the value is at least `0.001` and not greater than `1000`; the locations are either all the locations of the business or a list of its active locations. The other taxes of the business are not changed. The key of the saved tax is returned in {@link \Wl\Tax\TaxApi::$k_tax_save}.
 */
class TaxModel extends WlModelAbstract
{
  /**
   * Keys of the locations where the tax applies.
   *
   * Every key must be an active location of the business. Must not be sent together with
   * {@link TaxModel::$is_location_all}. `null` to keep the locations of an existing tax.
   *
   * @post post
   * @var string[]|null
   */
  public $a_location = null;

  /**
   * Value of the tax.
   *
   * Its meaning depends on the type of the tax, {@link TaxModel::$id_tax}: a percent of the price for a percent tax.
   * Must be at least `0.001` and not greater than `1000`. `null` to keep the value of an existing tax.
   *
   * @post post
   * @var float|null
   */
  public $f_value = null;

  /**
   * Type of the tax. One of {@link WlTaxSid} constants.
   *
   * `null` to keep the type of an existing tax.
   *
   * @post post
   * @var int|null
   */
  public $id_tax = null;

  /**
   * `true` if the tax applies to all the locations of the business, the locations added later included.
   *
   * Must not be sent together with {@link TaxModel::$a_location}. `false` or `null` if the tax applies to the locations
   * of {@link TaxModel::$a_location}, or keeps the locations of an existing tax when that list is not sent either.
   *
   * @post post
   * @var bool|null
   */
  public $is_location_all = null;

  /**
   * Key of the business of the tax to create, to change or to remove.
   *
   * @delete get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The tax key to get information for, to change or to remove.
   *
   * `''` or `'0'` in a `POST` request to create a new tax.
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_tax = '0';

  /**
   * Key of the saved tax: the key of the new tax when a tax is created.
   *
   * @post result
   * @var string
   */
  public $k_tax_save = '';

  /**
   * The tax title.
   *
   * @get result
   * @var string
   */
  public $text_tax;

  /**
   * Name of the tax: 64 characters at most, unique among the active taxes of the business.
   *
   * `null` to keep the name of an existing tax.
   *
   * @post post
   * @var string|null
   */
  public $text_title = null;
}

?>