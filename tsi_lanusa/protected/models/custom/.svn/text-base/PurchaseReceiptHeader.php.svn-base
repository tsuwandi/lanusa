<?php

class PurchaseReceiptHeader extends PurchaseReceiptHeaderBase
{
	const CN_CONSTANT = 'PRT';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        public function getSubTotal()
	{
		$total = 0.00;

		foreach ($this->purchaseReturnDetails as $detail)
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
    public function searchByPurchasePayment()
	{
		$criteria = new CDbCriteria;

		$criteria->order = 't.id DESC';
		$criteria->condition = SqlViewGenerator::purchasePaymentRemaining();

		$criteria->compare('cn_ordinal', $this->cn_ordinal);
		$criteria->compare('cn_month', $this->cn_month);
		$criteria->compare('cn_year', $this->cn_year);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('supplier_id',$this->supplier_id);

		return new CActiveDataProvider($this, array(
			'criteria' => $criteria,
		));
	}

	public function searchByPurchaseCheque()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = "t.id NOT IN (SELECT purchase_receipt_header_id FROM tblla_purchase_cheque WHERE is_inactive = 0)";

		$criteria->compare('cn_ordinal', $this->cn_ordinal);
                $criteria->compare('cn_month', $this->cn_month);
                $criteria->compare('cn_year', $this->cn_year);
		$criteria->compare('date', $this->date, true);
		$criteria->compare('supplier_id', $this->supplier_id);

		return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
	}

	public function getTotalPurchase()
	{
		$total = 0.00;
		
		foreach ($this->purchaseReceiptDetails as $detail)
			$total += $detail->purchaseInvoice->totalPurchase;
		
		return $total;
	}
	
	public function getPayment()
	{
		$payment = 0.00;

		foreach ($this->purchasePaymentHeaders as $paymentHeaders)
			foreach($paymentHeaders->purchasePaymentDetails as $paymentDetails)
				$payment += $paymentDetails->amount;

		return $payment;
	}

	public function getRemaining()
	{
		return $this->totalPurchase - $this->payment;
	}
}