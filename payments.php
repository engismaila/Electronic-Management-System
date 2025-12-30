<?php  
session_start();
if(isset($_SESSION['userid']) && isset($_SESSION['username'])){
	?>
	<!doctype html>
	<html lang="en" class="semi-dark">
	<?php include 'mydata/head.php'; ?>
	<body>
		<?php include 'config/codes.php'; $co=new Codes(); ?>
		<div class="wrapper">
			<?php include 'mydata/sidebar.php'; ?>
			<?php include 'mydata/navbar.php'; ?>
			<div class="page-wrapper">
				<?php include 'mydata/page_header.php'; ?>
				<?= pageHeader("Payments Page", "bx bx-dollar"); ?>
				<div class="page-content">
					<div class="text-end mb-1">
						<button type="button" class="btn btn-primary btn_new_pymnts" data-bs-toggle="modal" data-bs-target="#mdl_pymnts"><i class="bx bx-plus"></i>Add New</button>
					</div>
					<div class="card">
						<div class="card-body mt-2">
							<div class="col-md-12">
								<div id="tbl_id_pymnts" class="tbl_cls_pymnts">
									<?php $co->viewTable("call view_payments()","dt_pymnts"); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php include 'mydata/footer.php'; ?>
		</div>
		<?php include 'mydata/settings.php'; ?>
		<?php include 'mydata/plugins.php'; ?>
		<?php include 'mydata/modals.php'; ?>
		<?php include 'mydata/events.php'; ?>
	</body>
	</html>
	<script>
		$('#cust_bill_sel_dd, #bill_mtr_read_sel_dd, #billsttus_ddl').select2({theme: 'bootstrap-5', tags: false, dropdownParent: $('#mdl_pymnts')});

		flatpickr("#prdstart_date, #prdend_date, #dedline_date", {
			enableTime: false,
			dateFormat: "Y-m-d"
		});
	</script>
<?php } else {
	header("location:logout.php");
} ?>