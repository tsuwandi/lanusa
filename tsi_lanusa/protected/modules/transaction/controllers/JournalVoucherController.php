<?php

class JournalVoucherController extends Controller
{

    public function filters()
    {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain)
    {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'create' || $filterChain->action->id === '/completion/account' || $filterChain->action->id === 'ajaxHtmlAddAccount' || $filterChain->action->id === 'ajaxHtmlRemoveAccount' || $filterChain->action->id === 'ajaxJsonTotalCredit' || $filterChain->action->id === 'ajaxJsonTotalDebit')
        {
            if (!(Yii::app()->user->checkAccess('ntAccountingCreate') || Yii::app()->user->checkAccess('ntAccountingEdit') || Yii::app()->user->checkAccess('tAccountingCreate') || Yii::app()->user->checkAccess('tAccountingEdit') || Yii::app()->user->checkAccess('tsAccountingCreate') || Yii::app()->user->checkAccess('tsAccountingEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'admin')
        {
            if (!(Yii::app()->user->checkAccess('ntAccountingEdit') || Yii::app()->user->checkAccess('tAccountingEdit') || Yii::app()->user->checkAccess('tsAccountingEdit')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate()
    {
        $journal = $this->instantiate(null);

        $journal->header->admin_id = Yii::app()->user->id;

        if (isset($_POST['Submit']))
        {
            $this->loadState($journal);
			$journal->generateCodeNumber($journal->header->branch_id, date('m'), date('y'));
			
            if ($journal->save(Yii::app()->db))
                $this->redirect(array('view', 'id' => $journal->header->id));
        }

        $this->render('create', array(
            'journal' => $journal,
        ));
    }

    public function actionView($id)
    {
        $journal = $this->loadModel($id);
		
		$branch = $journal->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('journal_voucher_header_id', $journal->id);
		$detailsDataProvider = new CActiveDataProvider('JournalVoucherDetail', array(
			'criteria'=>$criteria,
		));
		
		$detailsDataProvider->criteria->with = array(
			'account:resetScope'
		);

        $this->render('view', array(
            'journal' => $journal,
			'branch' => $branch, 
			'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionAdmin()
    {
        $journal = Search::bind(new JournalVoucherHeader('search'), isset($_GET['JournalVoucherHeader']) ? $_GET['JournalVoucherHeader'] : array());
        
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $indent->normalizeCnMonthBy($cnMonth);
        
        $dataProvider = $journal->search();

        $this->render('admin', array(
            'journal' => $journal,
            'dataProvider' => $dataProvider,
            'cnMonth' => strtoupper($cnMonth),
        ));
    }

    public function actionAjaxHtmlAddAccount($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $journal = $this->instantiate($id);

            $this->loadState($journal);

            if (isset($_POST['Account']))
                $journal->addDetail($_POST['Account']);

            $this->renderPartial('_detail', array(
                'journal' => $journal,
            ));
        }
    }

    public function actionAjaxHtmlRemoveAccount($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $journal = $this->instantiate($id);

            $this->loadState($journal);

            $journal->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'journal' => $journal,
            ));
        }
    }

    public function actionAjaxJsonTotalDebit($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $journal = $this->instantiate($id);

            $this->loadState($journal);

            $debit = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($journal->details[$index], 'debit')));
            $totalDebit = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $journal->totalDebit));

            echo CJSON::encode(array(
                'debit' => $debit,
                'totalDebit' => $totalDebit,
            ));
        }
    }

    public function actionAjaxJsonTotalCredit($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $journal = $this->instantiate($id);

            $this->loadState($journal);

            $credit = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($journal->details[$index], 'credit')));
            $totalCredit = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $journal->totalCredit));

            echo CJSON::encode(array(
                'credit' => $credit,
                'totalCredit' => $totalCredit,
            ));
        }
    }
	
	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$journal = $this->instantiate($id);

			$this->loadState($journal);
			
			$journal->generateCodeNumber($journal->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($journal->header->getCodeNumber(PurchaseHeader::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}

    public function instantiate($id)
    {
        if (empty($id))
            $journal = new JournalVoucher(new JournalVoucherHeader(), array());
        else
        {
            $journalVoucherHeader = $this->loadModel($id);
            $journal = new JournalVoucher($journalVoucherHeader, $journalVoucherHeader->journalVoucherDetails);
        }

        return $journal;
    }

    public function loadModel($id)
    {
        $model = JournalVoucherHeader::model()->findByPk($id);
		
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
		
        return $model;
    }

    protected function loadState($journal)
    {
        if (isset($_POST['JournalVoucherHeader']))
        {
            $journal->header->attributes = $_POST['JournalVoucherHeader'];
        }
        if (isset($_POST['JournalVoucherDetail']))
        {
            foreach ($_POST['JournalVoucherDetail'] as $item)
            {
                $detail = new JournalVoucherDetail();
                $detail->attributes = $item;
                $journal->details[] = $detail;
            }
        }
        else
            $journal->details = array();
    }
}
