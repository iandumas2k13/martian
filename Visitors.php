<?php

require_once("layout/layout_top.php");
require_once("access/connection.php");


?>

<script>

$(document).ready(function() {
    fnLoadVisitorList();
    })
     function fnLoadVisitorList() {
        $("#main-panel").html("<h6>Please wait...</h6>");
        $.get("partial/visitorlist.php", function(e) {
            $("#main-panel").html(e);
        })
    }
    </script>
<div class="row">
    <div class="col-12" id="main-panel">

    </div>`
</div>



<script>
    function fnVisitMartian(visitors_id) {
    var myModal = new bootstrap.Modal($('#modal-martian'), {
        backdrop: "static",
        focus: true
    });
    myModal.show();
    $('#modal-martian .modal-title').html("Visit to Martian");
    $('#modal-martian .modal-body').html("<h6>Please wait...</h6>");

    $.get("partial/visitTomartian.php", {
        visitors_id: visitors_id
    }, function(e) {
        $('#modal-martian .modal-body').html(e);
    });
}

function fnEditVisitor(visitors_id) {
   
    var myModal = new bootstrap.Modal($('#modal-martian'), {
        backdrop: "static",
        focus: true
    });

    myModal.show();
    $('#modal-martian .modal-title').html("Visitor Information");
    $('#modal-martian .modal-body').html("<h6>Please wait...</h6>");

    $.get("partial/visitordetails.php", {
        visitors_id: visitors_id
    }, function(e) {
        $('#modal-martian .modal-body').html(e);
    });
}

function fnDeleteVisitor(visitor_id) {
        Swal.fire({
            title: 'Delete Visitor',
            text: "Are you sure?",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '<i class="fas fa-thumbs-up"></i>&nbsp; Delete',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                var url = "data/deletevisitor.php";

                const data = new URLSearchParams();
                data.append("visitor_id", visitor_id);

                return fetch(url, { method: 'post', body: data, })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(response.statusText)
                        }
                        return response.text();
                    })
                    .catch(error => {
                        Swal.showValidationMessage(
                            `Request failed: ${error}`
                        )
                    });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                if (result.value == "success") {
                    fnLoadVisitorList();
                    JToast("success", "Success", "visitor has been deleted.");
                } 
                else {
                    JToast("error", "Error", "Server error, please try again.");
                }
            }
        });
    }
    </script>



<div id="modal-martian" class="modal fade" tabindex="-1">
    <form method="POST" id="frm-martian" class="modal-dialog needs-validation" novalidate>
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </div>
    </form>
</div>


