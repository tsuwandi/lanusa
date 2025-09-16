<?php

class PurchasePaymentHeader extends PurchasePaymentHeaderBase
{
	const CN_CONSTANT = 'PPY';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getTotalPurchase()
	{
		return $total = ($this->purchaseReceiptHeader === null) ? 0.00 : $this->purchaseReceiptHeader->totalPurchase;
	}
	
	public function getPayment()
	{
		$payment = ($this->purchaseReceiptHeader === null) ? 0.00 : $this->purchaseReceiptHeader->payment;

		foreach ($this->purchasePaymentDetails as $detail)
			$payment += $detail->amount;

		return $payment;
	}

	public function getRemaining()
	{
		return $this->totalPurchase - $this->payment;
	}

	public function getAmountPaid()
	{
		$total = 0.00;

		foreach ($this->purchasePaymentDetails as $detail)
			$total += $detail->amount;

		return $total;
	}
}