<?php

class PurchaseReceipt extends CComponent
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
		$purchaseReceiptHeader = PurchaseReceiptHeader::model()->find(array(
			'order' => 'id DESC',
			'condition' => 'branch_id = :branch_id',
			'params' => array(':branch_id' => $branchId),
		));
		
		if ($purchaseReceiptHeader !== null)
			$this->header->setCodeNumber($purchaseReceiptHeader->cn_ordinal, $purchaseReceiptHeader->cn_month, $purchaseReceiptHeader->cn_year, $purchaseReceiptHeader->branch_id);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}

    public function addDetail($id)
    {
        $purchaseInvoice = PurchaseInvoice::model()->findByPk($id);

        if ($purchaseInvoice !== null)
        {
            $exist = false;
            foreach ($this->details as $i => $detail)
            {
                if ($purchaseInvoice->id === $detail->purchase_invoice_id)
                {
                    $exist = true;
                    break;
                }
            }
            if ($purchaseInvoice->purchaseHeader->supplier_id !== $this->header->supplier_id)
                $exist = true;

            if (!$exist)
            {
                $detail = new PurchaseReceiptDetail();
                $detail->purchase_invoice_id = $purchaseInvoice->id;
                $this->details[] = $detail;
            }
        }
    }

    public function resetDetail()
    {
        $this->details = array();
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
                $fields = array('memo', 'purchase_invoice_id');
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
			if ($detail->isNewRecord)
				$detail->purchase_receipt_header_id = $this->header->id;
			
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

    public function getTotalInvoice()
    {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += $detail->purchaseInvoice->totalPurchase;

        return $total;
    }
}

?>
