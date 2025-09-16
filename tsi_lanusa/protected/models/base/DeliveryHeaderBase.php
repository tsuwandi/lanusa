<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property integer $tax
 * @property string $discount
 * @property string $shipping_fee
 * @property string $driver
 * @property string $plate_number
 * @property string $note
 * @property integer $customer_id
 * @property integer $warehouse_id
 * @property integer $sale_downpayment_id
 * @property integer $branch_id
 * @property integer $admin_id
 * @property integer $is_non_tax
 * @property integer $is_inactive
 *
 * @property DeliveryDetail[] $deliveryDetails
 * @property Customer $customer
 * @property Admin $admin
 * @property Warehouse $warehouse
 * @property SaleDownpayment $saleDownpayment
 * @property Branch $branch
 * @property SaleInvoice[] $saleInvoices
 */
class DeliveryHeaderBase extends MonthlyTransactionActiveRecord {

    public function tableName() {
        return 'tblla_delivery_header';
    }

    public function rules() {
        return array(
            array('cn_ordinal, cn_month, cn_year, date, customer_id, warehouse_id, branch_id, admin_id', 'required'),
            array('cn_ordinal, cn_month, cn_year, tax, customer_id, warehouse_id, sale_downpayment_id, branch_id, admin_id, is_non_tax, is_inactive', 'numerical', 'integerOnly' => true),
            array('discount', 'length', 'max' => 10),
            array('shipping_fee', 'length', 'max' => 18),
            array('driver, plate_number', 'length', 'max' => 60),
			array('customer_id', 'exist', 'className' => 'Customer', 'attributeName' => 'id'),
            array('note', 'safe'),
            // The following rule is used by search().
            array('id, cn_ordinal, cn_month, cn_year, date, tax, discount, shipping_fee, driver, plate_number, note, customer_id, warehouse_id, sale_downpayment_id, branch_id, admin_id, is_non_tax, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'deliveryDetails' => array(self::HAS_MANY, 'DeliveryDetail', 'delivery_header_id'),
            'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
            'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
            'warehouse' => array(self::BELONGS_TO, 'Warehouse', 'warehouse_id'),
            'saleDownpayment' => array(self::BELONGS_TO, 'SaleDownpayment', 'sale_downpayment_id'),
            'branch' => array(self::BELONGS_TO, 'Branch', 'branch_id'),
            'saleInvoices' => array(self::HAS_MANY, 'SaleInvoice', 'delivery_header_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'cn_ordinal' => 'Cn Ordinal',
            'cn_month' => 'Cn Month',
            'cn_year' => 'Cn Year',
            'date' => 'Date',
            'tax' => 'Tax',
            'discount' => 'Discount',
            'shipping_fee' => 'Shipping Fee',
            'driver' => 'Driver',
            'plate_number' => 'Plate Number',
            'note' => 'Note',
            'customer_id' => 'Customer',
            'warehouse_id' => 'Warehouse',
            'sale_downpayment_id' => 'Sale Downpayment',
            'branch_id' => 'Branch',
            'admin_id' => 'Admin',
            'is_non_tax' => 'Is Non Tax',
            'is_inactive' => 'Status',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('cn_ordinal', $this->cn_ordinal);
        $criteria->compare('cn_month', $this->cn_month);
        $criteria->compare('cn_year', $this->cn_year);
        $criteria->compare('date', $this->date, true);
        $criteria->compare('tax', $this->tax);
        $criteria->compare('discount', $this->discount, true);
        $criteria->compare('shipping_fee', $this->shipping_fee, true);
        $criteria->compare('driver', $this->driver, true);
        $criteria->compare('plate_number', $this->plate_number, true);
        $criteria->compare('note', $this->note, true);
        $criteria->compare('customer_id', $this->customer_id);
        $criteria->compare('warehouse_id', $this->warehouse_id);
        $criteria->compare('sale_downpayment_id', $this->sale_downpayment_id);
        $criteria->compare('branch_id', $this->branch_id);
        $criteria->compare('admin_id', $this->admin_id);
        $criteria->compare('is_non_tax', $this->is_non_tax);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}