<?php

class PurchaseChequeTransaction extends CComponent
{
	public $header;

	public function __construct($header)
	{
		$this->header = $header;
	}

     public function generateCodeNumber($branchId, $currentMonth, $currentYear)
	{
		$purchaseCheque = purchaseCheque::model()->find(array(
			'order' => 'id DESC',
			'condition' => 'branch_id = :branch_id',
			'params' => array(':branch_id' => $branchId),
		));
		
		if ($purchaseCheque !== null)
			$this->header->setCodeNumber($purchaseCheque->cn_ordinal, $purchaseCheque->cn_month, $purchaseCheque->cn_year, $purchaseCheque->branch_id);
		
		$this->header->setCodeNumberByNext($currentMonth, $currentYear);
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
}