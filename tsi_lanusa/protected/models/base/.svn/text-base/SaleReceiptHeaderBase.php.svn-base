<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $note
 * @property integer $customer_id
 * @property integer $branch_id
 * @property integer $admin_id
 * @property integer $is_non_tax
 * @property integer $is_inactive
 *
 * @property SaleCheque[] $saleCheques
 * @property SalePaymentHeader[] $salePaymentHeaders
 * @property SaleReceiptDetail[] $saleReceiptDetails
 * @property Admin $admin
 * @property Customer $customer
 * @property Branch $branch
 */
class SaleReceiptHeaderBase extends MonthlyTransactionActiveRecord {

    public function tableName() {
        return 'tblla_sale_receipt_header';
    }

    public function rules() {
        return array(
            array('cn_ordinal, cn_month, cn_year, date, customer_id, branch_id, admin_id', 'required'),
            array('cn_ordinal, cn_month, cn_year, customer_id, branch_id, admin_id, is_non_tax, is_inactive', 'numerical', 'integerOnly' => true),
            array('customer_id', 'exist', 'className' => 'Customer', 'attributeName' => 'id'),
			array('note', 'safe'),
            // The following rule is used by search().
            array('id, cn_ordinal, cn_month, cn_year, date, note, customer_id, branch_id, admin_id, is_non_tax, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'saleCheques' => array(self::HAS_MANY, 'SaleCheque', 'sale_receipt_header_id'),
            'salePaymentHeaders' => array(self::HAS_MANY, 'SalePaymentHeader', 'sale_receipt_header_id'),
            'saleReceiptDetails' => array(self::HAS_MANY, 'SaleReceiptDetail', 'sale_receipt_header_id'),
            'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
            'customer' => array(self::BELONGS_TO, 'Customer', 'customer_id'),
            'branch' => array(self::BELONGS_TO, 'Branch', 'branch_id'),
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
            'customer_id' => 'Customer',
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
        $criteria->compare('note', $this->note, true);
        $criteria->compare('customer_id', $this->customer_id);
        $criteria->compare('branch_id', $this->branch_id);
        $criteria->compare('admin_id', $this->admin_id);
        $criteria->compare('is_non_tax', $this->is_non_tax);
        $criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    public function searchBySalesPayment() {
        $criteria = new CDbCriteria;

        $criteria->order = 't.id DESC';
        $criteria->condition = SqlViewGenerator::salePaymentRemaining();

        $criteria->compare('number', $this->number, true);
        $criteria->compare('date', $this->date, true);
        $criteria->compare('customer_id', $this->customer_id);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    public function searchByReceipt() {
        $criteria = new CDbCriteria;

        $criteria->condition = "t.id NOT IN (SELECT receipt_header_id FROM tblgt_cheque WHERE is_inactive = 0)";

        $criteria->compare('number', $this->number, true);
        $criteria->compare('date', $this->date, true);
        $criteria->compare('customer_id', $this->customer_id);

        return new CActiveDataProvider(get_class($this), array(
            'criteria' => $criteria,
        ));
    }

    public function getTotalInvoice() {
        $total = 0.00;

        foreach ($this->receiptDetails as $detail)
            $total += $detail->invoiceHeader->totalInvoice;

        return $total;
    }

    public function getPayment() {
        $payment = 0.00;

        foreach ($this->salesPaymentHeaders as $paymentHeaders)
            foreach ($paymentHeaders->salesPaymentDetails as $paymentDetails)
                $payment += $paymentDetails->amount;

        return $payment;
    }

    public function getRemaining() {
        return $this->totalInvoice - $this->payment;
    }
}