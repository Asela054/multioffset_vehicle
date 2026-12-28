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
							<span>Vehicle Renew</span>
						</h1>
					</div>
				</div>
			</div>
			
			<div class="container-fluid mt-2 p-0 p-2">
				<div class="card">
					<div class="card-body p-0 p-2">
						<div class="row">
							<div class="col-12">
								<div class="scrollbar pb-3" id="style-2">
									<table class="table table-bordered table-striped table-sm nowrap" id="tblvehicle">
										<thead>
											<tr>
												<th>#</th>
												<th>Vehicle Type</th>
												<th>Vehicle Number</th>
												<!-- <th>Per (km) Charge</th>
												<th>No of Seats</th> -->
												<th>Next Renew Date</th>
												<!-- <th>Ad Hoc</th>
												<th>Emergency</th> -->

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

		$('#tblvehicle').DataTable({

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
					title: 'Vehicle Renew Information',
					text: '<i class="fas fa-file-csv mr-2"></i> CSV',
				},
				{
					extend: 'pdf',
					className: 'btn btn-danger btn-sm',
					title: 'Vehicle Renew Information',
					text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
				},
				{
					extend: 'print',
					title: 'Vehicle Renew Information',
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
				url: "<?php echo base_url() ?>scripts/vehiclelist.php",
				type: "POST", // you can use GET
				// data: function(d) {}
			},
			"order": [
				[0, "desc"]
			],
			"createdRow": function (row, data, dataIndex) {
				var checkdate = data['next_renew_date'];
				if (checkdate !== null) {
					var vals = data['next_renew_date'].split('-');

					var y = vals[0];
					var m = vals[1];
					var d = vals[2];

					var year = parseInt(y)
					var month = m - 1
					var date = parseInt(d)

					currentdate = new Date();
					currentyear = currentdate.getFullYear();
					currentmonth = currentdate.getMonth() + 1;
					currentday = currentdate.getDate();
					// console.log(currentyear,currentmonth,currentday,month,date)
					if (currentmonth >= month && date <= currentday && year == currentyear) {
						$(row).addClass('bg-pink text-white');
					}

				}


			},
			"columns": [

				{
					"data": "idtbl_vehicle"
				},
				{
					"data": "vehicle_type"
				},
				{
					"data": "vehicle_reg_no"
				},
				// {
				// 	"data": "charge"
				// },
				// {
				// 	"data": "numofseat"
				// },
				// {
				// 	"data": "preplanner"
				// },
				// {
				// 	"data": "adhoc"
				// },
				// {
				// 	"data": "emergency"
				// },
				{
					"data": "next_renew_date"

				},
				// {
				//         "targets": -1,
				//         "className": 'text-left',
				//         "data": "next_renew_date ",
				//         "render": function (data, type, full) {
				//             var label = '';

				//             if (full['next_renew_date'] == "") {
				//                 label += '<label >Retail Sale</label>';
				//             } else {
				//                 label += '<label >Whole Sale</label>';
				//             }
				//             return label;
				//         }

				//     },
				{
					"targets": -1,
					"className": 'text-right',
					"data": null,
					"render": function (data, type, full) {
						var button = '';
						button += '<a href="<?php echo base_url() ?>Renewdetails/index/' + full[
							'idtbl_vehicle'] +
							'" target="_self" class="btn btn-secondary btn-sm mr-1"><i class="fas fa-file"></i></a>';

						return button;
					}
				}
			],
			drawCallback: function (settings) {
				$('[data-toggle="tooltip"]').tooltip();
			}
		});
		$('#tblvehicle tbody').on('click', '.btnEdit', function () {
			var r = confirm("Are you sure, You want to Edit this ? ");
			if (r == true) {
				var id = $(this).attr('id');
				$.ajax({
					type: "POST",
					data: {
						recordID: id
					},
					url: '<?php echo base_url() ?>Vehicle/Vehicleedit',
					success: function (result) { //alert(result);
						var obj = JSON.parse(result);
						$('#recordID').val(obj.id);
						$('#vehicleregno').val(obj.vehicleregno);
						$('#vehicletype').val(obj.vehicletype);
						$('#charge').val(obj.charge);
						$('#numofseat').val(obj.numofseat);

						var preplanner=obj.preplanner;
						var adhoc=obj.adhoc;
						var emergency=obj.emergency;

						if(preplanner=="Yes"){
                            $('#preplanner').prop('checked', true);
                        }
                        else{
                            $('#preplanner').prop('checked', false);
                        }

                        if(adhoc=="Yes"){
                            $('#adhoc').prop('checked', true);
                        }
                        else{
                            $('#adhoc').prop('checked', false);
                        }
						if(emergency=="Yes"){
                            $('#emergency').prop('checked', true);
                        }
                        else{
                            $('#emergency').prop('checked', false);
                        }


						$('#recordOption').val('2');
						$('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');
					}
				});
			}
		});
	});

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
<?php include "include/footer.php"; ?>
