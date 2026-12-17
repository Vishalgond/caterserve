<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];
?>
<script type="text/javascript">
    var a = confirm('Are you sure to delete the data');
    if(a===true){
        window.location.href='delete.php?id=<?= $id?>';
    }else{
        window.location.href='menus.php';
    }
</script>;
<?php
}?>