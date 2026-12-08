<?php

namespace WellnessLiving\Wl\Business\Edit\General;

use WellnessLiving\Core\Locale\Language\LocaleLanguageSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Reads and saves the general information of a business: the legal name, the business type, the phone number, the
 * copy email address, the legal address, the shipping address and the default language.
 *
 * @method WlModelRequest get() Returns the general information of a business.  Returns the legal name, the business type, the phone number, the copy email address, the legal address, the shipping address and the default language, as they are saved. The name and the streets are given in the current language.
 * @method WlModelRequest post() Saves the general information of a business.  Saves only the fields that are sent: a field that is not sent keeps its value. Nothing is saved if any of the sent fields is invalid, or if the business uses the shipping address after the request and its street, postal code or city, sent or saved, is invalid. A business that is being split from its franchise is not changed. Returns the saved values, as the GET request does.
 */
class GeneralModel extends WlModelAbstract
{
  /**
   * Default language of the business. One of {@link LocaleLanguageSid} constants.
   *
   * In a POST request: the new default language, one of the languages that a business may choose. `0` removes the
   * default language: the language of the region of the business is used then. `null` if it is not sent: the default
   * language is kept.
   *
   * In the result: the saved default language. `0` if the business has no default language: the language of the
   * region of the business is used.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $id_language = null;

  /**
   * Whether the business has a shipping address of its own, different from its legal address.
   *
   * In a POST request: `true` to use the shipping address; the shipping street, postal code and city must be set
   * then, sent in this request or saved before. `false` to stop using it: the shipping street, postal code and city
   * are removed, also when they are sent in this request. `null` if it is not sent: the value is kept.
   *
   * In the result: the saved value.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_ship_address = null;

  /**
   * Key of the business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the business type.
   *
   * In a POST request: the key of an existing business type. `null` if it is not sent: the business type is kept.
   *
   * In the result: the saved business type.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $k_business_type = null;

  /**
   * Key of the city of the legal address of the business. The region and the country of the address are taken from
   * the city.
   *
   * In a POST request: the key of an existing city. `null` if it is not sent: the city is kept.
   *
   * In the result: the saved city. `null` if the legal address of the business has no city.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $k_office_city = null;

  /**
   * Key of the city of the shipping address of the business. The region and the country of the shipping address are
   * taken from the city.
   *
   * In a POST request: the key of an existing city. Removed if the business does not use the shipping address, see
   * {@link GeneralModel::$is_ship_address}. `null` if it is not sent: the city is kept.
   *
   * In the result: the saved city. `null` if the shipping address of the business has no city.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $k_ship_city = null;

  /**
   * Copy email address of the business. This is the address of the business itself, not the email address of one of
   * its locations.
   *
   * In a POST request: the new address, at most 255 characters. A valid email address, or an empty string to remove
   * the address. `null` if it is not sent: the address is kept.
   *
   * In the result: the saved address. An empty string if the business has no copy email address.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $text_mail = null;

  /**
   * Street of the legal address of the business, in the current language.
   *
   * In a POST request: the new street, not empty, at most 1024 characters. `null` if it is not sent: the street is
   * kept.
   *
   * In the result: the saved street. An empty string if the business has none.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $text_office_address = null;

  /**
   * Postal code of the legal address of the business.
   *
   * In a POST request: the new postal code, not empty, at most 255 characters. `null` if it is not sent: the postal
   * code is kept.
   *
   * In the result: the saved postal code. An empty string if the business has none.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $text_office_postal = null;

  /**
   * Phone number of the business.
   *
   * In a POST request: the new phone number, not empty, at most 25 characters: digits, spaces, `+` and `-`. `null`
   * if it is not sent: the phone number is kept.
   *
   * In the result: the saved phone number.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $text_phone = null;

  /**
   * Street of the shipping address of the business, in the current language.
   *
   * In a POST request: the new street, at most 1024 characters, not empty if the business uses the shipping address.
   * Removed if the business does not use the shipping address, see {@link GeneralModel::$is_ship_address}. `null` if it
   * is not sent: the street is kept.
   *
   * In the result: the saved street. An empty string if the business has none.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $text_ship_address = null;

  /**
   * Postal code of the shipping address of the business.
   *
   * In a POST request: the new postal code, at most 255 characters, not empty if the business uses the shipping
   * address. Removed if the business does not use the shipping address, see {@link GeneralModel::$is_ship_address}.
   * `null` if it is not sent: the postal code is kept.
   *
   * In the result: the saved postal code. An empty string if the business has none.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $text_ship_postal = null;

  /**
   * Legal name of the business, in the current language.
   *
   * In a POST request: the new name, not empty, at most 2048 characters. `null` if it is not sent: the name is kept.
   *
   * In the result: the saved name. An empty string if the business has none.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $text_title = null;
}

?>