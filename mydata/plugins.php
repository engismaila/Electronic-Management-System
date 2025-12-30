<!-- Bootstrap JS -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<!--plugins-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js"></script>
<script src="assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="assets/plugins/apexcharts-bundle/js/apexcharts.min.js"></script>
<script src="assets/plugins/chartjs/js/Chart.min.js"></script>
<script src="assets/plugins/chartjs/js/Chart.extension.js"></script>
<script src="assets/js/index.js"></script>
<!-- Date Picker -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Datatable -->
<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!--app JS-->
<script src="assets/js/app.js"></script>
<script>'undefined'=== typeof _trfq || (window._trfq = []);'undefined'=== typeof _trfd && (window._trfd=[]),_trfd.push({'tccl.baseHost':'secureserver.net'},{'ap':'cpsh-oh'},{'server':'p3plzcpnl509132'},{'dcenter':'p3'},{'cp_id':'10399385'},{'cp_cl':'8'}) // Monitoring performance to make your website faster. If you want to opt-out, please contact web hosting support.</script>
<script src='../../../signals/js/clients/scc-c2/scc-c2.min.js'></script>
<script type="text/javascript">

	$(document).ready(function(){
		$.fn.dataTableExt.sErrMode = 'throw';
		$('.tbless').DataTable({aaSorting: [[0, 'asc']]});
		md.initDashboardPageCharts();
		md.initVectorMap();
	});

	function ALL(mdlname,qry){

		var tblname=mdlname.replace("mdl_","");

		// BTN Edit click
		$(document).on("click", ".btn_edit_" + tblname, function () {
    	// Remove validation styles & messages
			var form = $("#frm_" + tblname);
			form.find(":input").removeClass("is-invalid is-valid");
			$(".invalid-feedback").remove();

			var up_id = $(this).val();
			$("#btn_save_" + tblname).hide();
			$("#btn_update_" + tblname).show();
			$("#" + mdlname).modal("show");

			var sql = qry + up_id;

			$.post("config/search.php", { qry: sql }, function (res) {
				alert(res);
        	// Split CSV and remove trailing empty elements
				var array = res.split(",").filter(el => el !== "");
				var i = 0;
        	// Populate inputs
				form.find(":input").each(function () {
					if (this.id && this.type !== "button" && this.type !== "submit") {
						var value = array[i] || "";
						if (this.type === "file") {
                    // Show existing file name next to input
							$("#" + this.id + "_name").text(value);
						} else if ($(this).hasClass("selects")) {
							$(this).val(value).trigger("change");
						} else if (this.type === "radio" || this.type === "checkbox") {
							$(this).prop("checked", $(this).val() == value);
						} else {
							$(this).val(value);
						}
						i++;
					}
				});
		        // ✅ Update image preview
		        var imgValue = array[5] || ""; // 0-based index
				if (imgValue) {
				    $("#previewImage").attr("src", "assets/images/" + imgValue); // adjust path
				} else {
				    $("#previewImage").attr("src", $("#previewImage").attr("data-default"));
				}
		    });
		});

		// BTN New click
		$(document).on("click", ".btn_new_" + tblname, function () {

			$("#btn_save_" + tblname).show();
			$("#btn_update_" + tblname).hide();
			$("#" + mdlname).modal("show");

			let frm = $("#frm_" + tblname);

   			// 1️⃣ Reset native form fields
			frm[0].reset();

    		// 2️⃣ Reset ALL Select2 fields properly
			frm.find("select.selects").each(function () {
				$(this).val(null).trigger("change");
			});

    		// 3️⃣ Remove validation styles
			frm.find(".is-invalid, .is-valid").removeClass("is-invalid is-valid");

    		// 4️⃣ Remove validation messages
			frm.find(".invalid-feedback").remove();

    		// 5️⃣ Reset file inputs
			frm.find("input[type='file']").val("");

    		// 6️⃣ Reset image previews
			frm.find("img[data-preview]").each(function () {
				const defaultImg = $(this).attr("data-default");
				if (defaultImg) {
					$(this).attr("src", defaultImg);
				}
			});
		});

		// Save function
		$(document).on("click", "#btn_save_" + tblname, function (e) {
			e.preventDefault();

			let hasError = false;
			let firstInvalid = null;
			const form = $("#frm_" + tblname);
			const btnSave = $(this);

    // 🔄 SPINNER
			const spinner = btnSave.find(".spinner-border");

			const oper = "insert";

    /* ------------------------
       UNIVERSAL VALIDATION UI
    -------------------------*/
			function setInvalid(el, msg) {
				el.removeClass("is-valid").addClass("is-invalid");
				if (el.hasClass("select2-hidden-accessible")) {
					el.next(".select2-container").find(".select2-selection")
					.removeClass("is-valid").addClass("is-invalid");
				}
				if (!el.next(".invalid-feedback").length) {
					el.after(`<div class="invalid-feedback">${msg}</div>`);
				}
				if (!firstInvalid) firstInvalid = el;
			}

			function setValid(el) {
				el.removeClass("is-invalid").addClass("is-valid");
				if (el.hasClass("select2-hidden-accessible")) {
					el.next(".select2-container").find(".select2-selection")
					.removeClass("is-invalid").addClass("is-valid");
				}
				el.next(".invalid-feedback").remove();
			}

    /* ------------------------
       TEXT INPUT VALIDATION
    -------------------------*/
			form.find(":input:not(:hidden, select, [type='file'])").each(function () {
				let v = $(this).val().trim();
				if (v === "") {
					setInvalid($(this), "This field is required.");
					hasError = true;
				} else {
					setValid($(this));
				}
			});

    /* ------------------------
       EMAIL VALIDATION
    -------------------------*/
			form.find('input[type="email"]').each(function () {
				let v = $(this).val().trim();
				if (v === "") {
					setInvalid($(this), "This field is required.");
					hasError = true;
				} else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
					setInvalid($(this), "Please enter a valid email address.");
					hasError = true;
				} else {
					setValid($(this));
				}
			});

    /* ------------------------
       PHONE VALIDATION
    -------------------------*/
			form.find('input[type="tel"]').each(function () {
				let clean = $(this).val().replace(/\D/g, "");
				if (clean === "") {
					setInvalid($(this), "This field is required.");
					hasError = true;
				} else if (!/^06\d{8}$/.test(clean)) {
					setInvalid($(this), "Phone must start with 06 and be 10 digits.");
					hasError = true;
				} else {
					setValid($(this));
				}
			});

    /* ------------------------
       SELECT / SELECT2 VALIDATION
    -------------------------*/
			form.find("select").each(function () {
				let val = $(this).val();
				if (!val || (Array.isArray(val) && val.length === 0) ||
					$(this).find(":selected").data("placeholder-option") === true) {
					setInvalid($(this), "Please select a valid option.");
				hasError = true;
			} else {
				setValid($(this));
			}
		});

    /* ------------------------
       FILE INPUT VALIDATION
    -------------------------*/
			form.find('input[type="file"]').each(function () {
				let file = $(this).prop('files')[0];
				if (!file) {
					setInvalid($(this), "Please upload a file.");
					hasError = true;
				} else {
					setValid($(this));
				}
			});

    // ❌ STOP ON VALIDATION ERROR
			if (hasError) {
				if (firstInvalid) {
					$('html, body').animate({
						scrollTop: firstInvalid.offset().top - 100
					}, 500);

					if (firstInvalid.hasClass('select2-hidden-accessible')) {
						firstInvalid.select2('open');
					} else {
						firstInvalid.focus();
					}
				}
				return;
			}

    // 🔒 Disable button + show spinner
			btnSave.prop("disabled", true);
			spinner.removeClass("d-none");

    /* ------------------------
       AJAX PREP
    -------------------------*/
			let hasFileInput = form.find('input[type="file"]').length > 0;
			let ajaxOptions;

			if (hasFileInput) {
				let formData = new FormData(form[0]);
				form.find('input[type="file"]').each(function () {
					let file = this.files[0];
					if (file) {
						formData.append($(this).attr("name") + "_name", file.name);
					}
				});
				formData.append("oper", oper);

				ajaxOptions = {
					url: "config/all.php",
					type: "POST",
					data: formData,
					processData: false,
					contentType: false,
					cache: false
				};
			} else {
				ajaxOptions = {
					url: "config/all.php",
					type: "POST",
					data: form.serialize() + "&oper=" + encodeURIComponent(oper)
				};
			}

    /* ------------------------
       SEND REQUEST
    -------------------------*/
			$.ajax(ajaxOptions)
			.done(function (res) {
				handleResponse(res);
			})
			.fail(function () {
				showError();
			})
			.always(function () {
            // 🔓 Enable button + hide spinner
				btnSave.prop("disabled", false);
				spinner.addClass("d-none");
			});

    /* ------------------------
       RESPONSE HANDLER
    -------------------------*/
			function handleResponse(res) {
				if (res.trim() === "Inserted Successfully" || res.trim().startsWith("You sent")) {
					Swal.fire({
						title: "Good job!",
						text: res,
						icon: "success"
					});

					form.find(":input, select")
					.removeClass("is-invalid")
					.addClass("is-valid");

					$(".invalid-feedback").remove();
				} else {
					Swal.fire({
						icon: "error",
						title: "Oops...",
						text: res
					});
				}

				$("#" + mdlname).modal("hide");

				$("#tbl_id_" + tblname).load(" .tbl_cls_" + tblname, function () {
					$('#dt_' + tblname).DataTable().destroy();
					$('#dt_' + tblname).DataTable({ aaSorting: [[0, "desc"]] });
				});
			}

    /* ------------------------
       GENERIC ERROR HANDLER
    -------------------------*/
			function showError() {
				Swal.fire({
					icon: "error",
					title: "Oops...",
					text: "An error occurred while processing your request."
				});
			}
		});


		// Update function
		$(document).on("click", "#btn_update_" + tblname, function (e) {
		    e.preventDefault();
		    let hasError = false;
		    let firstInvalid = null;
		    const form = $("#frm_" + tblname);
		    const btnUpdate = $(this);

		    /* ------------------------
		       UNIVERSAL VALIDATION UI
		    -------------------------*/
		    function setInvalid(el, msg) {
		        el.removeClass("is-valid").addClass("is-invalid");
		        if (el.hasClass("select2-hidden-accessible")) {
		            el.next(".select2-container").find(".select2-selection")
		                .removeClass("is-valid").addClass("is-invalid");
		        }
		        if (!el.next(".invalid-feedback").length) {
		            el.after(`<div class="invalid-feedback">${msg}</div>`);
		        }
		        if (!firstInvalid) firstInvalid = el;
		    }

		    function setValid(el) {
		        el.removeClass("is-invalid").addClass("is-valid");
		        if (el.hasClass("select2-hidden-accessible")) {
		            el.next(".select2-container").find(".select2-selection")
		                .removeClass("is-invalid").addClass("is-valid");
		        }
		        el.next(".invalid-feedback").remove();
		    }

		    /* ------------------------
		       TEXT INPUT VALIDATION
		    -------------------------*/
		    form.find(":input:not(:hidden, select, [type='file'])").each(function () {
		        let v = $(this).val().trim();
		        if (v === "") {
		            setInvalid($(this), "This field is required.");
		            hasError = true;
		        } else {
		            setValid($(this));
		        }
		    });

		    /* ------------------------
		       EMAIL VALIDATION
		    -------------------------*/
		    form.find('input[type="email"]').each(function () {
		        let v = $(this).val().trim();
		        if (v === "") {
		            setInvalid($(this), "This field is required.");
		            hasError = true;
		        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
		            setInvalid($(this), "Please enter a valid email address.");
		            hasError = true;
		        } else {
		            setValid($(this));
		        }
		    });

		    /* ------------------------
		       PHONE VALIDATION (06 + 10 digits)
		    -------------------------*/
		    form.find('input[type="tel"]').each(function () {
		        let clean = $(this).val().replace(/\D/g, "");
		        if (clean === "") {
		            setInvalid($(this), "This field is required.");
		            hasError = true;
		        } else if (!/^06\d{8}$/.test(clean)) {
		            setInvalid($(this), "Phone must start with 06 and be 10 digits.");
		            hasError = true;
		        } else {
		            setValid($(this));
		        }
		    });

		    /* ------------------------
		       SELECT + SELECT2 VALIDATION
		    -------------------------*/
		    form.find("select").each(function () {
		        let val = $(this).val();
		        if (!val || (Array.isArray(val) && val.length === 0) || $(this).find(":selected").data("placeholder-option") === true) {
		            setInvalid($(this), "Please select a valid option.");
		            hasError = true;
		        } else {
		            setValid($(this));
		        }
		    });

		    /* ------------------------
		       FILE INPUT VALIDATION
		    -------------------------*/
		    form.find('input[type="file"]').each(function () {
		        let file = $(this).prop('files')[0];
		        if (!file) {
		            setInvalid($(this), "Please upload a file.");
		            hasError = true;
		        } else {
		            setValid($(this));
		        }
		    });

		    // ❌ Stop if validation failed and scroll to first invalid field
		    if (hasError) {
		        if (firstInvalid) {
		            $('html, body').animate({
		                scrollTop: firstInvalid.offset().top - 100
		            }, 500);
		            if (!firstInvalid.hasClass('select2-hidden-accessible')) {
		                firstInvalid.focus();
		            } else {
		                firstInvalid.select2('open');
		            }
		        }
		        return;
		    }

		    // ✅ Disable update button
		    btnUpdate.prop("disabled", true);

		    // Prepare form data
		    let hasFileInput = form.find('input[type="file"]').length > 0;
		    let ajaxOptions;

		    if (hasFileInput) {
		        let formData = new FormData(form[0]);
		        form.find('input[type="file"]').each(function () {
		            let file = this.files[0];
		            formData.append($(this).attr("name") + "_name", file ? file.name : '');
		        });
		        formData.append('oper', 'update');

		        ajaxOptions = {
		            url: "config/all.php",
		            type: "POST",
		            data: formData,
		            processData: false,
		            contentType: false,
		            cache: false
		        };
		    } else {
		        ajaxOptions = {
		            url: "config/all.php",
		            type: "POST",
		            data: form.serialize() + "&oper=update"
		        };
		    }

		    // Send request
		    $.ajax(ajaxOptions)
		        .done(function (res) {
		            handleResponse(res);
		        })
		        .fail(function () {
		            showError();
		        })
		        .always(function () {
		            btnUpdate.prop("disabled", false);
		        });

		    /* ------------------------
		       RESPONSE HANDLER
		    -------------------------*/
		    function handleResponse(res) {
		        if (res.trim() === "Updated Successfully") {
		            Swal.fire({
		                title: "Good job!",
		                text: res,
		                icon: "success"
		            });
		            form.find(":input, select").removeClass("is-invalid").addClass("is-valid");
		            $(".invalid-feedback").remove();
		        } else {
		            Swal.fire({
		                icon: "error",
		                title: "Oops...",
		                text: res
		            });
		        }

		        $("#" + mdlname).modal('hide');

		        // Refresh table
		        $("#tbl_id_" + tblname).load(" .tbl_cls_" + tblname, function () {
		            $('#dt_' + tblname).DataTable().destroy();
		            $('#dt_' + tblname).DataTable({ aaSorting: [[0, 'desc']] });
		        });
		    }

		    /* ------------------------
		       GENERIC ERROR HANDLER
		    -------------------------*/
		    function showError() {
		        Swal.fire({
		            icon: "error",
		            title: "Oops...",
		            text: "An error occurred while processing your request."
		        });
		    }
		});

		// Delete function
		$(document).on("click", ".btn_remove_" + tblname, function () {
		    var del_id = $(this).val();
		    var sql = qry + del_id;

		    // ✅ Step 1: Fetch record details including the file path/name
		    $.post("config/search.php", "qry=" + sql, function (res) {
		    	alert(res);
		        var array = res.split(",");
		        var a = 0;

		        // ✅ Step 2: Populate form inputs
		        $('#frm_' + tblname).find(':input').each(function () {
		            if (this.id !== "" && this.type !== "button" && this.type !== "submit") {
		                $("#" + this.id).val(array[a]);
		                a++;
		            }
		        });

		        // ✅ Step 3: Empty file inputs if there are any
		        $("#frm_" + tblname).find('input[type="file"]').each(function () {
		            $(this).val(''); // Set file input value to empty for deletion
		        });

		        $('.selects').trigger('change'); // Update selects if needed
		    });

		    // ✅ Step 4: Confirm deletion
		    Swal.fire({
		        title: "Are you sure?",
		        text: "You won't be able to revert this!",
		        icon: "warning",
		        showCancelButton: true,
		        confirmButtonColor: "#3085d6",
		        cancelButtonColor: "#d33",
		        confirmButtonText: "Yes, delete it!"
		    }).then((result) => {
		        if (result.isConfirmed) {
		            // ✅ Step 5: Prepare FormData for file inputs (if any)
		            let formData = new FormData($("#frm_" + tblname)[0]);

		            // Check if the form contains any file inputs
		            $("#frm_" + tblname).find('input[type="file"]').each(function () {
		                // If file input exists and is empty, pass an empty value to the file input in FormData
		                if ($(this)[0].files.length === 0) {
		                    formData.append($(this).attr('name'), ''); // Pass empty value if file input is empty
		                }
		            });

		            // ✅ Append the operation type at the end
		            formData.append('oper', 'delete');

		            $.ajax({
		                url: "config/all.php",
		                type: "POST",
		                data: formData,
		                processData: false, // Prevent jQuery from processing the data
		                contentType: false, // Prevent jQuery from setting content type
		                success: function (res) {
		                    handleResponse(res);
		                },
		                error: function () {
		                    showError();
		                }
		            });
		        }
		    });

		    // ✅ Function to handle success response
		    function handleResponse(res) {
		        if (res.trim() === "Deleted Successfully" || res.trim().startsWith("User")) {
		            Swal.fire({
		                title: "Good job!",
		                text: res,
		                icon: "success"
		            });
		        } else {
		            Swal.fire({
		                icon: "error",
		                title: "Oops...",
		                text: res
		            });
		        }

		        // ✅ Reload the table after deletion
		        $("#tbl_id_" + tblname).load(" .tbl_cls_" + tblname, function () {
		            $('#dt_' + tblname).DataTable().destroy();
		            $('#dt_' + tblname).DataTable({ aaSorting: [[0, 'desc']] });
		        });
		    }

		    // ✅ Function to handle errors
		    function showError() {
		        Swal.fire({
		            icon: "error",
		            title: "Oops...",
		            text: "An error occurred while processing your request."
		        });
		    }
		});

  	}// end of function ALL

  	function printData(){
  		var divToPrint=document.getElementById("rpt_show_PRINT");
  		newWin= window.open("");
  		newWin.document.write("<style> .table th { padding-top: 12px;padding-bottom: 12px;text-align: left;background-color: blue;color: white; } </style>"+divToPrint.outerHTML);
  		newWin.print();
  		newWin.close();
  	}
  	$(document).delegate("#btn_prt_dt_rpt","click",function(){
  		printData();
  	})
</script>