<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $address
 * @property string $city
 * @property string $province
 * @property integer $zip_code
 * @property string $phone
 * @property string $fax
 * @property integer $is_tax
 * @property integer $is_inactive
 *
 * @property AdjustmentHeader[] $adjustmentHeaders
 * @property Admin[] $admins
 * @property DeliveryHeader[] $deliveryHeaders
 * @property DepositHeader[] $depositHeaders
 * @property ExpenseHeader[] $expenseHeaders
 * @property IndentHeader[] $indentHeaders
 * @property Inventory[] $inventories
 * @property JournalAccounting[] $journalAccountings
 * @property JournalVoucherHeader[] $journalVoucherHeaders
 * @property PurchaseCheque[] $purchaseCheques
 * @property PurchaseHeader[] $purchaseHeaders
 * @property PurchaseInvoice[] $purchaseInvoices
 * @property PurchasePaymentHeader[] $purchasePaymentHeaders
 * @property PurchaseReceiptHeader[] $purchaseReceiptHeaders
 * @property PurchaseReturnHeader[] $purchaseReturnHeaders
 * @property ReceiveHeader[] $receiveHeaders
 * @property SaleCheque[] $saleCheques
 * @property SaleDownpayment[] $saleDownpayments
 * @property SaleInvoice[] $saleInvoices
 * @property SalePaymentHeader[] $salePaymentHeaders
 * @property SaleReceiptHeader[] $saleReceiptHeaders
 * @property SaleReturnHeader[] $saleReturnHeaders
 * @property TaxForm[] $taxForms
 * @property TransferHeader[] $transferHeaders
 */
class BranchBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblla_branch';
	}

	public function rules()
	{
		return array(
			array('code, name, address', 'required'),
			array('zip_code, is_tax, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code', 'length', 'max'=>20),
			array('name, city, province, phone, fax', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, code, name, address, city, province, zip_code, phone, fax, is_tax, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'adjustmentHeaders' => array(self::HAS_MANY, 'AdjustmentHeader', 'branch_id'),
			'admins' => array(self::HAS_MANY, 'Admin', 'branch_id'),
			'deliveryHeaders' => array(self::HAS_MANY, 'DeliveryHeader', 'branch_id'),
			'depositHeaders' => array(self::HAS_MANY, 'DepositHeader', 'branch_id'),
			'expenseHeaders' => array(self::HAS_MANY, 'ExpenseHeader', 'branch_id'),
			'indentHeaders' => array(self::HAS_MANY, 'IndentHeader', 'branch_id'),
			'inventories' => array(self::HAS_MANY, 'Inventory', 'branch_id'),
			'journalAccountings' => array(self::HAS_MANY, 'JournalAccounting', 'branch_id'),
			'journalVoucherHeaders' => array(self::HAS_MANY, 'JournalVoucherHeader', 'branch_id'),
			'purchaseCheques' => array(self::HAS_MANY, 'PurchaseCheque', 'branch_id'),
			'purchaseHeaders' => array(self::HAS_MANY, 'PurchaseHeader', 'branch_id'),
			'purchaseInvoices' => array(self::HAS_MANY, 'PurchaseInvoice', 'branch_id'),
			'purchasePaymentHeaders' => array(self::HAS_MANY, 'PurchasePaymentHeader', 'branch_id'),
			'purchaseReceiptHeaders' => array(self::HAS_MANY, 'PurchaseReceiptHeader', 'branch_id'),
			'purchaseReturnHeaders' => array(self::HAS_MANY, 'PurchaseReturnHeader', 'branch_id'),
			'receiveHeaders' => array(self::HAS_MANY, 'ReceiveHeader', 'branch_id'),
			'saleCheques' => array(self::HAS_MANY, 'SaleCheque', 'branch_id'),
			'saleDownpayments' => array(self::HAS_MANY, 'SaleDownpayment', 'branch_id'),
			'saleInvoices' => array(self::HAS_MANY, 'SaleInvoice', 'branch_id'),
			'salePaymentHeaders' => array(self::HAS_MANY, 'SalePaymentHeader', 'branch_id'),
			'saleReceiptHeaders' => array(self::HAS_MANY, 'SaleReceiptHeader', 'branch_id'),
			'saleReturnHeaders' => array(self::HAS_MANY, 'SaleReturnHeader', 'branch_id'),
			'taxForms' => array(self::HAS_MANY, 'TaxForm', 'branch_id'),
			'transferHeaders' => array(self::HAS_MANY, 'TransferHeader', 'branch_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'address' => 'Address',
			'city' => 'City',
			'province' => 'Province',
			'zip_code' => 'Zip Code',
			'phone' => 'Phone',
			'fax' => 'Fax',
			'is_tax' => 'Is Tax',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('code', $this->code, true);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('address', $this->address, true);
		$criteria->compare('city', $this->city, true);
		$criteria->compare('province', $this->province, true);
		$criteria->compare('zip_code', $this->zip_code);
		$criteria->compare('phone', $this->phone, true);
		$criteria->compare('fax', $this->fax, true);
		$criteria->compare('is_tax', $this->is_tax);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}