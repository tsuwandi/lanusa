<div class="form">

<?php echo CHtml::beginForm(); ?>
        
	<div class="container">
		<div class="span-12">
			<div class="row">
				<?php echo CHtml::label('Penerimaan #', false); ?>
				<span id="code_number">
					<?php echo CHtml::encode($receive->header->getCodeNumber(ReceiveHeader::CN_CONSTANT)); ?>
				</span>
			</div>

			<div class="row">
				<?php echo CHtml::label('Tanggal', false); ?>
				<?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
					'model'=>$receive->header,
					'attribute'=>'date',
					// additional javascript options for the date picker plugin
					'options'=>array(
						'dateFormat'=>'yy-mm-dd',
					),
					'htmlOptions'=>array(
						'readonly'=>true,
					),
				)); ?>
				<?php echo CHtml::error($receive->header, 'date'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::activeLabelEx($receive->header, 'Faktur #'); ?>
				<?php echo CHtml::activeTextField($receive->header, 'reference'); ?>
				<?php echo CHtml::error($receive->header,'reference'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::activeLabelEx($receive->header,'warehouse_id'); ?>
				<?php echo CHtml::activeDropDownList($receive->header,'warehouse_id',CHtml::listData(Warehouse::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Warehouse --')); ?>
				<?php echo CHtml::error($receive->header,'warehouse_id'); ?>
			</div>
			
			<div class="row">
				<?php echo CHtml::activeLabelEx($receive->header,'branch_id'); ?>
				<?php if ($receive->header->isNewRecord): ?>
					<?php echo CHtml::activeDropDownList($receive->header, 'branch_id', CHtml::listData(Branch::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Perusahaan --',
						'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => "JSON",
							'url' => CController::createUrl('ajaxJsonCodeNumber', array('id' => $receive->header->id)),
							'success' => 'function(data) {
								$("#code_number").html(data.codeNumber);
							}',
						)),
					)); ?>
					<?php echo CHtml::error($receive->header, 'branch_id'); ?>
				<?php else: ?>
					<?php echo CHtml::encode(CHtml::value($receive->header, 'branch.name')); ?>
				<?php endif;?>
			</div>
		</div>
		
		<?php $receivePurchase = $receive->header->purchaseHeader(array(
			'scopes' => 'resetScope', 
			'with' => 'supplier:resetScope',
		)); ?>
		
		<div class="span-12 last">
			<div class="row">
				<?php echo CHtml::label('Pembelian #', ''); ?>
				<?php if ($receive->header->isNewRecord): ?>
					<?php echo CHtml::activeTextField($receive->header,'purchase_header_id', array('readonly'=>true, 'onclick'=>'$("#purchase-header-dialog").dialog("open"); return false;', 'onkeypress'=>'if (event.keyCode == 13) { $("#purchase-header-dialog").dialog("open"); return false; }')); ?>
					<?php echo CHtml::openTag('span', array('id'=>'purchase_header_codeNumber')); ?>
					<?php echo CHtml::encode(CHtml::value($receive->header,'purchaseHeader.codeNumber')); ?>
					<?php echo CHtml::closeTag('span'); ?>
					<?php echo CHtml::error($receive->header,'purchase_header_id'); ?>

					<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
						'id'=>'purchase-header-dialog',
						// additional javascript options for the dialog plugin
						'options'=>array(
							'title'=>'Purchase Order',
							'autoOpen'=>false,
							'width'=>'auto',
							'modal'=>true,
						),
					)); ?>
					<?php $this->widget('zii.widgets.grid.CGridView', array(
						'id'=>'purchase-header-grid',
						'dataProvider'=>$dataProvider,
						'filter'=>$purchaseHeader,
						'selectionChanged'=>'js:function(id) {
							$("#'.CHtml::activeId($receive->header, 'purchase_header_id').'").val($.fn.yiiGridView.getSelection(id));
							$("#purchase-header-dialog").dialog("close");
							if ($.fn.yiiGridView.getSelection(id) == "")
							{
								$("#purchase_header_codeNumber").html("");
								$("#supplier_company").html("");
							}
							else
							{
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "'.CController::createUrl('ajaxJsonPurchase', array('id'=>$receive->header->id)).'",
									data: $("form").serialize(),
									success: function(data) {
										$("#purchase_header_codeNumber").html(data.purchase_header_codeNumber);
										$("#supplier_company").html(data.supplier_company);
									},
								});
							}
							$.ajax({
								type: "POST",
								url: "'.CController::createUrl('ajaxHtmlAddProduct', array('id'=>$receive->header->id, 'nt' => $receive->header->is_non_tax)).'",
								data: $("form").serialize(),
								success: function(html) { $("#detail_div").html(html); },
							});
						}',
						'columns'=>array(
							array(
								'name' => 'cn_ordinal',
								'header' => 'Pembelian #',
								'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($purchaseHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
											'<div style="display: inline-block"> &nbsp; /' . PurchaseHeader::CN_CONSTANT . '/ &nbsp; </div>' .
											'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
											'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
											'<div style="display: inline-block">' . CHtml::activeTextField($purchaseHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
								'value' => '$data->getCodeNumber(PurchaseHeader::CN_CONSTANT)',
								'htmlOptions' => array('style' => 'width: 200px'),
							),
							'date',
							array(
								'name' => 'supplier_id',
								'filter' => CHtml::listData(Supplier::model()->findAll(), 'id', 'company'),
								'value' => 'CHtml::value($data, "supplier.company")',
							),
						),
					)); ?>
					<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
				<?php else: ?>
					<?php echo CHtml::encode($receivePurchase->getCodeNumber(PurchaseHeader::CN_CONSTANT)); ?>
				<?php endif;?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Supplier', false); ?>
				<?php echo CHtml::openTag('span', array('id' => 'supplier_company')); ?>
				<?php echo CHtml::encode(CHtml::value($receivePurchase, 'supplier.company')); ?>
				<?php echo CHtml::closeTag('span'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Catatan', ''); ?>
				<?php echo CHtml::activeTextArea($receive->header, 'note', array('rows'=>5, 'cols'=>30)); ?>
				<?php echo CHtml::error($receive->header, 'note'); ?>
			</div>
		</div>
	</div>

	<hr />
	
	<div class="row">
		<?php echo CHtml::error($receive->header, 'error'); ?>
   </div>
	
	<div id="detail_div">
		<?php $this->renderPartial('_detail', array('receive'=>$receive)); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('name'=>'Submit', 'confirm'=>'Are you sure you want to save?')); ?>
	</div>

<?php echo CHtml::endForm(); ?>

</div><!-- form -->

