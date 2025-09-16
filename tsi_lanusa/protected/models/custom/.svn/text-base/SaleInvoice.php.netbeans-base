<?php

class SaleInvoice extends SaleInvoiceBase
{
	const CN_CONSTANT = 'SIN';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchBySaleReturn()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = 'EXISTS (
			'. SqlViewGenerator::quantityDelivery() .'
			WHERE t.id = invoice.id
			HAVING quantity_returned > 0
		)';

		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('delivery_header_id',$this->delivery_header_id);

		return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
	}
	
	public function searchByReceipt()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = "t.id NOT IN (SELECT sale_invoice_id FROM tblla_sale_receipt_detail WHERE is_inactive = 0)";

		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
                $criteria->compare('t.cn_month', $this->cn_month);
                $criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('delivery_header_id',$this->delivery_header_id);

		return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
	}
	
	public function getTotalInvoice()
	{
		return ($this->deliveryHeader === null) ? 0.00 : $this->deliveryHeader->totalPayment;
	}
	
//	public function generateCodeNumber($branchId, $currentMonth, $currentYear)
//	{
//		$invoice = SaleInvoice::model()->find(array(
//			'order' => 'id DESC',
//			'condition' => 'branch_id = :branch_id',
//			'params' => array(':branch_id' => $branchId),
//		));
//		
//		if ($invoice !== null)
//			$this->header->setCodeNumber($invoice->cn_ordinal, $invoice->cn_month, $invoice->cn_year, $invoice->branch_id);
//		
//		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
//	}
}