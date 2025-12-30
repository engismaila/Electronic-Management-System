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
				<?= pageHeader("Meters Page", "bx bx-tachometer"); ?>
				<div class="page-content">
					<div class="text-end mb-1">
						<button type="button" class="btn btn-primary btn_new_mtrs" data-bs-toggle="modal" data-bs-target="#mdl_mtrs"><i class="bx bx-plus"></i>Add New</button>
					</div>
					<div class="card">
						<div class="card-body mt-2">
							<div class="col-md-12">
								<div id="tbl_id_mtrs" class="tbl_cls_mtrs">
									<?php $co->viewTable("call view_meters()","dt_mtrs"); ?>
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
		$('#cust_mtr_sel_dd').select2({theme: 'bootstrap-5', tags: false, dropdownParent: $('#mdl_mtrs')});
		
		// $("#mtrinst_stts").val("installed").trigger("change");

		flatpickr("#mtrintll_date", {
			enableTime: false,
			dateFormat: "Y-m-d"
		});
	</script>
<?php } else {
	header("location:logout.php");
} ?>