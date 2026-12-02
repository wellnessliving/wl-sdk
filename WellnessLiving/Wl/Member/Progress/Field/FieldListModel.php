<?php

namespace WellnessLiving\Wl\Member\Progress\Field;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Member\Progress\Field\Edit\FieldModel;

/**
 * Lists the Progress Log measurements of a business, with the keys that the APIs of a single measurement take.
 *
 * @method WlModelRequest get() Returns the Progress Log measurements of the business.  Returns every measurement of the business with its key, title, current and allowed units, current and allowed types, and its flags, active and inactive alike, sorted by the default order of the measurements. A measurement that the business has no row for yet gets its row created by this call, inactive and with the default unit and type, as the page of the measurements in the back office does. The user must be a staff member of the business with the privilege to manage the Progress Log.
 */
class FieldListModel extends WlModelAbstract
{
  /**
   * Every Progress Log measurement of the business, active and inactive, public and not, sorted by the default order
   * of the measurements.
   *
   * Each element has the following structure: 
   *
   * <dl>
   *   <dt>int[] `a_measurement`</dt>
   *   <dd>
   *     The units allowed for the measurement. Each one of {@link MeasurementSid} constants.
   * Empty if the measurement has no units.
   *   </dd>
   * 
   *   <dt>int[] `a_type`</dt>
   *   <dd>
   *     The types of the value allowed for the measurement. Each one of {@link TypeSid} constants.
   *   </dd>
   * 
   *   <dt>int `id_field`</dt>
   *   <dd>ID of the measurement. One of {@link ProgressFieldSid} constants.</dd>
   * 
   *   <dt>int|null `id_measurement_unit`</dt>
   *   <dd>
   *     The current unit of the measurement. One of {@link MeasurementSid} constants.
   * `null` if no unit is set for the measurement.
   *   </dd>
   * 
   *   <dt>int `id_type`</dt>
   *   <dd>The current type of the value of the measurement. One of {@link TypeSid} constants.</dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>`true` if the measurement is active and is shown in the Progress Log, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_public`</dt>
   *   <dd>`true` if the measurement is visible to clients, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_require`</dt>
   *   <dd>`true` if a value of the measurement is required from clients, `false` otherwise.</dd>
   * 
   *   <dt>bool `is_require_staff`</dt>
   *   <dd>`true` if a value of the measurement is required from staff members, `false` otherwise.</dd>
   * 
   *   <dt>string `k_field`</dt>
   *   <dd>
   *     The key of the measurement. Pass it as `k_field` to {@link StateModel} and
   * {@link FieldModel}.
   * 
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>
   *     The title of the measurement: the title set by the business for a custom measurement (the goals), the
   * default title otherwise.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_field = [];

  /**
   * The key of the business to list the measurements of.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>