<?php

class SaleDownpaymentTransaction extends CComponent
{
	public $header;


	public function __construct($header)
	{
		$this->header = $header;
	}
    
    public function generateCodeNumber($branchId, $currentMonth, $currentYear)
	{
		$saleDownpayment = saleDownpayment::model()->find(array(
			'order' => 'id DESC',
			'condition' => 'branch_id = :branch_id',
			'params' => array(':branch_id' => $branchId),
		));
		
		if ($saleDownpayment !== null)
			$this->header->setCodeNumber($saleDownpayment->cn_ordinal, $saleDownpayment->cn_month, $saleDownpayment->cn_year, $saleDownpayment->branch_id);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
	}

	
	public function validate()
	{
		$valid = $this->header->validate();
                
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

		$yearNow = date('y');

		$taxForm = new TaxForm();
		$taxForm->sale_downpayment_id = $this->header->id;
		$taxForm->admin_id = 1;
        $taxForm->branch_id = 1;
		$taxForm->save($dbConnection);

		return $valid;
	}
	
    public function flush()
	{
		$valid = $this->header->save(false);

		return $valid;
	}
	
	public function getCalculatedTax1()
	{
		return $this->amount * $this->tax / 100;
	}
	
	public function GrandTotal()
	{
		return $this->amount+$this->calculatedTax;
	}
}
