<?php

/**
 * @property integer $id
 * @property string $product_name
 * @property integer $quantity
 * @property string $unit_price
 * @property string $discount
 * @property integer $delivery_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property DeliveryHeader $deliveryHeader
 * @property Product $product
 */
class DeliveryDetailBase extends ActiveRecord {

    public function tableName() {
        return 'tblla_delivery_detail';
    }

    public function rules() {
        return array(
            array('product_name, delivery_header_id, product_id', 'required'),
            array('quantity, delivery_header_id, product_id, is_inactive', 'numerical', 'integerOnly' => true),
            array('product_name', 'length', 'max' => 200),
            array('unit_price', 'length', 'max' => 18),
            array('discount', 'length', 'max' => 10),
            // The following rule is used by search().
            array('id, product_name, quantity, unit_price, discount, delivery_header_id, product_id, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'deliveryHeader' => array(self::BELONGS_TO, 'DeliveryHeader', 'delivery_header_id'),
            'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'product_name' => 'Product Name',
            'quantity' => 'Quantity',
            'unit_price' => 'Unit Price',
            'discount' => 'Discount',
            'delivery_header_id' => 'Delivery Header',
            'product_id' => 'Product',
            'is_inactive' => 'Status',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('product_name', $this->product_name, true);
        $criteria->compare('quantity', $this->quantity);
        $criteria->compare('unit_price', $this->unit_price, true);
        $criteria->compare('discount', $this->discount, true);
        $criteria->compare('delivery_header_id', $this->delivery_header_id);
        $criteria->compare('product_id', $this->product_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}