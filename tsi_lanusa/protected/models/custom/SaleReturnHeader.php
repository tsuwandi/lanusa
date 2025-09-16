<?php

class SaleReturnHeader extends SaleReturnHeaderBase
{
	const CN_CONSTANT = 'SRE';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    public function getSubTotal()
	{
		$total = 0.00;

		foreach ($this->saleReturnDetails as $detail)
			$total += $detail->total;

		return $total;
	}
	
	public function getCalculatedTax()
	{
		return ($this->subTotal) * ($this->tax / 100);
	}
	
	public function getGrandTotal()
	{
		return $this->subTotal + $this->calculatedTax + $this->shipping_fee;
	}
}