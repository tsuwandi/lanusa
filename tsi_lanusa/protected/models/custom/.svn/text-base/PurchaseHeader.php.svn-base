<?php

class PurchaseHeader extends PurchaseHeaderBase
{
	const CN_CONSTANT = 'PRC';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchByReceive()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = 'EXISTS (
			'. SqlViewGenerator::quantityPurchase() .'
			WHERE t.id = purchase.id
			HAVING quantity_ordered > 0
		)';

		$criteria->compare('cn_ordinal', $this->cn_ordinal);
		$criteria->compare('cn_month', $this->cn_month);
		$criteria->compare('cn_year', $this->cn_year);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('supplier_id',$this->supplier_id);

		return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
	}

	public function searchByPurchaseInvoice()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = "t.id NOT IN (SELECT purchase_header_id FROM tblla_purchase_invoice WHERE is_inactive = 0)";

		$criteria->compare('cn_ordinal', $this->cn_ordinal);
		$criteria->compare('cn_month', $this->cn_month);
		$criteria->compare('cn_year', $this->cn_year);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('supplier_id', $this->supplier_id);

		return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
	}

	public function normalizeCnMonthBy($romanNum)
	{
        $arr = array_flip(array('I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'));

        if ($romanNum === '')
            $this->cn_month = '';
        else {
            $romanNum = strtoupper($romanNum);
            $this->cn_month = isset($arr[$romanNum]) ? $arr[$romanNum] + 1 : 0;
        }
	 }
	 
	public function getSubTotal()
	{
		$total = 0.00;
		foreach ($this->purchaseDetails as $detail)
			$total += $detail->total;

		return $total;
	}

	public function getCalculatedDiscount()
	{
		return $this->subTotal * $this->discount / 100;
	}
	
	public function getCalculatedTax()
	{
		return ($this->subTotal - $this->calculatedDiscount) * ($this->tax / 100);
	}

	public function getGrandTotal()
	{
		return $this->subTotal - $this->calculatedDiscount + $this->calculatedTax + $this->shipping_fee;
	}

	public function getTotalPayment()
	{
		$total = $this->grandTotal;

		foreach ($this->purchaseInvoices as $purchaseInvoice)
			foreach ($purchaseInvoice->purchaseReturnHeaders as $purchaseReturnHeader)
				$total -= $purchaseReturnHeader->grandTotal;

		return $total;
	}
}