<!-- Modal Address -->
<div class="modal fade" id="mdl_addrss" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Address Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_addrss">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="address_proc" value="address_proc">
							<input type="hidden" name="add_no" id="add_no">
						</div>
						<div class="col-md-12 mb-2">
							<label>District: </label>
							<input type="text" name="txtdist" id="txtdist" class="form-control" placeholder="Enter district" required>
						</div>
						<div class="col-md-12 mb-2">
							<label>Village: </label>
							<input type="text" name="txtvill" id="txtvill" class="form-control" placeholder="Enter village" required>
						</div>
						<div class="col-md-12">
							<label>Area: </label>
							<input type="text" name="txtarea" id="txtarea" class="form-control" placeholder="Enter area" required>
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_addrss"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_addrss"><i class="bx bx-save"></i> <span class="spinner-border spinner-border-sm d-none me-2" role="status"></span>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Accounts -->
<div class="modal fade" id="mdl_accnts" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Accounts Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_accnts">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="accounts_proc" value="accounts_proc">
							<input type="hidden" name="acc_no" id="acc_no">
						</div>
						<div class="col-md-12 mb-2">
							<label>Account Number: </label>
							<input type="number" name="txtdist" id="txtdist" class="form-control numInput" placeholder="Enter account number" required>
							<small class="text-muted numCount">0/10</small>
						</div>
						<div class="col-md-12 mb-2">
							<label>Institution: </label>
							<input type="text" name="txtvill" id="txtvill" class="form-control" placeholder="Enter institution" required>
						</div>
						<div>
							<input type="hidden" name="txtuser" value="<?php echo $_SESSION['userid']; ?>">
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_accnts"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_accnts"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal People -->
<div class="modal fade" id="mdl_pples" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">People Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_pples">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="people_proc" value="people_proc">
							<input type="hidden" name="p_no" id="p_no">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Full Name: </label>
							<input type="text" name="txtdist" id="txtdist" class="form-control" placeholder="Enter full name" required>
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">Phone Number</label>
							<input type="number" name="numInput" id="numInput" class="form-control numInput" placeholder="Enter phone number">
							<small class="text-muted numCount">0/10</small>
						</div>

						<div class="col-md-6 mb-2">
							<label class="form-label">Email: </label>
							<input type="email" name="txtarea" id="txtarea" class="form-control" placeholder="Enter email" required>
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">Address</label>
							<?php $co->fillCombo("select add_no, concat(district,' -- ',village,' -- ',area) as address_info from address;","addrss_pple_ddl","Select Address"); ?>
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">Photo: </label>
							<div class="text-center">
								<!-- Profile Image -->
								<img id="previewImage"
								src="assets/images/no-image.jpg"
								data-preview
								data-default="assets/images/no-image.jpg"
								class="img-thumbnail rounded mb-2"
								style="width: 150px; height:150px; object-fit:cover;"
								alt="Profile">
								<!-- Upload Button -->
								<label class="btn btn-white">
									<i class='bx bx-upload'></i> Upload Photo
									<input type="file" name="photoInput" id="photoInput" accept="image/*" hidden>
								</label>
							</div>
						</div>
						<!--  -->
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_pples"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_pples"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Customers -->
<div class="modal fade" id="mdl_ctmrs" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Customers Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_ctmrs">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="customers_proc" value="customers_proc">
							<input type="hidden" name="cus_id" id="cus_id">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Customer Name: </label>
							<?php $co->fillCombo("select p_id, people.full_name from people;","cust_pple_ddl","Select Customer"); ?>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Customer Status: </label>
							<select class="form-control selects" name="custststdd" id="custststdd">
								<option value="" data-placeholder-option='true'>---Select Status---</option>
								<option value="active">Active</option>
								<option value="inactive">Inactive</option>
							</select>
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_ctmrs"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_ctmrs"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Users -->
<div class="modal fade" id="mdl_usrss" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Users Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_usrss">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="users_proc" value="users_proc">
							<input type="hidden" name="user_id" id="user_id">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">User: </label>
							<?php $co->fillCombo("select p_id, people.full_name from people;","user_pple_ddl","Select User"); ?>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Username: </label>
							<input type="text" name="usrname" id="usrname" class="form-control" placeholder="Enter username">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Password: </label>
							<input type="text" name="passwrd" id="passwrd" class="form-control" placeholder="Enter Password">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">User Role: </label>
							<select class="form-control selects" name="usrroles" id="usrroles">
								<option value="" data-placeholder-option='true'>---Select Role---</option>
								<option value="admin">Admin</option>
								<option value="cashier">Cashier</option>
								<option value="engineer">Engineer</option>
								<option value="customer">Customer</option>
							</select>
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_usrss"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_usrss"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Tariffs -->
<div class="modal fade" id="mdl_trffs" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Tariffs Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_trffs">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="tariffs_proc" value="tariffs_proc">
							<input type="hidden" name="tar_id" id="tar_id">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Tariff Name: </label>
							<input type="text" name="trffname" id="trffname" class="form-control" placeholder="Tariff name" required>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Effective From: </label>
							<input type="text" name="trfffrom_dt" id="trfffrom_dt" class="form-control" placeholder="DD/MM/YYYY" required>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Effective To: </label>
							<input type="text" name="trffto_dt" id="trffto_dt" class="form-control" placeholder="DD/MM/YYYY" required>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Slab Definition: </label>
							<input type="text" name="slbcalculte" id="slbcalculte" class="form-control" placeholder="Enter Price per unit">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Status: </label>
							<select class="form-control selects" name="trfstatus_ddl" id="trfstatus_ddl">
								<option value="" data-placeholder-option='true'>---Select Status---</option>
								<option value="active">Active</option>
								<option value="inactive">In-active</option>
							</select>
						</div>
						<div>
							<input type="hidden" name="txtuser" value="<?php echo $_SESSION['userid']; ?>">
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_trffs"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_trffs"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Tickets -->
<div class="modal fade" id="mdl_tickts" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Tickets Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_tickts">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="tickets_proc" value="tickets_proc">
							<input type="hidden" name="tick_id" id="tick_id">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Customer: </label>
							<?php $co->fillCombo("select p_id, people.full_name from people;","tickets_pple_ddl","Select Customer"); ?>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Meter ID: </label>
							<?php $co->fillCombo("select meters.meter_id, concat(people.full_name,' -- ',meters.meter_number) meter_info from meters, people, customers where people.p_id=customers.pple_id and customers.cus_id=meters.customer_id;","meter_info_ddl","Select Meter ID"); ?>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Title: </label>
							<input type="text" name="tickttle" id="tickttle" class="form-control" placeholder="Enter title">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Description: </label>
							<textarea class="form-control" name="tickdesc" id="tickdesc" placeholder="Enter description" required></textarea>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Status: </label>
							<select class="form-control selects" name="tickstts_ddl" id="tickstts_ddl">
								<option value="" data-placeholder-option='true'>---Select Status---</option>
								<option value="open">Open</option>
								<option value="assigned">Assigned</option>
								<option value="in_progress">In-progress</option>
								<option value="resolved">Resolved</option>
							</select>
						</div>
						<div>
							<input type="hidden" name="txtuser" value="<?php echo $_SESSION['userid']; ?>">
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_tickts"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_tickts"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Outages -->
<div class="modal fade" id="mdl_outgss" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Outages Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_outgss">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="outages_proc" value="outages_proc">
							<input type="hidden" name="out_id" id="out_id">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Start Time: </label>
							<input type="text" class="form-control" name="strttime_dt" id="strttime_dt" placeholder="Start Time" required>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">End Time: </label>
							<input type="text" class="form-control" name="enddtime_dt" id="enddtime_dt" placeholder="End Time" required>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Area: </label>
							<input type="text" name="outgarea" id="outgarea" class="form-control" placeholder="Area will effect" required>
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Description: </label>
							<textarea class="form-control" name="outgdesc" id="outgdesc" placeholder="Enter description" required></textarea>
						</div>
						<div>
							<input type="hidden" name="txtuser" value="<?php echo $_SESSION['userid']; ?>">
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_outgss"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_outgss"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Meters -->
<div class="modal fade" id="mdl_mtrs" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Meters Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_mtrs">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="meters_proc" value="meters_proc">
							<input type="hidden" name="meter_id" id="meter_id">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Customer Name: </label>
							<?php $co->fillCombo("select cus_id, people.full_name from people, customers where people.p_id=customers.pple_id","cust_mtr_sel_dd","Select Customer"); ?>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Meter Number: </label>
							<input type="text" name="metnumber" id="metnumber" class="form-control" placeholder="0" readonly required disabled>
						</div>
						<div class="col-md-8 mb-2">
							<label class="form-label">Installation Date: </label>
							<input type="text" id="mtrintll_date" name="mtrintll_date" class="form-control" placeholder="Select a date" required>
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">Installation Status: </label>
							<select class="form-control" name="mtrinst_stts" id="mtrinst_stts" disabled>
								<option value="" data-placeholder-option='true'>---Select Status---</option>
								<option value="installed" selected>Installed</option>
								<option value="removed">Removed</option>
								<option value="faulty">Faulty</option>
							</select>
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">Location: </label>
							<input type="text" name="loctiontxt" id="loctiontxt" class="form-control" placeholder="Enter location">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Last Reading: </label>
							<input type="number" name="lstrding" id="lstrding" class="form-control" readonly required value="0" disabled>
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_mtrs"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_mtrs"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Meter_reading -->
<div class="modal fade" id="mdl_mtrsead" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Meter Reading Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_mtrsead">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="meter_readings_proc" value="meter_readings_proc">
							<input type="hidden" name="m_r_id" id="m_r_id">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Meter Info: </label>
							<?php $co->fillCombo("select meter_id, concat(people.full_name,' -- ',meter_number) meter_info from meters, people, customers where people.p_id=customers.pple_id and customers.cus_id=meters.customer_id","cust_mtr_read_sel_dd","Select Meter Info"); ?>
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">Reading Decimal: </label>
							<input type="number" step="0.01" name="reddcml" id="reddcml" class="form-control" placeholder="Enter reading decimal" required>
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">Reading Date: </label>
							<input type="text" id="mtred_date" name="mtred_date" class="form-control" placeholder="Select a date">
						</div>
						<div class="col-md-12 mb-2">
							<input type="hidden" name="txtuser" value="<?php echo $_SESSION['userid']; ?>">
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_mtrsead"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_mtrsead"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Bills -->
<div class="modal fade" id="mdl_blss" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Bills Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_blss">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="bills_proc" value="bills_proc">
							<input type="hidden" name="bill_id" id="bill_id">
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">Customer Name: </label>
							<?php $co->fillCombo("select cus_id, people.full_name from people, customers where people.p_id=customers.pple_id","cust_bill_sel_dd","Select Customer"); ?>
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">Meter Info: </label>
							<select id="bill_mtr_read_sel_dd" name="bill_mtr_read_sel_dd" class="form-select selects">
								<option value="">Select Meter Info</option>
							</select>
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">Start Date: </label>
							<input type="text" id="prdstart_date" name="prdstart_date" class="form-control" placeholder="Select a date" required>
						</div>
						<div class="col-md-6 mb-2">
							<label class="form-label">End Date: </label>
							<input type="text" id="prdend_date" name="prdend_date" class="form-control" placeholder="Select a date" required>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Privious Read: </label>
							<input type="number" id="prvosread" class="form-control" disabled>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Current Read: </label>
							<input type="number" id="currntread" class="form-control" disabled>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Total Units: </label>
							<input type="number" name="ttlunits" id="ttlunits" class="form-control" readonly required>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Sales Tax: </label>
							<input type="number" id="sales_tax" class="form-control"disabled value="5%">
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Amount: </label>
							<input type="number" name="ttlbilamonts" id="ttlbilamonts" class="form-control" readonly required>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Deadline Date: </label>
							<input type="text" id="dedline_date" name="dedline_date" class="form-control" placeholder="Select a date" required>
						</div>
						<div class="col-md-12 mb-2">
							<input type="hidden" name="txtuser" value="<?php echo $_SESSION['userid']; ?>">
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_blss"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_blss"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Bills -->
<div class="modal fade" id="mdl_pymnts" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Payment Form</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form id="frm_pymnts">
					<div class="row">
						<div class="col-md-12">
							<input type="hidden" name="payments_proc" value="payments_proc">
							<input type="hidden" name="pay_id" id="pay_id">
						</div>
						<div class="col-md-12 mb-2">
							<label class="form-label">Bill Info: </label>
							<?php $co->fillCombo("select bill_id, concat(people.full_name,' - ', meters.meter_number,' - ',consumption,' - ', '$',amount_due) from people, customers, meters, bills where people.p_id=customers.pple_id and customers.cus_id=bills.cus_id and meters.meter_id=bills.meter_id","cus_bil_paymnt_ddl","Select Bill"); ?>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Total Amount: </label>
							<input type="number" id="pymnt_total" class="form-control" disabled>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Paid Amount: </label>
							<input type="number" name="paidamount" id="paidamount" class="form-control" required>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Remaining: </label>
							<input type="number" id="remynedamount" class="form-control" disabled>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Status: </label>
							<select class="form-select" id="pymnt_status" disabled>
								<option value="unpaid">Unpaid</option>
								<option value="partial">Partial Paid</option>
								<option value="paid">Full Paid</option>							
							</select>
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Deposit Account: </label>
							<?php $co->fillCombo("select acc_no, concat(acc_num,' - ',institution) from accounts","pymntaccount","Select Account"); ?>
						</div>						
						<div class="col-md-4 mb-2">
							<label class="form-label">Method: </label>
							<input type="text" id="pymntmethod" name="pymntmethod" class="form-control" placeholder="Enter method">
						</div>
						<div class="col-md-4 mb-2">
							<label class="form-label">Reference: </label>
							<input type="number" name="ttlbilamonts" id="ttlbilamonts" class="form-control" required>
						</div>
						<div class="col-md-12 mb-2">
							<input type="hidden" name="txtuser" value="<?php echo $_SESSION['userid']; ?>">
						</div>
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x"></i>Close</button>
				<button type="button" class="btn btn-success" id="btn_update_pymnts"><i class="bx bx-edit"></i>Update Data</button>
				<button type="button" class="btn btn-primary" id="btn_save_pymnts"><i class="bx bx-save"></i>Save Data</button>
			</div>
		</div>
	</div>
</div>