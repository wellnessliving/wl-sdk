<?php

namespace WellnessLiving\Wl\Resource\Layout\Shape;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Resource\Layout\LayoutModel;
use WellnessLiving\Wl\Resource\Layout\LayoutShapeSid;

/**
 * Creates, edits and deletes a custom shape of the asset layouts of a business.
 *
 * A custom shape is a figure with a label that a business places on its asset layouts: `a_shape_custom` of
 * {@link LayoutModel} holds its size and its position on a layout.
 *
 * @method WlModelRequest delete() Deletes a custom shape.  Deletes the shape {@link \Wl\Resource\Layout\Shape\LayoutShapeApi::$k_resource_layout_shape} of the business {@link \Wl\Resource\Layout\Shape\LayoutShapeApi::$k_business}. The asset layouts that hold the shape keep its position until they are saved again: the saving drops it, and GET of a layout does not return it.
 * @method WlModelRequest post() Creates a custom shape.  Creates a shape of the type {@link \Wl\Resource\Layout\Shape\LayoutShapeApi::$id_resource_layout_shape} for the business {@link \Wl\Resource\Layout\Shape\LayoutShapeApi::$k_business}, and returns its key in {@link \Wl\Resource\Layout\Shape\LayoutShapeApi::$k_resource_layout_shape}. The colors that are not sent take the default colors, the label is empty if it is not sent, and the angles are `0` if they are not sent.
 * @method WlModelRequest put() Changes a custom shape.  Changes the shape {@link \Wl\Resource\Layout\Shape\LayoutShapeApi::$k_resource_layout_shape} of the business {@link \Wl\Resource\Layout\Shape\LayoutShapeApi::$k_business}. A field that is not sent keeps its stored value. The angles are stored for the shape {@link \Wl\Resource\Layout\Shape\LayoutShapeSid::PIE} only.
 */
class LayoutShapeModel extends WlModelAbstract
{
  /**
   * The start angle of the cut sector of the shape {@link LayoutShapeSid::PIE}, from 0 to 360 degrees.
   * Is not stored for other shapes.
   *
   * For POST, `null` for `0`. For PUT, `null` to keep the stored angle.
   *
   * @post post
   * @put post
   * @var int|null
   */
  public $i_degree_from = null;

  /**
   * The end angle of the cut sector of the shape {@link LayoutShapeSid::PIE}, from 0 to 360 degrees.
   * Is not stored for other shapes.
   *
   * For POST, `null` for `0`. For PUT, `null` to keep the stored angle.
   *
   * @post post
   * @put post
   * @var int|null
   */
  public $i_degree_to = null;

  /**
   * The type of the new shape. Required.
   *
   * @post post
   * @var int|null
   * @see LayoutShapeSid
   */
  public $id_resource_layout_shape = null;

  /**
   * The key of the business of the shape. Required.
   *
   * The current user must have the access to edit the assets of this business. For PUT and DELETE, a shape of
   * another business is refused.
   *
   * @delete get
   * @post get
   * @put get
   * @var string|null
   */
  public $k_business = null;

  /**
   * The key of the shape.
   *
   * For PUT and DELETE, the shape to change or to delete. For POST, the result: the new shape.
   *
   * @delete get
   * @post result
   * @put get
   * @var string|null
   */
  public $k_resource_layout_shape = null;

  /**
   * The color of the shape, in hex with the leading `#`.
   *
   * For POST, `null` for the default color. For PUT, `null` to keep the stored color.
   *
   * @post post
   * @put post
   * @var string|null
   */
  public $s_color_background = null;

  /**
   * The color of the label of the shape, in hex with the leading `#`.
   *
   * For POST, `null` for the default color. For PUT, `null` to keep the stored color.
   *
   * @post post
   * @put post
   * @var string|null
   */
  public $s_color_foreground = null;

  /**
   * The label of the shape, at most 65535 bytes.
   *
   * For POST, `null` for no label. For PUT, `null` to keep the stored label.
   *
   * @post post
   * @put post
   * @var string|null
   */
  public $s_text = null;
}

?>