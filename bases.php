<?php

require_once("layout/layout_top.php");

?>

<div class="row">
    <div class="col-12" id="main-panel">

    </div>
</div>

<script>
    $(document).ready(function() {
     
        fnLoadBaseList();
        $("#nav-bases").addClass("active");
    })

    function fnLoadBaseList() {
        $("#main-panel").html("<h6>Please wait...</h6>");
        $('#modal-martian .modal-title').html("Base Information");
        $.get("partial/baselist.php", function(e) {
            $("#main-panel").html(e);
        })
    }

    function fnViewBaseDetails(base_id) {
        $("#main-panel").html("<h6>Please wait...</h6>");
        $('#modal-martian .modal-title').html("Base Information");
        $.get("partial/martianlist.php", {
            base_id: base_id
        }, function(e) {
            $("#main-panel").html(e);
        });
    }

    function fnEditBase(base_id) {
        var myModal = new bootstrap.Modal($('#modal-base'), {
            backdrop: "static",
            focus: true
        });
        myModal.show();
        $('#modal-base .modal-body').html("<h6>Please wait...</h6>");
        $('#modal-martian .modal-title').html("Base Information");
        $.get("partial/basedetails.php", {
            base_id: base_id
        }, function(e) {
            $('#modal-base .modal-body').html(e);
        });
    }

    function fnEditMartian(martian_id, base_id) {
        $('.modal-footer').show()
        var myModal = new bootstrap.Modal($('#modal-martian'), {
            backdrop: "static",
            focus: true
        });
        myModal.show();
        $('#modal-martian .modal-body').html("<h6>Please wait...</h6>");
        $('#modal-martian .modal-title').html("Martian Information");
        $.get("partial/martiandetails.php", {
            martian_id: martian_id,
            base_id: base_id
        }, function(e) {
            $('#modal-martian .modal-body').html(e);
        });
    }
    function fnViewVisitor(martian_id) {
        var myModal = new bootstrap.Modal($('#modal-martian'), {
            backdrop: "static",
            focus: true
        });
        myModal.show();
        $('.modal-footer').hide()
        $('#modal-martian .modal-body').html("<h6>Please wait...</h6>");
        $('#modal-martian .modal-title').html("Visitor List");

        $.get("partial/martianvisitlist.php", {
            martian_id: martian_id
        }, function(e) {
            $('#modal-martian .modal-body').html(e);
        });
    }

    

    function fnDeleteMartian(martian_id, base_id) {
        Swal.fire({
            title: 'Delete Martian',
            text: "Are you sure?",
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '<i class="fas fa-thumbs-up"></i>&nbsp; Delete',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                var url = "data/deletemartian.php";

                const data = new URLSearchParams();
                data.append("martian_id", martian_id);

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
                    fnViewBaseDetails(base_id);
                    JToast("success", "Success", "Martian has been deleted.");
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
                <h5 class="modal-title">Martian</h5>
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

<div id="modal-base" class="modal fade" tabindex="-1">
    <form method="POST" id="frm-base" class="modal-dialog needs-validation" novalidate>
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Base</h5>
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

<?php

require_once("layout/layout_bottom.php");

?>