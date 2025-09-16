<?php

/**
 * @property integer $id
 * @property string $transaction_number
 * @property string $date
 * @property integer $type
 * @property string $debit
 * @property string $credit
 * @property integer $account_id
 * @property integer $branch_id
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property Account $account
 * @property Admin $admin
 * @property Branch $branch
 */
class JournalAccountingBase extends ActiveRecord {

    public function tableName() {
        return 'tblla_journal_accounting';
    }

    public function rules() {
        return array(
            array('transaction_number, date, branch_id, admin_id', 'required'),
            array('type, account_id, branch_id, admin_id, is_inactive', 'numerical', 'integerOnly' => true),
            array('transaction_number', 'length', 'max' => 60),
            array('debit, credit', 'length', 'max' => 18),
            // The following rule is used by search().
            array('id, transaction_number, date, type, debit, credit, account_id, branch_id, admin_id, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'account' => array(self::BELONGS_TO, 'Account', 'account_id'),
            'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
            'branch' => array(self::BELONGS_TO, 'Branch', 'branch_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'transaction_number' => 'Transaction Number',
            'date' => 'Date',
            'type' => 'Type',
            'debit' => 'Debit',
            'credit' => 'Credit',
            'account_id' => 'Account',
            'branch_id' => 'Branch',
            'admin_id' => 'Admin',
            'is_inactive' => 'Status',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('transaction_number', $this->transaction_number, true);
        $criteria->compare('date', $this->date, true);
        $criteria->compare('type', $this->type);
        $criteria->compare('debit', $this->debit, true);
        $criteria->compare('credit', $this->credit, true);
        $criteria->compare('account_id', $this->account_id);
        $criteria->compare('branch_id', $this->branch_id);
        $criteria->compare('admin_id', $this->admin_id);
        $criteria->compare('is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}