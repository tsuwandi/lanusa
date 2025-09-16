<?php

class ReceiveController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'create' || $filterChain->action->id === 'ajaxHtmlAddProduct' || $filterChain->action->id === 'ajaxJsonPurchase' || $filterChain->action->id === 'ajaxHtmlRemoveProduct' || $filterChain->action->id === 'view' || $filterChain->action->id === 'memo') {
            if (!(Yii::app()->user->checkAccess('ntReceiveCreate') || Yii::app()->user->checkAccess('ntReceiveEdit') || Yii::app()->user->checkAccess('tReceiveCreate') || Yii::app()->user->checkAccess('tReceiveEdit') || Yii::app()->user->checkAccess('tsReceiveCreate') || Yii::app()->user->checkAccess('tsReceiveEdit')))
                $this->redirect(array('/site/login'));
        }
        if ($filterChain->action->id === 'delete' || $filterChain->action->id === 'admin') {
            if (!(!Yii::app()->user->checkAccess('ntReceiveEdit') || Yii::app()->user->checkAccess('tReceiveEdit') || Yii::app()->user->checkAccess('tsReceiveEdit')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionCreate() {
        $receive = $this->instantiate(null);

        $receive->header->admin_id = Yii::app()->user->id;

        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchaseHeader->normalizeCnMonthBy($cnMonth);

        $dataProvider = $purchaseHeader->searchByReceive();
        $dataProvider->criteria->with = array(
            'supplier:resetScope',
        );

        if (isset($_POST['Submit'])) {
            $this->loadState($receive);
            $receive->generateCodeNumber($receive->header->branch_id, date('m'), date('y'));

            if ($receive->save(Yii::app()->db)) {
                Yii::app()->session['receiveMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $receive->header->id));
            }
        }

        $this->render('create', array(
            'receive' => $receive,
            'purchaseHeader' => $purchaseHeader,
            'cnMonth' => strtoupper($cnMonth),
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionUpdate($id) {
        $receive = $this->instantiate($id);

        $receive->header->admin_id = Yii::app()->user->id;

        $purchaseHeader = Search::bind(new PurchaseHeader('search'), isset($_GET['PurchaseHeader']) ? $_GET['PurchaseHeader'] : array());

        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $purchaseHeader->normalizeCnMonthBy($cnMonth);

        $dataProvider = $purchaseHeader->searchByReceive();
        $dataProvider->criteria->with = array(
            'supplier:resetScope',
        );

        if (isset($_POST['Submit'])) {
            $this->loadState($receive);
            $receive->generateCodeNumber($receive->header->branch_id, date('m'), date('y'));

            if ($receive->save(Yii::app()->db)) {
                Yii::app()->session['receiveMemoAllowed'] = true;
                $this->redirect(array('view', 'id' => $receive->header->id));
            }
        }

        $this->render('update', array(
            'receive' => $receive,
            'purchaseHeader' => $purchaseHeader,
            'cnMonth' => strtoupper($cnMonth),
            'dataProvider' => $dataProvider,
        ));
    }

    public function actionDelete($id) {
        if (Yii::app()->request->isPostRequest) {
            $receive = $this->loadModel($id);
            if ($receive !== null) {
                $receive->is_inactive = ActiveRecord::INACTIVE;
                $receive->update(array('is_inactive'));
            }

            if (!isset($_GET['ajax']))
                $this->redirect(isset($_POST['returnUrl']) ? $_POST['returnUrl'] : array('admin'));
        } else
            throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }

    public function actionView($id) {
        $receive = $this->loadModel($id);

        $purchaseHeader = $receive->purchaseHeader(array(
            'scopes' => 'resetScope',
            'with' => 'supplier:resetScope',
        ));
        $warehouse = $receive->warehouse(array('scopes' => 'resetScope'));
        $branch = $receive->branch(array('scopes' => 'resetScope'));

        $criteria = new CDbCriteria;
        $criteria->compare('receive_header_id', $receive->id);
        $detailsDataProvider = new CActiveDataProvider('ReceiveDetail', array(
            'criteria' => $criteria,
        ));

        $detailsDataProvider->criteria->with = array(
            'product:resetScope' => array(
                'with' => array('unit:resetScope'),
            ),
        );

        $this->render('view', array(
            'receive' => $receive,
            'purchaseHeader' => $purchaseHeader,
            'warehouse' => $warehouse,
            'branch' => $branch,
            'detailsDataProvider' => $detailsDataProvider,
        ));
    }

    public function actionMemo($id) {
        if (!(Yii::app()->user->checkAccess('administrator'))) {
            if (!(isset(Yii::app()->session['receiveMemoAllowed']) && Yii::app()->session['receiveMemoAllowed'] === true))
                $this->redirect(array('admin'));
        }

        Yii::app()->session->remove('receiveMemoAllowed');

        $receive = $this->loadModel($id);

        $warehouse = $receive->warehouse(array('scopes' => 'resetScope'));
        $branch = $receive->branch(array('scopes' => 'resetScope'));
        $purchaseHeader = $receive->purchaseHeader(array(
            'scopes' => 'resetScope',
            'with' => 'supplier:resetScope',
        ));

        $receiveDetails = $receive->receiveDetails(array(
            'with' => array(
                'product:resetScope' => array(
                    'with' => 'unit:resetScope',
                ),
            ),
        ));

//		$receiveHeaderText = ($receive->is_non_tax) ? '' : 'PT. Lanusa';
//		$receiveSupplier = ($receive->is_non_tax) ? $receive->purchaseHeader->supplier->name : $receive->purchaseHeader->supplier->company;

        $this->render('memo', array(
            'receive' => $receive,
            'purchaseHeader' => $purchaseHeader,
            'warehouse' => $warehouse,
            'branch' => $branch,
            'receiveDetails' => $receiveDetails,
//			'receiveSupplier'=>$receiveSupplier,
//			'receiveHeaderText'=>$receiveHeaderText,
        ));
    }

    public function actionAdmin() {
        $receive = Search::bind(new ReceiveHeader('search'), isset($_GET['ReceiveHeader']) ? $_GET['ReceiveHeader'] : array());

        $supplierId = (isset($_GET['SupplierId'])) ? $_GET['SupplierId'] : '';

        $cnMonth = isset($_GET['CnMonth']) ? $_GET['CnMonth'] : '';
        $receive->normalizeCnMonthBy($cnMonth);

        $dataProvider = $receive->search();
        //$dataProvider->criteria->join = "INNER JOIN tblla_receive_header receiveHeader ON (t.id = receiveHeader.id) AND (receiveHeader.is_inactive = 0)";
        $dataProvider->criteria->with = array(
            'purchaseHeader:resetScope' => array(
                'with' => 'supplier:resetScope',
            ),
        );

        $dataProvider->criteria->compare('supplier_id', $supplierId);

        $this->render('admin', array(
            'receive' => $receive,
            'dataProvider' => $dataProvider,
            'supplierId' => $supplierId,
            'cnMonth' => strtoupper($cnMonth),
        ));
    }

    public function actionAjaxHtmlRemoveProduct($index, $id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);

            $this->loadState($receive);

            $receive->removeDetailAt($index);

            $this->renderPartial('_detail', array(
                'receive' => $receive,
            ));
        }
    }

    public function actionAjaxJsonPurchase($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);

            $this->loadState($receive);

            $purchase = $receive->header->purchaseHeader(array('scopes' => 'resetScope', 'with' => 'supplier:resetScope'));
            $supplier = $purchase->supplier(array('scopes' => 'resetScope'));

            $object = array(
                'purchase_header_codeNumber' => $purchase->getCodeNumber(PurchaseHeader::CN_CONSTANT),
                'supplier_company' => $supplier->company,
            );

            echo CJSON::encode($object);
        }
    }

    public function actionAjaxHtmlAddProduct($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);

            $this->loadState($receive);

            if (!isset($_POST['ReceiveDetail']))
                $receive->details = array();

            if (isset($_POST['ReceiveHeader']['purchase_header_id']))
                $receive->addDetail($_POST['ReceiveHeader']['purchase_header_id']);

            $this->renderPartial('_detail', array(
                'receive' => $receive,
            ));
        }
    }

    public function actionAjaxJsonCodeNumber($id) {
        if (Yii::app()->request->isAjaxRequest) {
            $receive = $this->instantiate($id);

            $this->loadState($receive);

            $receive->generateCodeNumber($receive->header->branch_id, date('m'), date('y'));
            $codeNumber = CHtml::encode($receive->header->getCodeNumber(ReceiveHeader::CN_CONSTANT));

            echo CJSON::encode(array(
                'codeNumber' => $codeNumber,
            ));
        }
    }

    public function instantiate($id) {
        if (empty($id))
            $receive = new Receive(new ReceiveHeader(), array());
        else {
            $receiveHeader = $this->loadModel($id);
            $receive = new Receive($receiveHeader, $receiveHeader->receiveDetails);
        }

        return $receive;
    }

    public function loadModel($id) {
        $model = ReceiveHeader::model()->findByPk($id);

        if ($model === null)
            throw new CHttpException(404, 'The requested page does not exist.');

        return $model;
    }

    protected function loadState($receive) {
        if (isset($_POST['ReceiveHeader'])) {
            $receive->header->attributes = $_POST['ReceiveHeader'];
        }
        if (isset($_POST['ReceiveDetail'])) {
            foreach ($_POST['ReceiveDetail'] as $i => $item) {
                if (isset($receive->details[$i]))
                    $receive->details[$i]->attributes = $item;
                else {
                    $detail = new ReceiveDetail();
                    $detail->attributes = $item;
                    $receive->details[] = $detail;
                }
            }
            if (count($_POST['ReceiveDetail']) < count($receive->details))
                array_splice($receive->details, $i + 1);
        } else
            $receive->details = array();
    }

}
