<h1>Jurnal Penyesuaian</h1>

<div class="form">

    <?php echo CHtml::beginForm(); ?>

    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Jurnal #', ''); ?>
				<span id="code_number">
					<?php echo CHtml::encode($journal->header->getCodeNumber(JournalVoucherHeader::CN_CONSTANT)); ?>
				</span>	
			</div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', ''); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $journal->header,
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
                <?php echo CHtml::error($journal->header, 'date'); ?>
            </div>

			<div class="row">
				<?php echo CHtml::activeLabelEx($journal->header, 'branch_id'); ?>
				<?php if ($journal->header->isNewRecord): ?>
					<?php echo CHtml::activeDropDownList($journal->header, 'branch_id', CHtml::listData(Branch::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Perusahaan --',
						'onchange' => CHtml::ajax(array(
							'type' => 'POST',
							'dataType' => "JSON",
							'url' => CController::createUrl('ajaxJsonCodeNumber', array('id' => $journal->header->id)),
							'success' => 'function(data) {
								$("#code_number").html(data.codeNumber);
							}',
						)),
					)); ?>
					<?php echo CHtml::error($journal->header, 'branch_id'); ?>
				<?php endif;?>
			</div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($journal->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($journal->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        Cari Nama Akun :
        <?php
        $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
            'name' => 'Account',
            'sourceUrl' => CController::createUrl('/completion/account'),
            // additional javascript options for the autocomplete plugin
            'options' => array(
                'minLength' => '2',
                'select' => 'js:function(event, ui) {
					$(this).val(ui.item.value);
					ui.item.value = "";
					$.ajax({
						type: "POST",
						url: "' . CController::createUrl('AjaxHtmlAddAccount', array('id'=>$journal->header->id)) . '",
						data: $(this).parents("form").serialize(),
						success: function(html) { $("#detail_div").html(html); },
					});
				}',
            ),
        ));
        ?>
    </div>
	
	<div class="row">
		<?php echo CHtml::error($journal->header, 'error'); ?>
   </div>
	
    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('journal' => $journal)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->