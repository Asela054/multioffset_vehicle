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
                            <span>Maintain & Repair</span>
                        </h1>
                    </div>
                </div>
            </div>
            
            <!-- Flash message display -->
            <?php if($this->session->flashdata('status_message')): ?>
                <div class="container-fluid mt-2">
                    <div class="alert alert-<?php echo $this->session->flashdata('status_type') ?: 'info'; ?> alert-dismissible fade show" role="alert">
                        <?php echo $this->session->flashdata('status_message'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card">
                    <div class="card-body p-0 p-2">

                        <form id="addserviceform" action="<?php echo base_url() ?>VehicleService/serviceinsertupdate"
                            method="post" autocomplete="off">
                            <!-- Hidden fields for record management -->
                            <input type="hidden" name="recordID" id="recordID" value="">
                            <input type="hidden" name="recordOption" id="recordOption" value="1">
                            
                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Service Type*</label>
                                        <select class="form-control form-control-sm" name="servicetype" id="servicetype" required>
                                            <option value="">Select</option>
                                            <?php foreach($ServiceType as $type): ?>
                                            <option value="<?php echo $type->idtbl_vehicle_service_type; ?>">
                                                <?php echo $type->service_type; ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Supplier*</label>
                                        <select class="form-control form-control-sm" name="supplier" id="supplier" required>
                                            <option value="">Select</option>
                                            <?php foreach($Supplier as $sup): ?>
                                            <option value="<?php echo $sup->idtbl_supplier; ?>">
                                                <?php echo $sup->name; ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Vehicle Reg NO*</label>
                                        <select class="form-control form-control-sm" name="vehicleregno"
                                            id="vehicleregno" onchange="getmileage();" required>
                                            <option value="">Select</option>
                                            <?php foreach($VehicleRegNo as $vehicle): ?>
                                            <option value="<?php echo $vehicle->idtbl_vehicle; ?>" data-mileage="<?php echo $vehicle->mileage; ?>">
                                                <?php echo $vehicle->vehicle_reg_no; ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Service Date*</label>
                                        <input type="date" class="form-control form-control-sm" name="servicedate"
                                            id="servicedate" value="<?php echo date("Y-m-d"); ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Service Location*</label>
                                        <input type="text" class="form-control form-control-sm" name="servicelocation"
                                            id="servicelocation" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Description*</label>
                                        <textarea id="discription" name="discription" rows="1"
                                            class="form-control form-control-sm" required></textarea>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Amount*</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm"
                                            name="amount" id="amount" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Current Mileage*</label>
                                        <input type="text" class="form-control form-control-sm"
                                            name="currentmileage" id="currentmileage" required readonly>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold"> Add Mileage (Km)*</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm"
                                            name="mileage" id="mileage" value="0" onkeyup="calculation();" required>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold">Next Service Mileage (Km)*</label>
                                        <input type="text" class="form-control form-control-sm"
                                            name="nextservicemileage" id="nextservicemileage" value="0" readonly>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row" style="background-color:#f1f0f0">
                                <div class="col-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Service Item*</label>
                                        <select class="form-control form-control-sm" name="serviceitem" id="serviceitem" required>
                                            <option value="">Select</option>
                                            <?php foreach($ServiceItem as $item): ?>
                                            <option value="<?php echo $item->idtbl_item; ?>">
                                                <?php echo $item->item_name; ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="hidden" name="itemid" class="form-control form-control-sm" id="itemid">
                                        <input type="hidden" name="service_type" class="form-control form-control-sm" id="service_type">
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group mb-1">
                                        <label class="small font-weight-bold ">QTY*</label>
                                        <input type="number" step="any" name="qty" class="form-control form-control-sm"
                                            id="qty" required>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="form-group mt-4">
                                        &nbsp; <button type="button" name="BtnAdd" id="BtnAdd"
                                            class="btn btn-primary btn-m "><i class="fas fa-plus"></i>&nbsp;Add Item</button>
                                        <input type="submit" class="d-none" id="hidebtnaddlist">
                                    </div>
                                </div>

                                <div class="form-group mt-4">
                                    <input type="hidden" name="invoiceid" class="form-control form-control-sm" id="invoiceid">
                                    <input type="hidden" name="invoicedeiailsid" class="form-control form-control-sm" id="invoicedeiailsid">
                                    <input type="hidden" name="rowid" class="form-control form-control-sm" id="rowid">
                                    &nbsp; <button type="button" name="Btnupdatelist" id="Btnupdatelist"
                                        class="btn btn-primary btn-m " style="display:none;"><i
                                            class="fas fa-edit"></i>&nbsp;Update Item</button>
                                    <input type="submit" class="d-none" id="hidebtnupdatelist">
                                </div>
                            </div>

                            <div class="row" style="background-color:#f1f0f0">
                                <div class="col-12">
                                    <div class="scrollbar pb-3" id="style-2">
                                        <table class="table table-bordered table-striped table-sm nowrap" id="tblserviceitemlist">
                                            <thead>
                                                <tr>
                                                    <th>Service Item</th>
                                                    <th>Qty</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tblserviceitembody">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12 text-right">
                                    <button type="button" id="submitBtn" class="btn btn-success btn-m">
                                        <i class="far fa-save"></i>&nbsp;Save Service
                                    </button>
                                    <button type="button" id="resetBtn" class="btn btn-secondary btn-m" onclick="resetForm()">
                                        <i class="fas fa-redo"></i>&nbsp;Reset
                                    </button>
                                </div>
                            </div>

                        </form>


                    </div>
                </div>
            </div>

            <!-- Modal for Viewing Service Details -->
            <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewModalLabel">Service Details</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">Service Type:</th>
                                            <td id="viewServiceType"></td>
                                        </tr>
                                        <tr>
                                            <th>Service Date:</th>
                                            <td id="viewServiceDate"></td>
                                        </tr>
                                        <tr>
                                            <th>Vehicle Reg No:</th>
                                            <td id="viewVehicleRegNo"></td>
                                        </tr>
                                        <tr>
                                            <th>Service Location:</th>
                                            <td id="viewServiceLocation"></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="40%">Supplier:</th>
                                            <td id="viewSupplier"></td>
                                        </tr>
                                        <tr>
                                            <th>Amount:</th>
                                            <td id="viewAmount"></td>
                                        </tr>
                                        <tr>
                                            <th>Current Mileage:</th>
                                            <td id="viewCurrentMileage"></td>
                                        </tr>
                                        <tr>
                                            <th>Next Service Mileage:</th>
                                            <td id="viewNextServiceMileage"></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <table class="table table-sm">
                                        <tr>
                                            <th width="15%">Description:</th>
                                            <td id="viewDescription"></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="mt-3 mb-2">Service Items</h6>
                                    <table class="table table-bordered table-sm" id="viewServiceItems">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Item Name</th>
                                                <th>Quantity</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Service items will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card">
                    <div class="card-body p-0 p-2">
                        <div class="row">
                            <div class="col-12">
                                <div class="scrollbar pb-3" id="style-2">
                                    <table class="table table-bordered table-striped table-sm nowrap" id="dataTable">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>SERVICE TYPE</th>
                                                <th>SERVICE DATE</th>
                                                <th>VEHICLE REG NO</th>
                                                <th>SERVICE LOCATION</th>
                                                <th>SUPPLIER</th>
                                                <th>AMOUNT</th>
                                                <th>DESCRIPTION</th>
                                                <th class="text-right">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tblitemdatabody">
                                            <!-- Data will be loaded dynamically via DataTable -->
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
<?php include "include/footerscripts.php"; ?>
<script>
    function productDelete(ctl) {
        $(ctl).parents("tr").remove();
    }

    function resetForm() {
        document.getElementById("addserviceform").reset();
        $('#recordID').val('');
        $('#recordOption').val('1');
        $('#tblserviceitembody').empty();
        $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Save Service');
        $('#BtnAdd').show();
        $('#Btnupdatelist').hide();
    }

    function viewServiceDetails(id) {
        $.ajax({
            type: "POST",
            data: {
                recordID: id
            },
            url: '<?php echo base_url() ?>VehicleService/viewservice',
            success: function(result) {
                var obj = JSON.parse(result);
                
                // Fill modal with service details
                $('#viewServiceType').text(obj.service_type || 'N/A');
                $('#viewServiceDate').text(obj.service_date || 'N/A');
                $('#viewVehicleRegNo').text(obj.vehicle_reg_no || 'N/A');
                $('#viewServiceLocation').text(obj.service_location || 'N/A');
                $('#viewSupplier').text(obj.supplier_name || 'N/A');
                $('#viewAmount').text('Rs. ' + (parseFloat(obj.amount) || 0).toFixed(2));
                $('#viewCurrentMileage').text((parseFloat(obj.current_mileage) || 0).toFixed(2) + ' Km');
                $('#viewNextServiceMileage').text((parseFloat(obj.next_service_mileage) || 0).toFixed(2) + ' Km');
                $('#viewDescription').text(obj.discription || 'N/A');
                
                // Clear previous items
                $('#viewServiceItems tbody').empty();
                
                // Add service items
                if(obj.service_items && obj.service_items.length > 0) {
                    $.each(obj.service_items, function(index, item) {
                        $('#viewServiceItems tbody').append(
                            '<tr>' +
                            '<td>' + (index + 1) + '</td>' +
                            '<td>' + item.item_name + '</td>' +
                            '<td>' + item.quantity + '</td>' +
                            '</tr>'
                        );
                    });
                } else {
                    $('#viewServiceItems tbody').append(
                        '<tr><td colspan="3" class="text-center">No service items found</td></tr>'
                    );
                }
                
                // Show modal
                $('#viewModal').modal('show');
            }
        });
    }

    $(document).ready(function () {
        var addcheck = '<?php echo $addcheck; ?>';
        var editcheck = '<?php echo $editcheck; ?>';
        var statuscheck = '<?php echo $statuscheck; ?>';
        var deletecheck = '<?php echo $deletecheck; ?>';

        // Initialize DataTable
        $('#dataTable').DataTable({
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
                title: 'Service Information',
                text: '<i class="fas fa-file-csv mr-2"></i> CSV',
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm',
                title: 'Service Information',
                text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
            },
            {
                extend: 'print',
                title: 'Service Information',
                className: 'btn btn-primary btn-sm',
                text: '<i class="fas fa-print mr-2"></i> Print',
                customize: function (win) {
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                },
            }],
            ajax: {
                url: "<?php echo base_url() ?>scripts/servicelist.php",
                type: "POST",
            },
            "order": [
                [0, "desc"]
            ],
            "columns": [{
                "data": "idtbl_vehicle_service"
            },
            {
                "targets": -1,
                "className": 'text-left',
                "data": null,
                "render": function (data, type, full) {
                    var text = '';
                    if (full['servicetype'] == 1) {
                        text += '<label class="font-weight">Repair</label>';
                    } else {
                        text += '<label class="font-weight">Regular Service</label>';
                    }
                    return text;
                }
            },
            {
                "data": "service_date"
            },
            {
                "data": "vehicle_reg_no"
            },
            {
                "data": "service_location"
            },
            {
                "data": "supplier_name"
            },
            {
                "data": "amount",
                "render": function(data, type, row) {
                    return 'Rs. ' + parseFloat(data).toFixed(2);
                }
            },
            {
                "data": "discription",
                "render": function(data, type, row) {
                    return data ? (data.length > 50 ? data.substring(0, 50) + '...' : data) : 'N/A';
                }
            },
            {
                "targets": -1,
                "className": 'text-right',
                "data": null,
                "render": function (data, type, full) {
                    var button = '';
                    
                    // View button
                    button += '<button class="btn btn-info btn-sm btnView mr-1" onclick="viewServiceDetails(' + full['idtbl_vehicle_service'] + ')" title="View Details">' +
                             '<i class="fas fa-eye"></i></button>';
                    
                    // Edit button
                    button += '<button class="btn btn-primary btn-sm btnEdit mr-1 ';
                    if (editcheck != 1) {
                        button += 'd-none';
                    }
                    button += '" id="' + full['idtbl_vehicle_service'] +
                            '" title="Edit"><i class="fas fa-pen"></i></button>';
                    
                    // Status buttons using AJAX
                    if (full['status'] == 1) {
                        button += '<button type="button" class="btn btn-success btn-sm mr-1 deactivate-btn ';
                        if (statuscheck != 1) {
                            button += 'd-none';
                        }
                        button += '" data-id="' + full['idtbl_vehicle_service'] + '" data-status="2" title="Deactivate">' +
                                '<i class="fas fa-check"></i></button>';
                    } else {
                        button += '<button type="button" class="btn btn-warning btn-sm mr-1 activate-btn ';
                        if (statuscheck != 1) {
                            button += 'd-none';
                        }
                        button += '" data-id="' + full['idtbl_vehicle_service'] + '" data-status="1" title="Activate">' +
                                '<i class="fas fa-times"></i></button>';
                    }
                    
                    // Delete button using AJAX
                    button += '<button type="button" class="btn btn-danger btn-sm delete-btn ';
                    if (deletecheck != 1) {
                        button += 'd-none';
                    }
                    button += '" data-id="' + full['idtbl_vehicle_service'] + '" data-status="3" title="Delete">' +
                            '<i class="fas fa-trash-alt"></i></button>';

                    return button;
                }
            }],
            drawCallback: function (settings) {
                $('[data-toggle="tooltip"]').tooltip();
            }
        });

        // Get item details when item is selected
        $(document).on("change", "#serviceitem", function () {
            var item = $("#serviceitem").val();
            if(item) {
                $.ajax({
                    type: "POST",
                    data: {
                        recordID: item
                    },
                    url: '<?php echo base_url() ?>VehicleService/getitem',
                    success: function (result) {
                        var obj = JSON.parse(result);
                        $('#itemid').val(obj.idtbl_item);
                        $('#service_type').val(obj.item_name);
                    }
                });
            }
        });

        // Add item to the table
        $(document).on("click", "#BtnAdd", function () {
            if (!$("#addserviceform")[0].checkValidity()) {
                $("#hidebtnaddlist").click();
            } else {
                var itemID = $('#itemid').val();
                var itemName = $('#serviceitem option:selected').text();
                var qty = $('#qty').val();

                if(itemID && itemName && qty) {
                    $('#tblserviceitembody').append('<tr>' +
                        '<td class="text-center">' + itemName + '</td>' +
                        '<td class="text-center">' + qty + '</td>' +
                        '<td class="d-none">' + itemID + '</td>' +
                        '<td class="text-center">' +
                            '<button type="button" onclick="productDelete(this);" class="btn btn-danger btn-sm" title="Remove">' +
                                '<i class="fas fa-trash-alt"></i>' +
                            '</button>' +
                        '</td>' +
                    '</tr>');

                    // Reset item selection
                    $('#serviceitem').val('');
                    $('#itemid').val('');
                    $('#service_type').val('');
                    $('#qty').val('');
                }
            }
        });

        // Save service data
        $(document).on("click", "#submitBtn", function () {
            // Get table data into array
            var jsonObj = [];
            $("#tblserviceitembody tr").each(function () {
                var item = {};
                $(this).find('td').each(function (col_idx) {
                    item["col_" + (col_idx + 1)] = $(this).text();
                });
                jsonObj.push(item);
            });

            // Check if at least one item is added
            if(jsonObj.length === 0) {
                action('{"type":"warning","title":"Warning","message":"Please add at least one service item","icon":"fas fa-exclamation-triangle"}');
                return;
            }

            var servicetype = $('#servicetype').val();
            var servicedate = $('#servicedate').val();
            var vehicleregno = $('#vehicleregno').val();
            var servicelocation = $('#servicelocation').val();
            var amount = $('#amount').val();
            var discription = $('#discription').val();
            var supplier = $('#supplier').val();
            var currentmileage = $('#currentmileage').val();
            var mileage = $('#mileage').val();
            var nextservicemileage = $('#nextservicemileage').val();
            var recordOption = $('#recordOption').val();
            var recordID = $('#recordID').val();

            $.ajax({
                type: "POST",
                data: {
                    tableData: JSON.stringify(jsonObj),
                    servicetype: servicetype,
                    servicedate: servicedate,
                    vehicleregno: vehicleregno,
                    servicelocation: servicelocation,
                    amount: amount,
                    discription: discription,
                    supplier: supplier,
                    currentmileage: currentmileage,
                    mileage: mileage,
                    nextservicemileage: nextservicemileage,
                    recordID: recordID,
                    recordOption: recordOption
                },
                url: '<?php echo base_url() ?>VehicleService/serviceinsertupdate',
                success: function (result) {
                    var objfirst = JSON.parse(result);
                    if (objfirst.status == 1) {
                        action('{"type":"success","title":"Success","message":"'+objfirst.action+'","icon":"fas fa-check"}');
                        setTimeout(function () {
                            location.reload();
                        }, 1000);
                    }
                }
            });
        });

        // Edit service function
        $('#dataTable tbody').on('click', '.btnEdit', function () {
            var r = confirm("Are you sure, You want to Edit this ? ");
            if (r == true) {
                var id = $(this).attr('id');
                $.ajax({
                    type: "POST",
                    data: {
                        recordID: id
                    },
                    url: '<?php echo base_url() ?>VehicleService/serviceedit',
                    success: function (result) {
                        var obj = JSON.parse(result);
                        $('#recordID').val(obj.idtbl_vehicle_service);
                        $('#servicetype').val(obj.tbl_vehicle_service_type_idtbl_vehicle_service_type);
                        $('#servicedate').val(obj.service_date);
                        $('#vehicleregno').val(obj.tbl_vehicle_idtbl_vehicle);
                        $('#servicelocation').val(obj.service_location);
                        $('#amount').val(obj.amount);
                        $('#discription').val(obj.discription);
                        $('#supplier').val(obj.tbl_supplier_vehical_idtbl_supplier);
                        $('#currentmileage').val(obj.current_mileage);
                        $('#mileage').val(obj.add_mileage);
                        $('#nextservicemileage').val(obj.next_service_mileage);
                        
                        // Load service items
                        $.ajax({
                            type: "POST",
                            data: {
                                service_id: id
                            },
                            url: '<?php echo base_url() ?>VehicleService/getserviceitems',
                            success: function(itemsResult) {
                                var items = JSON.parse(itemsResult);
                                $('#tblserviceitembody').empty();
                                items.forEach(function(item) {
                                    $('#tblserviceitembody').append('<tr>' +
                                        '<td class="text-center">' + item.item_name + '</td>' +
                                        '<td class="text-center">' + item.quantity + '</td>' +
                                        '<td class="d-none">' + item.tbl_item_idtbl_item + '</td>' +
                                        '<td class="text-center">' +
                                            '<button type="button" onclick="productDelete(this);" class="btn btn-danger btn-sm">' +
                                                '<i class="fas fa-trash-alt"></i>' +
                                            '</button>' +
                                        '</td>' +
                                    '</tr>');
                                });
                            }
                        });

                        $('#recordOption').val('2');
                        $('#submitBtn').html('<i class="fas fa-save"></i>&nbsp;Update Service');
                        $('html, body').animate({
                            scrollTop: $(".card").offset().top
                        }, 1000);
                    }
                });
            }
        });

        // Status button event handlers
        $(document).on('click', '.activate-btn', function() {
            var id = $(this).data('id');
            var status = $(this).data('status');
            
            if(confirm("Are you sure you want to activate this service?")) {
                updateServiceStatus(id, status);
            }
        });

        $(document).on('click', '.deactivate-btn', function() {
            var id = $(this).data('id');
            var status = $(this).data('status');
            
            if(confirm("Are you sure you want to deactivate this service?")) {
                updateServiceStatus(id, status);
            }
        });

        $(document).on('click', '.delete-btn', function() {
            var id = $(this).data('id');
            var status = $(this).data('status');
            
            if(confirm("Are you sure you want to delete this service?")) {
                updateServiceStatus(id, status);
            }
        });

        function updateServiceStatus(id, status) {
            $.ajax({
                url: '<?php echo base_url() ?>VehicleService/updatestatus',
                type: 'POST',
                data: {
                    id: id,
                    status: status
                },
                success: function(response) {
                    var result = JSON.parse(response);
                    if(result.success) {
                        // Show success message
                        action('{"type":"success","title":"Success","message":"'+result.message+'","icon":"fas fa-check"}');
                        
                        // Reload the DataTable after a short delay
                        setTimeout(function() {
                            $('#dataTable').DataTable().ajax.reload();
                        }, 1000);
                    } else {
                        action('{"type":"error","title":"Error","message":"'+result.message+'","icon":"fas fa-exclamation-triangle"}');
                    }
                },
                error: function() {
                    action('{"type":"error","title":"Error","message":"An error occurred while updating status","icon":"fas fa-exclamation-triangle"}');
                }
            });
        }
    });

    function getmileage() {
        var vehicleregno = $("#vehicleregno").val();
        if (!vehicleregno == "") {
            // Get the mileage from data attribute
            var selectedOption = $("#vehicleregno option:selected");
            var currentMileage = selectedOption.data('mileage');
            
            if(currentMileage) {
                $('#currentmileage').val(currentMileage);
                calculation();
            } else {
                // Fallback to AJAX call
                $.ajax({
                    type: "POST",
                    data: {
                        recordID: vehicleregno
                    },
                    url: '<?php echo base_url() ?>VehicleService/mileage',
                    success: function(result) {
                        var obj = JSON.parse(result);
                        $('#currentmileage').val(obj.currentmileage);
                        calculation();
                    }
                });
            }
        } else {
            $('#currentmileage').val('0');
            $('#mileage').val('0');
            $('#nextservicemileage').val('0');
        }
    }

    function calculation() {
        var currentmileage = parseFloat($("#currentmileage").val()) || 0;
        var mileage = parseFloat($("#mileage").val()) || 0;

        var nextservicemileage = currentmileage + mileage;
        $("#nextservicemileage").val(nextservicemileage.toFixed(2));
    }

    function action(data) {
        var obj = JSON.parse(data);
        $.notify({
            icon: obj.icon,
            title: obj.title,
            message: obj.message,
            url: obj.url,
            target: obj.target
        }, {
            element: 'body',
            position: null,
            type: obj.type,
            allow_dismiss: true,
            newest_on_top: false,
            showProgressbar: false,
            placement: {
                from: "top",
                align: "center"
            },
            offset: 100,
            spacing: 10,
            z_index: 1031,
            delay: 5000,
            timer: 1000,
            url_target: '_blank',
            mouse_over: null,
            animate: {
                enter: 'animated fadeInDown',
                exit: 'animated fadeOutUp'
            },
            onShow: null,
            onShown: null,
            onClose: null,
            onClosed: null,
            icon_type: 'class',
            template: '<div data-notify="container" class="col-xs-11 col-sm-3 alert alert-{0}" role="alert">' +
                '<button type="button" aria-hidden="true" class="close" data-notify="dismiss"></button>' +
                '<span data-notify="icon"></span> ' +
                '<span data-notify="title">{1}</span> ' +
                '<span data-notify="message">{2}</span>' +
                '<div class="progress" data-notify="progressbar">' +
                '<div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>' +
                '</div>' +
                '<a href="{3}" target="{4}" data-notify="url"></a>' +
                '</div>'
        });
    }
</script>

<?php include "include/footer.php"; ?>