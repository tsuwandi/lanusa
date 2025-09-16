<?php

class SaleInvoiceTransaction extends CComponent
{
	public $header;
	

	public function __construct($header)
	{
		$this->header = $header;
		
	}
	
	public function generateCodeNumber($branchId, $currentMonth, $currentYear)
	{
		$invoice = SaleInvoice::model()->find(array(
			'order' => 'id DESC',
			'condition' => 'branch_id = :branch_id',
			'params' => array(':branch_id' => $branchId),
		));
		
		if ($invoice !== null)
			$this->header->setCodeNumber($invoice->cn_ordinal, $invoice->cn_month, $invoice->cn_year, $invoice->branch_id);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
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

		return $valid;
	}
	
	public function flush()
	{
		$valid = $this->header->save(false);
		

		return $valid;
	}
}