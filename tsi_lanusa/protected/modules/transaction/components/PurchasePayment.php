<?php

class PurchasePayment extends CComponent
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
		$purchasePaymentHeader = PurchasePaymentHeader::model()->find(array(
			'order' => 'id DESC',
			'condition' => 'branch_id = :branch_id',
			'params' => array(':branch_id' => $branchId),
		));
		
		if ($purchasePaymentHeader !== null)
			$this->header->setCodeNumber($purchasePaymentHeader->cn_ordinal, $purchasePaymentHeader->cn_month, $purchasePaymentHeader->cn_year, $purchasePaymentHeader->branch_id);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}

	public function validate()
	{
		$valid = $this->header->validate();
		
		$valid = $this->validateDetailsCount() && $valid;

		if (count($this->details) > 0)
		{
			foreach ($this->details as $detail)
			{
				$fields = array('amount');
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
			if ($detail->amount <= 0) continue;
			
			if ($detail->isNewRecord)
				$detail->purchase_payment_header_id = $this->header->id;
			
			$valid = $detail->save(false) && $valid;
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

	public function addDetail($id)
	{
		$account = Account::model()->findByPk($id);

		if ($account !== null)
		{
			$exist = false;
			foreach ($this->details as $i => $detail)
			{
				if ($account->id === $detail->account_id)
				{
					$exist = true;
					break;
				}
			}

			if ($exist)
				$this->details[$i]->amount++;
			else
			{
				$detail = new PurchasePaymentDetail();
				$detail->account_id = $account->id;
				$this->details[] = $detail;
			}
		}
	}

	public function removeDetailAt($index)
	{
		array_splice($this->details, $index, 1);
	}

	public function getTotalPurchase()
	{
		return $total = ($this->header->purchaseReceiptHeader === null) ? 0.00 : $this->header->purchaseReceiptHeader->totalPurchase;
	}
	
	public function getPayment()
	{
		$payment = ($this->header->purchaseReceiptHeader === null) ? 0.00 : $this->header->purchaseReceiptHeader->payment;

		foreach ($this->details as $detail)
			$payment += $detail->amount;

		return $payment;
	}

	public function getRemaining()
	{
		return $this->totalPurchase - $this->payment;
	}

	public function getTotalPayment()
	{
		$total = 0.00;
		
		foreach ($this->details as $detail)
			$total += $detail->amount;
		
		return $total;
	}
}
