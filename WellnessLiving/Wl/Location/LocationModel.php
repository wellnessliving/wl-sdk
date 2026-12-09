<?php

namespace WellnessLiving\Wl\Location;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Creates a new location in the business or edits a specified location.
 * Access to this endpoint is logged with specified permissions.
 * It can also be accessed by guests during the registration process for new businesses.
 *
 * Field `k_business` is required.
 * Other fields are optionally if the location should be edited. This means if a field is not specified it is not be changed.
 * An empty string sent in {@link LocationModel::$text_email}, {@link LocationModel::$text_phone} or
 * {@link LocationModel::$text_postal} removes the stored value of that field.
 * Changing or clearing the city, address, mail address, phone, postal code or title of an existing location needs the
 * privilege to manage the general information of locations.
 * If `k_location` is not specified that new location will be created. In this case `k_city`,
 * `text_address` and `text_title` are required.
 *
 * The page of the location is filled by the description, the contact person, the second line of the address, the flag
 * to show the phone, the contract, the listing in Explorer with the name of the page, and the links to the social
 * networks. An empty string sent in a text field of them clears it. Changing the second line of the address of an
 * existing location needs the privilege to manage the general information of locations too. A location listed in
 * Explorer needs the name of its page. The links are taken only while the links to the social networks are on, and turning them off
 * clears all of them.
 *
 * A GET request returns every field that a POST request takes, in the same form. It takes the keys in
 * {@link LocationModel::$k_business_get} and {@link LocationModel::$k_location_get}, and returns them in
 * {@link LocationModel::$k_business} and {@link LocationModel::$k_location}, so its answer can be posted back as it is.
 *
 * @method WlModelRequest get() Returns the fields of a location that a POST request takes.  Takes the keys in {@link \Wl\Location\LocationApi::$k_business_get} and {@link \Wl\Location\LocationApi::$k_location_get}, and returns every field that a POST request takes, in the same form, so the answer can be posted back as it is: the keys in {@link \Wl\Location\LocationApi::$k_business} and {@link \Wl\Location\LocationApi::$k_location}, the stored values of the location, and an empty string for a text that the location does not have. The links to the social networks are empty strings while the links are off. The current user must have the access to edit the location.  A user without the privilege to manage the general information of locations must leave the city, the address, the mail address, the phone, the postal code, the title and the second line of the address out of the answer before posting it back.
 * @method WlModelRequest post() Creates new location or edits the existing location.  When {@link \Wl\Location\LocationApi::$k_location} is omitted, creates a new location requiring {@link \Wl\Location\LocationApi::$k_city}, {@link \Wl\Location\LocationApi::$text_address}, and {@link \Wl\Location\LocationApi::$text_title}. When {@link \Wl\Location\LocationApi::$k_location} is provided, updates only the supplied fields of the existing location. Returns the key of the created or updated location. An empty string in {@link \Wl\Location\LocationApi::$text_email}, {@link \Wl\Location\LocationApi::$text_phone} or {@link \Wl\Location\LocationApi::$text_postal} removes the stored value of that field. Changing or clearing the city, address, mail address, phone, postal code or title of an existing location needs the privilege to manage the general information of locations.  An empty string in a field of the page of the location clears it: the description, the contract, the first name, the last name and the job title of the contact person, the second line of the address and the name of the page. Changing or clearing the second line of the address of an existing location needs the privilege to manage the general information of locations too. A location listed in Explorer needs the name of its page, also after a new title makes a new name of the page: the error `alias-empty` otherwise. A sent name of the page wins over a sent title. The links to the social networks are taken only while {@link \Wl\Location\LocationApi::$is_social} is on: a link that is not empty gives the error `social-off` otherwise. {@link \Wl\Location\LocationApi::$is_social} sent as `false` clears all the links. A link that is sent replaces the stored one, and the other links are kept.  When {@link \Wl\Location\LocationApi::$k_timezone} of an existing location changes, the dates of its visits, appointments and staff and resource busy times are converted to the new time zone, so that their local time stays the same. This can take long for a big business. If the dates cannot be converted, the error `timezone-change-fail` is returned and nothing is changed.
 */
class LocationModel extends WlModelAbstract
{
  /**
   * The contract of the location, in HTML.
   *
   * It is HTML because the page of the location edit takes it from an HTML editor and stores it compressed, and a
   * GET request returns it in the same form as a POST request takes it.
   *
   * In a POST request: an empty string clears the contract. `null` if the field is not sent: an edit keeps the
   * stored contract, and a new location gets none.
   *
   * In a GET result: the stored contract. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $html_contract = null;

  /**
   * The description of the location, in HTML.
   *
   * It is HTML because the description of the location is stored and shown on the page of the location as HTML,
   * the form the page of the location edit saves it in, and a GET request returns it in the same form as a POST
   * request takes it.
   *
   * In a POST request: at most 102400 bytes, and at most 2000 characters of text without the HTML tags on the plan
   * `Advanced` or a higher one of the business, 1000 characters on a lower plan. An empty string clears the
   * description. `null` if the field is not sent: an edit keeps the stored value, and a new location gets no
   * description.
   *
   * In a GET result: the stored description. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $html_description = null;

  /**
   * `true` to list the location in Explorer, `false` to remove it from there.
   *
   * In a POST request: a location listed in Explorer needs the name of its page, see
   * {@link LocationModel::$text_alias}. `null` if the field is not sent: an edit keeps the listing as it is, and a new
   * location is not listed.
   *
   * In a GET result: whether the location is listed in Explorer.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_directory = null;

  /**
   * `true` to show the phone number of the location on its page, `false` to hide it.
   *
   * In a POST request: `null` if the field is not sent: an edit keeps the stored value, and a new location does not
   * show the phone number.
   *
   * In a GET result: the stored value.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_phone = null;

  /**
   * `true` to turn on the links to the social networks of the location, `false` to turn them off.
   *
   * In a POST request: the links in {@link LocationModel::$url_facebook}, {@link LocationModel::$url_instagram},
   * {@link LocationModel::$url_linkedin}, {@link LocationModel::$url_site}, {@link LocationModel::$url_twitter} and
   * {@link LocationModel::$url_youtube} are taken only while the links are on: sending a link does not turn them on.
   * `false` clears all the links. `null` if the field is not sent: an edit keeps the stored value, and a new location
   * has the links off.
   *
   * In a GET result: the stored value.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_social = null;

  /**
   * The key of the business.
   * This field is required for a POST request. A GET request takes the key of the business in
   * {@link LocationModel::$k_business_get}.
   *
   * In a GET result: the key of the business of the location.
   *
   * @get result
   * @post post
   * @var string
   */
  public $k_business;

  /**
   * The key of the business, for a GET request.
   * This field is required for a GET request. `null` if it is not sent: the request is then refused.
   *
   * @get get
   * @var string|null
   */
  public $k_business_get = null;

  /**
   * The key of the city.
   * This field is required for creating a new location.
   *
   * In a GET result: the key of the city of the location.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $k_city;

  /**
   * The key of the location.
   * This will be `null` if it's being used to create a new location.
   *
   * In a GET result: the key of the location, the one sent in {@link LocationModel::$k_location_get}.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $k_location;

  /**
   * The key of the location, for a GET request.
   * This field is required for a GET request. `null` if it is not sent: the request is then refused.
   *
   * @get get
   * @var string|null
   */
  public $k_location_get = null;

  /**
   * The key of the time zone.
   * This field is optional.
   *
   * When the time zone of an existing location changes, the dates of its visits, appointments and staff and resource
   * busy times are converted to the new time zone, so that their local time stays the same. This can take long for a
   * big business.
   *
   * In a GET result: the key of the time zone of the location.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $k_timezone;

  /**
   * The address of the location.
   * This field is required for creating a new location.
   *
   * In a GET result: the stored address. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_address;

  /**
   * The name of the page of the location in the address of the page, for example `my-location`.
   *
   * In a POST request: at most 255 characters, only Latin letters, digits and `_`, `.`, `-`; the spaces around it are
   * removed and the letters are made small. The name must not be used by another location: the error `alias-busy`
   * otherwise. An empty string clears the name; then the location can not be listed in Explorer. When this field is
   * sent, the name is not made from a title sent in the same request. `null` if the field is not sent: an edit keeps
   * the stored name, a new title of an existing location makes a new name from the title, and a new location gets a
   * name made from its title.
   *
   * In a GET result: the stored name. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_alias = null;

  /**
   * The mail address.
   * `null` if the field is not sent: an edit keeps the stored value, and a new location gets no mail address.
   * An empty string removes the stored value.
   *
   * In a GET result: the stored value. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_email;

  /**
   * The first name of the contact person of the location.
   *
   * In a POST request: at most 255 bytes, the error `contact-long` otherwise. An empty string clears it. `null` if the field is not sent: an edit
   * keeps the stored value, and a new location gets none.
   *
   * In a GET result: the stored value. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_firstname = null;

  /**
   * The second line of the address of the location, for example the directions to it.
   *
   * In a POST request: at most 2048 characters. An empty string clears it. Changing or clearing it for an existing
   * location needs the privilege to manage the general information of locations. `null` if the field is not sent:
   * an edit keeps the stored value, and a new location gets none.
   *
   * In a GET result: the stored value. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_guide = null;

  /**
   * The job title of the contact person of the location.
   *
   * In a POST request: at most 255 bytes, the error `contact-long` otherwise. An empty string clears it. `null` if the field is not sent: an edit
   * keeps the stored value, and a new location gets none.
   *
   * In a GET result: the stored value. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_job = null;

  /**
   * The last name of the contact person of the location.
   *
   * In a POST request: at most 255 bytes, the error `contact-long` otherwise. An empty string clears it. `null` if the field is not sent: an edit
   * keeps the stored value, and a new location gets none.
   *
   * In a GET result: the stored value. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_lastname = null;

  /**
   * The phone number.
   * `null` if the field is not sent: an edit keeps the stored value, and a new location gets no phone number.
   * An empty string removes the stored value.
   *
   * In a GET result: the stored value. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_phone;

  /**
   * The postal code.
   * `null` if the field is not sent: an edit keeps the stored value, and a new location gets no postal code.
   * An empty string removes the stored value.
   *
   * In a GET result: the stored value. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_postal;

  /**
   * The title of the location.
   * This field is required for creating a new location.
   *
   * In a GET result: the stored title. An empty string if the location has none.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_title;

  /**
   * The link to the Facebook page of the location, for example `http://facebook.com/my-location`.
   *
   * In a POST request: a link to a page on `facebook.com`, with a path after the host. The spaces around it are
   * removed, and `http://` is added to a link without a scheme; the result is at most 255 bytes. A link that is not
   * empty is taken only while the links to the social networks are on, see {@link LocationModel::$is_social}. An empty
   * string clears the link. `null` if the field is not sent: the stored link is kept.
   *
   * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $url_facebook = null;

  /**
   * The link to the Instagram page of the location, for example `http://instagram.com/my-location`.
   *
   * In a POST request: a link to a page on `instagram.com`, with a path after the host. The spaces around it are
   * removed, and `http://` is added to a link without a scheme; the result is at most 255 bytes. A link that is not
   * empty is taken only while the links to the social networks are on, see {@link LocationModel::$is_social}. An empty
   * string clears the link. `null` if the field is not sent: the stored link is kept.
   *
   * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $url_instagram = null;

  /**
   * The link to the `LinkedIn` page of the location, for example `http://linkedin.com/my-location`.
   *
   * In a POST request: a link to a page on `linkedin.com`, with a path after the host. The spaces around it are
   * removed, and `http://` is added to a link without a scheme; the result is at most 255 bytes. A link that is not
   * empty is taken only while the links to the social networks are on, see {@link LocationModel::$is_social}. An empty
   * string clears the link. `null` if the field is not sent: the stored link is kept.
   *
   * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $url_linkedin = null;

  /**
   * The link to the website of the location, for example `http://example.com`.
   *
   * In a POST request: a link on any host. The spaces around it are removed, and `http://` is added to a link
   * without a scheme; the result is at most 255 bytes. A link that is not empty is taken only while the links to the
   * social networks are on, see {@link LocationModel::$is_social}. An empty string clears the link. `null` if the field
   * is not sent: the stored link is kept.
   *
   * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $url_site = null;

  /**
   * The link to the Twitter (X) page of the location, for example `http://x.com/my-location`.
   *
   * In a POST request: a link to a page on `twitter.com` or `x.com`, with a path after the host. The spaces around
   * it are removed, and `http://` is added to a link without a scheme; the result is at most 255 bytes. A link that
   * is not empty is taken only while the links to the social networks are on, see {@link LocationModel::$is_social}.
   * An empty string clears the link. `null` if the field is not sent: the stored link is kept.
   *
   * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $url_twitter = null;

  /**
   * The link to the `YouTube` page of the location, for example `http://youtube.com/my-location`.
   *
   * In a POST request: a link to a page on `youtube.com`, with a path after the host. The spaces around it are
   * removed, and `http://` is added to a link without a scheme; the result is at most 255 bytes. A link that is not
   * empty is taken only while the links to the social networks are on, see {@link LocationModel::$is_social}. An empty
   * string clears the link. `null` if the field is not sent: the stored link is kept.
   *
   * In a GET result: the stored link. An empty string if the location has none, or while the links are off.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $url_youtube = null;
}

?>