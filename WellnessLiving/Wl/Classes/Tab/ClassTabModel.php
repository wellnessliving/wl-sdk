<?php

namespace WellnessLiving\Wl\Classes\Tab;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Api for editing class tab.
 *
 * @method WlModelRequest delete() Hides the tab.  Hides the tab of the business, so that the Book Now page does not show it any more. A default tab can not be hidden. The user must have the privilege to edit tabs of the business.
 * @method WlModelRequest post() Edits or creates new tab.  Creates a tab of the Book Now page of the business, or edits the tab given in `k_class_tab`. An appointment tab and an asset tab may show one category only. The user must have the privilege to edit tabs of the business.
 */
class ClassTabModel extends WlModelAbstract
{
  /**
   * ID of class tab object. One of {@link TabSid} constants.
   * `null` to hide class tab.
   *
   * @post post
   * @var int|null
   */
  public $id_class_tab_object;

  /**
   * Id of class tab type if this class tab is system default. One of {@link TabSid} constants.
   * `null` to hide class tab or if class tab is not system default.
   *
   * @post post
   * @var int|null
   */
  public $id_class_tab_system;

  /**
   * Business key. 
   * `null` to hide class tab.
   *
   * Required for DELETE: the business to which the class tab must belong.
   *
   * @delete post
   * @post post
   * @var string|null
   */
  public $k_business;

  /**
   * Class tab key. 
   * `null` to create new class tab.
   *
   * @delete get
   * @post get,result
   * @var string|null
   */
  public $k_class_tab;

  /**
   * Key of the asset category that the tab shows. 
   * May be set only for tabs with {@link ClassTabModel::$id_class_tab_object} {@link TabSid::RESOURCE}.
   *
   * `null` if not sent: the stored category is kept (no category for a new tab).
   * Empty string to remove the category, so that the tab shows all asset categories.
   *
   * @post post
   * @var string|null
   */
  public $k_resource_type = null;

  /**
   * Key of the appointment category that the tab shows. 
   * May be set only for tabs with {@link ClassTabModel::$id_class_tab_object} {@link TabSid::SERVICE}.
   *
   * `null` if not sent: the stored category is kept (no category for a new tab).
   * Empty string to remove the category, so that the tab shows all appointment categories.
   *
   * @post post
   * @var string|null
   */
  public $k_service_category = null;

  /**
   * Class tab title.
   * `null` to hide class tab.
   *
   * @post post
   * @var string|null
   */
  public $text_title;
}

?>