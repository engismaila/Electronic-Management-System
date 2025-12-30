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
				<?= pageHeader("Outages Page", "bx bx-right-arrow-alt"); ?>
				<div class="page-content">
					<div class="text-end mb-1">
						<button type="button" class="btn btn-primary btn_new_outgss" data-bs-toggle="modal" data-bs-target="#mdl_outgss"><i class="bx bx-plus"></i>Add New</button>
					</div>
					<div class="card">
						<div class="card-body mt-2">
							<div class="col-md-12">
								<div id="tbl_id_outgss" class="tbl_cls_outgss">
									<?php $co->viewTable("call view_outages()","dt_outgss"); ?>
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
		$('#tickets_pple_ddl, #meter_info_ddl, #tickstts_ddl').select2({theme: 'bootstrap-5', tags: false, dropdownParent: $('#mdl_tickts')});

		flatpickr("#strttime_dt, #enddtime_dt", {
			enableTime: true,
			dateFormat: "Y-m-d H:i",
			time_24hr: true
		});
	</script>
<?php } else {
	header("location:logout.php");
} ?>