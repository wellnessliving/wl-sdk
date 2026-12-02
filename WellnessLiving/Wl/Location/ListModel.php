<?php

namespace WellnessLiving\Wl\Location;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlProjectSid;

/**
 * Returns information for all locations belonging to a business.
 *
 * @method WlModelRequest get() Retrieves a list of locations for the given business.  Accepts a single business key, a JSON-encoded list of business keys, or an array of business keys, and returns location details including coordinates, address, timezone, directories, and logo URLs. For franchisor businesses, automatically expands to include all franchisee locations.
 */
class ListModel extends WlModelAbstract
{
  /**
   * A list of business keys.
   * You can specify this instead of {@link ListModel::$k_business} to load data for many businesses in one call.
   *
   * Only the listed businesses are used: a franchisor is not expanded into its franchisees here, unlike
   * {@link ListModel::$k_business}. List the franchisees explicitly, or pass the franchisor in `k_business`.
   *
   * @get get
   * @var string[]
   */
  public $a_business = [];

  /**
   * Information about the business's location(s). If you've specified multiple businesses for this endpoint, this will
   * return location information for multiple businesses. Keys refer to location keys. Values refer to nested arrays with the next keys:
   *
   * <dl>
   *   <dt>int[] `a_directories`</dt>
   *   <dd>List of directories from {@link WlProjectSid}, where location is published.</dd>
   * 
   *   <dt>array `a_timezone`</dt>
   *   <dd>
   *     Information about location timezone:
   *     <dl>
   *       <dt>string `k_timezone`</dt>
   *       <dd>Timezone key. </dd>
   * 
   *       <dt>string `text_abbr`</dt>
   *       <dd>User-friendly short timezone abbreviation, for example 'EST' or 'PST'.</dd>
   * 
   *       <dt>string `text_name`</dt>
   *       <dd>Full timezone name, for example 'America/New_York'.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>float `f_latitude`</dt>
   *   <dd>The location latitude.</dd>
   * 
   *   <dt>float `f_longitude`</dt>
   *   <dd>The location longitude.</dd>
   * 
   *   <dt>int `i_shift`</dt>
   *   <dd>Timezone shift in hours.</dd>
   * 
   *   <dt>bool `is_fit_circle`</dt>
   *   <dd>
   *     Whether the program `FitCircle` of Explorer is on for the location. It is on only while the Explorer listing
   * of the location is on too.
   *   </dd>
   * 
   *   <dt>bool `is_fit_passport`</dt>
   *   <dd>
   *     Whether the program `FitPassport Discovery Pass` of Explorer is on for the location. It is on only while the
   * Explorer listing of the location is on too.
   *   </dd>
   * 
   *   <dt>string `k_business`</dt>
   *   <dd>The business key.</dd>
   * 
   *   <dt>string `k_country`</dt>
   *   <dd>Country key. </dd>
   * 
   *   <dt>string `k_location`</dt>
   *   <dd>The location key.</dd>
   * 
   *   <dt>string `k_region`</dt>
   *   <dd>Region key. </dd>
   * 
   *   <dt>string `s_mail`</dt>
   *   <dd>The location email address.</dd>
   * 
   *   <dt>string `s_phone`</dt>
   *   <dd>The location phone number.</dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>The location title.</dd>
   * 
   *   <dt>string `text_address`</dt>
   *   <dd>The location's full address.</dd>
   * 
   *   <dt>string `text_region_code`</dt>
   *   <dd>The location's region abbreviation.</dd>
   * 
   *   <dt>string `url_logo`</dt>
   *   <dd>
   *     The location logo's URL. This will only be set if the location has a logo and contains small thumbnail of the image.
   *   </dd>
   * 
   *   <dt>string `url_logo_source`</dt>
   *   <dd>The location logo's URL. This will only be set if the location has a logo and contains full uploaded image.</dd>
   * </dl>
   * @get result
   * @var array<string, array>
   */
  public $a_location;

  /**
   * The business key used internally by WellnessLiving.
   *
   * In case when passed regular or franchisee business returns only locations for requested business.
   * In case when passed franchisor business returns locations for all franchisees of this franchisor.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * The primary keys of the selected businesses.
   * You can specify this instead of {@link ListModel::$k_business} to load data for many businesses in one call.
   *
   * This is the same as `$a_business`, but serialized with JSON (to make the URL shorter).
   * As in `$a_business`, a franchisor is not expanded into its franchisees.
   *
   * @get get
   * @var string
   */
  public $s_business = '';

  /**
   * Determines whether removed locations should be returned.
   *
   * @get get
   * @var bool
   */
  public $show_remove = false;
}

?>