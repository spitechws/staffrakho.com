(function ($) {
    "use strict";

    //===== Prealoader

    $(window).on("load", function () {
        $(".spinner_body").delay(500).fadeOut(500);
    });

    // Wow Js
    new WOW().init();

    // Add Data Table
    $(document).ready(function () {
        $("#userTable").DataTable({});
        $("#roleTable").DataTable({});

        $(".data-table").DataTable({
            lengthMenu: [
                [10, 25, 50, 100, 1000],
                [10, 25, 50, 100, 1000],
            ],
        });
        var table = $(".data-table").DataTable();
        var tableId = table.table().node().id;

        // Select/Deselect All
        $("#selectAll").on("click", function () {
            $(".rowCheckbox").prop("checked", this.checked);
        });

        // Uncheck 'Select All' if any checkbox is unchecked
        $(document).on("click", ".rowCheckbox", function () {
            if (!this.checked) {
                $("#selectAll").prop("checked", false);
            } else if (
                $(".rowCheckbox:checked").length === $(".rowCheckbox").length
            ) {
                $("#selectAll").prop("checked", true);
            }
        });

        // Bulk Delete Action
        $("#applyAction").on("click", function () {
            const action = $("#bulkAction").val();

            if (action === "delete") {
                // Collect all selected user IDs
                let selectedIds = [];
                $(".rowCheckbox:checked").each(function () {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    alert("No users selected.");
                    return;
                }

                // Confirm action
                if (
                    !confirm("Are you sure you want to delete selected users?")
                ) {
                    return;
                }
                deletedSelectedUsers(table, selectedIds, tableId);
            }
        });
    });

    //delete selected users
    function deletedSelectedUsers(table, selectedIds, tableId) {
        var userType = "";
        if (tableId == "seekerTable") {
            userType = "seeker";
        } else if (tableId == "employerTable") {
            userType = "employer";
        }
        $.ajax({
            url: BASR_URL + "/dashboard/bulk-delete",
            method: "DELETE",
            contentType: "application/json",
            data: JSON.stringify({ ids: selectedIds, user_type: userType }),
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                // On success, remove rows from the table
                $(".rowCheckbox:checked").each(function () {
                    table.row($(this).closest("tr")).remove().draw();
                });
                $("#selectAll").prop("checked", false);
                alert("Selected users deleted successfully.");
            },
            error: function (xhr) {
                alert("An error occurred while deleting users.");
                console.error(xhr.responseText);
            },
        });
    }

    // Left side Toggle Function

    $("#nav-toggle").on("click", function () {
        $(".cta").toggleClass("active");
        // $('#menu-action').toggleClass('active');
        $(".left-sidebar").toggleClass("active");
        $(".page-content-wrapper").toggleClass("active");
        $(this).toggleClass("active");
    });

    // Image preview uploader js
    // For Only Profile Photo upload
    function profileURLfind(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $("#preview-thumb").attr("src", e.target.result);
                $("#preview-thumb").hide();
                $("#preview-thumb").fadeIn(650);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    $("#file-input-profile").change(function () {
        profileURLfind(this);
    });

    // Image preview uploader js
    // For Only Favicon upload
    function readFaviconURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $("#preview-favicon").attr("src", e.target.result);
                $("#preview-favicon").hide();
                $("#preview-favicon").fadeIn(650);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    $("#file-input-favicon").change(function () {
        readFaviconURL(this);
    });

    // Image preview uploader js
    // For Website logo upload
    function readLogoURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $("#preview-thumb").attr("src", e.target.result);
                $("#preview-thumb").hide();
                $("#preview-thumb").fadeIn(650);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    $("#file-input-logo").change(function () {
        readLogoURL(this);
    });

    // Toggle jquery Mobile
    $(document).ready(function () {
        $("#toggle-button").click(function () {
            $("#toggle-user-menu").slideToggle("fast");
        });
    });

    // Add current class
    jQuery(document).ready(function () {
        $(
            "#left-sidebar-section .left-sidebar ul li a.dropdown-item-list"
        ).click(function () {
            $(
                "#left-sidebar-section .left-sidebar ul li a.dropdown-item-list"
            ).removeClass("current");
            $(this).addClass("current");
        });
    });

    // CkEditor Install
    ClassicEditor.create(document.querySelector("#editor")).catch((error) => {
        console.error(error);
    });
})(jQuery);
