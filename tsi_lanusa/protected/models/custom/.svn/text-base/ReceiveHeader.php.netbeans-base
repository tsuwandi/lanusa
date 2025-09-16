<?php

class ReceiveHeader extends ReceiveHeaderBase
{
	const CN_CONSTANT = 'RCV';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
	
//	public function searchByPurchaseReturn()
//	{
//		$criteria = new CDbCriteria;
//
//		$criteria->condition = 'EXISTS (
//			SELECT receive.quantity - SUM(COALESCE(returned.quantity, 0)) AS quantity_received, receive.product_id 
//			FROM 
//			(
//				SELECT h.id, d.quantity, d.product_id
//				FROM tblla_receive_header h 
//				INNER JOIN tblla_receive_detail d ON h.id = d.receive_header_id
//				WHERE h.is_inactive = 0 AND d.is_inactive = 0
//			) receive
//			LEFT OUTER JOIN
//			(
//				SELECT h.purchase_invoice_id, d.quantity, d.product_id
//				FROM tblla_purchase_return_header h
//				INNER JOIN tblla_purchase_return_detail d ON h.id = d.purchase_return_header_id
//				WHERE h.is_inactive = 0 AND d.is_inactive = 0
//			) returned
//			ON receive.id = returned.purchase_invoice_id
//			AND receive.product_id = returned.product_id
//			WHERE t.id = receive.id
//			GROUP BY receive.id, receive.product_id
//			HAVING quantity_received > 0
//			)';
//
//		$criteria->compare('cn_ordinal', $this->cn_ordinal);
//		$criteria->compare('cn_month', $this->cn_month);
//		$criteria->compare('cn_year', $this->cn_year);
//		$criteria->compare('date', $this->date, true);
//		$criteria->compare('warehouse_id', $this->warehouse_id);
//
//		return new CActiveDataProvider(get_class($this), array(
//				'criteria' => $criteria,
//			));
//	}

	public function generateCodeNumber($branchId, $currentMonth, $currentYear)
	{
		$receiveHeader = ReceiveHeader::model()->find(array(
			'order' => 'id DESC',
			'condition' => 'branch_id = :branch_id',
			'params' => array(':branch_id' => $branchId),
		));
		
		if ($receiveHeader !== null)
			$this->setCodeNumber($receiveHeader->cn_ordinal, $receiveHeader->cn_month, $receiveHeader->cn_year, $receiveHeader->branch_id);
		
		$this->setCodeNumberByNext($currentMonth, $currentYear);
	}
}