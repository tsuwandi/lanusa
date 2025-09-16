<?php

class PurchaseInvoice extends PurchaseInvoiceBase
{
	const CN_CONSTANT = 'PIN';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
	public function searchByPurchaseReturn()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = 'EXISTS (
            '. SqlViewGenerator::quantityInvoice() .'            
			WHERE t.id = invoice.id
			HAVING quantity_purchased > 0
			)';

		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);

		return new CActiveDataProvider(get_class($this), array(
				'criteria' => $criteria,
			));
	}

	public function getTotalPurchase()
	{
		return ($this->purchaseHeader === null) ? 0.00 : $this->purchaseHeader->totalPayment;
	}
	
	public function searchByPurchaseReceipt()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = "t.id NOT IN (SELECT purchase_invoice_id FROM tblla_purchase_receipt_detail WHERE is_inactive = 0)";

		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('purchase_header_id',$this->purchase_header_id);

		return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
	}
}