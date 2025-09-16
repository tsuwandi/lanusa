<?php

class DeliveryHeader extends DeliveryHeaderBase
{
	const CN_CONSTANT = 'DLV';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function searchByInvoice($nt)
	{
		$criteria = new CDbCriteria;

		$criteria->condition = "t.id NOT IN (SELECT delivery_header_id FROM tblla_sale_invoice WHERE is_inactive = 0) AND t.is_non_tax = {$nt}";

		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
                $criteria->compare('t.cn_month', $this->cn_month);
                $criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.customer_id', $this->customer_id);

		return new CActiveDataProvider(get_class($this), array(
			'criteria' => $criteria,
		));
	}

	public function searchBySalesReturn()
	{
		$criteria = new CDbCriteria;

		$criteria->condition = 'EXISTS (
			SELECT delivery.quantity - SUM(COALESCE(returned.quantity, 0)) AS quantity_sold
			FROM
			(
				SELECT h.id, d.quantity, d.product_id
				FROM tblla_delivery_header h 
				INNER JOIN tblla_delivery_detail d ON h.id = d.delivery_header_id
				WHERE h.is_inactive = 0 AND d.is_inactive = 0
			) delivery
			LEFT OUTER JOIN
			(
				SELECT rh.delivery_header_id, rd.quantity, rd.product_id
				FROM tblla_sales_return_header rh
				INNER JOIN tblla_sales_return_detail rd ON rh.id = rd.sales_return_header_id
				WHERE rh.is_inactive = 0 AND rd.is_inactive = 0
			) returned
			ON delivery.id = returned.delivery_header_id
			AND delivery.product_id = returned.product_id
			WHERE t.id = delivery.id
			GROUP BY delivery.id, delivery.product_id
			HAVING quantity_sold > 0
		)';

		$criteria->compare('cn_ordinal', $this->cn_ordinal, true);
                $criteria->compare('cn_month', $this->cn_month, true);
                $criteria->compare('cn_year', $this->cn_year, true);
		$criteria->compare('date', $this->date, true);

		return new CActiveDataProvider(get_class($this), array(
				'criteria' => $criteria,
			));
	}

	public function getSubTotal()
	{
		$total = 0.00;

		foreach ($this->deliveryDetails as $detail)
			$total += $detail->total;

		return $total;
	}

	public function getCalculatedDiscount()
	{
		return $this->subTotal * $this->discount / 100;
	}

	public function getCalculatedTax()
	{
		return $this->totalBeforeTax * $this->tax / 100;
	}

	public function getGrandTotal()
	{
		return $this->totalBeforeTax + $this->calculatedTax + $this->shipping_fee;
	}

	public function getTotalBeforeTax()
	{
		return $this->subTotal - $this->calculatedDiscount - (($this->saleDownpayment == null) ? 0 : $this->saleDownpayment->amount);
	}

	public function getTotalPayment()
	{
		$total = $this->grandTotal;

		foreach($this->saleInvoices as $invoiceHeader)
			foreach ($invoiceHeader->saleReturnHeaders as $saleReturnHeader)
				$total -= $saleReturnHeader->grandTotal;

		return $total;
	}
}
