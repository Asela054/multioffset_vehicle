<?php
$username = ucfirst($_SESSION['name']);
$words = preg_split('/\s+/', trim($username));
$initials = strtoupper(substr($words[0], 0, 1) . (count($words) > 1 ? substr(end($words), 0, 1) : ''));
?>
<nav class="topnav navbar navbar-expand navbar-light bg-white" id="sidenavAccordion">
    <a class="navbar-brand mo-brand" href="<?php echo base_url() ?>Welcome/Dashboard">
        <span class="mo-brand-icon"><i class="fas fa-print"></i></span>
        <span>Multi Offset Printers<small>(Pvt) Ltd</small></span>
    </a>
    <button type="button" class="btn btn-icon" id="sidebarToggle" aria-label="Toggle menu"><i class="fas fa-bars"></i></button>
    <div class="mo-clock">
        <i class="far fa-calendar-alt"></i>
        <strong id="moTime"></strong>
        <span id="moDate"></span>
    </div>
    <div class="mo-actions">
        <i class="far fa-bell mo-bell" title="Notifications"></i>
        <div class="dropdown">
            <button type="button" class="mo-avatar" data-toggle="dropdown" aria-label="Account"><?php echo $initials ?></button>
            <div class="dropdown-menu dropdown-menu-right">
                <h6 class="dropdown-header"><?php echo $username ?><br><small><?php echo $_SESSION['typename']; ?></small></h6>
                <a class="dropdown-item" href="<?php echo base_url() ?>Welcome/Logout">Logout</a>
            </div>
        </div>
    </div>
</nav>
<button type="button" class="mo-collapse" aria-label="Collapse menu"
    onclick="document.getElementById('sidebarToggle').click()"><i class="fas fa-chevron-left"></i></button>
<script>
    (function () {
        function tick() {
            var now = new Date();
            document.getElementById('moTime').textContent = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
            document.getElementById('moDate').textContent = now.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
        }
        tick();
        setInterval(tick, 10000);
    })();
</script>