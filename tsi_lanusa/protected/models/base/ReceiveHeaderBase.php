<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $reference
 * @property string $note
 * @property integer $branch_id
 * @property integer $purchase_header_id
 * @property integer $warehouse_id
 * @property integer $admin_id
 * @property integer $is_non_tax
 * @property integer $is_inactive
 *
 * @property ReceiveDetail[] $receiveDetails
 * @property PurchaseHeader $purchaseHeader
 * @property Warehouse $warehouse
 * @property Admin $admin
 * @property Branch $branch
 */
class ReceiveHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblla_receive_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, branch_id, purchase_header_id, warehouse_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, branch_id, purchase_header_id, warehouse_id, admin_id, is_non_tax, is_inactive', 'numerical', 'integerOnly'=>true),
			array('reference', 'length', 'max'=>60),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, reference, note, branch_id, purchase_header_id, warehouse_id, admin_id, is_non_tax, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'receiveDetails' => array(self::HAS_MANY, 'ReceiveDetail', 'receive_header_id'),
			'purchaseHeader' => array(self::BELONGS_TO, 'PurchaseHeader', 'purchase_header_id'),
			'warehouse' => array(self::BELONGS_TO, 'Warehouse', 'warehouse_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'branch' => array(self::BELONGS_TO, 'Branch', 'branch_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'reference' => 'Reference',
			'note' => 'Note',
			'branch_id' => 'Branch',
			'purchase_header_id' => 'Purchase Header',
			'warehouse_id' => 'Warehouse',
			'admin_id' => 'Admin',
			'is_non_tax' => 'Is Non Tax',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('cn_ordinal', $this->cn_ordinal);
		$criteria->compare('cn_month', $this->cn_month);
		$criteria->compare('cn_year', $this->cn_year);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('reference', $this->reference, true);
		$criteria->compare('note', $this->note, true);
		$criteria->compare('branch_id', $this->branch_id);
		$criteria->compare('purchase_header_id', $this->purchase_header_id);
		$criteria->compare('warehouse_id', $this->warehouse_id);
		$criteria->compare('admin_id', $this->admin_id);
		$criteria->compare('is_non_tax', $this->is_non_tax);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}