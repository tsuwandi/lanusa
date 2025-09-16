<?php

class Delivery extends CComponent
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
		$deliveryHeader = DeliveryHeader::model()->find(array(
			'order' => 'id DESC',
			'condition' => 'branch_id = :branch_id',
			'params' => array(':branch_id' => $branchId),
		));
		
		if ($deliveryHeader !== null)
			$this->header->setCodeNumber($deliveryHeader->cn_ordinal, $deliveryHeader->cn_month, $deliveryHeader->cn_year, $deliveryHeader->branch_id);
		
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
				$detail = new DeliveryDetail();
				$detail->product_id = $product->id;
				$detail->product_name = $product->name;
				$detail->unit_price = $product->selling_price;
				$this->details[] = $detail;
			}
		}
	}

	public function removeDetailAt($index)
	{
		array_splice($this->details, $index, 1);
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

    public function flush()
	{
		$valid = $this->header->save(false);
		foreach ($this->details as $detail)
		{
			if ($detail->quantity <= 0) continue;
			
			if ($detail->isNewRecord)
				$detail->delivery_header_id = $this->header->id;
			
			$valid = $detail->save(false) && $valid;
			
			$inventoryFound = Inventory::model()->findByAttributes(array(
				'transaction_ordinal' => $this->header->cn_ordinal, 
				'transaction_month' => $this->header->cn_month, 
				'transaction_year' => $this->header->cn_year, 
				'product_id' => $detail->product_id,
				'branch_id' => $this->header->branch_id,
				'transaction_type' => 3,
			));
			
			if ($inventoryFound === null)
			{
				$inventory = new Inventory();
				$inventory->transaction_ordinal = $this->header->cn_ordinal;
				$inventory->transaction_month = $this->header->cn_month;
				$inventory->transaction_year = $this->header->cn_year;
				$inventory->transaction_type = 3;
				$inventory->transaction_subject = $this->header->customer->company;
				$inventory->product_id = $detail->product_id;
				$inventory->admin_id = $this->header->admin_id;
				$inventory->branch_id = $this->header->branch_id;
			}
			else
				$inventory = $inventoryFound;

			$inventory->date = $this->header->date;
			$inventory->quantity_out = $detail->quantity;
			$inventory->warehouse_id = $this->header->warehouse_id;

			$valid = $inventory->save(false) && $valid;
		}

		return $valid;
	}
    
	public function getSubTotal()
	{
		$total = 0.00;
		foreach ($this->details as $detail)
			$total += $detail->total;

		return $total;
	}

	public function getCalculatedDiscount()
	{
		return $this->subTotal * $this->header->discount / 100;
	}

	public function getCalculatedTax()
	{
		return $this->totalBeforeTax * $this->header->tax / 100;
	}

	public function getGrandTotal()
	{
		return $this->totalBeforeTax + $this->calculatedTax + $this->header->shipping_fee;
	}

	public function getTotalBeforeTax()
	{
		return $this->subTotal - $this->calculatedDiscount - (($this->header->saleDownpayment === null) ? 0 : $this->header->saleDownpayment->amount);
	}
}
