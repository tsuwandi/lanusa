<?php

class PurchaseReturnDetail extends PurchaseReturnDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}

	public function getTotal($purchaseInvoiceId = null)
	{
		return $this->quantity * $this->getUnitPrice($purchaseInvoiceId);
	}

	public function getUnitPrice($purchaseInvoiceId = null)
	{
		$purchaseInvoice = PurchaseInvoice::model()->findByPk($purchaseInvoiceId);
		$purchaseDetail = PurchaseDetail::model()->findByAttributes(array(
			'purchase_header_id' => ($purchaseInvoice === null) ? $this->purchaseReturnHeader->purchaseInvoice->purchase_header_id : $purchaseInvoice->purchase_header_id,
			'product_id' => $this->product_id,
		));

		return ($purchaseDetail === null) ? 0.00 : $purchaseDetail->unit_price;
	}

	public function getQuantityPurchased($purchaseInvoiceId = null)
	{
		if ($this->isNewRecord)
			$returnSql = '';
		else
			$returnSql = 'AND h.id <> :return_id';

		$sql = "SELECT purchase.quantity - COALESCE(returned.quantity, 0) AS quantity_purchased
				FROM
				(
					(
						SELECT p.id, pd.quantity, pd.unit_price, pd.product_id
						FROM tblla_purchase_header p
						INNER JOIN tblla_purchase_detail pd ON p.id = pd.purchase_header_id
						WHERE p.is_inactive = 0 AND pd.is_inactive = 0
					)purchase
					LEFT OUTER JOIN
					(
						SELECT p.id, p.purchase_header_id
						FROM tblla_purchase_invoice p
						WHERE p.is_inactive = 0 
					) purchaseInvoice
					ON purchase.id = purchaseInvoice.purchase_header_id
					LEFT OUTER JOIN
					(
						SELECT h.purchase_invoice_id, SUM(COALESCE(d.quantity, 0)) AS quantity, d.product_id
						FROM tblla_purchase_return_header h
						INNER JOIN tblla_purchase_return_detail d ON h.id = d.purchase_return_header_id
						WHERE h.is_inactive = 0 AND d.is_inactive = 0 {$returnSql}
						GROUP BY h.purchase_invoice_id, d.product_id
					) returned
					ON purchaseInvoice.id = returned.purchase_invoice_id
					AND purchase.product_id = returned.product_id
				)
				INNER JOIN tblla_product
				ON purchase.product_id = tblla_product.id
				WHERE purchaseInvoice.id = :purchase_invoice_id AND purchase.product_id = :product_id 
				AND NOT (returned.product_id IS NOT NULL AND returned.purchase_invoice_id IS NULL)
				HAVING quantity_purchased > 0";

		$params = array(
			'purchase_invoice_id' => ($purchaseInvoiceId === null) ? $this->purchaseReturnHeader->purchase_invoice_id : $purchaseInvoiceId,
			'product_id' => $this->product_id,
		);

		if (!$this->isNewRecord)
			$params['return_id'] = $this->purchaseReturnHeader->id;

		$value = CActiveRecord::$db->createCommand($sql)->queryScalar($params);

		return ($value === false) ? 0.00 : $value;
	}
}