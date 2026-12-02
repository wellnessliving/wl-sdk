<?php

namespace WellnessLiving\Wl\Business\Edit\Url;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Reads and saves the URLs of a business: the Custom URL (the name that the links of the sign-up, sign-in, schedule
 * and catalog pages of the business end with) and the links to the website, Facebook, Instagram, `LinkedIn`,
 * Twitter (X) and YouTube pages of the business.
 *
 * @method WlModelRequest get() Returns the URLs of a business.  Returns the Custom URL of the business and the links to its website, Facebook, Instagram, `LinkedIn`, Twitter (X) and YouTube pages, as they are saved. A value that is not set is an empty string.
 * @method WlModelRequest post() Saves the URLs of a business.  Saves only the fields that are sent: a field that is not sent keeps its value. Nothing is saved if any of the sent fields is invalid. Returns the saved values, as the GET request does.
 */
class BusinessUrlModel extends WlModelAbstract
{
  /**
   * Key of the business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Custom URL of the business: the name that the links of the sign-up, sign-in, schedule and catalog pages of the
   * business end with, for example `my-studio`.
   *
   * In a POST request: the new name, at most 255 characters. The spaces around it are removed, and the letters are
   * made small. Only Latin letters, digits and the characters `_`, `.` and `-` are allowed; the name may not start or
   * end with `.` or `-`, nor have two dots or two dashes in a row. A name that another business has is refused, and
   * so is an empty name. `null` if it is not sent: the name is kept.
   *
   * In the result: the saved name. An empty string if the business has no Custom URL.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $text_file = null;

  /**
   * Link to the Facebook page of the business, for example `http://facebook.com/my-business`.
   *
   * In a POST request: the new link, at most 1024 characters, to a page on `facebook.com`, with a path after the
   * host. The spaces around it are removed, and `http://` is added to a link without a scheme. An empty string
   * removes the link. `null` if it is not sent: the link is kept.
   *
   * In the result: the saved link. An empty string if the business has no link.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $url_facebook = null;

  /**
   * Link to the Instagram page of the business, for example `http://instagram.com/my-business`.
   *
   * In a POST request: the new link, at most 1024 characters, to a page on `instagram.com`, with a path after the
   * host. The spaces around it are removed, and `http://` is added to a link without a scheme. An empty string
   * removes the link. `null` if it is not sent: the link is kept.
   *
   * In the result: the saved link. An empty string if the business has no link.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $url_instagram = null;

  /**
   * Link to the `LinkedIn` page of the business, for example `http://linkedin.com/my-business`.
   *
   * In a POST request: the new link, at most 1024 characters, to a page on `linkedin.com`, with a path after the
   * host. The spaces around it are removed, and `http://` is added to a link without a scheme. An empty string
   * removes the link. `null` if it is not sent: the link is kept.
   *
   * In the result: the saved link. An empty string if the business has no link.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $url_linkedin = null;

  /**
   * Link to the Twitter (X) page of the business, for example `http://x.com/my-business`.
   *
   * In a POST request: the new link, at most 1024 characters, to a page on `twitter.com` or `x.com`, with a path
   * after the host. The spaces around it are removed, and `http://` is added to a link without a scheme. An empty
   * string removes the link. `null` if it is not sent: the link is kept.
   *
   * In the result: the saved link. An empty string if the business has no link.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $url_twitter = null;

  /**
   * Link to the website of the business, for example `http://example.com`.
   *
   * In a POST request: the new link, at most 1024 characters, on any domain. The spaces around it are removed, and
   * `http://` is added to a link without a scheme. An empty string removes the link. `null` if it is not sent: the
   * link is kept.
   *
   * In the result: the saved link. An empty string if the business has no link.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $url_website = null;

  /**
   * Link to the YouTube page of the business, for example `http://youtube.com/my-business`.
   *
   * In a POST request: the new link, at most 1024 characters, to a page on `youtube.com`, with a path after the
   * host. The spaces around it are removed, and `http://` is added to a link without a scheme. An empty string
   * removes the link. `null` if it is not sent: the link is kept.
   *
   * In the result: the saved link. An empty string if the business has no link.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $url_youtube = null;
}

?>