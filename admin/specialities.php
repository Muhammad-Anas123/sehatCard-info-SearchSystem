<!DOCTYPE html>
<?php
include_once('include/opendb.php');

session_start();

if (!ISSET($_SESSION['name'])) {
    header('location:admin_login.php');
}
?>
<html lang="en">

    <!-- Mirrored from dreamguys.co.in/demo/doccure/admin/specialities.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:49 GMT -->
    <head>
        <?php include("include/links.php") ?>
    </head>
    <body>

        <!-- Main Wrapper -->
        <div class="main-wrapper">

            <!-- Header -->
            <?php include("include/header.php") ?>

            <!-- /Header -->

            <!-- Sidebar -->
            <?php include("include/sidebar.php") ?>

            <!-- /Sidebar -->

            <!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">

                    <!-- Page Header -->
                    <div class="page-header">
                        <div class="row">
                            <div class="col-sm-7 col-auto">
                                <h3 class="page-title">Specialities</h3>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Specialities</li>
                                </ul>
                            </div>
                            <div class="col-sm-5 col">
                                <a href="#Add_Specialities_details" data-toggle="modal" class="btn btn-primary float-right mt-2">Add</a>
                            </div>
                        </div>
                    </div>
                    <!-- /Page Header -->
                    
                 


                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="datatable table table-hover table-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Specialities</th>
                                                    <th class="text-right">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include('include/opendb.php');
                                                $sql = "SELECT * FROM specialities ";
                                                $result = $conn->query($sql);
                                                $num=0;
                                                foreach ($result as $row) {
                                                    $num++;
                                                    $spec = $row['specialities'];
                                                    $image = $row['logo'];
                                                    ?>      
                                                    <tr>
                                                        <td><?php echo $num ?></td>

                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="profile.html" class="avatar avatar-sm mr-2">
                                                                    <?php echo "<img src='logo/$image' height='70px' width='70px'>"; ?>
                                                                </a>
                                                                <a href="profile.html"><?php echo $spec ?></a>
                                                            </h2>
                                                        </td>

                                                        <td class="text-right">
                                                            <div class="actions">
                                                                <a href="" onclick="showModal('edit',<?= $row['id'] ?>)" class="btn btn-default btn-small" id="custId" data-toggle="modal" data-id="6">Edit</a>


                                                                <!--                                                                <button class="btn btn-sm bg-success-light"  type="button" data-toggle="modal" 
                                                                                                                                        data-target="#edit_specialities_details" id="<?= $row['id'] ?>">
                                                                                                                                    <i class="fe fe-pencil"></i><a>
                                                                                                                                        Edit</a> 
                                                                                                                                </button>-->

                                                                <script>
                                                                    function showModal(action, id) {
                                                                        var func = action;
                                                                        $.ajax({
                                                                            url: "ajax.php",
                                                                            type: "post",
                                                                            data: {'func': func, 'id': id},
                                                                            success: function (response) {
                                                                                $("#modal-body").html(response);
                                                                                $("#edit_specialities_details").modal('show');
                                                                            },
                                                                            error: function (jqXHR, textStatus, errorThrown) {
                                                                                console.log(textStatus, errorThrown);
                                                                            }
                                                                        });
                                                                    }


                                                                    //                                                                    function showModal(id) {
                                                                    //                                                                        $.ajax({
                                                                    //                                                                            url: 'ajax.php',
                                                                    //                                                                            type: 'post',
                                                                    //                                                                            data: {id: id},
                                                                    //                                                                            success: function (response) {
                                                                    //                                                                                jQuery("#edit_specialities_details").modal('show');
                                                                    //                                                                                alert(response);
                                                                    //                                                                            }
                                                                    //                                                                        });
                                                                    //                                                                    }


                                                                </script>

                                                                <a  data-toggle="modal" href="#" onclick="showModal('delete',<?= $row['id'] ?>)" class="btn btn-sm bg-danger-light">
                                                                    <i class="fe fe-trash"></i> Delete
                                                                </a>
                                                            </div>
                                                        </td>
                                                        <?php
                                                    }
                                                    ?>
                                                </tr>



                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>			
                    </div>
                </div>			
            </div>
            <!-- /Page Wrapper -->


            <!-- Add Modal -->
            <div class="modal fade" id="Add_Specialities_details" aria-hidden="true" role="dialog">
                <div class="modal-dialog modal-dialog-centered" role="document" >
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Specialities</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <?php
                        // Database connection
                        include('include/opendb.php');
                        if (isset($_POST["submit"])) {
                            $spec = $_POST['spec'];

                            $image = '';
                            $dir = "logo/";
                            $date = date('Y-m-d H:i:s');
                            $arr = explode(":", $date);
                            $d1 = $arr[0];
                            $d2 = $arr[1];
                            $d3 = $arr[2];
                            $finalDate = $d1 . "-" . $d2 . "-" . $d3;
                            $image = $_FILES['image']['name'];
                            $temp_name = $_FILES['image']['tmp_name'];
                            $image = $finalDate . '_' . $image;
                            $fdir = $dir . $image;
                            move_uploaded_file($temp_name, $fdir);
                            $conn->query("insert into specialities(Specialities,logo) VALUES('$spec','$image')");
                            echo "<script>window.location.href='specialities.php'</script>";
                            // if($conn){
                            //   echo "Successful";
                            //   // echo json_encode($conn);
                            // }
                        }
                        ?>




                        <div class="modal-body">
                            <form method='POST' enctype="multipart/form-data">
                                <div class="row form-row">
                                    <div class="col-12 col-sm-6">
                                        <div class="form-group">
                                            <label>Specialities</label>
                                            <input type="text" class="form-control" name="spec">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <div class="form-group">
                                            <label>Image </label>
                                            <input type="file"  class="form-control" name="image">
                                        </div>
                                    </div>

                                </div>
                                <button type="submit" class="btn btn-primary btn-block" name="submit">Save Changes</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /ADD Modal -->
            <!--  -->


            <!-- Edit Details Modal -->
            <?php
            include('include/opendb.php');
            if (isset($_POST["update"])) {
                $spec = $_POST['specs'];
                $update_id = $_POST['id'];

                $image = '';
                $dir = "logo/";
                $date = date('Y-m-d H:i:s');
                $arr = explode(":", $date);
                $d1 = $arr[0];
                $d2 = $arr[1];
                $d3 = $arr[2];
                $finalDate = $d1 . "-" . $d2 . "-" . $d3;
                $image = $_FILES['image']['name'];
                $temp_name = $_FILES['image']['tmp_name'];
                $image = $finalDate . '_' . $image;
                $fdir = $dir . $image;
                move_uploaded_file($temp_name, $fdir);
                $update = ("update specialities set specialities = '$spec' ,logo='$image'  where id='" . $update_id . "'");
                $result = $conn->query($update);
                if ($result) {
                    echo "<script>window.location.href='specialities.php'</script>";
                }
            }
            include('edit.php')
            ?>

            <!-- /Edit Details Modal -->


        </div>
        <!-- /Main Wrapper -->

        <!-- jQuery -->
        <script src="assets/js/jquery-3.2.1.min.js"></script>

        <!-- Bootstrap Core JS -->
        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>

        <!-- Slimscroll JS -->
        <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>

        <!-- Datatables JS -->
        <script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="assets/plugins/datatables/datatables.min.js"></script>

        <!-- Custom JS -->


    </body>

    <!-- Mirrored from dreamguys.co.in/demo/doccure/admin/specialities.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:51 GMT -->
</html>
