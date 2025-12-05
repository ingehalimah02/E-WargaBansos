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
    $sql = "SELECT * FROM penerima";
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

    $id_penerima = $_POST['id_penerima'];
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $rt = $_POST['rt'];
    $rw = $_POST['rw'];
    $desa = $_POST['desa_kelurahan'];
    $kecamatan = $_POST['kecamatan'];
    $kabupaten = $_POST['kabupaten_kota'];
    $provinsi = $_POST['provinsi'];

    $sql = "INSERT INTO penerima
        (id_penerima, nik, nama, alamat, rt, rw, desa_kelurahan, kecamatan, kabupaten_kota, provinsi)
        VALUES
        ('$id_penerima','$nik','$nama','$alamat','$rt','$rw','$desa','$kecamatan','$kabupaten','$provinsi')";

    if(mysqli_query($mysqli, $sql)){
        echo '{"result":"data inserted"}';
    } else {
        echo '{"result":"data not inserted"}';
    }
}


?>
