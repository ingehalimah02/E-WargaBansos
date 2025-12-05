<?php
header('content-type: application/json');
$request = $_SERVER['REQUEST_METHOD'];

switch ($request){
    case 'GET':
        getmethod();
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        postmethod($data);
        break;

    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        putmethod($data);
        break;

    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);
        deletemethod($data);
        break;

    default:
        echo '{"result":"invalid request"}';
}


// GET
function getmethod(){
    include '../../koneksi.php';
    $sql = "SELECT * FROM penyaluran";
    $res = mysqli_query($mysqli, $sql);

    if(mysqli_num_rows($res) > 0){
        $rows = array();
        while($r = mysqli_fetch_assoc($res)){
            $rows["result"][] = $r;
        }
        echo json_encode($rows);
    } else {
        echo '{"result":"no data found"}';
    }
}


// POST
function postmethod(){
    include '../../koneksi.php';

    $id_penyaluran = $_POST['id_penyaluran'];
    $id_penerima = $_POST['id_penerima'];
    $id_bansos = $_POST['id_bansos'];
    $periode = $_POST['periode'];
    $tanggal_penyaluran = $_POST['tanggal_penyaluran'];
    $status = $_POST['status'];
  

    $sql = "INSERT INTO penyaluran
        (id_penyaluran, id_penerima, id_bansos, periode, tanggal_penyaluran, status)
        VALUES
        ('$id_penyaluran','$id_penerima','$id_bansos','$periode','$tanggal_penyaluran','$status')";

    if(mysqli_query($mysqli, $sql)){
        echo '{"result":"data inserted"}';
    } else {
        echo '{"result":"data not inserted"}';
    }
}


?>
