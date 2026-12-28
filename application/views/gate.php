<?php 
include "include/header.php"; 
include "include/topnavbar.php"; 
?>
<style>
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
									<div class="page-header-icon"><i class="fa-solid fa-dungeon"></i></div>
									<span>Gate</span>
								</h1>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container-fluid mt-2 p-0 p-2">


				<div class="card">

					<div class="card-body p-0 p-2">

						<div class="row">
							<div class="col-12 col-md-12">
								<div class="table scrollbar" id="style-2">
									<table class="table table-bordered table-striped  nowrap display"
										id="tbltransportgatedata">
										<thead>
											<th>#</th>
											<th>Vehicle NO</th>
											<th>Date</th>
											<th>Out Time</th>
											<th>Out Mileage</th>
											<th>In Time</th>
											<th>In Mileage</th>
											<th>Action</th>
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
<!-- Modal View -->
<div class="modal fade" id="modalimageview" data-backdrop="static" data-keyboard="false" tabindex="-1"
	aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header p-2">
				<h5 class="modal-title" id="exampleModalCenterTitle">Gate Details</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="card">
					<form>
	
						<div class="card-body p-0 p-2">
							<div class="row">
								<div class="col-3">
									<label class="small font-weight-bold text-dark">Out Time*</label>
									<input type="time" class="form-control form-control-sm" name="outtime"
										id="outtime" required>
								</div>
								<div class="col-3">
									<label class="small font-weight-bold text-dark"> Out Mileage*</label>
									<input type="text" class="form-control form-control-sm" name="outmileage"
										id="outmileage" required>
								</div>

								<div class="col-3">
									<label class="small font-weight-bold text-dark"> In Time*</label>
									<input type="time" class="form-control form-control-sm" name="intime"
										id="intime" required>
								</div>

								<div class="col-3">
									<label class="small font-weight-bold text-dark"> In Mileage*</label>
									<input type="text" class="form-control form-control-sm" name="inmileage"
										id="inmileage" required>
								</div>
							</div>
							<br>
							<input type="hidden" class="form-control form-control-sm" name="tableId" id="tableId" required
								readonly>
							<div class="row">
								<div class="col-2">
									<button type="button" name="Btnsubmit" id="Btnsubmit" class="btn btn-primary btn-m "
										title="Update Out Time"><i class="far fa-save"></i>&nbsp;Update</button>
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


		$('#tbltransportgatedata').DataTable({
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
					title: 'Gate Pass Information',
					text: '<i class="fas fa-file-csv mr-2"></i> CSV',
				},
				{
					extend: 'pdf',
					className: 'btn btn-danger btn-sm',
					title: 'Gate Pass Information',
					text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
				},
				{
					extend: 'print',
					title: 'Gate Pass Information',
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
				url: "<?php echo base_url() ?>scripts/gatetransportlist.php",
				type: "POST", // you can use GET

			},
			"order": [
				[0, "desc"]
			],
			"columns": [{
					"data": "idtbl_vehicle_pre_planner"
				},
				{
					"data": "vehicle_reg_no"
				},
				{
					"data": "pre_planner_fromdate"
				},
				{
					"data": "out_time",
					"render": function (data) {
						return (data === null || data === '') ? 
							'<span class="badge badge-warning">Not Added</span>' : data;
					}
				},
				{
					"data": "out_mileage",
					"render": function (data) {
						return (data === null || data === '') ? 
							'<span class="badge badge-warning">Not Added</span>' : data;
					}
				},
				{
					"data": "in_time",
					"render": function (data) {
						return (data === null || data === '') ? 
							'<span class="badge badge-warning">Not Added</span>' : data;
					}
				},
				{
					"data": "in_mileage",
					"render": function (data) {
						return (data === null || data === '') ? 
							'<span class="badge badge-warning">Not Added</span>' : data;
					}
				},
				{
					"targets": -1,
					"className": 'text-right',
					"data": null,
					"render": function (data, type, full) {
						var button = '';
						button +=
							'<button title="View Visitor Details" class="btn btn-dark btn-sm btnView mr-1"';
						button += '" id="' + full['idtbl_vehicle_pre_planner'] +
							'"><i class="fas fa-eye"></i></button>'

						return button;
					}
				}
			],
			drawCallback: function (settings) {
				$('[data-toggle="tooltip"]').tooltip();
			}
		});
	});

</script>
<script>
	$(document).ready(function () {

		$('#tbltransportgatedata tbody').on('click', '.btnView', function () {
			var id = $(this).attr('id');
			$('#tableId').val(id);

			$('#modalimageview').modal('show')
			GetVisitorDetailsForView(id)
			ModelDataLoad(id)
		});
	});

	$(document).on("click", "#Btnsubmit", function () {
		var tableId = $('#tableId').val();
		var outtime = $('#outtime').val();
		var intime = $('#intime').val();
		var outmileage = $('#outmileage').val();
		var inmileage = $('#inmileage').val();

		$.ajax({
			type: "POST",
			data: {
				tableId: tableId,
				outtime: outtime,
				intime: intime,
				outmileage: outmileage,
				inmileage: inmileage
			},
			url: '<?php echo base_url() ?>VehicleGate/GateTransportinsertupdate',
			success: function (result) {
				//alert(result);
				console.log(result);
				var objfirst = JSON.parse(result);
				if (objfirst.status == 1) {
					setTimeout(function () {
						location.reload();
					}, 1000);
				}
				action(objfirst.action)
			}
		});
	});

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

</script>

<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
