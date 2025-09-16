<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $description
 * @property integer $account_category_id
 * @property integer $is_inactive
 *
 * @property AccountCategory $accountCategory
 * @property Customer[] $customers
 * @property Customer[] $customers1
 * @property DepositDetail[] $depositDetails
 * @property DepositHeader[] $depositHeaders
 * @property ExpenseDetail[] $expenseDetails
 * @property ExpenseHeader[] $expenseHeaders
 * @property JournalAccounting[] $journalAccountings
 * @property JournalVoucherDetail[] $journalVoucherDetails
 * @property PurchasePaymentDetail[] $purchasePaymentDetails
 * @property SaleDownpayment[] $saleDownpayments
 * @property SalePaymentDetail[] $salePaymentDetails
 * @property Supplier[] $suppliers
 */
class AccountBase extends ActiveRecord {

    public function tableName() {
        return 'tblla_account';
    }

    public function rules() {
        return array(
            array('code, name, account_category_id', 'required'),
            array('account_category_id, is_inactive', 'numerical', 'integerOnly' => true),
            array('code, name', 'length', 'max' => 60),
            array('description', 'safe'),
            // The following rule is used by search().
            array('id, code, name, description, account_category_id, is_inactive', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'accountCategory' => array(self::BELONGS_TO, 'AccountCategory', 'account_category_id'),
            'accountingJournals' => array(self::HAS_MANY, 'AccountingJournal', 'account_id'),
            'customers' => array(self::HAS_MANY, 'Customer', 'account_id'),
            'customers1' => array(self::HAS_MANY, 'Customer', 'journal_downpayment_id'),
            'depositDetails' => array(self::HAS_MANY, 'DepositDetail', 'account_id'),
            'depositHeaders' => array(self::HAS_MANY, 'DepositHeader', 'account_id'),
            'expenseDetails' => array(self::HAS_MANY, 'ExpenseDetail', 'account_id'),
            'expenseHeaders' => array(self::HAS_MANY, 'ExpenseHeader', 'account_id'),
            'journalAccountings' => array(self::HAS_MANY, 'JournalAccounting', 'account_id'),
            'journalVoucherDetails' => array(self::HAS_MANY, 'JournalVoucherDetail', 'account_id'),
            'purchasePaymentDetails' => array(self::HAS_MANY, 'PurchasePaymentDetail', 'account_id'),
            'saleDownpayments' => array(self::HAS_MANY, 'SaleDownpayment', 'account_id'),
            'salePaymentDetails' => array(self::HAS_MANY, 'SalePaymentDetail', 'account_id'),
            'suppliers' => array(self::HAS_MANY, 'Supplier', 'account_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'code' => 'Code',
            'name' => 'Name',
            'description' => 'Description',
            'account_category_id' => 'Account Category',
            'is_inactive' => 'Status',
        );
    }

    public function search() {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('code', $this->code, true);
        $criteria->compare('name', $this->name, true);
        $criteria->compare('description', $this->description, true);
        $criteria->compare('account_category_id', $this->account_category_id);
        $criteria->compare('is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    public function getBeginningBalance($accountId, $startDate) {
        $sql = SqlGenerator::beginningBalance();

        $value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(
            ':account_id' => $accountId,
            ':start_date' => $startDate,
        ));

        return ($value === false) ? 0 : $value;
    }

    public function getEndingBalance($accountId, $endDate) {
        $sql = SqlGenerator::endingBalance();

        $value = CActiveRecord::$db->createCommand($sql)->queryScalar(array(
            ':account_id' => $accountId,
            ':end_date' => $endDate,
        ));

        return ($value === false) ? 0 : $value;
    }

    public function getBalanceTotal($startDate, $endDate) {
        $balanceTotal = 0.00;

        $accountingJournals = $this->getRelated('accountingJournals', false, array(
            'condition' => "date BETWEEN :startDate AND :endDate",
            'params' => array(':startDate' => $startDate, ':endDate' => $endDate),
        ));

        foreach ($accountingJournals as $accountingJournal)
            $balanceTotal += $accountingJournal->balance;

        return $balanceTotal;
    }
}