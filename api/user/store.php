<?php
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include('./connect.php');

    $id_siswa   = $_POST['id_siswa'];
    $mapel      = $_POST['mapel'];
    $nilai      = $_POST['nilai'];
    $keterangan = $_POST['keterangan'];

    $insert = $connect->query("INSERT INTO nilai_siswa (id_siswa, mapel, nilai, keterangan) VALUES ('$id_siswa', '$mapel', '$nilai', '$keterangan')");

    if($insert){
        http_response_code(200);
        $api = [
            'status' => 200,
            'message' => 'success',
        ];
    } else {
        http_response_code(400);
        $api = [
            'status' => 400,
            'message' => 'gagal insert data'
        ];
    }

    echo json_encode($api);
} else {
    http_response_code(405);
    echo json_encode(['status'=>405,'message'=>'Invalid Method']);
}
?>
