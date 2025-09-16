<div class="form">

	<?php echo CHtml::beginForm(); ?>

	<div class="container">
		<div class="span-12">
			<div class="row">
				<?php echo CHtml::label('Invoice #', false); ?>
				<span id="code_number">
					<?php echo CHtml::encode($saleInvoice->header->getCodeNumber(SaleInvoice::CN_CONSTANT)); ?>
				</span>
			</div>

			<div class="row">
				<?php echo CHtml::label('Tanggal', false); ?>
				<?php
				$this->widget('zii.widgets.jui.CJuiDatePicker', array(
					'model' => $saleInvoice->header,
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
				<?php echo CHtml::error($saleInvoice->header, 'date'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Catatan', ''); ?>
				<?php echo CHtml::activeTextArea($saleInvoice->header, 'note', array('rows'=>5, 'cols'=>30)); ?>
				<?php echo CHtml::error($saleInvoice->header, 'note'); ?>
			</div>
		</div>

		<div class="span-12 last">
			<div class="row">
				<?php echo CHtml::activeLabelEx($saleInvoice->header, 'branch_id'); ?>
				<?php if ($saleInvoice->header->isNewRecord): ?>
					<?php echo CHtml::activeDropDownList($saleInvoice->header, 'branch_id', CHtml::listData(Branch::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Perusahaan --',
						'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => "JSON",
							'url' => CController::createUrl('ajaxJsonCodeNumber', array('id' => $saleInvoice->header->id)),
							'success' => 'function(data) {
								$("#code_number").html(data.codeNumber);
							}',
						)),
					)); ?>
					<?php echo CHtml::error($saleInvoice->header, 'branch_id'); ?>
				<?php else: ?>
					<?php echo CHtml::encode(CHtml::value($saleInvoice->header, 'branch.name')); ?>
				<?php endif;?>
			</div>
			
			<div class="row">
				<?php echo CHtml::label('Pengiriman #', ''); ?>
				<?php echo CHtml::activeTextField($saleInvoice->header, 'delivery_header_id', array('readonly' => true, 'onclick' => '$("#delivery-header-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#delivery-header-dialog").dialog("open"); return false; }')); ?>
				<?php echo CHtml::openTag('span', array('id' => 'delivery_header_codeNumber')); ?>
				<?php echo CHtml::encode(CHtml::value($saleInvoice->header, 'deliveryHeader.codeNumber')); ?>
				<?php echo CHtml::closeTag('span'); ?>
				<?php echo CHtml::error($saleInvoice->header, 'delivery_header_id'); ?>

				<?php
				$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
					'id' => 'delivery-header-dialog',
					// additional javascript options for the dialog plugin
					'options' => array(
						'title' => 'Delivery Items',
						'autoOpen' => false,
						'width' => 'auto',
						'modal' => true,
					),
				));
				?>
				<?php
				$this->widget('zii.widgets.grid.CGridView', array(
					'id' => 'delivery-header-grid',
					'dataProvider' => $dataProvider,
					'filter' => $deliveryHeader,
					'selectionChanged' => 'js:function(id) {
						$("#' . CHtml::activeId($saleInvoice->header, 'delivery_header_id') . '").val($.fn.yiiGridView.getSelection(id));
						$("#delivery-header-dialog").dialog("close");
						if ($.fn.yiiGridView.getSelection(id) == "")
						{
							$("#delivery_header_codeNumber").html("");
							$("#code_number").html("");
							$("#customer_company").html("");
						}
						else
						{
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonDelivery' ,array('id' => $saleInvoice->header->id)) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#delivery_header_codeNumber").html(data.delivery_header_codeNumber);
									$("#code_number").html(data.code_number);
									$("#customer_company").html(data.customer_company);
								},
							});
						}
						$.ajax({
							type: "POST",
							url: "' . CController::createUrl('ajaxHtmlShowDelivery' ,array('id' => $saleInvoice->header->id)) . '",
							data: $("form").serialize(),
							success: function(html) { $("#detail_div").html(html); },
						});
					}',
					'columns' => array(
						array(
							'name' => 'cn_ordinal',
							'header' => 'Pengiriman #',
							'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($deliveryHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
										'<div style="display: inline-block"> &nbsp; /' . DeliveryHeader::CN_CONSTANT . '/ &nbsp; </div>' .
										'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
										'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
										'<div style="display: inline-block">' . CHtml::activeTextField($deliveryHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
							'value' => '$data->getCodeNumber(DeliveryHeader::CN_CONSTANT)',
							'htmlOptions' => array('style' => 'width: 200px'),
						),
						'date',
						array(
							'name' => 'customer_id',
							'filter' => CHtml::listData(Customer::model()->findAll(), 'id', 'company'),
							'value' => 'CHtml::value($data, "customer.company")',
						),
					),
				));
				?>
				<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
			</div>
			
			<?php $saleInvoiceDelivery = $saleInvoice->header->deliveryHeader(array(
				'scopes' => 'resetScope',
				'with' => array(
					'customer:resetScope',
				),
			)); ?>
			<div class="row">
				<?php echo CHtml::label('Customer', ''); ?>
				<?php echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
				<?php echo CHtml::encode(CHtml::value($saleInvoiceDelivery, 'customer.company')); ?>
				<?php echo CHtml::closeTag('span'); ?>
			</div>
			
			<div class="row">
				<?php echo CHtml::activeLabelEx($saleInvoice->header, 'Penanggung Jawab'); ?>
				<?php echo CHtml::activeDropDownList($saleInvoice->header, 'board_id', CHtml::listData(Board::model()->active()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Penanggung Jawab --')); ?>
				<?php echo CHtml::error($saleInvoice->header, 'board_id'); ?>
			</div>
		</div>
	</div>

	<hr />
	
	<div class="row">
		<?php echo CHtml::error($saleInvoice->header, 'error'); ?>
   </div>
	
	<div id="detail_div">
		<?php $this->renderPartial('_detail', array('saleInvoice' => $saleInvoice, 'delivery' => ($saleInvoice->header->deliveryHeader === null) ? DeliveryHeader::model() : $saleInvoice->header->deliveryHeader)); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
	</div>

	<?php echo CHtml::endForm(); ?>

</div><!-- form -->
