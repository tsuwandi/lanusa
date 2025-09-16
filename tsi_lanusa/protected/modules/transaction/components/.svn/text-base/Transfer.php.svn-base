<?php

class Transfer extends CComponent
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
		$transferHeader = TransferHeader::model()->find(array(
			'order' => 'id DESC',
			'condition' => 'branch_id = :branch_id',
			'params' => array(':branch_id' => $branchId),
		));
		
		if ($transferHeader !== null)
			$this->header->setCodeNumber($transferHeader->cn_ordinal, $transferHeader->cn_month, $transferHeader->cn_year, $transferHeader->branch_id);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}
       
	public function addDetail($id)
	{
		$product = Product::model()->findByPk($id);

		if ($product !== null)
		{
			$exist = false;
			foreach ($this->details as $i => $detail)
			{
				if ($product->id === $detail->product_id)
				{
					$exist = true;
					break;
				}
			}

			if ($exist)
				$this->details[$i]->quantity++;
			else
			{
				$detail = new TransferDetail();
				$detail->product_id = $product->id;
				$this->details[] = $detail;
			}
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
				$fields = array('quantity', 'unit_price', 'product_id');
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
				$detail->transfer_header_id = $this->header->id;
			
			$valid = $detail->save(false) && $valid;
			
			$inventoryFound = Inventory::model()->findByAttributes(array(
				'transaction_ordinal' => $this->header->cn_ordinal, 
				'transaction_month' => $this->header->cn_month, 
				'transaction_year' => $this->header->cn_year, 
				'product_id' => $detail->product_id,
				'branch_id' => $this->header->branch_id,
				'transaction_type' => 6,
			));
			
			if ($inventoryFound === null)
			{
				$inventory = new Inventory();
				$inventory->transaction_ordinal = $this->header->cn_ordinal;
				$inventory->transaction_month = $this->header->cn_month;
				$inventory->transaction_year = $this->header->cn_year;
				$inventory->transaction_type = 6;
				$inventory->transaction_subject = $this->header->warehouse_id_from;
				$inventory->product_id = $detail->product_id;
				$inventory->admin_id = $this->header->admin_id;
				$inventory->branch_id = $this->header->branch_id;
			}
			else
				$inventory = $inventoryFound;

			$inventory->date = $this->header->date;
			$inventory->quantity_in = $detail->quantity;
			$inventory->warehouse_id = $this->header->warehouse_id_to;

			$valid = $inventory->save(false) && $valid;
			
			$inventoryFound = Inventory::model()->findByAttributes(array('transaction_ordinal' => $this->header->cn_ordinal, 'transaction_month' => $this->header->cn_month, 'transaction_year' => $this->header->cn_year, 'product_id' => $detail->product_id));
			if ($inventoryFound === null)
			{
				$inventory = new Inventory();
				$inventory->transaction_ordinal = $this->header->cn_ordinal;
				$inventory->transaction_month = $this->header->cn_month;
				$inventory->transaction_year = $this->header->cn_year;
				$inventory->transaction_type = 6;
				$inventory->transaction_subject = $this->header->warehouse_id_to;
				$inventory->product_id = $detail->product_id;
				$inventory->admin_id = $this->header->admin_id;
				$inventory->branch_id = $this->header->branch_id;
			}
			else
				$inventory = $inventoryFound;

			$inventory->date = $this->header->date;
			$inventory->quantity_out = $detail->quantity;
			$inventory->warehouse_id = $this->header->warehouse_id_from;

			$valid = $inventory->save(false) && $valid;
		}

		return $valid;
	}

	
}
