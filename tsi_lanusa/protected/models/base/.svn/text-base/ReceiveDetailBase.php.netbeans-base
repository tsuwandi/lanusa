<?php

/**
 * @property integer $id
 * @property integer $quantity
 * @property integer $receive_header_id
 * @property integer $product_id
 * @property integer $is_inactive
 *
 * @property ReceiveHeader $receiveHeader
 * @property Product $product
 */
class ReceiveDetailBase extends ActiveRecord {

    public function tableName() {
        return 'tblla_receive_detail';
    }

    public function rules() {
        return array(
            array('receive_header_id, product_id', 'required'),
            array('quantity, receive_header_id, product_id, is_inactive', 'numerical', 'integerOnly' => true),
            // The following rule is used by search().
            array('id, quantity, receive_header_id, product_id, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'receiveHeader' => array(self::BELONGS_TO, 'ReceiveHeader', 'receive_header_id'),
            'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'quantity' => 'Quantity',
            'receive_header_id' => 'Receive Header',
            'product_id' => 'Product',
            'is_inactive' => 'Status',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('quantity', $this->quantity);
        $criteria->compare('receive_header_id', $this->receive_header_id);
        $criteria->compare('product_id', $this->product_id);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}
