<style>
    /* CSS to fix the top margin issue */
    body .x_panel {
        margin-top: 20px;
    }
</style>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h3 class="head-title"><i class="fa fa-bar-chart"></i><small> Teacher Termination Reports</small></h3>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="" data-example-id="togglable-tabs">
                    <ul class="nav nav-tabs bordered">
                        <li class="active"><a href="#tab_report" role="tab" data-toggle="tab" aria-expanded="true"><i class="fa fa-list-ol"></i> <?php echo $this->lang->line('report'); ?></a> </li>
                    </ul>
                    <br/>
                    <div class="tab-content">
                        <div class="tab-pane fade in active" id="tab_report">
                            <div class="x_content">
                                <div class="row">
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <?php echo form_open(site_url('teacher/report'), array('name' => 'report_filter', 'id' => 'report_filter', 'class' => 'form-horizontal form-label-left'), ''); ?>
                                        <div class="row">
                                            <div class="col-md-3 col-sm-3 col-xs-12">
                                                <div class="item form-group">
                                                    <label for="termination_reason">Select Reason</label>
                                                    <select class="form-control col-md-7 col-xs-12" name="termination_reason" id="termination_reason">
                                                        <option value="">-- Select Reason --</option>
                                                        <?php if (isset($termination_reasons) && is_array($termination_reasons)) { ?>
                                                            <?php foreach ($termination_reasons as $key => $value) { ?>
                                                                <option value="<?php echo $key; ?>" <?php echo (isset($filter_reason) && $filter_reason == $key) ? 'selected' : ''; ?>><?php echo $value; ?></option>
                                                            <?php } ?>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-3 col-xs-12">
                                                <div class="item form-group">
                                                    <label for="start_date">Start Date</label>
                                                    <input type="text" class="form-control col-md-7 col-xs-12 datepicker" name="start_date" id="start_date" placeholder="Start Date" value="<?php echo isset($start_date) ? $start_date : ''; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-3 col-xs-12">
                                                <div class="item form-group">
                                                    <label for="end_date">End Date</label>
                                                    <input type="text" class="form-control col-md-7 col-xs-12 datepicker" name="end_date" id="end_date" placeholder="End Date" value="<?php echo isset($end_date) ? $end_date : ''; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-3 col-xs-12">
                                                <div class="form-group" style="padding-top: 25px;">
                                                    <button type="submit" class="btn btn-success">Generate Report</button>
                                                </div>
                                            </div>
                                        </div>
                                        <?php echo form_close(); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <hr/>
                                    </div>
                                </div>
                                
                                <?php if (isset($terminations_report) && !empty($terminations_report)) { ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <h4>Report for: <?php echo $filter_reason; ?> (<?php echo $start_date; ?> to <?php echo $end_date; ?>)</h4>
                                        <table id="datatable-responsive" class="table table-striped table-bordered dt-responsive nowrap" cellspacing="0" width="100%">
                                            <thead>
                                                <tr>
                                                    <th>Teacher Name</th>
                                                    <th>From School</th>
                                                    <th>To School</th>
                                                    <th>Reason</th>
                                                    <th>Reason Note</th>
                                                    <th>Leave Period</th>
                                                    <th>Event Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($terminations_report as $termination) { ?>
                                                    <tr>
                                                        <td><?php echo $termination->name; ?></td>
                                                        <td><?php echo $termination->from_school; ?></td>
                                                        <td>
                                                            <?php if ($termination->to_school) { ?>
                                                                <?php echo $termination->to_school; ?>
                                                            <?php } else { ?>
                                                                N/A
                                                            <?php } ?>
                                                        </td>
                                                        <td><?php echo $termination->reason; ?></td>
                                                        <td><?php echo $termination->reason_note; ?></td>
                                                        <td>
                                                            <?php if ($termination->reason === 'Foreign leave') { ?>
                                                                <?php echo date('d-m-Y', strtotime($termination->start_date)); ?> to <?php echo date('d-m-Y', strtotime($termination->end_date)); ?>
                                                            <?php } else { ?>
                                                                N/A
                                                            <?php } ?>
                                                        </td>
                                                        <td><?php echo date('d-m-Y', strtotime($termination->created_at)); ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        // Initialize datepickers
        $('.datepicker').datepicker({
            format: 'dd-mm-yyyy',
            startView: 0, 
            autoclose: true,
            todayHighlight: true
        });

        // Initialize DataTables for the report table
        $('.datatable-responsive').DataTable({
            dom: 'Bfrtip',
            iDisplayLength: 15,
            buttons: [
                'copyHtml5',
                'excelHtml5',
                'csvHtml5',
                'pdfHtml5',
                'pageLength'
            ],
            search: true,
            responsive: true
        });
    });
</script>