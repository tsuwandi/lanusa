<div class="form">

	<?php echo CHtml::beginForm(); ?>

	<div class="container">
		<div class="span-12">
			<div class="row">
				<?php echo CHtml::label('Penerimaan Giro #', false); ?>
				<span id="code_number">
					<?php echo CHtml::encode($saleCheque->header->getCodeNumber(SaleCheque::CN_CONSTANT)); ?>
				</span>	
			</div>

			<div class="row">
				<?php echo CHtml::label('Tanggal Terima', false); ?>
				<?php
				$this->widget('zii.widgets.jui.CJuiDatePicker', array(
					'model' => $saleCheque->header,
					'attribute' => 'receive_date',
					// additional javascript options for the date picker plugin
					'options' => array(
						'dateFormat' => 'yy-mm-dd',
					),
					'htmlOptions' => array(
						'readonly' => true,
					),
				));
				?>
				<?php echo CHtml::error($saleCheque->header, 'receive_date'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::label('Jatuh Tempo', false); ?>
				<?php
				$this->widget('zii.widgets.jui.CJuiDatePicker', array(
					'model' => $saleCheque->header,
					'attribute' => 'due_date',
					// additional javascript options for the date picker plugin
					'options' => array(
						'dateFormat' => 'yy-mm-dd',
					),
					'htmlOptions' => array(
						'readonly' => true,
					),
				));
				?>
				<?php echo CHtml::error($saleCheque->header, 'due_date'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::activeLabelEx($saleCheque->header, 'branch_id'); ?>
				<?php if ($saleCheque->header->isNewRecord): ?>
					<?php echo CHtml::activeDropDownList($saleCheque->header, 'branch_id', CHtml::listData(Branch::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Perusahaan --',
						'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => "JSON",
							'url' => CController::createUrl('ajaxJsonCodeNumber', array('id' => $saleCheque->header->id)),
							'success' => 'function(data) {
								$("#code_number").html(data.codeNumber);
							}',
						)),
					)); ?>
					<?php echo CHtml::error($saleCheque->header, 'branch_id'); ?>
				<?php else: ?>
					<?php echo CHtml::encode(CHtml::value($saleCheque->header, 'branch.name')); ?>
				<?php endif;?>
			</div>
			
			<div class="row">
				<?php echo CHtml::label('Catatan', ''); ?>
				<?php echo CHtml::activeTextArea($saleCheque->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
				<?php echo CHtml::error($saleCheque->header, 'note'); ?>
			</div>
		</div>

		<div class="span-12 last">
			<div class="row">
				<?php echo CHtml::label('Tanda Terima #', ''); ?>
				<?php echo CHtml::activeTextField($saleCheque->header, 'sale_receipt_header_id', array('readonly' => true, 'onclick' => '$("#receipt-header-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#receipt-header-dialog").dialog("open"); return false; }')); ?>
				<?php echo CHtml::openTag('span', array('id' => 'sale_receipt_header_codeNumber')); ?>
				<?php echo CHtml::encode(CHtml::value($saleCheque->header, 'saleReceiptHeader.codeNumber')); ?>
				<?php echo CHtml::closeTag('span'); ?>
				<?php echo CHtml::error($saleCheque->header, 'sale_receipt_header_id'); ?>

				<?php
				$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
					'id' => 'receipt-header-dialog',
					// additional javascript options for the dialog plugin
					'options' => array(
						'title' => 'Sale Receipt',
						'autoOpen' => false,
						'width' => 'auto',
						'modal' => true,
					),
				));
				?>
				<?php
				$this->widget('zii.widgets.grid.CGridView', array(
					'id' => 'receipt-header-grid',
					'dataProvider' => $dataProvider,
					'filter' => $saleReceiptHeader,
					'selectionChanged' => 'js:function(id) {
						$("#' . CHtml::activeId($saleCheque->header, 'sale_receipt_header_id') . '").val($.fn.yiiGridView.getSelection(id));
						$("#receipt-header-dialog").dialog("close");
						if ($.fn.yiiGridView.getSelection(id) == "")
						{
							$("#sale_receipt_header_codeNumber").html("");
							$("#sale_receipt_header_date").html("");
							$("#sale_receipt_header_customer").html("");
						}
						else
						{
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxHtmlReceiptData', array('id' => $saleCheque->header->id)) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#sale_receipt_header_codeNumber").html(data.sale_receipt_header_codeNumber);
									$("#sale_receipt_header_date").html(data.sale_receipt_header_date);
									$("#sale_receipt_header_customer").html(data.sale_receipt_header_customer);
								},
							});
						}
					}',
					'columns' => array(
						array(
							'name' => 'cn_ordinal',
							'header' => 'Tanda Terima Penjualan #',
							'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($saleReceiptHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
										'<div style="display: inline-block"> &nbsp; /' . SaleReceiptHeader::CN_CONSTANT . '/ &nbsp; </div>' .
										'<div style="display: inline-block">' . CHtml::textField('CnMonth', $cnMonth, array('maxLength' => 4, 'size' => 2)) . '</div>' .
										'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
										'<div style="display: inline-block">' . CHtml::activeTextField($saleReceiptHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
							'value' => '$data->getCodeNumber(SaleReceiptHeader::CN_CONSTANT)',
							'htmlOptions' => array('style' => 'width: 200px'),
						),
						'date',
						array(
							'name' => 'customer_id',
							'filter' => CHtml::listData(Customer::model()->findAll(), 'id', 'company'),
							'value' => 'CHtml::value($data, "customer.company")',
						),
//						array(
//							'header' => 'Total',
//							'filter' => false,
//							'value' => 'number_format($data->totalInvoice, 2)',
//							'htmlOptions' => array(
//								'style'=>'text-align: right',
//							)
//						),
					),
				));
				?>
				<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
			</div>
			<?php $saleChequeReceipt = $saleCheque->header->saleReceiptHeader(array(
				'scopes' => 'resetScope',
				'with' => array(
					'customer:resetScope',
				),
			)); ?>
			
			<div class="row">
				<?php echo CHtml::activeLabelEx($saleCheque->header, 'Tanggal Tanda Terima'); ?>
				<?php echo CHtml::openTag('span', array('id' => 'sale_receipt_header_date')); ?>
				<?php echo CHtml::encode(CHtml::value($saleChequeReceipt, '.date')); ?>
				<?php echo CHtml::closeTag('span'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::activeLabelEx($saleCheque->header, 'Customer'); ?>
				<?php echo CHtml::openTag('span', array('id' => 'sale_receipt_header_customer')); ?>
					<?php echo CHtml::encode(CHtml::value($saleChequeReceipt, 'customer.company')); ?>
				<?php echo CHtml::closeTag('span'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::activeLabelEx($saleCheque->header, 'bank'); ?>
				<?php echo CHtml::activeTextField($saleCheque->header, 'bank'); ?>
				<?php echo CHtml::error($saleCheque->header, 'bank'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::activeLabelEx($saleCheque->header, 'Giro/Cek #'); ?>
				<?php echo CHtml::activeTextField($saleCheque->header, 'cheque_number'); ?>
				<?php echo CHtml::error($saleCheque->header, 'cheque_number'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::activeLabelEx($saleCheque->header, 'Jumlah (Rp)'); ?>
				<?php echo CHtml::activeTextField($saleCheque->header, 'amount', array(
					'onchange' => CHtml::ajax(array(
						'type' => 'POST',
						'dataType' => 'JSON',
						'url' => CController::createUrl('ajaxHtmlAmountData', array('id' => $saleCheque->header->id)),
						'success' => 'function(data) {
								$("#amount").html(data.amount);
						}',
					)),
				));
				?>
				<div id="amount" style="text-align: left; font-size: smaller">
					<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleCheque->header, 'amount'))); ?>
				</div>
				<?php echo CHtml::error($saleCheque->header, 'amount'); ?>
			</div>
		</div>
	</div>

	<hr />

	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
	</div>

<?php echo CHtml::endForm(); ?>

</div><!-- form -->
