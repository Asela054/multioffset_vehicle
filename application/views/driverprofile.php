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
									<div class="page-header-icon"><i class="fa-solid fa-users"></i></div>
									<span>Driver Profile</span>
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
										Driver*</label>
									<select class="form-control form-control-sm" name="driver" id="driver" required>
										<option value="">Select</option>
										<?php foreach ($driver->result() as $drivers) { ?>
										<option value="<?php echo $drivers->idtbl_driver  ?>">
											<?php echo $drivers->driver_name ?></option>
										<?php } ?>
									</select>
								</div>
								<div class="col-3">
									<label class="small font-weight-bold text-dark"> From Date*</label>
									<input type="date" class="form-control form-control-sm" name="fromdate"
										id="fromdate" >
								</div>
								<div class="col-3">
									<label class="small font-weight-bold text-dark"> To Date*</label>
									<input type="date" class="form-control form-control-sm" name="todate" id="todate">
								</div>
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
                                <i style="font-size: 70px;" class="fa-solid fa-circle-user"></i>
									<h3 id="driver_name"></h3>
								</div>
							</div>
						</div>
                        <b><br>
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <div class="table scrollbar" id="style-2">
                                    <table class="table table-bordered table-striped  nowrap display table responsive"
                                        id="tbldriverprofile" width="100%">
                                        <thead style="background-color: #00cfd5;">
                                            <th>#</th>
											<th>Driver Name</th>
											<th>Contact Number</th>
                                            <th>Date</th>
                                            <th>Vehicle</th>
                                            <th>Route</th>
											<th style="display:none;">Vehicle ID</th>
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
	function productDelete(ctl) {
		$(ctl).parents("tr").remove();
	}

	$(document).ready(function () {
		var addcheck = '<?php echo $addcheck; ?>';
		var editcheck = '<?php echo $editcheck; ?>';
		var statuscheck = '<?php echo $statuscheck; ?>';
		var deletecheck = '<?php echo $deletecheck; ?>';

		$('#tbldriverprofile').DataTable({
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
		        url: "<?php echo base_url() ?>scripts/driverprofilelist.php",
				 	type: "POST",
					data: function (d) {
					d.driver   = $('#driver').val();
					d.fromdate = $('#fromdate').val();
					d.todate   = $('#todate').val();
				}
		    },
		    "order": [[ 0, "desc" ]],
		    "columns": [
		        {
		            "data": "idtbl_driver"
		        },
				{
		            "data": "driver_name"
		        },
				{
		            "data": "contact"
		        },
				{
		            "data": "date"
		        },
		        {
		            "data": "vehicle_reg_no"
		        },

		        {
		            "data": "route"
		        },
				{
		            "data": "idtbl_vehicle",
					"visible": false,
					"searchable": false
		        },
		        {
		            "targets": -1,
		            "className": 'text-right',
		            "data": null,
		            "render": function(data, type, full) {
						var button = '';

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

		$('#search').on('submit', function (e) {
			e.preventDefault();

				selectedDriver = $('#driver').val();
				var selectedDriverText = $('#driver option:selected').text();
 				$('#driver_name').text(selectedDriverText);

			$('#tbldriverprofile').DataTable().ajax.reload();
		});

	});

		$('#tbldriverprofile').on('click', '.btnView', function () {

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
