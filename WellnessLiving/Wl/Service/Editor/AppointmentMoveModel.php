<?php

namespace WellnessLiving\Wl\Service\Editor;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Moves an appointment type to another category of its business, and sets the order of the appointment types of a
 * category.
 *
 * @method WlModelRequest post() Moves an appointment type to another category, and sets the order of the appointment types of a category.  Moves the appointment type to the category {@link \Wl\Service\Editor\AppointmentMoveApi::$k_service_category} when it is given, and sets the order {@link \Wl\Service\Editor\AppointmentMoveApi::$a_sort} when it is given; at least one of them is required. A change of the category or of the order turns the sorting of the appointment types of the business to the custom order, and keeps the direction of the sorting that the business has. Returns the category of the appointment type after the call and all the appointment types of that category in their order.
 */
class AppointmentMoveModel extends WlModelAbstract
{
  /**
   * The keys of all the appointment types of the category {@link AppointmentMoveModel::$k_service_category_result},
   * in their order after the call. 
   *
   * @post result
   * @var string[]
   */
  public $a_service = [];

  /**
   * The keys of the appointment types in their new order. 
   *
   * Every key is of an appointment type of the current category of the moved appointment type, or of the category
   * {@link AppointmentMoveModel::$k_service_category}, and no key is repeated. The given appointment types take the
   * positions that they hold now, in the order of this list, and the other appointment types keep theirs. A list of
   * one key changes nothing.
   *
   * `null` keeps the order.
   *
   * @post post
   * @var string[]|null
   */
  public $a_sort = null;

  /**
   * The key of the business of the appointment type. 
   *
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the appointment type to move, or whose category is sorted.
   *
   * @post get
   * @var string
   */
  public $k_service = '';

  /**
   * The key of the category of the business to move the appointment type to.
   *
   * An active appointment type cannot be moved into an inactive category. An inactive one can be moved into any
   * category of the business.
   *
   * `null` keeps the category of the appointment type.
   *
   * @post post
   * @var string|null
   */
  public $k_service_category = null;

  /**
   * The key of the category of the appointment type after the call.
   *
   * @post result
   * @var string
   */
  public $k_service_category_result = '';
}

?>