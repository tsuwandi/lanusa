<?php

/**
 * @property integer $id
 * @property string $company
 * @property string $name
 * @property string $address
 * @property string $phone
 * @property string $fax
 * @property string $npwp
 * @property string $email
 * @property string $website
 * @property string $note
 * @property integer $account_id
 * @property integer $journal_downpayment_id
 * @property integer $is_inactive
 *
 * @property Account $account
 * @property Account $journalDownpayment
 * @property DeliveryHeader[] $deliveryHeaders
 * @property IndentHeader[] $indentHeaders
 * @property SaleDownpayment[] $saleDownpayments
 * @property SaleReceiptHeader[] $saleReceiptHeaders
 */
class CustomerBase extends ActiveRecord
{

	public function tableName()
	{
		return 'tblla_customer';
	}

	public function rules()
	{
		return array(
			array('company, name', 'required'),
			array('email', 'email'),
			array('account_id, journal_downpayment_id, is_inactive', 'numerical', 'integerOnly' => true),
			array('company, name, phone, fax, npwp, email, website', 'length', 'max' => 60),
			array('address, note', 'safe'),
			// The following rule is used by search().
			array('id, company, name, address, phone, fax, npwp, email, website, note, account_id, journal_downpayment_id, is_inactive', 'safe', 'on' => 'search'),
		);
	}

	public function relations()
	{
		return array(
			'account' => array(self::BELONGS_TO, 'Account', 'account_id'),
			'journalDownpayment' => array(self::BELONGS_TO, 'Account', 'journal_downpayment_id'),
			'deliveryHeaders' => array(self::HAS_MANY, 'DeliveryHeader', 'customer_id'),
			'indentHeaders' => array(self::HAS_MANY, 'IndentHeader', 'customer_id'),
			'saleDownpayments' => array(self::HAS_MANY, 'SaleDownpayment', 'customer_id'),
			'saleReceiptHeaders' => array(self::HAS_MANY, 'SaleReceiptHeader', 'customer_id'),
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
			'npwp' => 'Npwp',
			'email' => 'Email',
			'website' => 'Website',
			'note' => 'Note',
			'account_id' => 'Account',
			'journal_downpayment_id' => 'Journal Downpayment',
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
		$criteria->compare('npwp', $this->npwp, true);
		$criteria->compare('email', $this->email, true);
		$criteria->compare('website', $this->website, true);
		$criteria->compare('note', $this->note, true);
		$criteria->compare('account_id', $this->account_id);
		$criteria->compare('journal_downpayment_id', $this->journal_downpayment_id);
		$criteria->compare('is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
				'criteria' => $criteria,
			));
	}
}