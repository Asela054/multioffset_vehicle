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
									<div class="page-header-icon"><i class="fa fa-cog"></i></div>
									<span>Vehicle Inspection</span>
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
									<table class="table table-bordered table-striped  nowrap display table responsive"
										id="tblinspectiondata">
										<thead>
											<th>#</th>
											<th>Date</th>
											<th>Vehicle No</th>
											<th>Driver</th>
											<td>Mileage</td>
											<th>Description</th>
											<th>Action</th>
										</thead>
										<tbody id="tblinspectiondatabody">

                                        </tbody>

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
				<h5 class="modal-title" id="exampleModalCenterTitle">Inspection Details</h5>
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
											<th>Comment</th>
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
	let damageRowCount = 0;

	function productDelete(ctl) {
		$(ctl).parents("tr").remove();
	}

	$(document).ready(function () {
		var addcheck = '<?php echo $addcheck; ?>';
		var editcheck = '<?php echo $editcheck; ?>';
		var statuscheck = '<?php echo $statuscheck; ?>';
		var deletecheck = '<?php echo $deletecheck; ?>';

		$('#tblinspectiondata').DataTable({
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
					title: 'Supplier Information',
					text: '<i class="fas fa-file-csv mr-2"></i> CSV',
				},
				{
					extend: 'pdf',
					className: 'btn btn-danger btn-sm',
					title: 'Supplier Information',
					text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
				},
				{
					extend: 'print',
					title: 'Supplier Information',
					className: 'btn btn-primary btn-sm',
					text: '<i class="fas fa-print mr-2"></i> Print',
					customize: function (win) {
						$(win.document.body).find('table')
							.addClass('compact')
							.css('font-size', 'inherit');
					},
				},
			],
			ajax: {
				url: "<?php echo base_url() ?>scripts/vehicleinseptionapprovelist.php",
				type: "POST", // you can use GET
				// data: function(d) { }
			},
			"order": [
				[0, "desc"]
			],
			"columns": [{
					"data": "idtbl_vehicle_inspection"
				},
				{
					"data": "inspection_date"
				},
				{
					"data": "vehicle_reg_no"
				},
				{
					"data": "driver_name"
				},
				{
					"data": "mileage"
				},
				{
					"data": "description"
				},
				{
					"targets": -1,
					"className": 'text-right',
					"data": null,
					"render": function (data, type, full) {
						var button = '';
						 button += `<button class="btn btn-primary btn-sm btnView mr-1"
							data-id="${full.idtbl_vehicle_inspection}">
							<i class="fas fa-eye"></i>
						</button>`;

						return button;
					}
				}
			],
			drawCallback: function (settings) {
				$('[data-toggle="tooltip"]').tooltip();
			}
		});

	});



	$('#tblinspectiondata tbody').on('click', '.btnView', function () {

    let inspectionId = $(this).data('id');

    $('#modalimageview').modal('show');

    loadInspectionDamages(inspectionId);
    loadApproveButtons(inspectionId);
	});

	function loadInspectionDamages(id) {

    $.ajax({
        url: "<?php echo base_url() ?>Vehicleinspection/getInspectionDamages",
        type: "POST",
        dataType: "json",
        data: { inspection_id: id },

        success: function (res) {

            let tbody = '';
            let i = 1;

            res.forEach(row => {
                tbody += `
                    <tr>
                        <td>${i++}</td>
                        <td>${row.damage_type}</td>
                        <td>${row.comment}</td>
                    </tr>
                `;
            });

            $('#tbldamageviewbody').html(tbody);
        }
    });
}


</script>

<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>