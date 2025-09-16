<?php

class SaleReceiptController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'view' || $filterChain->action->id === 'create' || $filterChain->action->id === 'ajaxHtmlAddInvoice' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('ntAccountingCreate') || Yii::app()->user->checkAccess('ntAccountingEdit') || Yii::app()->user->checkAccess('tAccountingCreate') || Yii::app()->user->checkAccess('tAccountingEdit') || Yii::app()->user->checkAccess('tsAccountingCreate') || Yii::app()->user->checkAccess('tsAccountingEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'admin') {
            if (!(Yii::app()->user->checkAccess('ntAccountingEdit') || Yii::app()->user->checkAccess('tAccountingEdit') || Yii::app()->user->checkAccess('tsAccountingEdit')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $saleReceipt = $this->instantiate(null);

        $saleReceipt->header->admin_id = Yii::app()->user->id;

        $saleInvoice = Search::bind(new SaleInvoice('search'), isset($_GET['SaleInvoice']) ? $_GET['SaleInvoice'] : array());

        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $saleInvoice->normalizeCnMonthBy($cnMonth);

        $saleInvoiceDataProvider = $saleInvoice->searchByReceipt();
        $saleInvoiceDataProvider->criteria->with = array(
            'deliveryHeader:resetScope' => array(
                'with' => 'customer:resetScope',
            ),
            'board:resetScope',
        );

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();
        //$customerdataProvider->criteria->with = array(
        //    'account:resetScope',
        //);

        if (isset($_POST['Submit'])) {
            $this->loadState($saleReceipt);
            $saleReceipt->generateCodeNumber($saleReceipt->header->branch_id, date('m'), date('y'));

            if ($saleReceipt->save(Yii::app()->db)) {
                Yii::app()->session['SaleReceiptMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $saleReceipt->header->id));
            }
        }

        $this->render('create', array(
            'saleReceipt' => $saleReceipt,
            'saleInvoice' => $saleInvoice,
            'customer' => $customer,
            'cnMonth' => strtoupper($cnMonth),
            'saleInvoiceDataProvider' => $saleInvoiceDataProvider,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionUpdate($id) {
        $saleReceipt = $this->instantiate($id);

        $saleReceipt->header->admin_id = Yii::app()->user->id;

        $saleInvoice = Search::bind(new SaleInvoice('search'), isset($_GET['SaleInvoice']) ? $_GET['SaleInvoice'] : array());

        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $saleInvoice->normalizeCnMonthBy($cnMonth);

        $saleInvoiceDataProvider = $saleInvoice->searchByReceipt();
        $saleInvoiceDataProvider->criteria->with = array(
            'deliveryHeader:resetScope' => array(
                'with' => 'customer:resetScope',
            ),
            'board:resetScope',
        );

        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();
        $customerdataProvider->criteria->with = array(
            'account:resetScope',
        );

        if (isset($_POST['Submit'])) {
            $this->loadState($saleReceipt);
            $saleReceipt->generateCodeNumber($saleReceipt->header->branch_id, date('m'), date('y'));

            if ($saleReceipt->save(Yii::app()->db)) {
                Yii::app()->session['SaleReceiptMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $saleReceipt->header->id));
            }
        }

        $this->render('update', array(
            'saleReceipt' => $saleReceipt,
            'saleInvoice' => $saleInvoice,
            'customer' => $customer,
            'cnMonth' => strtoupper($cnMonth),
            'saleInvoiceDataProvider' => $saleInvoiceDataProvider,
            'customerDataProvider' => $customerDataProvider,
        ));
    }

    public function actionView($id) {
        $saleReceipt = $this->loadModel($id);

        $customer = $saleReceipt->customer(array('scopes' => 'resetScope'));
        $branch = $saleReceipt->branch(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('sale_receipt_header_id', $saleReceipt->id);
        $detailsDataProvider = new CActiveDataProvider('SaleReceiptDetail', array(
            'criteria' => $criteria,
        ));

        $detailsDataProvider->criteria->with = array(
            'saleInvoice:resetScope' => array(
                'with' => array(
                    'deliveryHeader:resetScope' => array(
                        'with' => 'customer:resetScope',
                    ),
                ),
        ));

        $this->render('view', array(
            'saleReceipt' => $saleReceipt,
            'customer' => $customer,
            'branch' => $branch,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        if (!(Yii::app()->user->checkAccess('administrator'))) {
            if (!(isset(Yii::app()->session['SaleReceiptMemoAllowed']) && Yii::app()->session['SaleReceiptMemoAllowed'] === true))
                $this->redirect(array('admin'));
        }

        Yii::app()->session->remove('SaleReceiptMemoAllowed');

        $saleReceipt = $this->loadModel($id);

        $customer = $saleReceipt->customer(array('scopes' => 'resetScope'));
        $branch = $saleReceipt->branch(array('scopes' => 'resetScope'));


        $saleReceiptDetails = $saleReceipt->saleReceiptDetails(array(
            'with' => array(
                'saleInvoice:resetScope' => array(
                    'with' => array(
                        'deliveryHeader:resetScope' => array(
                            'with' => 'customer:resetScope',
                        ),
                    ),
                )),
        ));

//		$saleReceiptCustomer = ($saleReceipt->is_non_tax) ? $saleReceipt->customer->name : $saleReceipt->customer->company;
//		$saleReceiptHeaderText = ($saleReceipt->is_non_tax) ? '' : 'PT. Lanusa';

        $this->render('memo', array(
            'saleReceipt' => $saleReceipt,
            'customer' => $customer,
            'branch' => $branch,
            'saleReceiptDetails' => $saleReceiptDetails,
//			'saleReceiptCustomer' => $saleReceiptCustomer,
//			'saleReceiptHeaderText' => $saleReceiptHeaderText,
        ));
    }

    public function actionAdmin() {
        $saleReceipt = Search::bind(new SaleReceiptHeader('search'), isset($_GET['SaleReceiptHeader']) ? $_GET['SaleReceiptHeader'] : array());

        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $saleReceipt->normalizeCnMonthBy($cnMonth);

        $dataProvider = $saleReceipt->search();
        $dataProvider->criteria->with = array(
            'customer:resetScope',
        );

        $this->render('admin', array(
            'saleReceipt' => $saleReceipt,
            'dataProvider' => $dataProvider,
            'cnMonth' => strtoupper($cnMonth),
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $saleReceiptHeader = $this->loadModel($id);
            if ($saleReceiptHeader !== null) {
                $saleReceiptHeader->is_inactive = ActiveRecord::INACTIVE;
                $saleReceiptHeader->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        } else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionAjaxJsonCustomer($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);
            $this->loadState($saleReceipt);

            if (!isset($_POST['SaleReceiptDetail']))
                $saleReceipt->details = array();

            $saleReceiptCustomer = $saleReceipt->header->customer(array('scopes' => 'resetScope'));

            $object = array(
                'customer_id' => $saleReceiptCustomer->company,
                'customer_name' => $saleReceiptCustomer->name,
                'customer_address' => $saleReceiptCustomer->address,
            );
            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlRemoveDetail($id, $index) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);
            $this->loadState($saleReceipt);

            $saleReceipt->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'saleReceipt' => $saleReceipt,
            ));
        }
    }

    public function actionAjaxHtmlResetDetail($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);
            $this->loadState($saleReceipt);

            if (isset($_POST['SaleReceiptHeader']['customer_id']))
                $saleReceipt->resetDetail($_POST['SaleReceiptHeader']['customer_id']);

            $this->renderPartial('_detail', array(
                'saleReceipt' => $saleReceipt,
            ));
        }
    }

    public function actionAjaxHtmlAddInvoice($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);

            $this->loadState($saleReceipt);

            if (isset($_POST['SaleInvoiceId']))
                $saleReceipt->addDetail($_POST['SaleInvoiceId']);

            $this->renderPartial('_detail', array(
                'saleReceipt' => $saleReceipt,
            ));
        }
    }

    public function actionAjaxJsonCodeNumber($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $saleReceipt = $this->instantiate($id);

            $this->loadState($saleReceipt);

            $saleReceipt->generateCodeNumber($saleReceipt->header->branch_id, date('m'), date('y'));
            $codeNumber = CHtml::encode($saleReceipt->header->getCodeNumber(SaleReceiptHeader::CN_CONSTANT));

            echo CJSON::encode(array(
                'codeNumber' => $codeNumber,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $saleReceipt = new SaleReceipt(new SaleReceiptHeader(), array());
        else {
            $saleReceiptHeader = $this->loadModel($id);
            $saleReceipt = new SaleReceipt($saleReceiptHeader, $saleReceiptHeader->saleReceiptDetails);
        }

        return $saleReceipt;
    }

    public function loadModel($id) {
        $model = SaleReceiptHeader::model()->findByPk($id);
        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');
        return $model;
    }

    protected function loadState($saleReceipt) {
        if (isset($_POST['SaleReceiptHeader'])) {
            $saleReceipt->header->attributes = $_POST['SaleReceiptHeader'];
        }
        if (isset($_POST['SaleReceiptDetail'])) {
            foreach ($_POST['SaleReceiptDetail'] as $i => $item) {
                if (isset($saleReceipt->details[$i]))
                    $saleReceipt->details[$i]->attributes = $item;
                else {
                    $detail = new SaleReceiptDetail();
                    $detail->attributes = $item;
                    $saleReceipt->details[] = $detail;
                }
            }
            if (count($_POST['SaleReceiptDetail']) < count($saleReceipt->details))
                array_splice($saleReceipt->details, $i + 1);
        } else
            $saleReceipt->details = array();
    }

}
