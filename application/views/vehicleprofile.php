<?php 
include "include/header.php"; 
include "include/topnavbar.php"; 
?>
<style>
	.tableprint {
		table-layout: fixed;
	}

</style>
<div id="layoutSidenav">
	<div id="layoutSidenav_nav">
		<?php include "include/menubar.php"; ?>
	</div>
	<div id="layoutSidenav_content">
		<main>
			<div class="page-header page-header-light bg-white shadow">
				<div class="container-fluid">
					<div class="page-header-content py-3">
						<div class="row">
							<div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
								<h1 class="page-header-title">
									<div class="page-header-icon"><i class="fas fa-car"></i></div>
									<span>Vehicle Profile</span>
								</h1>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container-fluid mt-2 p-0 p-2">
				<div class="card">
					<form id="search">
						<div class="card-body p-0 p-2">

							<div id="message">
							</div>
							<div class="row">
								<div class="col-3">
									<label class="small font-weight-bold text-dark">
										Vehicle*</label>
									<select class="form-control form-control-sm" name="vehicle" id="vehicle" required>
										<option value="">Select</option>
										<?php foreach ($vehicle->result() as $rowVehicle) { ?>
										<option value="<?php echo $rowVehicle->idtbl_vehicle  ?>">
											<?php echo $rowVehicle->vehicle_reg_no ?></option>
										<?php } ?>
									</select>
								</div>
								<!-- <div class="col-3">
									<label class="small font-weight-bold text-dark"> From Date*</label>
									<input type="date" class="form-control form-control-sm" name="fromdate"
										id="fromdate">
								</div>
								<div class="col-3">
									<label class="small font-weight-bold text-dark"> To Date*</label>
									<input type="date" class="form-control form-control-sm" name="todate" id="todate">
								</div> -->
								<div class="col-2" id="hidesumbit">&nbsp;<br>
									<button type="submit" class="btn btn-info mb-2"><span id="boot-icon"
											class="bi bi-search" style="font-size: 15px;">&nbsp;Search</span></button>
								</div>
							</div>
						</div>
					</form>
					<br>
				</div>
				<br>
				<div class="card">
					<div class="card-body p-0 p-2">
						<div class="row">
							<div class="col-12 col-md-12">
								<div class="text-center">
								<span style="display: inline-block; background-color: #FFD700; border-radius: 50%; padding: 10px;">
									<i style="font-size: 80px; color: #000000;" class="fas fa-car"></i>
								</span>

									<br>
									<h3 id="v_number"></h3>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-6">
								<div class="text-left">
									<br>
									<!-- <h6>Renew Date: &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 2022-08-10</h6>
									<h6>Next Renew Date &nbsp; &nbsp; 2023-08-09</h6> -->
									<!-- <h6>Service Date &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 2022-10-28</h6> -->
								</div>
							</div>
							<div class="col-6">
								<td class="text-right">
									<br>
									<span>
								<button title="Renew Details" class="btn btn-secondary btn-sm btnView mr-1" id="btnView" onclick="loadRenewDetails()">
									<i class="fas fa-file"></i>
								</button>
								<span>Renew Details</span>
							</span>
							&nbsp; &nbsp; &nbsp;
							<span>
								<button title="Regular Service" class="btn btn-success btn-sm mr-1" id="btnserviceView" onclick="ServiceViewBtn()">
									<i class="fas fa-file"></i>
								</button>
								<span>Regular Service</span>
							</span>
							&nbsp; &nbsp; &nbsp;
							<span>
								<button title="Mechanical Service" class="btn btn-primary btn-sm mr-1" id="btnmachanicalserviceView" onclick="MachanicalserviceViewBtn()">
									<i class="fas fa-file"></i>
								</button>
								<span>Mechanical Service</span>
							</span>

							</td>
							</div>
						</div>
						<b><br>
							<div class="row">
								<div class="col-12 col-md-12">
									<div class="table scrollbar" id="style-2">
										<table
											class="table table-bordered table-striped  nowrap display table responsive"
											id="tblvehicleprofile" width="100%">
											<thead style="background-color: #00cfd5;">
												<th style="display:none;">Vehicle ID</th>
												<th style="display:none;">Driver ID</th>
												<!-- <th>#</th> -->
												<th>Reg No</th>
												<th>Route</th>
												<th>Driver</th>
												<th>Mileage</th>
												<th>Next Service Mileage</th>
												<th>Damage caused by the driver</th>
											</thead>
										</table>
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
<!-- renew Modal -->
<div class="modal fade" id="viewapprobedetailsModal" tabindex="-1" role="dialog"
	aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
	<div class="modal-dialog modal-xl modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLongTitle"><b>Renew Details</b></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">

				<div class="container-fluid mt-2 p-0 p-2">
					<div class="card-deck">

						<div class="card">
							<h5 class="p-2"><b>Licence Renew</b></h5>
							<div class="card-body" id="licenceRenewBody">
								<p class="text-muted text-center">No licence renew data</p>
							</div>
						</div>

						<div class="card">
							<h5 class="p-2"><b>Insurance Renew</b></h5>
							<div class="card-body" id="insuranceRenewBody">
								<p class="text-muted text-center">No insurance renew data</p>
							</div>
						</div>

					</div>
				</div>

			</div>
		</div>
	</div>
</div>


<div class="modal fade" id="viewserviceModal">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="serviceModalTitle"><b>Service Details</b></h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <table class="table table-bordered" id="serviceTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Supplier</th>
                            <th>Service Date</th>
                            <th>Service Location</th>
                            <th>Service Items</th>
                        </tr>
                    </thead>
                    <tbody id="serviceTableBody"></tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="modalimageview" data-backdrop="static" data-keyboard="false" tabindex="-1"
	aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header p-2">
				<h5 class="modal-title" id="exampleModalCenterTitle">Damage Details</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="card">
					<form>
	
						<div class="card-body p-0 p-2">
						<div class="row">
							<div class="col-12 col-md-12">
								<div class="table scrollbar" id="style-2">
									<table class="table table-bordered table-striped  nowrap display table responsive"
										id="tblinspectiondata">
										<thead>
											<th>#</th>
											<th>Damage Type</th>
										</thead>
										<tbody id="tbldamageviewbody">

                                        </tbody>

									</table>
								</div>
							</div>
						</div>
						</div>
					</form>
					<br>
				</div>
			</div>
		</div>
	</div>
</div>

<?php include "include/footerscripts.php"; ?>
<?php include "include/footer.php"; ?>

<script>
	var selectedVehicleId = 0;

	function productDelete(ctl) {
		$(ctl).parents("tr").remove();
	}

	$(document).ready(function () {
		var addcheck = '<?php echo $addcheck; ?>';
		var editcheck = '<?php echo $editcheck; ?>';
		var statuscheck = '<?php echo $statuscheck; ?>';
		var deletecheck = '<?php echo $deletecheck; ?>';

		$('#tblvehicleprofile').DataTable({
			"language": {
				"emptyTable": "Please select a vehicle to see the data"
			},
		     "destroy": true,
		     "processing": true,
		     "serverSide": true,
		    dom: "<'row'<'col-sm-5'><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" +
		        "<'row'<'col-sm-5'i><'col-sm-7'p>>",
		    responsive: true,
		    lengthMenu: [
		        [10, 25, 50, -1],
		        [10, 25, 50, 'All'],
		    ],
		    ajax: {
		        url: "<?php echo base_url() ?>scripts/vehicleprofilelist.php",
		        type: "POST",
					data: function (d) {
					d.vehicle   = $('#vehicle').val();
					d.fromdate = $('#fromdate').val();
					d.todate   = $('#todate').val();
					}
		    },
		    "order": [[ 0, "desc" ]],
		    "columns": [
				{
		            "data": "idtbl_vehicle",
					"visible": false,
					"searchable": false
		        },
				{
		            "data": "idtbl_driver",
					"visible": false,
					"searchable": false
		        },
				{
		            "data": "vehicle_reg_no"
		        },

		        {
		            "data": "route"
		        },
		        {
		            "data": "driver_name"
		        },
		        {
		            "data": "mileage"
		        },
		        {
		            "data": "next_service_mileage"
		        },
				{
		            "targets": -1,
		            "className": 'text-right',
		            "data": null,
		            "render": function(data, type, full) {
		                var button='';
		                	button += `
								<button class="btn btn-info btn-sm btnView mr-1"
									data-driver="${full.idtbl_driver}"
									data-vehicle="${full.idtbl_vehicle}">
									<i class="fas fa-eye"></i>
								</button>
							`;
		                return button;
		            }
		        }
		    ],
		    drawCallback: function(settings) {
		        $('[data-toggle="tooltip"]').tooltip();
		    }
		});



	});


function loadVehicleService(serviceType) {

    if (!selectedVehicleId) {
        alert("Please select a vehicle first!");
        return;
    }

    $('#serviceModalTitle').html(
        serviceType == 4 ? '<b>Regular Service Details</b>' : '<b>Mechanical Service Details</b>'
    );

    $('#viewserviceModal').modal('show');
    $('#serviceTableBody').html('');

    $.ajax({
        url: "<?php echo base_url() ?>Vehicleprofile/getVehicleService",
        type: "POST",
        data: {
            vehicle_id: selectedVehicleId,
            service_type: serviceType
        },
        dataType: "json",
        success: function (response) {

            let rows = '';

            if (response.length > 0) {
                $.each(response, function (index, row) {
                    rows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${row.supplier}</td>
                            <td>${row.service_date}</td>
                            <td>${row.service_location}</td>
                            <td>${row.items}</td>
                        </tr>
                    `;
                });
            } else {
                rows = `<tr><td colspan="5" class="text-center">No service records found</td></tr>`;
            }

            $('#serviceTableBody').html(rows);
        }
    });
}



function ServiceViewBtn() {
    loadVehicleService(4); 
}

function MachanicalserviceViewBtn() {
    loadVehicleService(5); 
}


function loadRenewDetails() {

    if (!selectedVehicleId) {
        alert("Please select a vehicle first!");
        return;
    }

    $('#viewapprobedetailsModal').modal('show');

    $('#licenceRenewBody').html('<p class="text-muted text-center">No licence renew data</p>');
    $('#insuranceRenewBody').html('<p class="text-muted text-center">No insurance renew data</p>');

    $.ajax({
        url: "<?php echo base_url(); ?>Vehicleprofile/getRenewDetails",
        type: "POST",
        data: {
            vehicle_id: selectedVehicleId
        },
        dataType: "json",
        success: function (data) {

            let licenceHtml = '';
            let insuranceHtml = '';

            data.forEach(function (row) {

                let block = `
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">
                            Renew Type* : ${row.renew_type}
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">
                            Renew Date* : ${row.renew_date}
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">
                            Next Renew Date* : ${row.next_renew_date}
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-dark">
                            Supplier* : ${row.supplier}
                        </label>
                    </div>
                `;

                if (row.renew_type === 'License') {
                    licenceHtml = block;
                }

                if (row.renew_type === 'Insurance') {
                    insuranceHtml = block;
                }
            });

            if (licenceHtml !== '') {
                $('#licenceRenewBody').html(licenceHtml);
            }

            if (insuranceHtml !== '') {
                $('#insuranceRenewBody').html(insuranceHtml);
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
        }
    });
}

	$('#search').on('submit', function (e) {
			e.preventDefault();
				selectedVehicleId = $('#vehicle').val();
				var selectedVehicleText = $('#vehicle option:selected').text();
 				$('#v_number').text(selectedVehicleText);
			$('#tblvehicleprofile').DataTable().ajax.reload();
	});
	
		$('#tblvehicleprofile').on('click', '.btnView', function () {

			let driverId  = $(this).data('driver');
			let vehicleId = $(this).data('vehicle');

			$('#modalimageview').modal('show');

			loadInspectionDamages(driverId, vehicleId);
		});


	function loadInspectionDamages(driverId, vehicleId) {

		$.ajax({
			url: "<?php echo base_url() ?>Driverprofile/getDriverDamages",
			type: "POST",
			dataType: "json",
			data: {
				driver_id: driverId,
				vehicle_id: vehicleId
			},

			success: function (res) {

				let tbody = '';
				let i = 1;

				if (res.length === 0) {
					tbody = `
						<tr>
							<td colspan="3" class="text-center text-muted">
								No damages found
							</td>
						</tr>
					`;
				} else {
					res.forEach(row => {
						tbody += `
							<tr>
								<td>${i++}</td>
								<td>${row.damage_type}</td>
							</tr>
						`;
					});
				}

				$('#tbldamageviewbody').html(tbody);
			},

			error: function () {
				alert('Failed to load damage details');
			}
		});
	}
	
</script>

<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
