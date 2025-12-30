<script>
	ALL("mdl_addrss","select * from address where add_no=");
	ALL("mdl_pples","select p_id, full_name, tell, email, add_no, image from people where p_id=");
	ALL("mdl_ctmrs","select * from customers where cus_id=");
	ALL("mdl_mtrs","select * from meters where meter_id=");
	ALL("mdl_mtrsead","select * from meter_readings where m_r_id=");
	ALL("mdl_accnts","select * from accounts where acc_no=");
	ALL("mdl_usrss","select * from users where user_id=");
	ALL("mdl_tickts","select * from tickets where tick_id=");
	ALL("mdl_outgss","select * from outages where out_id=");
	ALL("mdl_trffs","select * from tariffs where tar_id=");
	ALL("mdl_blss","select bill_id, cus_id, meter_id, period_start, period_end, consumption, amount_due, due_date from bills where bill_id=");
	ALL("mdl_pymnts","select * from payments where pay_id=");
</script>


<script>
	// Sidebar Search TextBox
	const searchInput = document.getElementById('sidebarSearch');
	const menuItems = document.querySelectorAll('#menu > li');
	searchInput.addEventListener('keyup', function () {
		let filter = this.value.toLowerCase();
		let isSearching = filter.length > 0;
		menuItems.forEach(parent => {
			let parentTitle = parent.querySelector('.menu-title')?.textContent.toLowerCase() || '';
			let subMenu = parent.querySelector('ul');
			let subItems = parent.querySelectorAll('ul li');
			let parentMatch = parentTitle.includes(filter);
			let anyChildMatch = false;
        // --- Filter child items ---
			subItems.forEach(child => {
				let childText = child.textContent.toLowerCase();
				let match = childText.includes(filter);
				if (parentMatch) {
                // If parent matches, show all children
					child.style.display = "";
				} else {
                // If parent doesn't match, hide/show based on child match
					child.style.display = match ? "" : "none";
				}
				if (match) anyChildMatch = true;
			});
        // --- Show parent based on match ---
			parent.style.display = (parentMatch || anyChildMatch) ? "" : "none";
        // --- Expand parent when parent OR children match ---
			if (subMenu) {
				if ((parentMatch || anyChildMatch) && isSearching) {
					parent.classList.add("mm-active");
					subMenu.classList.add("mm-show");
				} else if (!isSearching) {
					parent.classList.remove("mm-active");
					subMenu.classList.remove("mm-show");
				}
			}
		});
	});
	
	// Date and Time Function
	function updateDateTime() {
		const now = new Date();
	    // Day names
		const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
		const dayName = days[now.getDay()];
	    // Month names
		const months = ["January","February","March","April","May","June","July","August","September","October","November","December"];
		const monthName = months[now.getMonth()];
		const date = now.getDate();
		const year = now.getFullYear();
	    // Hours, minutes, seconds with AM/PM
		let hours = now.getHours();
		const minutes = now.getMinutes().toString().padStart(2, '0');
		const seconds = now.getSeconds().toString().padStart(2, '0');
		const ampm = hours >= 12 ? 'PM' : 'AM';
	    hours = hours % 12 || 12; // convert 0 to 12
	    const timeString = `${hours}:${minutes}:${seconds} ${ampm}`;
	    const fullDateTime = `${dayName}, ${monthName} ${date}, ${year} | ${timeString}`;
	    document.getElementById("datetime").textContent = fullDateTime;
	}
	// Update every second
	setInterval(updateDateTime, 1000);
	updateDateTime(); // initial call
</script>

<script>
	// Photo Displayer
	document.getElementById("photoInput").addEventListener("change", function () {
		const file = this.files[0];
		if (file) {
			const reader = new FileReader();
			reader.onload = function (e) {
				document.getElementById("previewImage").src = e.target.result;
			}
			reader.readAsDataURL(file);
		}
	});
</script>

<script>
	// Phone Number Limiter
	$(document).ready(function () {
		const max = 10;
		$(".numInput").on("input", function () {
			let val = $(this).val();
        // Limit to max digits
			if (val.length > max) {
				val = val.slice(0, max);
				$(this).val(val);
			}
        // Update counter display
			$(".numCount").text(val.length + "/" + max);
		});
	});
</script>


<script>
	// Data Picker initialization
	$(".date_picker").flatpickr({
		dateFormat: "Y-m-d",
		altInput: true,
		altFormat: "F j, Y",
		allowInput: true,
		defaultDate: null,
	});

	// Select2 initialization
	flatpickr("#datepicker", {
		dateFormat: "Y-m-d",
		allowInput: true
	});

	$(document).ready(function(){
		$(".btn_new_mtrs").click(function(){
			$.post("config/search.php", { 
				qry: "SELECT CONCAT('MTR-', LPAD( COALESCE( MAX(CAST(SUBSTRING(meter_number, 5) AS UNSIGNED)), 0) + 1, 6, '0')) AS next_meter FROM meters"
			}, function(res){
				
            // Remove comma and whitespace
				let nextMeter = res.replace(/[^0-9]/g, '').trim();
				// alert(nextMeter);
            // Set the input value
				$("#mdl_mtrs #metnumber").val('MTR-'+nextMeter);
			});
		});
	});

</script>

<!-- Bills Management -->
<script>
	$(document).ready(function(){
		// Initialize Select2 if not already initialized
		$("#cust_bill_sel_dd, #bill_mtr_read_sel_dd").select2({
			theme: 'bootstrap-5', 
			tags: false, 
			dropdownParent: $('#mdl_blss')
		});

		$("#cust_bill_sel_dd").on("change", function () {
			let cus_id = $(this).val();

			if (!cus_id) {
				$("#bill_mtr_read_sel_dd").html(
					"<option value=''>Select Meter Info</option>"
					);
				return;
			}

			$.post("config/fillcombo.php", {
				action: "customer_meters",
				cus_id: cus_id
			}, function (res) {
				$("#bill_mtr_read_sel_dd").html(res);
			});
		});


		$("#bill_mtr_read_sel_dd").on("change", function() {
			let meterId = $(this).val();
			if (!meterId) return;

			$.post("config/search.php", {
				qry: "CALL getPreviousCurentRead('"+meterId+"')"
			}, function(res) {

        // Assuming your search.php returns CSV like: previous,current
			let data = res.trim().split(",");  // split CSV

			let previous = data[0] || 0;
			let current  = data[1] || '';

			// alert("Previous: " + previous + "\nCurrent: " + current);

			$("#prvosread").val(previous);
			$("#currntread").val(current);

        // Reset consumption field if you have one
			let total_units=current-previous;
			$("#ttlunits").val(total_units);

			let rate=(total_units*0.73);

			let tax=Math.trunc(rate*5)/100;
			$("#sales_tax").val(tax);

		// Total amount
			$("#ttlbilamonts").val(rate+tax);
		});
		});
	});

</script>
<!-- 
/*
SELECT 
    mr_current.reading_decimal - IFNULL(mr_previous.reading_decimal, 0) AS consumption
FROM 
    meter_readings mr_current
LEFT JOIN 
    meter_readings mr_previous 
    ON mr_previous.meter_id = mr_current.meter_id 
    AND mr_previous.reading_date = (
        SELECT MAX(reading_date) 
        FROM meter_readings 
        WHERE meter_id = mr_current.meter_id 
        AND reading_date < mr_current.reading_date
    )
WHERE 
    mr_current.meter_id = 1
ORDER BY 
    mr_current.reading_date DESC
LIMIT 1;
*/ -->
//<!--  $(document).ready(function(){
	//     // Initialize Select2 if not already initialized
	//     $("#cust_bill_sel_dd").select2({
	//         theme: 'bootstrap-5', 
	//         tags: false, 
	//         dropdownParent: $('#mdl_blss')
	//     });

	//     // Bind change event
	//     $("#cust_bill_sel_dd").on("change", function(){
	//         let selectedCustomerId = $(this).val();
	//         if(!selectedCustomerId) return; // placeholder selected
	//         alert("Selected Customer ID: " + selectedCustomerId);
	//     });
	// }); -->