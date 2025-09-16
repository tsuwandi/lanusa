<?php

class SalePaymentHeader extends SalePaymentHeaderBase
{
	const CN_CONSTANT = 'SPY';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function getTotalSale()
	{
		return $total = ($this->saleReceiptHeader === null) ? 0.00 : $this->saleReceiptHeader->totalInvoice;
	}
	
	public function getPayment()
	{
		$payment = ($this->saleReceiptHeader === null) ? 0.00 : $this->saleReceiptHeader->payment;

		foreach ($this->salePaymentDetails as $detail)
			$payment += $detail->amount;

		return $payment;
	}

	public function getRemaining()
	{
		return $this->totalSale - $this->payment;
	}

	public function getAmountPaid()
	{
		$total = 0.00;

		foreach ($this->salePaymentDetails as $detail)
			$total += $detail->amount;

		return $total;
	}
}