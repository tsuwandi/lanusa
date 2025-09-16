<div class="form">

    <?php echo CHtml::beginForm(); ?>

    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Retur #', false); ?>
				<span id="code_number">
					<?php echo CHtml::encode($purchaseReturn->header->getCodeNumber(PurchaseReturnHeader::CN_CONSTANT)); ?>
				</span>	
			</div>

			 <div class="row">
				<?php echo CHtml::activeLabelEx($purchaseReturn->header, 'branch_id'); ?>
				<?php if ($purchaseReturn->header->isNewRecord): ?>
					<?php echo CHtml::activeDropDownList($purchaseReturn->header, 'branch_id', CHtml::listData(Branch::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Perusahaan --',
						'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => "JSON",
							'url' => CController::createUrl('ajaxJsonCodeNumber', array('id' => $purchaseReturn->header->id)),
							'success' => 'function(data) {
								$("#code_number").html(data.codeNumber);
							}',
						)),
					)); ?>
					<?php echo CHtml::error($purchaseReturn->header, 'branch_id'); ?>
				<?php else: ?>
					<?php echo CHtml::encode(CHtml::value($purchaseReturn->header, 'branch.name')); ?>
				<?php endif;?>
            </div>
			
            <div class="row">
                <?php echo CHtml::label('Catatan', false); ?>
                <?php echo CHtml::activeTextArea($purchaseReturn->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($purchaseReturn->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchaseReturn->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                    ),
                ));
                ?>
                <?php echo CHtml::error($purchaseReturn->header, 'date'); ?>
            </div>
			
			<?php $returnInvoice = $purchaseReturn->header->purchaseInvoice(array(
				'scopes' => 'resetScope',
				'with' => array(
					'purchaseHeader:resetScope' => array(
						'with' => 'supplier:resetScope',
					),
				),
			)); ?>
			
            <div class="row">
                <?php echo CHtml::label('Faktur Pembelian #', ''); ?>
                <?php if ($purchaseReturn->header->isNewRecord): ?>
					<?php echo CHtml::activeTextField($purchaseReturn->header, 'purchase_invoice_id', array('readonly' => true, 'onclick' => '$("#purchase-invoice-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#purchase-invoice-dialog").dialog("open"); return false; }')); ?>
					<?php echo CHtml::openTag('span', array('id' => 'purchase_invoice_codeNumber')); ?>
					<?php echo CHtml::encode(($purchaseReturn->header->purchaseInvoice === null) ? '' : $purchaseReturn->header->purchaseInvoice->getCodeNumber(PurchaseInvoice::CN_CONSTANT)); ?>
					<?php echo CHtml::closeTag('span'); ?>
					<?php echo CHtml::error($purchaseReturn->header, 'purchase_invoice_id'); ?>

					<?php
					$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
						'id' => 'purchase-invoice-dialog',
						// additional javascript options for the dialog plugin
						'options' => array(
							'title' => 'Items Invoiced',
							'autoOpen' => false,
							'width' => 'auto',
							'modal' => true,
						),
					));
					?>
					<?php
					$this->widget('zii.widgets.grid.CGridView', array(
						'id' => 'purchase-grid',
						'dataProvider' => $dataProvider,
						'filter' => $purchaseInvoice,
						'selectionChanged' => 'js:function(id) {
							$("#' . CHtml::activeId($purchaseReturn->header, 'purchase_invoice_id') . '").val($.fn.yiiGridView.getSelection(id));
							$("#purchase-invoice-dialog").dialog("close");
							if ($.fn.yiiGridView.getSelection(id) == "")
							{
								$("#purchase_invoice_codeNumber").html("");
								$("#supplier_company").html("");
							}
							else
							{
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "' . CController::createUrl('ajaxHtmlReturnData', array('id' => $purchaseReturn->header->id)) . '",
									data: $("form").serialize(),
									success: function(data) {
										$("#purchase_invoice_codeNumber").html(data.purchase_invoice_codeNumber);
										$("#supplier_company").html(data.supplier_company);
									},
								});
							}
							$.ajax({
								type: "POST",
								url: "' . CController::createUrl('ajaxHtmlAddProduct', array('id' => $purchaseReturn->header->id, 'nt' => $purchaseReturn->header->is_non_tax)) . '",
								data: $("form").serialize(),
								success: function(html) { $("#detail_div").html(html); },
							});
						}',
						'columns' => array(
							array(
								'name' => 'cn_ordinal',
								'header' => 'Penerimaan Faktur #',
								'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoice, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
											'<div style="display: inline-block"> &nbsp; /' . PurchaseInvoice::CN_CONSTANT . '/ &nbsp; </div>' .
											'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
											'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
											'<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoice, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
								'value' => '$data->getCodeNumber(PurchaseInvoice::CN_CONSTANT)',
								'htmlOptions' => array('style' => 'width: 200px'),
							),
							'date',
							array(
								'header' => 'Supplier',
								'name' => 'purchaseHeader.supplier.company',
								'filter' => CHtml::listData(Supplier::model()->findAll(), 'id', 'company'),
								'value' => 'CHtml::value($data, "purchaseHeader.supplier.company")',
							),
						),
					));
					?>
					<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
				<?php else: ?>
					<?php echo CHtml::encode($returnInvoice->getCodeNumber(PurchaseInvoice::CN_CONSTANT)); ?>
				<?php endif;?>
            </div>
			
            <div class="row">
                <?php echo CHtml::label('Supplier', false); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_company')); ?>
                <?php echo CHtml::encode(CHtml::value($returnInvoice, 'purchaseHeader.supplier.company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Gudang', ''); ?>
                <?php echo CHtml::activeDropDownList($purchaseReturn->header, 'warehouse_id', CHtml::listData(Warehouse::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Warehouse --')); ?>
                <?php echo CHtml::error($purchaseReturn->header, 'warehouse_id'); ?>
            </div>

        </div>
    </div>

    <hr />
	
	<div class="row">
		<?php echo CHtml::error($purchaseReturn->header, 'error'); ?>
   </div>
	
    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('purchaseReturn' => $purchaseReturn)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

<?php echo CHtml::endForm(); ?>

</div><!-- form -->
