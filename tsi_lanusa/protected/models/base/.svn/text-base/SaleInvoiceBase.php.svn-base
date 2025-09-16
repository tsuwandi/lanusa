<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $note
 * @property integer $delivery_header_id
 * @property integer $board_id
 * @property integer $branch_id
 * @property integer $admin_id
 * @property integer $is_non_tax
 * @property integer $is_inactive
 *
 * @property DeliveryHeader $deliveryHeader
 * @property Admin $admin
 * @property Board $board
 * @property Branch $branch
 * @property SaleReceiptDetail[] $saleReceiptDetails
 * @property SaleReturnHeader[] $saleReturnHeaders
 * @property TaxForm[] $taxForms
 */
class SaleInvoiceBase extends MonthlyTransactionActiveRecord {

    public function tableName() {
        return 'tblla_sale_invoice';
    }

    public function rules() {
        return array(
            array('cn_ordinal, cn_month, cn_year, date, delivery_header_id, board_id, branch_id, admin_id', 'required'),
            array('cn_ordinal, cn_month, cn_year, delivery_header_id, board_id, branch_id, admin_id, is_non_tax, is_inactive', 'numerical', 'integerOnly' => true),
            array('note', 'safe'),
            // The following rule is used by search().
            array('id, cn_ordinal, cn_month, cn_year, date, note, delivery_header_id, board_id, branch_id, admin_id, is_non_tax, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'deliveryHeader' => array(self::BELONGS_TO, 'DeliveryHeader', 'delivery_header_id'),
            'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
            'board' => array(self::BELONGS_TO, 'Board', 'board_id'),
            'branch' => array(self::BELONGS_TO, 'Branch', 'branch_id'),
            'saleReceiptDetails' => array(self::HAS_MANY, 'SaleReceiptDetail', 'sale_invoice_id'),
            'saleReturnHeaders' => array(self::HAS_MANY, 'SaleReturnHeader', 'sale_invoice_id'),
            'taxForms' => array(self::HAS_MANY, 'TaxForm', 'sale_invoice_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'cn_ordinal' => 'Cn Ordinal',
            'cn_month' => 'Cn Month',
            'cn_year' => 'Cn Year',
            'date' => 'Date',
            'note' => 'Note',
            'delivery_header_id' => 'Delivery Header',
            'board_id' => 'Board',
            'branch_id' => 'Branch',
            'admin_id' => 'Admin',
            'is_non_tax' => 'Is Non Tax',
            'is_inactive' => 'Status',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('t.cn_ordinal', $this->cn_ordinal);
        $criteria->compare('t.cn_month', $this->cn_month);
        $criteria->compare('t.cn_year', $this->cn_year);
        $criteria->compare('t.date', $this->date, true);
        $criteria->compare('note', $this->note, true);
        $criteria->compare('delivery_header_id', $this->delivery_header_id);
        $criteria->compare('board_id', $this->board_id);
        $criteria->compare('branch_id', $this->branch_id);
        $criteria->compare('admin_id', $this->admin_id);
        $criteria->compare('is_non_tax', $this->is_non_tax);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}