<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property string $unit_price
 * @property integer $indent_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property IndentHeader $indentHeader
 * @property Product $product
 */
class IndentDetailBase extends ActiveRecord {

    public function tableName() {
        return 'tblla_indent_detail';
    }

    public function rules() {
        return array(
            array('indent_header_id, product_id', 'required'),
            array('quantity, indent_header_id, product_id, is_inactive', 'numerical', 'integerOnly' => true),
            array('unit_price', 'length', 'max' => 18),
            // The following rule is used by search().
            array('id, quantity, unit_price, indent_header_id, product_id, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'indentHeader' => array(self::BELONGS_TO, 'IndentHeader', 'indent_header_id'),
            'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'quantity' => 'Quantity',
            'unit_price' => 'Unit Price',
            'indent_header_id' => 'Indent Header',
            'product_id' => 'Product',
            'is_inactive' => 'Status',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('quantity', $this->quantity);
        $criteria->compare('unit_price', $this->unit_price, true);
        $criteria->compare('indent_header_id', $this->indent_header_id);
        $criteria->compare('product_id', $this->product_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}