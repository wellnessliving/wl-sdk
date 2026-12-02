<?php

namespace WellnessLiving\Wl\Member\Progress\Field\Edit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Member\Progress\Field\MeasurementSid;
use WellnessLiving\Wl\Member\Progress\Field\ProgressFieldSid;
use WellnessLiving\Wl\Member\Progress\Field\TypeSid;

/**
 * Manages progress field data.
 *
 * @method WlModelRequest get() Returns field data.  Loads the configuration of the specified progress field for the given business, including its type, measurement unit, visibility settings, and title, and populates the result properties accordingly.
 * @method WlModelRequest post() Saves field data.  Updates the configuration of the specified progress field, validating measurement unit, type, and title constraints before persisting the changes. Logs the change when the field data is modified.  This is a partial update: only the values that are sent change. A value that is not sent keeps the saved one, so a flag is switched off only by sending `false`.
 */
class FieldModel extends WlModelAbstract
{
  /**
   * A list of field measurement. See {@link MeasurementSid}.
   *
   * @get result
   * @var array
   */
  public $a_measurement;

  /**
   * A list of field type. See {@link TypeSid}.
   *
   * @get result
   * @var array
   */
  public $a_type;

  /**
   * Field ID. One of the {@link ProgressFieldSid} constant.
   *
   * @get result
   * @var int|null
   */
  public $id_field;

  /**
   * Field measurement unit ID.
   *
   * One of the {@link MeasurementSid} constants.
   *
   * When the field is saved, a unit that is not sent or is empty keeps the saved unit.
   *
   * @get result
   * @post post
   * @var null|int
   */
  public $id_measurement_unit;

  /**
   * Field type ID.
   *
   * One of the {@link TypeSid} constants.
   *
   * When the field is saved, a type that is not sent or is empty keeps the saved type.
   *
   * @get result
   * @post post
   * @var int
   */
  public $id_type;

  /**
   * Whether field is active and should be displayed on page.
   *
   * When the field is saved, a value that is not sent keeps the saved value.
   *
   * @get result
   * @post post
   * @var bool
   */
  public $is_active;

  /**
   * Whether this field is public. If this field is set to `false`, this field is not visible to clients.
   *
   * When the field is saved, a value that is not sent keeps the saved value.
   *
   * @get result
   * @post post
   * @var bool
   */
  public $is_public;

  /**
   * Whether field value is required for clients.
   *
   * When the field is saved, a value that is not sent keeps the saved value.
   *
   * @get result
   * @post post
   * @var bool
   */
  public $is_require;

  /**
   * Whether field value is required for staffs.
   *
   * When the field is saved, a value that is not sent keeps the saved value.
   *
   * @get result
   * @post post
   * @var bool
   */
  public $is_require_staff;

  /**
   * Business key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business;

  /**
   * Field key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_field;

  /**
   * Field title.
   * Only titles of the custom progress fields can be changed.
   *
   * When the field is saved and the title is sent for a custom field, it is required and must not be empty. A title
   * sent for a standard measurement is ignored.
   *
   * `null` if the title is not sent: the saved title is kept.
   *
   * @get result
   * @post post,result
   * @var string|null
   */
  public $text_title;
}

?>