<?php
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    include('./connect.php');

    $id = $_GET['id'];

    $delete = $connect->query("DELETE FROM nilai_siswa WHERE id='$id'");

    if($delete){
        http_response_code(200);
        $api = [
            'status'  => 200,
            'message' => 'success'
        ];
    }else{
        http_response_code(400);
        $api = [
            'status'  => 400,
            'message' => 'gagal hapus data'
        ];
    }

    echo json_encode($api);
} else {
    http_response_code(405);
    echo json_encode(['status'=>405,'message'=>'Invalid Method']);
}
?>
