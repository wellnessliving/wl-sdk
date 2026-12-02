<?php

namespace WellnessLiving\Wl\Login\Type;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Changes the order of the client types of one kind in a business: the pass holder types or the member types.
 *
 * The types are listed from the top to the bottom. Every custom type and the predefined active type take part in the
 * order; the other predefined types keep their place. The user needs access to the business and the privilege to
 * manage client types.
 *
 * @method WlModelRequest post() Sets the order of the client types of one kind.  Takes the keys of all the client types of the kind that take part in the order, in the new order: the first key is shown at the top of the list. The list must hold every such type of the business and nothing else.
 * @method WlModelRequest put() Moves a client type one step up or down.  Swaps the place of the client type with the type next to it in the list of the types of its kind. The predefined types other than the active one can not be moved.
 */
class LoginTypeOrderModel extends WlModelAbstract
{
  /**
   * Keys of all the client types of the kind {@link LoginTypeOrderModel::$id_client_type} that take part in the order,
   * in the new order: the first key is shown at the top of the list.
   *
   * @post post
   * @var string[]
   */
  public $a_order = [];

  /**
   * Kind of the client types to order: pass holder types or member types.
   *
   * @post post
   * @var int
   * @see ClientTypeSid::MEMBER
   * @see ClientTypeSid::PASSHOLDER
   */
  public $id_client_type = 0;

  /**
   * `true` to move the client type one step up in the list, `false` to move it one step down.
   *
   * @put post
   * @var bool
   */
  public $is_up = false;

  /**
   * Key of the business of the client types.
   *
   * @post post
   * @put post
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the client type to move.
   *
   * @put post
   * @var string
   */
  public $k_login_type = '';
}

?>