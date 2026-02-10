<?php
    include("include/opendb.php");
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        $sql = "delete from add_doctor where id='".$id."'";
        $result = $conn->query($sql);

        if ($result) {
            echo "<script>window.location.href='add_doctor.php'</script>";
        }
    }

?>