<?php

namespace WellnessLiving\Wl\Skin\Widget;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsSkinSid;

/**
 * Lists widget skins grouped by widget type for a business.
 *
 * @method WlModelRequest get() Returns widget skins grouped by widget type for the given business.  Returns all configured widget skins for the business, organized by widget type. Used to populate the widget management list so administrators can select and edit existing skins.  The ID of a widget in the widget service, `s_foreign_id` of {@link \Wl\Skin\Widget\SkinWidgetListApi::$a_widget_skin}, is returned only to a `WellnessLiving` administrator and to a staff member of the business who may view or edit its widgets ({@link \Wl\Privilege\PrivilegeSid::INTERFACE_WIDGET_VIEW} or {@link \Wl\Privilege\PrivilegeSid::INTERFACE_WIDGET_EDIT}). Every other caller gets the same list with an empty string in that key.
 */
class SkinWidgetListModel extends WlModelAbstract
{
  /**
   * List of Widget skins grouped by widget type.
   *
   * Skin type, one of {@link RsSkinSid} constants.
   *
   * The array structure:
   * Keys - Skin type, one of {@link RsSkinSid} constants.
   * Values - arrays with next keys:
   *
   * <dl>
   *   <dt>string `k_skin`</dt>
   *   <dd>Skin key. </dd>
   * 
   *   <dt>string `s_foreign_id`</dt>
   *   <dd>
   *     ID of the widget in the widget service: the `k_schema` of its shareable link.
   * An empty string for a skin made in `WellnessLiving`, and for a caller who is neither a `WellnessLiving`
   * administrator nor a staff member who may view or edit the widgets of the business.
   * 
   *   </dd>
   * 
   *   <dt>string `text_widget_name`</dt>
   *   <dd>Widget name.</dd>
   * </dl>
   * @get result
   * @var array[][]
   */
  public $a_widget_skin = [];

  /**
   * Business key.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>