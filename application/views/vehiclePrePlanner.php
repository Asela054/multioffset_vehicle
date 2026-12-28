<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>
<div id="layoutSidenav">
	<div id="layoutSidenav_nav">
		<?php include "include/menubar.php"; ?>
	</div>
	<div id="layoutSidenav_content">
		<main>
			<div class="page-header page-header-light bg-white shadow">
				<div class="container-fluid">
					<div class="page-header-content py-3">
						<h1 class="page-header-title">
							<div class="page-header-icon"><i class="fas fa-car"></i></div>
							<span>Vehicle Pre Planner</span>
						</h1>
					</div>
				</div>
			</div>
			<div class="container-fluid mt-2 p-0 p-2">
				<div class="card">
					<div class="card-body p-0 p-2">
						<form action="<?php echo base_url() ?>VehiclePrePlanner/VehiclePrePlannerinsertupdate"
							method="post" autocomplete="off">
							<div class="row">
								<div class=" col-3 form-group">
									<label class="small font-weight-bold text-dark">Vehicle No*</label>
									<select class="form-control form-control-sm" name="vehiclenumber" id="vehiclenumber"
										required>
										<option value="">Select</option>
										<?php foreach ($Vehicle->result() as $rowVehicle) { ?>
										<option value="<?php echo $rowVehicle->idtbl_vehicle  ?>">
											<?php echo $rowVehicle->vehicle_reg_no ?></option>
										<?php } ?>
									</select>
								</div>
								<div class=" col-3 form-group">
									<label class="small font-weight-bold text-dark">Driver*</label>
									<select class="form-control form-control-sm" name="driver_name" id="driver_name"
										required>
										<option value="">Select</option>
										<?php foreach ($Driver->result() as $drivers) { ?>
										<option value="<?php echo $drivers->idtbl_driver  ?>">
											<?php echo $drivers->driver_name ?></option>
										<?php } ?>

									</select>
								</div>

								<div class=" col-3 form-group">
									<label class="small font-weight-bold text-dark">Route*</label>
									<select class="form-control form-control-sm" name="routename" id="routename"
										onchange="getrouteinfo();" required>
										<option value="">Select</option>
										<?php foreach ($Route->result() as $rowroute) { ?>
										<option value="<?php echo $rowroute->idtbl_routes  ?>">
											<?php echo $rowroute->route_name ?></option>
										<?php } ?>
									</select>
								</div>
								<div class="col-3">
									<div class="form-group mb-1">
										<label class="small font-weight-bold text-dark">From Date *</label>
										<input id="pre_planner_startdate" type="date" name="pre_planner_startdate"
											class="form-control form-control-sm" value="<?php echo date("Y-m-d"); ?>"
											required>
									</div>
								</div>

							</div>

							<div class="row">
								
								<div class="col-3">
									<div class="form-group mb-1">
										<label class="small font-weight-bold text-dark">To Date *</label>
										<input id="pre_planner_enddate" type="date" name="pre_planner_enddate"
											class="form-control form-control-sm" value="<?php echo date("Y-m-d"); ?>"
											required>
									</div>
								</div>
								<div class="col-3">
									<div class="form-group mb-1">
										<label class="small font-weight-bold text-dark">From *</label>
										<input id="preplanner_from" type="text" name="preplanner_from"
											class="form-control form-control-sm" readonly required>
									</div>
								</div>
								<div class="col-3">
									<div class="form-group mb-1">
										<label class="small font-weight-bold text-dark">To *</label>
										<input id="preplanner_to" type="text" name="preplanner_to"
											class="form-control form-control-sm" readonly required>
									</div>
								</div>
							</div>


							<div class="col-12">
								<div class="form-group mt-2 text-right" style="padding-top: 25px;">
									<button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4"
										<?php if($addcheck==0){echo 'disabled';} ?>><i
											class="far fa-save"></i>&nbsp;Add</button>
								</div>
							</div>
							<input type="hidden" name="recordOption" id="recordOption" value="1">
							<input type="hidden" name="recordID" id="recordID" value="">
						</form>

					</div>
				</div>
				<br>
				<div class="container-fluid mt-2 p-0 p-2">
					<div class="card">
						<div class="card-body p-0 p-2">
							<div class="row">
								<div class="col-12">
									<div class="scrollbar pb-3" id="style-2">
										<table class="table table-bordered table-striped table-sm nowrap"
											id="tblvehiclepreplanner">
											<thead>
												<tr>
													<th>#</th>
													<!-- <th>Factory</th> -->
													<th>Vehicle No</th>
													<!-- <th>Driver</th> -->
													<th>Route</th>
													<th>From Date</th>
													<th>To Date</th>
													<th>To</th>
													<th>From</th>
													<!-- <th>Status</th> -->
													<!-- <th>Status</th> -->
													<th class="text-right">Actions</th>
												</tr>
											</thead>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
		<?php include "include/footerbar.php"; ?>
	</div>
</div>

<?php include "include/footerscripts.php"; ?>
<script>
	$(document).ready(function () {
		var addcheck = '<?php echo $addcheck; ?>';
		var editcheck = '<?php echo $editcheck; ?>';
		var statuscheck = '<?php echo $statuscheck; ?>';
		var deletecheck = '<?php echo $deletecheck; ?>';

		$('#tblvehiclepreplanner').DataTable({
			"destroy": true,
			"processing": true,
			"serverSide": true,
			dom: "<'row'<'col-sm-5'B><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" +
				"<'row'<'col-sm-5'i><'col-sm-7'p>>",
			responsive: true,
			lengthMenu: [
				[10, 25, 50, -1],
				[10, 25, 50, 'All'],
			],
			"buttons": [{
					extend: 'csv',
					className: 'btn btn-success btn-sm',
					title: 'Vehicle Pre Planner Information',
					text: '<i class="fas fa-file-csv mr-2"></i> CSV',
				},
				{
					extend: 'pdf',
					className: 'btn btn-danger btn-sm',
					title: 'Vehicle Pre Planner Information',
					text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
				},
				{
					extend: 'print',
					title: 'Vehicle Pre Planner Information',
					className: 'btn btn-primary btn-sm',
					text: '<i class="fas fa-print mr-2"></i> Print',
					customize: function (win) {
						$(win.document.body).find('table')
							.addClass('compact')
							.css('font-size', 'inherit');
					},
				},
				// 'copy', 'csv', 'excel', 'pdf', 'print'
			],

			ajax: {
                url: "<?php echo base_url() ?>scripts/vehiclepreplannerlist.php",
                type: "POST", // you can use GET
                // data: function(d) { }
            },
            "order": [[ 0, "desc" ]],
            "columns": [
                {
                    "data": "idtbl_vehicle_pre_planner"
                },
                {
                    "data": "vehicle_reg_no"
                },
				{
                    "data": "route_name"
                },
				{
                    "data": "pre_planner_fromdate"
                },
				{
                    "data": "pre_planner_todate"
                },
				{
				"data": "route_from"
				},
				{
				"data": "route_to"
				},
                {
                    "targets": -1,
                    "className": 'text-right',
                    "data": null,
                    "render": function(data, type, full) {
                        var button='';
                        button+='<button class="btn btn-primary btn-sm btnEdit mr-1 ';if(editcheck!=1){button+='d-none';}button+='" id="'+full['idtbl_vehicle_pre_planner']+'"><i class="fas fa-pen"></i></button>';
                        if(full['status']==1){
                            button+='<a href="<?php echo base_url() ?>VehiclePrePlanner/VehiclePrePlannerstatus/'+full['idtbl_vehicle_pre_planner']+'/2" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 ';if(statuscheck!=1){button+='d-none';}button+='"><i class="fas fa-check"></i></a>';
                        }else{
                            button+='<a href="<?php echo base_url() ?>VehiclePrePlanner/VehiclePrePlannerstatus/'+full['idtbl_vehicle_pre_planner']+'/1" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 ';if(statuscheck!=1){button+='d-none';}button+='"><i class="fas fa-times"></i></a>';
                        }
                        button+='<a href="<?php echo base_url() ?>VehiclePrePlanner/VehiclePrePlannerstatus/'+full['idtbl_vehicle_pre_planner']+'/3" onclick="return delete_confirm()" target="_self" class="btn btn-danger btn-sm ';if(deletecheck!=1){button+='d-none';}button+='"><i class="fas fa-trash-alt"></i></a>';
                        
                        return button;
                    }
                }
            ],


			drawCallback: function (settings) {
				$('[data-toggle="tooltip"]').tooltip();
			}
		});



		$('#tblvehiclepreplanner tbody').on('click', '.btnEdit', function () {
			var r = confirm("Are you sure, You want to Edit this ? ");
			if (r == true) {

				var id = $(this).attr('id');
				$.ajax({
					type: "POST",
					data: {
						recordID: id
					},
					url: '<?php echo base_url() ?>VehiclePrePlanner/VehiclePrePlanneredit',
					success: function (result) { //alert(result);
						var obj = JSON.parse(result);
						$('#recordID').val(obj.id);
						$('#routename').val(obj.routename);
						$('#driver_name').val(obj.driver_name);
						$('#vehiclenumber').val(obj.vehicle_number);
						$('#pre_planner_startdate').val(obj.pre_planner_startdate);
						$('#pre_planner_enddate').val(obj.pre_planner_enddate);
						$('#preplanner_from').val(obj.preplanner_from);
						$('#preplanner_to').val(obj.preplanner_to);
						$('#recordOption').val('2');
						$('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');
					}
				});
			}
		});

	});

</script>
<script>
	function getrouteinfo() {
		var routename = $("#routename").val();
		if (!routename == "") {
			$.ajax({
				type: "POST",
				data: {
					recordID: routename
				},
				url: '<?php echo base_url() ?>VehiclePrePlanner/routefromto',
				success: function (result) { //alert(result);
					var obj = JSON.parse(result);
					$('#preplanner_from').val(obj.preplanner_from);
					$('#preplanner_to').val(obj.preplanner_to);

				}
			});
		}

	}

</script>
<script>
	function deactive_confirm() {
		return confirm("Are you sure you want to deactive this?");
	}

	function active_confirm() {
		return confirm("Are you sure you want to active this?");
	}

	function delete_confirm() {
		return confirm("Are you sure you want to remove this?");
	}

	function return_confirm() {
		return confirm("Are you sure you want to return vehicle?");
	}

</script>

<?php include "include/footer.php"; ?>
