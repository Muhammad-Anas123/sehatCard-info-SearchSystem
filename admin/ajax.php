<?php
$function = $_POST['func'];
$id = $_POST['id'];

if ($function == "edit") {
    include('include/opendb.php');

    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        $sql = "SELECT *FROM specialities where id ='" . $id . "'";
        $result = $conn->query($sql);
        foreach ($result as $row) {
            $specs = $row['specialities'];
            $img = $row['logo'];
        }
    }
    ?>
    <form  method='POST' enctype="multipart/form-data" >
        <div class="row form-row">
            <div class="col-12 col-sm-6">
                <div class="form-group">
                    <label>Specialities</label>
                    <input type="text" class="form-control" value="<?= $specs ?>" name="specs">
                </div>
            </div>
            <div class="col-12 col-sm-6">
                <div class="form-group">
                    <label>Image</label>
                    <input type="file" value="<?php echo $img ?>"  class="form-control" name="image">
                    <input type="hidden" value="<?= $id ?>"  class="form-control" name="id">
                </div>
            </div>

        </div>
        <input type="submit" class="btn btn-primary btn-block" name="update" value="Update">
    </form>
    <?php
} else if ($function == "delete") {
    ?>
    <div class="modal-body">
        <div class="form-content p-2">
            <h4 class="modal-title">Delete</h4>
            <p class="mb-4">Are you sure want to delete?</p>
            <a href="delete.php?id=<?= $id?>" class="btn btn-primary">
               Save  
            </a>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
    </div>
    <?php
}
?>