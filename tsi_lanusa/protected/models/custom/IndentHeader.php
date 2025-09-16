<?php

class IndentHeader extends IndentHeaderBase
{
	const CN_CONSTANT = 'IND';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        public function getGrandTotal()
	{
		$total = 0.00;

		foreach ($this->indentDetails as $detail)
			$total += $detail->total;

		return $total;
	}
}