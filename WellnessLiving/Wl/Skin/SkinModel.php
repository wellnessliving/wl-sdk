<?php

namespace WellnessLiving\Wl\Skin;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsSkinSid;

/**
 * Retrieves skin settings for customisation of client application.
 *
 * @method WlModelRequest get() Gets skin data.  Returns the skin settings and the main widget page URL for the given skin key.  The skin of a schedule widget gives the list of its staff members twice: `filter-show.a_uid_staff` holds the user keys, and the deprecated `filter-show.a_staff` holds the staff keys of the same staff members, for the clients that still read it. <i>Primary keys in the {@link \PassportLoginSql} and the {@link \RsStaffSql} tables.</i>
 * @method WlModelRequest post() Saves the specified skin fields.  Applies the given field values to the skin data and logs the change when any field value has  actually changed. The other values of the skin and its name, custom LESS, location, redirect and thank-you  text keep their stored values.  The skin of a schedule widget keeps the list of its staff members in the option `a_uid_staff` of the field  `filter-show`, by their user keys. The deprecated option `a_staff`, by their staff keys, is still taken: it is  saved as `a_uid_staff`. <i>Primary keys in the {@link \PassportLoginSql} and the {@link \RsStaffSql} tables.</i>
 */
class SkinModel extends WlModelAbstract
{
  /**
   * Skin fields to save.
   * Key is full name of the skin field, it is separated string containing field name and element name.
   * 
   * Value is new field value.
   * The keys that a skin accepts, with their stored values, are listed by `a_field` of
   *
   * The deprecated option `a_staff` of the field `filter-show` of the skin of a schedule widget, by staff keys, is
   * still taken: it is saved as the option `a_uid_staff`, by user keys.
   *
   * @post post
   * @var array
   */
  public $a_field;

  /**
   * Skin data.
   *
   * @get result
   * @var array
   */
  public $a_skin;

  /**
   * Skin type, one of {@link RsSkinSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_skin;

  /**
   * Skin key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_skin = '0';

  /**
   * URL to the main page of the widget.
   *
   * @get result
   * @var string
   */
  public $url_skin;
}

?>