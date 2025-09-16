<?php

/**
 * @property integer $id
 * @property string $company
 * @property string $name
 * @property string $address
 * @property string $phone
 * @property string $fax
 * @property string $email
 * @property string $website
 * @property string $note
 * @property integer $account_id
 * @property integer $is_inactive
 *
 * @property PurchaseHeader[] $purchaseHeaders
 * @property PurchaseReceiptHeader[] $purchaseReceiptHeaders
 * @property Account $account
 */
class SupplierBase extends ActiveRecord
{

	public function tableName()
	{
		return 'tblla_supplier';
	}

	public function rules()
	{
		return array(
			array('company, name', 'required'),
			array('email', 'email'),
			array('account_id, is_inactive', 'numerical', 'integerOnly' => true),
			array('company, name, phone, fax, email, website', 'length', 'max' => 60),
			array('address, note', 'safe'),
			// The following rule is used by search().
			array('id, company, name, address, phone, fax, email, website, note, account_id, is_inactive', 'safe', 'on' => 'search'),
		);
	}

	public function relations()
	{
		return array(
			'purchaseHeaders' => array(self::HAS_MANY, 'PurchaseHeader', 'supplier_id'),
			'purchaseReceiptHeaders' => array(self::HAS_MANY, 'PurchaseReceiptHeader', 'supplier_id'),
			'account' => array(self::BELONGS_TO, 'Account', 'account_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'company' => 'Company',
			'name' => 'Name',
			'address' => 'Address',
			'phone' => 'Phone',
			'fax' => 'Fax',
			'email' => 'Email',
			'website' => 'Website',
			'note' => 'Note',
			'account_id' => 'Account',
			'is_inactive' => 'Status',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('id', $this->id);
		$criteria->compare('company', $this->company, true);
		$criteria->compare('name', $this->name, true);
		$criteria->compare('address', $this->address, true);
		$criteria->compare('phone', $this->phone, true);
		$criteria->compare('fax', $this->fax, true);
		$criteria->compare('email', $this->email, true);
		$criteria->compare('website', $this->website, true);
		$criteria->compare('note', $this->note, true);
		$criteria->compare('account_id', $this->account_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
				'criteria' => $criteria,
			));
	}
}