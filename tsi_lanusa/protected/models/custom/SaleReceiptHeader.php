<?php

class SaleReceiptHeader extends SaleReceiptHeaderBase
{
	const CN_CONSTANT = 'SRT';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	public function searchBySalePayment()
	{
		$criteria = new CDbCriteria;

		$criteria->order = 't.id DESC';
		$criteria->condition = SqlViewGenerator::salePaymentRemaining();

		$criteria->compare('cn_ordinal', $this->cn_ordinal);
		$criteria->compare('cn_month', $this->cn_month);
		$criteria->compare('cn_year', $this->cn_year);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('customer_id',$this->customer_id);

		return new CActiveDataProvider($this, array(
				'criteria' => $criteria,
			));
	}
	
	public function searchByReceipt()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = "t.id NOT IN (SELECT sale_receipt_header_id FROM tblla_sale_cheque WHERE is_inactive = 0)";

		$criteria->compare('cn_ordinal', $this->cn_ordinal, true);
                $criteria->compare('cn_month', $this->cn_month, true);
                $criteria->compare('cn_year', $this->cn_year, true);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('customer_id', $this->customer_id);

		return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
	}

	public function getTotalInvoice()
	{
		$total = 0.00;

		foreach ($this->saleReceiptDetails as $detail)
			$total += $detail->saleInvoice->totalInvoice;

		return $total;
	}
	
	public function getPayment()
	{
		$payment = 0.00;

		foreach ($this->salePaymentHeaders as $paymentHeaders)
			foreach($paymentHeaders->salePaymentDetails as $paymentDetails)
				$payment += $paymentDetails->amount;

		return $payment;
	}

	public function getRemaining()
	{
		return $this->totalInvoice - $this->payment;
	}
}