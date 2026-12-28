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
					<form action="<?php echo base_url() ?>Vehicleinspection/Vehicleinspectioninsertupdate" method="post"
						autocomplete="off">
						<div class="card-body p-0 p-2">

							<div id="message">
							</div>
							<div class="row">
                            <div class="col-3">
                                    <label class="small font-weight-bold text-dark"> Date*</label>
                                    <input type="date" class="form-control form-control-sm" name="date" id="date"
                                        required>
                                </div>
								<div class="col-3">
									<label class="small font-weight-bold text-dark">
										Vehicle No*</label>
									<select class="form-control form-control-sm" name="vehicle" id="vehicle" required>
										<option value="">Select</option>
										<?php foreach ($Vehicle->result() as $rowVehicle) { ?>
										<option value="<?php echo $rowVehicle->idtbl_vehicle  ?>">
											<?php echo $rowVehicle->vehicle_reg_no ?></option>
										<?php } ?>
									</select>
								</div>
								<div class="col-3">
									<label class="small font-weight-bold text-dark">
										Driver*</label>
									<select class="form-control form-control-sm" name="driver" id="driver" required>
										<option value="">Select</option>
										<?php foreach ($Driver->result() as $Drivers) { ?>
										<option value="<?php echo $Drivers->idtbl_driver  ?>">
											<?php echo $Drivers->driver_name ?></option>
										<?php } ?>
									</select>
								</div>
								<div class="col-3">
									<label class="small font-weight-bold text-dark"> Description*</label>
									<textarea type="text" class="form-control form-control-sm" name="description"
										id="description"></textarea>
								</div>
							</div>
							<div class="row">
							<div class="col-3">
									<label class="small font-weight-bold text-dark"> Mileage(Km)*</label>
									<input type="number" class="form-control form-control-sm" name="mileage"
										id="mileage">
								</div>
								</div>
							<hr>
							<div class="row">
								<div class="col-3">
									<label class="small font-weight-bold text-dark">
										Damage Type*</label>
									<select class="form-control form-control-sm" name="damage" id="damage">

										<option value="">Select</option>
										<?php foreach ($Damagetype->result() as $Dtypes) { ?>
										<option value="<?php echo $Dtypes->idtbl_damage_type  ?>">
											<?php echo $Dtypes->damage_type ?></option>
										<?php } ?>

									</select>
								</div>
								<div class="col-3">
									<label class="small font-weight-bold text-dark"> Comment*</label>
									<input type="text" class="form-control form-control-sm" name="comment"
										id="comment">
								</div>
                                <div class="col-2">
                                   <br>
                                    <button type="button" name="BtnAdd" id="BtnAdd"
                                        class="btn btn-primary btn-sm px-4" ><i
                                            class="fas fa-plus"></i>&nbsp;Add</button>
                                </div>
							</div>
                            <br>
                            <div class="row">
                                <div class="col-9 col-md-9">
                                    <div class="table scrollbar" id="style-2">
                                        <table class="table table-bordered table-striped  nowrap display" id="tbldamagetype">
                                            <thead>
                                                <th>#</th>
                                                <th>Damage Type</th>
												<th>Comment</th>
                                                <th></th>
                                            </thead>
                                            <tbody id="tbldamagetypebody">

                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th class="text-right" colspan="2">
                                                        <label id="labelnettotal"></label><br></th>

                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

						</div>
						<input type="hidden" name="recordOption" id="recordOption" value="1">
						<input type="hidden" name="recordID" id="recordID" value="">
						<div class="card-body p-0 p-2">
							<div class="row">
								<div class="col-8"></div>
								<div class="col-4" style="text-align: end;">
									<button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4"
										<?php if($addcheck==0){echo 'disabled';} ?>>
										<i class="far fa-save"></i>&nbsp;Save</button>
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
									<div class="text-right mt-3">
										<button type="button" class="btn btn-success btn-sm" id="btnApprove">
											<i class="fas fa-check"></i> Approve
										</button>

										<button type="button" class="btn btn-danger btn-sm" id="btnReject">
											<i class="fas fa-times"></i> Reject
										</button>

									</div>
									<div class="text-right mt-3">
										<span id="approvedLabel" class="badge badge-success p-2 d-none">
											<i class="fas fa-check-circle"></i> Approved
										</span>

										<span id="rejectedLabel" class="badge badge-danger p-2 d-none">
											<i class="fas fa-times-circle"></i> Rejected
										</span>
									</div>
									<input type="hidden" id="approveInspectionId">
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

	 $('#BtnAdd').on('click', function () {

        let damageId   = $('#damage').val();
        let damageText = $('#damage option:selected').text();
        let comment    = $('#comment').val().trim();

        // Validation
        if (damageId === '') {
            alert('Please select a Damage Type');
            return;
        }

        if (comment === '') {
            alert('Please enter a Comment');
            return;
        }

        damageRowCount++;

        let row = `
            <tr>
                <td>${damageRowCount}</td>

                <td>
                    ${damageText}
                    <input type="hidden" name="damage_id[]" value="${damageId}">
                </td>

                <td>
                    ${comment}
                    <input type="hidden" name="damage_comment[]" value="${comment}">
                </td>

                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm btnRemove">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `;

        $('#tbldamagetypebody').append(row);

        // Clear inputs
        $('#damage').val('');
        $('#comment').val('');
    });

    // Remove row
    $('#tbldamagetypebody').on('click', '.btnRemove', function () {
        $(this).closest('tr').remove();
        updateRowNumbers();
    });

    // Re-number rows after delete
    function updateRowNumbers() {
        damageRowCount = 0;
        $('#tbldamagetypebody tr').each(function () {
            damageRowCount++;
            $(this).find('td:first').text(damageRowCount);
        });
    }



	$('#submitBtn').on('click', function (e) {

		if ($('#tbldamagetypebody tr').length === 0) {
			e.preventDefault();
			alert('Please add at least one Damage Type');
			return false;
		}
	});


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
				url: "<?php echo base_url() ?>scripts/vehicleinspectionlist.php",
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
						button += `<button 
							class="btn btn-primary btn-sm btnView mr-1"
							data-id="${full.idtbl_vehicle_inspection}"
							data-approve="${full.approve}">
							<i class="fas fa-eye"></i>
						</button>`;


						if (full['status'] == 1) {
							button += '<a href="<?php echo base_url() ?>Vehicleinspection/Vehicleinspectionstatus/' +
								full['idtbl_vehicle_inspection'] +
								'/2" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 ';
							if (statuscheck != 1) {
								button += 'd-none';
							}
							button += '"><i class="fas fa-check"></i></a>';
						} else {
							button += '<a href="<?php echo base_url() ?>Vehicleinspection/Vehicleinspectionstatus/' +
								full['idtbl_vehicle_inspection'] +
								'/1" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 ';
							if (statuscheck != 1) {
								button += 'd-none';
							}
							button += '"><i class="fas fa-times"></i></a>';
						}
						button += '<a href="<?php echo base_url() ?>Vehicleinspection/Vehicleinspectionstatus/' +
							full['idtbl_vehicle_inspection'] +
							'/3" onclick="return delete_confirm()" target="_self" class="btn btn-danger btn-sm ';
						if (deletecheck != 1) {
							button += 'd-none';
						}
						button += '"><i class="fas fa-trash-alt"></i></a>';

						return button;
					}
				}
			],
			drawCallback: function (settings) {
				$('[data-toggle="tooltip"]').tooltip();
			}
		});

		$('#tblinspectiondata tbody').on('click', '.btnEdit', function () {
			var r = confirm("Are you sure, You want to Edit this ? ");
			if (r == true) {
				var id = $(this).attr('id');
				$.ajax({
					type: "POST",
					data: {
						recordID: id
					},
					url: '<?php echo base_url() ?>Supplier/Supplieredit',
					success: function (result) { //alert(result);
						var obj = JSON.parse(result);
						$('#recordID').val(obj.id);
						$('#name').val(obj.name);
						$('#address').val(obj.address);
						$('#contact').val(obj.contact_no);
						$('#recordOption').val('2');
						$('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');
					}
				});
			}
		});


	});

	function loadApproveButtons(id) {
   	 	$('#approveInspectionId').val(id);
	}

	$('#tblinspectiondata tbody').on('click', '.btnView', function () {

		let inspectionId = $(this).data('id');
		let approveStatus = parseInt($(this).data('approve'));

		// Reset everything
		$('#btnApprove, #btnReject').show();
		$('#approvedLabel, #rejectedLabel').addClass('d-none');

		if (approveStatus === 1) {
			$('#btnApprove, #btnReject').hide();
			$('#approvedLabel').removeClass('d-none');
		}

		if (approveStatus === 2) {
			$('#btnApprove, #btnReject').hide();
			$('#rejectedLabel').removeClass('d-none');
		}

		$('#approveInspectionId').val(inspectionId);

		$('#modalimageview').modal('show');
		loadInspectionDamages(inspectionId);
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

$('#btnApprove').on('click', function () {

    let id = $('#approveInspectionId').val();

    Swal.fire({
        title: 'Approve Inspection?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Approve'
    }).then((result) => {
        if (result.isConfirmed) {
            updateApproveStatus(id, 1);
        }
    });
});

$('#btnReject').on('click', function () {

    let id = $('#approveInspectionId').val();

    Swal.fire({
        title: 'Reject Inspection?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Reject'
    }).then((result) => {
        if (result.isConfirmed) {
            updateApproveStatus(id, 2);
        }
    });
});


function updateApproveStatus(id, status) {

    $.ajax({
        url: "<?php echo base_url() ?>Vehicleinspection/updateApproveStatus",
        type: "POST",
        data: {
            inspection_id: id,
            approve: status
        },
		success: function () {

			Swal.fire('Success!', 'Status Updated', 'success');

			$('#btnApprove, #btnReject').hide();

			if (status === 1) {
				$('#approvedLabel').removeClass('d-none');
			} else {
				$('#rejectedLabel').removeClass('d-none');
			}

			$('#tblinspectiondata').DataTable().ajax.reload(null, false);
		}
    });
}
	
	// add item and other details to the invoice
</script>

<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>