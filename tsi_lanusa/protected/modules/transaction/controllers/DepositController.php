<?php

class DepositController extends Controller
{

    public function filters()
    {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain)
    {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'create' || $filterChain->action->id === '/completion/account' || $filterChain->action->id === 'ajaxHtmlAddAccount' || $filterChain->action->id === 'ajaxHtmlRemoveAccount' || $filterChain->action->id === 'ajaxJsonTotal' || $filterChain->action->id === 'memo')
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
        $deposit = $this->instantiate(null);

        $deposit->header->admin_id = Yii::app()->user->id;

        $deposit->header->is_bank = intval(isset($_GET['bank']));
        $depositHeaderText = ($deposit->header->is_bank) ? 'Jurnal Penerimaan Bank' : 'Jurnal Penerimaan Kas';
        $depositAccountCategory = ($deposit->header->is_bank) ? '2' : '1';
		
		$account = Search::bind(new Account('search'), isset($_GET['Account']) ? $_GET['Account'] : array());
		

        if (isset($_POST['Submit']))
        {
            $this->loadState($deposit);
			$deposit->generateCodeNumber($deposit->header->branch_id, date('m'), date('y'));
			
            if ($deposit->save(Yii::app()->db))
			{
				Yii::app()->session['DepositMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $deposit->header->id));
			}
        }

        $this->render('create', array(
            'deposit' => $deposit,
			'account' => $account,
            'depositHeaderText' => $depositHeaderText,
            'depositAccountCategory' => $depositAccountCategory,
        ));
    }
	
	public function actionUpdate($id)
    {
        $deposit = $this->instantiate($id);
		
		$deposit->header->admin_id = Yii::app()->user->id;
		
        $depositHeaderText = ((int)$deposit->header->is_bank === 1) ? 'Revisi Jurnal Penerimaan Bank' : 'Revisi Jurnal Penerimaan Kas';
        $depositAccountCategory = ((int)$deposit->header->is_bank === 1) ? '2' : '1';

        if (isset($_POST['Submit']))
        {
            $this->loadState($deposit);
			$deposit->generateCodeNumber($deposit->header->branch_id, date('m'), date('y'));
			
            if ($deposit->save(Yii::app()->db))
			{
				Yii::app()->session['DepositMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $deposit->header->id));
			}
        }

        $this->render('update', array(
            'deposit' => $deposit,
            'depositHeaderText' => $depositHeaderText,
            'depositAccountCategory' => $depositAccountCategory,
        ));
    }
	
    public function actionView($id)
    {
        $deposit = $this->loadModel($id);
		
		$account = $deposit->account(array('scopes' => 'resetScope'));
		$branch = $deposit->branch(array('scopes' => 'resetScope'));
		
		$criteria = new CDbCriteria;
		$criteria->compare('deposit_header_id', $deposit->id);
		$detailsDataProvider = new CActiveDataProvider('DepositDetail', array(
			'criteria'=>$criteria,
		));
		
		$detailsDataProvider->criteria->with = array(
			'account:resetScope'
		);
		
        $this->render('view', array(
			'deposit' => $deposit,
			'account' => $account,
			'branch' => $branch,
			'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionDelete($id)
    {
        if (Yii::app()->request->isPostRequest)
        {
            $deposit = $this->loadModel($id);
            if ($deposit !== null)
            {
                $deposit->is_inactive = ActiveRecord::INACTIVE;
                $deposit->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        }
        else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionMemo($id)
    {
        if (!(Yii::app()->user->checkAccess('administrator')))
        {
            if (!(isset(Yii::app()->session['DepositMemoAllowed']) && Yii::app()->session['DepositMemoAllowed'] === true))
                $this->redirect(array('admin'));
        }

        Yii::app()->session->remove('DepositMemoAllowed');

        $deposit = $this->loadModel($id);
		
		$account = $deposit->account(array('scopes' => 'resetScope'));
		$branch = $deposit->branch(array('scopes' => 'resetScope'));
		
		$depositDetails = $deposit->depositDetails(array(
			'with' => array(
				'account:resetScope' 
			),
		));

//        $depositHeaderText = ($deposit->is_non_tax) ? '' : 'PT. Lanusa';

        $this->render('memo', array(
			'deposit' => $deposit,
			'account' => $account,
			'branch' => $branch,
			'depositDetails' => $depositDetails,
//            'depositHeaderText' => $depositHeaderText,
        ));
    }

    public function actionAdmin()
    {
        $deposit = Search::bind(new DepositHeader('search'), isset($_GET['DepositHeader']) ? $_GET['DepositHeader'] : array());
        
        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $deposit->normalizeCnMonthBy($cnMonth);
        
        $dataProvider = $deposit->search();
		$dataProvider->criteria->with = array(
			'account:resetScope',
		);

        $this->render('admin', array(
            'deposit' => $deposit,
            'dataProvider' => $dataProvider,
            'cnMonth' => strtoupper($cnMonth),
        ));
    }

    public function actionAjaxHtmlAddAccount($id)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $deposit = $this->instantiate($id);

            $this->loadState($deposit);

            if (isset($_POST['Account']))
                $deposit->addDetail($_POST['Account']);

            $this->renderPartial('_detail', array(
                'deposit' => $deposit,
            ));
        }
    }

    public function actionAjaxHtmlRemoveAccount($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $deposit = $this->instantiate($id);

            $this->loadState($deposit);

            $deposit->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'deposit' => $deposit,
            ));
        }
    }

    public function actionAjaxJsonTotal($id, $index)
    {
        if (Yii::app()->request->isAjaxRequest)
        {
            $deposit = $this->instantiate($id);

            $this->loadState($deposit);

            $amount = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($deposit->details[$index], 'amount')));
            $total = CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $deposit->total));

            echo CJSON::encode(array(
                'amount' => $amount,
                'total' => $total,
            ));
        }
    }
	
	public function actionAjaxJsonCodeNumber($id)
	{
		if (Yii::app()->request->isAjaxRequest)
		{
			$deposit = $this->instantiate($id);

			$this->loadState($deposit);
			
			$deposit->generateCodeNumber($deposit->header->branch_id, date('m'), date('y'));
			$codeNumber = CHtml::encode($deposit->header->getCodeNumber(DepositHeader::CN_CONSTANT));
			
			echo CJSON::encode(array(
                'codeNumber'=>$codeNumber,
			));
		}
	}

    public function instantiate($id)
    {
        if (empty($id))
            $deposit = new Deposit(new DepositHeader(), array());
        else
        {
            $depositHeader = $this->loadModel($id);
            $deposit = new Deposit($depositHeader, $depositHeader->depositDetails);
        }

        return $deposit;
    }

    public function loadModel($id)
    {
        $model = DepositHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState($deposit)
    {
        if (isset($_POST['DepositHeader']))
        {
            $deposit->header->attributes = $_POST['DepositHeader'];
        }
        if (isset($_POST['DepositDetail']))
        {
            foreach ($_POST['DepositDetail'] as $i => $item)
            {
                if (isset($deposit->details[$i]))
                    $deposit->details[$i]->attributes = $item;
                else
                {
                    $detail = new DepositDetail();
                    $detail->attributes = $item;
                    $deposit->details[] = $detail;
                }
            }
            if (count($_POST['DepositDetail']) < count($deposit->details))
                array_splice($deposit->details, $i + 1);
        }
        else
            $deposit->details = array();
    }
}
