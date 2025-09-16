<?php

class Receive extends CComponent
{
	public $header;
	public $details;

	public function __construct($header, array $details)
	{
		$this->header = $header;
		$this->details = $details;
	}

	public function generateCodeNumber($branchId, $currentMonth, $currentYear)
	{
		$receiveHeader = ReceiveHeader::model()->find(array(
			'order' => 'id DESC',
			'condition' => 'branch_id = :branch_id',
			'params' => array(':branch_id' => $branchId),
		));
		
		if ($receiveHeader !== null)
			$this->header->setCodeNumber($receiveHeader->cn_ordinal, $receiveHeader->cn_month, $receiveHeader->cn_year, $receiveHeader->branch_id);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}

	public function addDetail($id)
	{
		$sql = SqlViewGenerator::quantityPurchase() . "
				WHERE purchase.id = :purchase_id
				HAVING quantity_ordered > 0";

		$resultSet = CActiveRecord::$db->createCommand($sql)->queryAll(true, array(':purchase_id' => $id));

		$this->details = array();

		foreach ($resultSet as $row)
		{
			$detail = new ReceiveDetail();
			$detail->product_id = $row['product_id'];
			$this->details[] = $detail;
		}
	}

	public function removeDetailAt($index)
	{
		array_splice($this->details, $index, 1);
	}

	public function save($dbConnection)
	{
		$dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = $this->validate() && $this->flush();
			if ($valid)
				$dbTransaction->commit();
			else
				$dbTransaction->rollback();
		}
		catch (Exception $e)
		{
			$dbTransaction->rollback();
			$valid = false;
		}

		return $valid;
	}

	public function validate()
	{
		$valid = $this->header->validate();
		
		$valid = $this->validateDetailsCount() && $valid;

		if (count($this->details) > 0)
		{
			foreach ($this->details as $detail)
			{
				$fields = array('quantity', 'product_id');
				$valid = $detail->validate($fields) && $valid;
			}
		}
		else
			$valid = false;
		
		return $valid;
	}
	
	public function validateDetailsCount()
	{
		$valid = true;
		if (count($this->details) === 0)
		{
			$valid = false;
			$this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
		}
		
		return $valid;
	}
	
	public function flush()
	{
		$valid = $this->header->save(false);
		foreach ($this->details as $detail)
		{
			if ($detail->quantity <= 0) continue;
			
			if ($detail->isNewRecord)
				$detail->receive_header_id = $this->header->id;
			
			$valid = $detail->save(false) && $valid;
			
			$inventoryFound = Inventory::model()->findByAttributes(array(
				'transaction_ordinal' => $this->header->cn_ordinal, 
				'transaction_month' => $this->header->cn_month, 
				'transaction_year' => $this->header->cn_year, 
				'product_id' => $detail->product_id, 
				'branch_id' => $this->header->branch_id,
			));
			
			if ($inventoryFound === null)
			{
				$transactionSubject = $this->header->purchaseHeader(array(
				'scopes' => 'resetScope',
					'with' => array(
						'with' => 'supplier:resetScope',
					)
				))->supplier->company;
				
				$inventory = new Inventory();
				$inventory->transaction_ordinal = $this->header->cn_ordinal;
				$inventory->transaction_month = $this->header->cn_month;
				$inventory->transaction_year = $this->header->cn_year;
				$inventory->transaction_type = 1;
				$inventory->transaction_subject = $transactionSubject;
				$inventory->product_id = $detail->product_id;
				$inventory->admin_id = $this->header->admin_id;
				$inventory->branch_id = $this->header->branch_id;
			}
			else
				$inventory = $inventoryFound;

			$inventory->date = $this->header->date;
			$inventory->quantity_in = $detail->quantity;
			$inventory->warehouse_id = $this->header->warehouse_id;

			$valid = $inventory->save(false) && $valid;
		}

		return $valid;
	}

	public function getAmount()
	{
		$amount = 0.00;
		foreach ($this->details as $detail)
		{
			$purchaseDetail = PurchaseDetail::model()->findByAttributes(array('purchase_header_id' => $this->header->purchase_header_id, 'product_id' => $detail->product_id));
			$unitPrice = ($purchaseDetail === null) ? 0.00 : $purchaseDetail->unit_price * (1 - $purchaseDetail->discount / 100) * (1 - $purchaseDetail->purchaseHeader->discount / 100);
			$amount = $detail->quantity * $unitPrice;
		}

		return $amount;
	}
}
