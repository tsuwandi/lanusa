<?php

class Customer extends CustomerBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        public function getTotalSales()
	{
		$totalSales= 0.00;
		
		foreach($this->deliveryHeaders as $deliveryHeader)
		{
			$totalSales += $deliveryHeader->grandTotal;
		}
		
		return $totalSales;
	}
}