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
                                    <span>Item</span>
                                </h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card">
                    <form action="<?php echo base_url() ?>Item/Iteminsertupdate" method="post" autocomplete="off">
                        <div class="card-body p-0 p-2">

                            <div id="message">
                            </div>
                            <div class="row">
                                
                                <div class="col-4">
                                    <label class="small font-weight-bold text-dark"> Item Name*</label>
                                    <input type="text" class="form-control form-control-sm" name="name" id="name"
                                        required>
                                </div>
                                <div class="col-4">
                                    <label class="small font-weight-bold text-dark"> Price*</label>
                                    <input type="text" class="form-control form-control-sm" name="price" id="price"
                                        required>
                                </div>
                                <div class="col-4">
                                    <label class="small font-weight-bold text-dark"> Discription*</label>
                                    <textarea type="text" class="form-control form-control-sm" name="comment" id="comment"
                                        ></textarea>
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
                                        id="tblitemdata">
                                        <thead>
                                            <th>#</th>
                                            <th>Item Name</th>
                                            <th>price</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody id="tblitemdatabody">
										<td>1</td>
                                            <td>Tyre</td>
                                            <td>10000</td>
                                            <td>DSI Tyre</td>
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
    function productDelete(ctl) {
        $(ctl).parents("tr").remove();
    }

    $(document).ready(function () {
        var addcheck='<?php echo $addcheck; ?>';
        var editcheck='<?php echo $editcheck; ?>';
        var statuscheck='<?php echo $statuscheck; ?>';
        var deletecheck='<?php echo $deletecheck; ?>';

        // $('#tblitemdata').DataTable({
        //      "destroy": true,
        //      "processing": true,
        //      "serverSide": true,
        //     dom: "<'row'<'col-sm-5'B><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" +
        //         "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        //     responsive: true,
        //     lengthMenu: [
        //         [10, 25, 50, -1],
        //         [10, 25, 50, 'All'],
        //     ],
        //     "buttons": [{
        //             extend: 'csv',
        //             className: 'btn btn-success btn-sm',
        //             title: 'Supplier Information',
        //             text: '<i class="fas fa-file-csv mr-2"></i> CSV',
        //         },
        //         {
        //             extend: 'pdf',
        //             className: 'btn btn-danger btn-sm',
        //             title: 'Supplier Information',
        //             text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
        //         },
        //         {
        //             extend: 'print',
        //             title: 'Supplier Information',
        //             className: 'btn btn-primary btn-sm',
        //             text: '<i class="fas fa-print mr-2"></i> Print',
        //             customize: function (win) {
        //                 $(win.document.body).find('table')
        //                     .addClass('compact')
        //                     .css('font-size', 'inherit');
        //             },
        //         },
        //     ],
        //     ajax: {
        //         url: "<?php echo base_url() ?>scripts/supplierlist.php",
        //         type: "POST", // you can use GET
        //         // data: function(d) { }
        //     },
        //     "order": [[ 0, "desc" ]],
        //     "columns": [
        //         {
        //             "data": "idtbl_supplier"
        //         },
        //         {
        //             "data": "name"
        //         },
        //         {
        //             "data": "address"
        //         },
        //         {
        //             "data": "contact_no"
        //         },
        //         {
        //             "targets": -1,
        //             "className": 'text-right',
        //             "data": null,
        //             "render": function(data, type, full) {
        //                 var button='';
        //                 button+='<button class="btn btn-primary btn-sm btnEdit mr-1 ';if(editcheck!=1){button+='d-none';}button+='" id="'+full['idtbl_supplier']+'"><i class="fas fa-pen"></i></button>';
        //                 if(full['status']==1){
        //                     button+='<a href="<?php echo base_url() ?>Supplier/Supplierstatus/'+full['idtbl_supplier']+'/2" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 ';if(statuscheck!=1){button+='d-none';}button+='"><i class="fas fa-check"></i></a>';
        //                 }else{
        //                     button+='<a href="<?php echo base_url() ?>Supplier/Supplierstatus/'+full['idtbl_supplier']+'/1" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 ';if(statuscheck!=1){button+='d-none';}button+='"><i class="fas fa-times"></i></a>';
        //                 }
        //                 button+='<a href="<?php echo base_url() ?>Supplier/Supplierstatus/'+full['idtbl_supplier']+'/3" onclick="return delete_confirm()" target="_self" class="btn btn-danger btn-sm ';if(deletecheck!=1){button+='d-none';}button+='"><i class="fas fa-trash-alt"></i></a>';
                        
        //                 return button;
        //             }
        //         }
        //     ],
        //     drawCallback: function(settings) {
        //         $('[data-toggle="tooltip"]').tooltip();
        //     }
        // });

        // $('#tblitemdata tbody').on('click', '.btnEdit', function() {
        //     var r = confirm("Are you sure, You want to Edit this ? ");
        //     if (r == true) {
        //         var id = $(this).attr('id');
        //         $.ajax({
        //             type: "POST",
        //             data: {
        //                 recordID: id
        //             },
        //             url: '<?php echo base_url() ?>Supplier/Supplieredit',
        //             success: function(result) { //alert(result);
        //                 var obj = JSON.parse(result);
        //                 $('#recordID').val(obj.id);
        //                 $('#name').val(obj.name); 
        //                 $('#address').val(obj.address); 
        //                 $('#contact').val(obj.contact_no); 
        //                 $('#recordOption').val('2');
        //                 $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');
        //             }
        //         });  
        //     }
        // });

        $('#tblitemdata').DataTable({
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
            title: 'Item Information',
            text: '<i class="fas fa-file-csv mr-2"></i> CSV',
        },
        {
            extend: 'pdf',
            className: 'btn btn-danger btn-sm',
            title: 'Item Information',
            text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
        },
        {
            extend: 'print',
            title: 'Item Information',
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
        url: "<?php echo base_url() ?>scripts/itemlist.php",
        type: "POST",
    },
    "order": [[ 0, "desc" ]],
    "columns": [
        {
            "data": "idtbl_item"
        },
        {
            "data": "item_name"
        },
        {
            "data": "price",
            "render": function(data, type, row) {
                return 'Rs. ' + parseFloat(data).toFixed(2);
            }
        },
        {
            "data": "description"
        },
        {
            "targets": -1,
            "className": 'text-right',
            "data": null,
            "render": function(data, type, full) {
                var button='';
                button+='<button class="btn btn-primary btn-sm btnEdit mr-1 ';if(editcheck!=1){button+='d-none';}button+='" id="'+full['idtbl_item']+'"><i class="fas fa-pen"></i></button>';
                if(full['status']==1){
                    button+='<a href="<?php echo base_url() ?>Item/Itemstatus/'+full['idtbl_item']+'/2" onclick="return deactive_confirm()" target="_self" class="btn btn-success btn-sm mr-1 ';if(statuscheck!=1){button+='d-none';}button+='"><i class="fas fa-check"></i></a>';
                }else{
                    button+='<a href="<?php echo base_url() ?>Item/Itemstatus/'+full['idtbl_item']+'/1" onclick="return active_confirm()" target="_self" class="btn btn-warning btn-sm mr-1 ';if(statuscheck!=1){button+='d-none';}button+='"><i class="fas fa-times"></i></a>';
                }
                button+='<a href="<?php echo base_url() ?>Item/Itemstatus/'+full['idtbl_item']+'/3" onclick="return delete_confirm()" target="_self" class="btn btn-danger btn-sm ';if(deletecheck!=1){button+='d-none';}button+='"><i class="fas fa-trash-alt"></i></a>';
                
                return button;
            }
        }
    ],
    drawCallback: function(settings) {
        $('[data-toggle="tooltip"]').tooltip();
    }
});

$('#tblitemdata tbody').on('click', '.btnEdit', function() {
    var r = confirm("Are you sure, You want to Edit this item? ");
    if (r == true) {
        var id = $(this).attr('id');
        $.ajax({
            type: "POST",
            data: {
                recordID: id
            },
            url: '<?php echo base_url() ?>Item/Itemedit',
            success: function(result) {
                var obj = JSON.parse(result);
                $('#recordID').val(obj.id);
                $('#name').val(obj.name); 
                $('#price').val(obj.price); 
                $('#comment').val(obj.comment); 
                $('#recordOption').val('2');
                $('#submitBtn').html('<i class="far fa-save"></i>&nbsp;Update');
            }
        });  
    }
});
    });

    // add item and other details to the invoice
    
 
</script>

<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
