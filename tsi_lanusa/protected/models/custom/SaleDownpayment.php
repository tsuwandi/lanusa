<?php

class SaleDownpayment extends SaleDownpaymentBase
{
	const CN_CONSTANT = 'SDP';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        public function getSubTotal()
	{
		return $this->amount;
	}
	
	public function getCalculatedTax()
	{
		return $this->amount * .1;
	}
	
	public function getCalculatedTax1()
	{
		return $this->amount * $this->tax / 100;
	}
	
	public function getGrandTotal()
	{
		return $this->amount+$this->calculatedTax1;
	}
}
