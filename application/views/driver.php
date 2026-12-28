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
									<span>Drivers</span>
								</h1>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="container-fluid mt-2 p-0 p-2">
				<div class="card">
					<form action="<?php echo base_url() ?>Driver/Driverinsertupdate" method="post" autocomplete="off">
						<div class="card-body p-0 p-2">

							<div id="message">
							</div>
							<div class="row">

								<div class="col-3">
									<label class="small font-weight-bold text-dark">
										Name*</label>
									<input type="text" class="form-control form-control-sm" name="name" id="name"
										required>
								</div>
								<div class="col-3">
									<label class="small font-weight-bold text-dark"> NIC*</label>
									<input type="text" class="form-control form-control-sm" name="nic" id="nic"
										required>
									<input type="hidden" class="form-control form-control-sm" name="oldnic" id="oldnic"
										required>
								</div>
								<div class="col-3">
									<label class="small font-weight-bold text-dark"> Contact No*</label>
									<input type="text" class="form-control form-control-sm" name="contact" id="contact"
										required>
								</div>

								<div class="col-3">
									<label class="small font-weight-bold text-dark"> Driver Type*</label>
									<select class="form-control form-control-sm" name="driver_type" id="driver_type">
										<option value="">Select Driver Type</option>
										<option value="Company_Driver">Company Driver</option>
										<option value="Temporary_Driver">Temporary Driver</option>
									</select>
								</div>

							</div>
						
						</div>
						<input type="hidden" name="recordOption" id="recordOption" value="1">
						<input type="hidden" name="recordID" id="recordID" value="">
						<div class="card-body p-0 p-2">
							<div class="row">
								<div class="col-9"></div>
								<div class="col-3" style="text-align: end;">
									<button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4"
										<?php if($addcheck==0){echo 'disabled';} ?>>
										<i class="far fa-save"></i>&nbsp;Add</button>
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
										id="datatable">
										<thead>
											<th>#</th>
											<th>Name</th>
											<th>NIC</th>
											<th>Contact NO</th>
											<th>Driver Type</th>
											<th>Action</th>
										</thead>
										<tbody id="datatablebody">
										<td>1</td>
                                            <td>Amal</td>
                                            <td>90125462V</td>
                                            <td>0771245623</td>
											<td>Company Driver</td>
                                            <td class="text-right">
													<button title="Edit" class="btn btn-secondary btn-sm btnView mr-1"
                                                    id="btnView"><i class="fas fa-pen"></i></button>
                                                <button title="Status" class="btn btn-success btn-sm mr-1"><i
                                                        class="fas fa-check"></i></button>
                                                <button title="Delete" class="btn btn-danger btn-sm "><i
                                                        class="fas fa-trash-alt"></i></button>

                                            </td>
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
<!-- Modal -->
<?php include "include/footerscripts.php"; ?>
<?php include "include/footer.php"; ?>

<script>
	$(document).ready(function () {
		var addcheck = '<?php echo $addcheck; ?>';
		var editcheck = '<?php echo $editcheck; ?>';
		var statuscheck = '<?php echo $statuscheck; ?>';
		var deletecheck = '<?php echo $deletecheck; ?>';

		// $('#datatable').DataTable({
		// 	"destroy": true,
		// 	"processing": true,
		// 	"serverSide": true,
		// 	dom: "<'row'<'col-sm-5'B><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" +
		// 		"<'row'<'col-sm-5'i><'col-sm-7'p>>",
		// 	responsive: true,
		// 	lengthMenu: [
		// 		[10, 25, 50, -1],
		// 		[10, 25, 50, 'All'],
		// 	],
		// 	"buttons": [{
		// 			extend: 'csv',
		// 			className: 'btn btn-success btn-sm',
		// 			title: 'Driver Information',
		// 			text: '<i class="fas fa-file-csv mr-2"></i> CSV',
		// 		},
		// 		{
		// 			extend: 'pdf',
		// 			className: 'btn btn-danger btn-sm',
		// 			title: 'Driver Information',
		// 			text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
		// 		},
		// 		{
		// 			extend: 'print',
		// 			title: 'Driver Information',
		// 			className: 'btn btn-primary btn-sm',
		// 			text: '<i class="fas fa-print mr-2"></i> Print',
		// 			customize: function (win) {
		// 				$(win.document.body).find('table')
		// 					.addClass('compact')
		// 					.css('font-size', 'inherit');
		// 			},
		// 		},
		// 		// 'copy', 'csv', 'excel', 'pdf', 'print'
		// 	],
		// 	ajax: {
		// 		url: "<?php echo base_url() ?>scripts/driverlist.php",
		// 		type: "POST", // you can use GET
		// 		// data: function(d) { }
		// 	},
		// 	"order": [
		// 		[0, "desc"]
		// 	],
		// 	"columns": [{
		// 			"data": "idtbl_driver"
		// 		},
		// 		{
		// 			"data": "driver_name"
		// 		},
		// 		{
		// 			"data": "driver_nic"
		// 		},
		// 		{
		// 			"data": "contact"
		// 		},
		// 		{
		// 			"data": "lightvehicle"
		// 		},
		// 		{
		// 			"data": "heavyvehicle"
		// 		},
		// 		{
		// 			"data": "driver_type"
		// 		},
		// 		{
		// 			"targets": -1,
		// 			"className": 'text-right',
		// 			"data": null,
		// 			"render": function (data, type, full) {
		// 				var button = '';
		// 				button += '<button class="btn btn-primary btn-sm btnEdit mr-1 ';
		// 				if (editcheck != 1) {
		// 					button += 'd-none';
		// 				}
		// 				button += '" id="' + full['idtbl_driver'] +
		// 					'"><i class="fas fa-pen"></i></button>';
		// 				if (full['status'] == 1) {
		// 					button += '<a href="<?php echo base_url() ?>Drivers/Driversstatus/' +
		// 						full['idtbl_driver'] +
		// 						'/2" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 ';
		// 					if (statuscheck != 1) {
		// 						button += 'd-none';
		// 					}
		// 					button += '"><i class="fas fa-check"></i></a>';
		// 				} else {
		// 					button += '<a href="<?php echo base_url() ?>Drivers/Driversstatus/' +
		// 						full['idtbl_driver'] +
		// 						'/1" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 ';
		// 					if (statuscheck != 1) {
		// 						button += 'd-none';
		// 					}
		// 					button += '"><i class="fas fa-times"></i></a>';
		// 				}
		// 				button += '<a href="<?php echo base_url() ?>Drivers/Driversstatus/' + full[
		// 						'idtbl_driver'] +
		// 					'/3" onclick="return delete_confirm()" target="_self" class="btn btn-danger btn-sm ';
		// 				if (deletecheck != 1) {
		// 					button += 'd-none';
		// 				}
		// 				button += '"><i class="fas fa-trash-alt"></i></a>';

		// 				return button;
		// 			}
		// 		}
		// 	],
		// 	drawCallback: function (settings) {
		// 		$('[data-toggle="tooltip"]').tooltip();
		// 	}
		// });
$('#datatable').DataTable({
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
            title: 'Driver Information',
            text: '<i class="fas fa-file-csv mr-2"></i> CSV',
        },
        {
            extend: 'pdf',
            className: 'btn btn-danger btn-sm',
            title: 'Driver Information',
            text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
        },
        {
            extend: 'print',
            title: 'Driver Information',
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
        url: "<?php echo base_url() ?>scripts/driverlist.php",
        type: "POST",
    },
    "order": [
        [0, "desc"]
    ],
    "columns": [{
            "data": "idtbl_driver"
        },
        {
            "data": "driver_name"
        },
        {
            "data": "driver_nic"
        },
        {
            "data": "contact"
        },
        {
            "data": "driver_type"
        },
        {
            "targets": -1,
            "className": 'text-right',
            "data": null,
            "render": function (data, type, full) {
                var button = '';
                button += '<button class="btn btn-primary btn-sm btnEdit mr-1 ';
                if (editcheck != 1) {
                    button += 'd-none';
                }
                button += '" id="' + full['idtbl_driver'] +
                    '"><i class="fas fa-pen"></i></button>';
                if (full['status'] == 1) {
                    button += '<a href="<?php echo base_url() ?>Driver/Driverstatus/' +
                        full['idtbl_driver'] +
                        '/2" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 ';
                    if (statuscheck != 1) {
                        button += 'd-none';
                    }
                    button += '"><i class="fas fa-check"></i></a>';
                } else {
                    button += '<a href="<?php echo base_url() ?>Driver/Driverstatus/' +
                        full['idtbl_driver'] +
                        '/1" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 ';
                    if (statuscheck != 1) {
                        button += 'd-none';
                    }
                    button += '"><i class="fas fa-times"></i></a>';
                }
                button += '<a href="<?php echo base_url() ?>Driver/Driverstatus/' + full[
                        'idtbl_driver'] +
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
		$('#datatable tbody').on('click', '.btnEdit', function () {
			var r = confirm("Are you sure, You want to Edit this ? ");
			if (r == true) {

				var id = $(this).attr('id');
				$.ajax({
					type: "POST",
					data: {
						recordID: id
					},
					url: '<?php echo base_url() ?>Driver/Driveredit',
					success: function (result) { //alert(result);
						var obj = JSON.parse(result);
						$('#recordID').val(obj.id);
						$('#name').val(obj.name);
						$('#nic').val(obj.nic);
						$('#oldnic').val(obj.nic);
						$('#contact').val(obj.contact);
						$('#driver_type').val(obj.driver_type);


						var lightvehicle = obj.lightvehicle;
						var heavyvehicle = obj.heavyvehicle;

						if (lightvehicle == "Yes") {
							$('#lightvehicle').prop('checked', true);
						} else {
							$('#lightvehicle').prop('checked', false);
						}

						if (heavyvehicle == "Yes") {
							$('#heavyvehicle').prop('checked', true);
						} else {
							$('#heavyvehicle').prop('checked', false);
						}


						$('#recordOption').val('2');
						$('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');
						$('#epf').prop('required', false);
					}
				});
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
