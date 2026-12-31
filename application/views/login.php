<?php include "include/header.php"; ?>
<?php
$companylist = $this->db->query("SELECT * FROM `tbl_company`");

// Login panel text
$portal = 'Vehicle Management Portal';
$intro  = 'Keep every vehicle renewed, maintained and inspected from one place.';
$points = array('Renewals and maintenance', 'Gate records', 'Vehicle inspections');
?>
<div class="mo-login">
    <section class="mo-hero" style="--mo-art: url('<?php echo base_url() ?>images/vehicle-bg.svg')">
        <div class="mo-logo"><img src="<?php echo base_url() ?>images/book.jpg" alt="Multioffset Printers"></div>
        <h1><?php echo $portal ?></h1>
        <p><?php echo $intro ?></p>
        <ul>
            <?php foreach ($points as $point) { ?>
            <li><?php echo $point ?></li>
            <?php } ?>
        </ul>
    </section>

    <main class="mo-side">
        <div class="mo-box">
            <h2>Welcome back</h2>
            <p>Enter your login details to continue</p>
            <form action="<?php echo base_url() ?>Welcome/LoginUser" method="post" autocomplete="off">
                <div class="form-group">
                    <label class="small" for="username">Email address</label>
                    <input class="form-control" id="username" name="username" type="email" required autofocus>
                </div>
                <div class="form-group">
                    <label class="small" for="password">Password</label>
                    <div class="mo-pass">
                        <input class="form-control" id="password" name="password" type="password" required>
                        <button type="button" id="togglePass">Show</button>
                    </div>
                </div>
                <div class="form-group">
                    <label class="small" for="company_id">Company*</label>
                    <select class="form-control" name="company_id" id="company_id" required>
                        <option value="">Select</option>
                        <?php foreach ($companylist->result() as $rowcompanylist) { ?>
                        <option value="<?php echo $rowcompanylist->idtbl_company ?>"><?php echo $rowcompanylist->company ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="small" for="branch_id">Company branch*</label>
                    <select class="form-control" name="branch_id" id="branch_id" required>
                        <option value="">Select</option>
                    </select>
                </div>
                <input type="hidden" name="company_text" id="company_text">
                <input type="hidden" name="branch_text" id="branch_text">
                <button type="submit" class="btn btn-primary"><i class="fas fa-lock mr-2"></i>Login</button>
            </form>
        </div>
        <div class="mo-copy">Copyright &copy; Erav Technology <?php echo date('Y') ?></div>
    </main>
</div>
<?php include "include/footerscripts.php"; ?>
<?php include "include/footer.php"; ?>

<script>
    $(document).ready(function() {
        sessionStorage.clear();

        $('#togglePass').click(function() {
            var show = $('#password').attr('type') === 'password';
            $('#password').attr('type', show ? 'text' : 'password');
            $(this).text(show ? 'Hide' : 'Show');
        });

        $('#company_id').change(function() {
            var company_id = $(this).val();
            $('#branch_id').html("<option value=''>Select</option>");
            if (company_id == '') return;

            $.ajax({
                url: '<?php echo base_url('Welcome/Getbranchaccocompany'); ?>',
                type: 'post',
                data: {company_id: company_id},
                dataType: 'json',
                success: function(response) {
                    for (var i = 0; i < response.length; i++) {
                        $('#branch_id').append($('<option>', {
                            value: response[i]['idtbl_company_branch'],
                            text: response[i]['branch']
                        }));
                    }
                }
            });
        });

        $('#branch_id').change(function() {
            $('#company_text').val($('#company_id option:selected').text().trim());
            $('#branch_text').val($('#branch_id option:selected').text().trim());
        });
    });
</script>