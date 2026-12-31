<?php 
$controllermenu = $this->router->fetch_class();
$functionmenu = uri_string();
$functionmenu2 = $this->router->fetch_method();

$menuprivilegearray = $menuaccess;
$permissionallowed = array();
$addcheck = 0;
$editcheck = 0;
$statuscheck = 0;
$deletecheck = 0;
$approvecheck = 0;
$checkstatus = 0;
$accountstatus = 0;

foreach($menuprivilegearray as $row){
    if($row->module==$functionmenu2){
        if($row->permission_type==1){$addcheck=1;}
        if($row->permission_type==2){$editcheck=1;}
        if($row->permission_type==3){$statuscheck=1;}
        if($row->permission_type==4){$deletecheck=1;}
        if($row->permission_type==5){$approvecheck=1;}
        if($row->permission_type==6){$checkstatus=1;}
        if($row->permission_type==7){$accountstatus=1;}
    }

    if($row->module==$functionmenu){
        if($row->permission_type==1){$addcheck=1;}
        if($row->permission_type==2){$editcheck=1;}
        if($row->permission_type==3){$statuscheck=1;}
        if($row->permission_type==4){$deletecheck=1;}
        if($row->permission_type==5){$approvecheck=1;}
        if($row->permission_type==6){$checkstatus=1;}
        if($row->permission_type==7){$accountstatus=1;}
    }

    array_push($permissionallowed, $row->module);
}

$permissionallowed = array_unique($permissionallowed);
?>
<textarea class="d-none" id="actiontext"><?php if($this->session->flashdata('msg')) {echo $this->session->flashdata('msg');} ?></textarea>

<nav class="sidenav shadow-right sidenav-light">
    <div class="sidenav-menu">
        <div class="nav accordion" id="accordionSidenav">
            <div class="sidenav-menu-heading">Core</div>
            <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'Welcome/Dashboard'; ?>">
                <div class="nav-link-icon"><i class="fas fa-desktop"></i></div>
                Dashboard
            </a>

            <?php if(in_array("Vehicle", $permissionallowed) || in_array("Vehicletype", $permissionallowed) || in_array("Vehiclebrand", $permissionallowed) || in_array("Vehiclemodel", $permissionallowed) || in_array("VehicleRoute", $permissionallowed) || in_array("VehicleRenewtype", $permissionallowed) || in_array("VehicleServicetype", $permissionallowed) || in_array("VehicleSupplier", $permissionallowed) || in_array("VehicleDriver", $permissionallowed) || in_array("VehicleItem", $permissionallowed) || in_array("VehicleDamagetype", $permissionallowed)){ ?>
            <a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapsemasterfiles" aria-expanded="false" aria-controls="collapsemasterfiles">
                <div class="nav-link-icon"><i class="fas fa-folder"></i></div>
                Master Information
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse <?php if($functionmenu=="Vehicle" || $functionmenu=="Vehicletype" || $functionmenu=="Vehiclebrand" || $functionmenu=="Vehiclemodel" || $functionmenu=="VehicleRoute" || $functionmenu=="VehicleRenewtype" || $functionmenu=="VehicleServicetype" || $functionmenu=="VehicleSupplier" || $functionmenu=="VehicleDriver" || $functionmenu=="VehicleItem" || $functionmenu=="VehicleDamagetype"){echo 'show';} ?>" id="collapsemasterfiles" data-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
                    <?php if(in_array("Vehicle", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Vehicle'; ?>">Vehicle</a>

					<?php } if(in_array("Vehicletype", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Vehicletype'; ?>">Vehicle Type</a>

					<?php } if(in_array("Vehiclebrand", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Vehiclebrand'; ?>">Vehicle Brand</a>

					<?php } if(in_array("Vehiclemodel", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Vehiclemodel'; ?>">Vehicle Model</a>
                    <?php } if(in_array("VehicleRoute", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'VehicleRoute'; ?>">Route</a>


                    <?php } if(in_array("VehicleRenewtype", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'VehicleRenewtype'; ?>">Renew Type</a>
                    <?php } if(in_array("VehicleServicetype", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'VehicleServicetype'; ?>">Service Type</a>
                    <?php } if(in_array("VehicleSupplier", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'VehicleSupplier'; ?>">Supplier</a>
                    <?php } if(in_array("VehicleDriver", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'VehicleDriver'; ?>">Driver</a>
                    <?php } if(in_array("VehicleItem", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'VehicleItem'; ?>">Item</a>
                    <?php } if(in_array("VehicleDamagetype", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'VehicleDamagetype'; ?>">Damage Type</a>
                    <?php } ?>
                </nav>
            </div>

            <?php } if(in_array("VehicleRenew", $permissionallowed)){ ?> 
            <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'VehicleRenew'; ?>">
                <div class="nav-link-icon"><i class="fas fa-car"></i></i></div>
                Renew
            </a>
            <?php } if(in_array("VehicleService", $permissionallowed)){ ?> 
            <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'VehicleService'; ?>">
                <div class="nav-link-icon"><i class="fa fa-wrench"></i></i></div>
                Maintain Repair
            </a>
            <?php } if(in_array("VehiclePrePlanner", $permissionallowed)){ ?> 
            <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'VehiclePrePlanner'; ?>">
                <div class="nav-link-icon"><i class="fas fa-car"></i></div>
                Preplanner
            </a>
            <?php } if(in_array("VehicleGate", $permissionallowed)){ ?> 
            <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'VehicleGate'; ?>">
                <div class="nav-link-icon"><i class="fa-solid fa-dungeon"></i></div>
                Gate
            </a>
            <?php } if(in_array("Vehicleinspection", $permissionallowed)){ ?> 
            <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'Vehicleinspection'; ?>">
                <div class="nav-link-icon"><i class="fa fa-cog"></i></div>
                Vehicle Inspection
            </a>
            <?php } if(in_array("VehicleInspectionApproval", $permissionallowed)){ ?> 
            <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'VehicleInspectionApproval'; ?>">
                <div class="nav-link-icon"><i class="fa fa-cog"></i></div>
                Inspection Approval
            </a>
            <?php } if(in_array("Driverprofile", $permissionallowed) || in_array("Vehicleprofile", $permissionallowed)){ ?>
            <a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapsprofile" aria-expanded="false" aria-controls="collapsprofile">
                <div class="nav-link-icon"><i class="fas fa-users"></i></div>
                Profile
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse <?php if($functionmenu=="Driverprofile" || $functionmenu=="Vehicleprofile"){echo 'show';} ?>" id="collapsprofile" data-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
                    <?php if(in_array("Driverprofile", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Driverprofile'; ?>">Driver Profile</a>
                    <?php } if(in_array("Vehicleprofile", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Vehicleprofile'; ?>">Vehicle Profile</a>
                    <?php } ?>
                </nav>
            </div>
            <?php } if(in_array("Useraccount", $permissionallowed) || in_array("Usertype", $permissionallowed) || in_array("Userprivilege", $permissionallowed) || in_array("Userpermissions", $permissionallowed) || in_array("Userroles", $permissionallowed)){ ?>
            <a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseUser" aria-expanded="false" aria-controls="collapseUser">
                <div class="nav-link-icon"><i class="fas fa-user"></i></div>
                User Account
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse <?php if($functionmenu2=="Useraccount" || $functionmenu2=="Usertype" || $functionmenu2=="Userprivilege" || $functionmenu2=="Userpermissions" || $functionmenu2=="Userroles"){echo 'show';} ?>" id="collapseUser" data-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav accordion" id="accordionSidenavPages">
                    <?php if(in_array("Useraccount", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Useraccount'; ?>">User Account</a>
                    <?php } if(in_array("Usertype", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Usertype'; ?>">Type</a>
                    <!-- <?php } if(in_array("Userprivilege", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Userprivilege'; ?>">Privilege</a> -->
                    <?php } if(in_array("Userpermissions", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Userpermissions'; ?>">User Permissions</a>
                    <?php } if(in_array("Userroles", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Userroles'; ?>">User Roles</a>
                    <?php } ?>
                </nav>
            </div>
            <?php } ?>
        </div>
    </div>
    <div class="sidenav-footer">
        <?php
        $words = preg_split('/\s+/', trim($_SESSION['name']));
        $initials = strtoupper(substr($words[0], 0, 1) . (count($words) > 1 ? substr(end($words), 0, 1) : ''));
        ?>
        <span class="mo-avatar"><?php echo $initials; ?></span>
        <div class="sidenav-footer-content">
            <div class="sidenav-footer-subtitle">Logged in as:</div>
            <div class="sidenav-footer-title"><?php echo ucfirst($_SESSION['name']); ?></div>
        </div>
        <a class="mo-logout" href="<?php echo base_url() ?>Welcome/Logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</nav>