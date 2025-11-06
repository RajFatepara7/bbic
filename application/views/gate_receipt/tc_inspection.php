<form>
    <div class="col-md-12">
        <div class="error generalError"></div>
        <div class="row">
            <input type="hidden" name="mir_trans_id" id="mir_trans_id" value="<?=(!empty($mir_trans_id))?$mir_trans_id:""; ?>" />
            <table class="table">
                <tr>
                    <th>Macro Structure(Steel Homogenity)</th>
                    <td>: <?=(!empty($dataRow->macro_structure))?$dataRow->macro_structure:""; ?></td>
                    <th>Micro Structure </th>
                    <td>: <?=(!empty($dataRow->micro_structure))?$dataRow->micro_structure:""; ?></td>
                    <th>Grain Size </th>
                    <td>: <?=(!empty($dataRow->grain_size))?$dataRow->grain_size:""; ?></td>
                </tr>
                <tr>
                    <th>Step Down Test </th>
                    <td>: <?=(!empty($dataRow->step_down_test))?$dataRow->step_down_test:""; ?></td>
                    <th>MPI (After Forging and HT) </th>
                    <td>: <?=(!empty($dataRow->mpi))?$dataRow->mpi:""; ?>"</td>
                    <th>Ultrasonic Test(Steel mill) </th>
                    <td>: <?=(!empty($dataRow->ultrasonic_test))?$dataRow->ultrasonic_test:""; ?>
                </tr>
                <tr>
                    <th>Remark </th>
                    <td colspan="5">: <?=(!empty($dataRow->remark))?$dataRow->remark:""; ?></td>
                </tr>
            </table>

            <hr style="width:100%"><div class="col-md-12"><h6>Chemical Composition :</h6></div>
            <div class="col-md-12 form-group">
                <table class="table table-bordered">
                    <thead class="thead-info">
                        <tr class="text-center">
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 1):
                                        echo '<th>'.$row->param_name.'</th>';
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 1):
                            ?>
                                <td>
                                    <div class="input-group">
                                        <input type="hidden" name="id[]" value="<?=(!empty($row->id))?$row->id:""; ?>" />
                                        <input type="hidden" name="grade_id[]" value="<?=(!empty($row->grade_id))?$row->grade_id:""; ?>" />
                                        <input type="hidden" name="spec_type[]" value="<?=(!empty($row->spec_type))?$row->spec_type:""; ?>" />
                                        <input type="hidden" name="param_name[]" value="<?=(!empty($row->param_name))?$row->param_name:""; ?>" />
                                        <input type="hidden" name="sub_param[]" value="<?=(!empty($row->sub_param))?$row->sub_param:""; ?>" />
                                        <input type="text" name="min_value[]" class="form-control floatOnly" value="<?=(!empty($row->min_value))?$row->min_value:""; ?>" placeholder="Min" />
                                        <input type="text" name="max_value[]" class="form-control floatOnly" value="<?=(!empty($row->max_value))?$row->max_value:""; ?>" placeholder="Max" />
                                    </div>
                                </td>
                            <?php
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </tbody>
                </table>
            </div>

            <hr style="width:100%"><div class="col-md-12"><h5>Mechanical Properties :</h5></div>
            <div class="col-md-12 form-group">
                <table class="table table-bordered">
                    <thead class="thead-info">
                        <tr class="text-center">
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 2):
                                        echo '<th>'.$row->param_name.'</th>';
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 2):
                            ?>
                                <td>
                                    <div class="input-group">
                                        <input type="hidden" name="id[]" value="<?=(!empty($row->id))?$row->id:""; ?>" />
                                        <input type="hidden" name="grade_id[]" value="<?=(!empty($row->grade_id))?$row->grade_id:""; ?>" />
                                        <input type="hidden" name="spec_type[]" value="<?=(!empty($row->spec_type))?$row->spec_type:""; ?>" />
                                        <input type="hidden" name="param_name[]" value="<?=(!empty($row->param_name))?$row->param_name:""; ?>" />
                                        <input type="hidden" name="sub_param[]" value="<?=(!empty($row->sub_param))?$row->sub_param:""; ?>" />
                                        <input type="text" name="min_value[]" class="form-control floatOnly" value="<?=(!empty($row->min_value))?$row->min_value:""; ?>" placeholder="Min" />
                                        <input type="text" name="max_value[]" class="form-control floatOnly" value="<?=(!empty($row->max_value))?$row->max_value:""; ?>" placeholder="Max" />
                                    </div>
                                </td>
                            <?php
                                    endif;
                                endforeach;
                            ?>

                           
                        </tr>
                    </tbody>
                </table>
            </div>

            <hr style="width:100%"><div class="col-md-12"><h5>Jominy Hardenability(In HRC) :</h5></div>
            <div class="col-md-12 form-group">
                <table class="table table-bordered">
                    <thead class="thead-info">
                        <tr class="text-center">
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 3):
                                        echo '<th>'.$row->param_name.'</th>';
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 3):
                            ?>
                                <td>
                                    <div class="input-group">
                                        <input type="hidden" name="id[]" value="<?=(!empty($row->id))?$row->id:""; ?>" />
                                        <input type="hidden" name="grade_id[]" value="<?=(!empty($row->grade_id))?$row->grade_id:""; ?>" />
                                        <input type="hidden" name="spec_type[]" value="<?=(!empty($row->spec_type))?$row->spec_type:""; ?>" />
                                        <input type="hidden" name="param_name[]" value="<?=(!empty($row->param_name))?$row->param_name:""; ?>" />
                                        <input type="hidden" name="sub_param[]" value="<?=(!empty($row->sub_param))?$row->sub_param:""; ?>" />
                                        <input type="text" name="min_value[]" class="form-control floatOnly" value="<?=(!empty($row->min_value))?$row->min_value:""; ?>" placeholder="Min" />
                                        <input type="text" name="max_value[]" class="form-control floatOnly" value="<?=(!empty($row->max_value))?$row->max_value:""; ?>" placeholder="Max" />
                                    </div>
                                </td>
                            <?php
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </tbody>
                </table>
            </div>

            <hr style="width:100%"><div class="col-md-12"><h5>Inlcusion rating (Non-Metallic inclusion) :</h5></div>
            <div class="col-md-12 form-group">
                <table class="table table-bordered">
                    <thead class="thead-info">
                        <tr class="text-center">
                            <?php if(!empty($specificationData)){ ?>
                            <th colspan="2">A (Sulphides)</th>
                            <th colspan="2">B (Aluminates)</th>
                            <th colspan="2">C (Silicates)</th>
                            <th colspan="2">D (Globular Oxides)</th>
                            <?php } ?>
                        <tr>
                        <tr class="text-center">
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 4):
                                        echo '<th>'.$row->sub_param.'</th>';
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 4):
                            ?>
                                <td>
                                    <div class="input-group">
                                        <input type="hidden" name="id[]" value="<?=(!empty($row->id))?$row->id:""; ?>" />
                                        <input type="hidden" name="grade_id[]" value="<?=(!empty($row->grade_id))?$row->grade_id:""; ?>" />
                                        <input type="hidden" name="spec_type[]" value="<?=(!empty($row->spec_type))?$row->spec_type:""; ?>" />
                                        <input type="hidden" name="param_name[]" value="<?=(!empty($row->param_name))?$row->param_name:""; ?>" />
                                        <input type="hidden" name="sub_param[]" value="<?=(!empty($row->sub_param))?$row->sub_param:""; ?>" />
                                        <input type="text" name="min_value[]" class="form-control floatOnly" value="<?=(!empty($row->min_value))?$row->min_value:""; ?>" placeholder="Min" />
                                        <input type="text" name="max_value[]" class="form-control floatOnly" value="<?=(!empty($row->max_value))?$row->max_value:""; ?>" placeholder="Max" />
                                    </div>
                                </td>
                            <?php
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </tbody>
                </table>
            </div>

            <hr style="width:100%"><div class="col-md-12"><h5>Gas level(PPM) :</h5></div>
            <div class="col-md-12 form-group">
                <table class="table table-bordered">
                    <thead class="thead-info">
                        <tr class="text-center">
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 5):
                                        echo '<th>'.$row->param_name.'</th>';
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 5):
                            ?>
                                <td>
                                    <div class="input-group">
                                        <input type="hidden" name="id[]" value="<?=(!empty($row->id))?$row->id:""; ?>" />
                                        <input type="hidden" name="grade_id[]" value="<?=(!empty($row->grade_id))?$row->grade_id:""; ?>" />
                                        <input type="hidden" name="spec_type[]" value="<?=(!empty($row->spec_type))?$row->spec_type:""; ?>" />
                                        <input type="hidden" name="param_name[]" value="<?=(!empty($row->param_name))?$row->param_name:""; ?>" />
                                        <input type="hidden" name="sub_param[]" value="<?=(!empty($row->sub_param))?$row->sub_param:""; ?>" />
                                        <input type="text" name="min_value[]" class="form-control floatOnly" value="<?=(!empty($row->min_value))?$row->min_value:""; ?>" placeholder="Min" />
                                        <input type="text" name="max_value[]" class="form-control floatOnly" value="<?=(!empty($row->max_value))?$row->max_value:""; ?>" placeholder="Max" />
                                    </div>
                                </td>
                            <?php
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="col-md-6 form-group">
                <table class="table table-bordered">
                    <thead class="thead-info">
                        <tr class="text-center">
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 6):
                                        echo '<th>'.$row->param_name.'</th>';
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 6):
                            ?>
                                <td>
                                    <div class="input-group">
                                        <input type="hidden" name="id[]" value="<?=(!empty($row->id))?$row->id:""; ?>" />
                                        <input type="hidden" name="grade_id[]" value="<?=(!empty($row->grade_id))?$row->grade_id:""; ?>" />
                                        <input type="hidden" name="spec_type[]" value="<?=(!empty($row->spec_type))?$row->spec_type:""; ?>" />
                                        <input type="hidden" name="param_name[]" value="<?=(!empty($row->param_name))?$row->param_name:""; ?>" />
                                        <input type="hidden" name="sub_param[]" value="<?=(!empty($row->sub_param))?$row->sub_param:""; ?>" />
                                        <input type="text" name="min_value[]" class="form-control floatOnly" value="<?=(!empty($row->min_value))?$row->min_value:""; ?>" placeholder="Min" />
                                        <input type="text" name="max_value[]" class="form-control floatOnly" value="<?=(!empty($row->max_value))?$row->max_value:""; ?>" placeholder="Max" />
                                    </div>
                                </td>
                            <?php
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6 form-group">
                <table class="table table-bordered">
                    <thead class="thead-info">
                        <tr class="text-center">
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 7):
                                        echo '<th>'.$row->param_name.'</th>';
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                                foreach($specificationData as $row):
                                    if($row->spec_type == 7):
                            ?>
                                <td>
                                    <div class="input-group">
                                        <input type="hidden" name="id[]" value="<?=(!empty($row->id))?$row->id:""; ?>" />
                                        <input type="hidden" name="grade_id[]" value="<?=(!empty($row->grade_id))?$row->grade_id:""; ?>" />
                                        <input type="hidden" name="spec_type[]" value="<?=(!empty($row->spec_type))?$row->spec_type:""; ?>" />
                                        <input type="hidden" name="param_name[]" value="<?=(!empty($row->param_name))?$row->param_name:""; ?>" />
                                        <input type="hidden" name="sub_param[]" value="<?=(!empty($row->sub_param))?$row->sub_param:""; ?>" />
                                        <input type="text" name="min_value[]" class="form-control floatOnly" value="<?=(!empty($row->min_value))?$row->min_value:""; ?>" placeholder="Min" />
                                        <input type="text" name="max_value[]" class="form-control floatOnly" value="<?=(!empty($row->max_value))?$row->max_value:""; ?>" placeholder="Max" />
                                    </div>
                                </td>
                            <?php
                                    endif;
                                endforeach;
                            ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</form>
