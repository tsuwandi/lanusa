<div class="form">

<?php echo CHtml::beginForm(); ?>
        
	<div class="container">
		<div class="span-12">
			<div class="row">
				<?php echo CHtml::label('Pemasukan #', ''); ?>
				<span id="code_number">
					<?php echo CHtml::encode($deposit->header->getCodeNumber(DepositHeader::CN_CONSTANT)); ?>
				</span>	
			</div>

			<div class="row">
				<?php echo CHtml::label('Tanggal', ''); ?>
				<?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
						'model'=>$deposit->header,
						'attribute'=>'date',
						// additional javascript options for the date picker plugin
						'options'=>array(
								'dateFormat'=>'yy-mm-dd',
						),
						'htmlOptions'=>array(
								'readonly'=>true,
						),
				)); ?>
				<?php echo CHtml::error($deposit->header, 'date'); ?>
			</div>

			 <div class="row">
				<?php echo CHtml::activeLabelEx($deposit->header, 'account_id'); ?>
				<?php echo CHtml::activeDropDownList($deposit->header, 'account_id', CHtml::listData(Account::model()->findAll("account_category_id = {$depositAccountCategory}"), 'id', 'name'), array('empty' => '-- Pilih Akun --')); ?>
				<?php echo CHtml::error($deposit->header, 'account_id'); ?>
			</div>

			<div class="row">
				<?php echo CHtml::activeLabelEx($deposit->header, 'branch_id'); ?>
				<?php if ($deposit->header->isNewRecord): ?>
					<?php echo CHtml::activeDropDownList($deposit->header, 'branch_id', CHtml::listData(Branch::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Perusahaan --',
						'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => "JSON",
							'url' => CController::createUrl('ajaxJsonCodeNumber', array('id' => $deposit->header->id)),
							'success' => 'function(data) {
								$("#code_number").html(data.codeNumber);
							}',
						)),
					)); ?>
					<?php echo CHtml::error($deposit->header, 'branch_id'); ?>
				<?php else: ?>
					<?php echo CHtml::encode(CHtml::value($deposit->header, 'branch.name')); ?>
				<?php endif;?>
			</div>
		</div>

		<div class="span-12 last">
			<div class="row">
				<?php echo CHtml::label('Catatan', ''); ?>
				<?php echo CHtml::activeTextArea($deposit->header, 'note', array('rows'=>5, 'cols'=>30)); ?>
				<?php echo CHtml::error($deposit->header, 'note'); ?>
			</div>
		</div>
	</div>

	<hr />
        
	<div class="row">
		Cari Nama Akun :
		<?php $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
			'name'=>'Account',
			'sourceUrl'=>CController::createUrl('/completion/account'),
			// additional javascript options for the autocomplete plugin
			'options'=>array(
				'minLength'=>'2',
				'select'=>'js:function(event, ui) {
					$(this).val(ui.item.value);
					ui.item.value = "";
					$.ajax({
						type: "POST",
						url: "'.CController::createUrl('AjaxHtmlAddAccount', array('id'=>$deposit->header->id)).'",
						data: $(this).parents("form").serialize(),
						success: function(html) { $("#detail_div").html(html); },
					});
				}',
			),
		)); ?>
	</div>
     
	<div class="row">
		<?php echo CHtml::error($deposit->header, 'error'); ?>
   </div>
	
	<div id="detail_div">
		<?php $this->renderPartial('_detail', array('deposit'=>$deposit)); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array('name'=>'Submit', 'confirm'=>'Are you sure you want to save?')); ?>
	</div>

<?php echo CHtml::endForm(); ?>

</div><!-- form -->