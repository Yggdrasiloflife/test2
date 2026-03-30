<?php

header("Content-Type: application/json");
include "condb.php";

$id = $_POST['id'];
$eq_name = $_POST['eq_name'];
$detail = $_POST['detail'];
$num = $_POST['num'];
$image = $_POST['image'];

////////////////////////////////////////////////////
// CHECK TIME CONFLICT
////////////////////////////////////////////////////    

$sql_check = "SELECT * FROM equpiment
WHERE id = :id
AND eq_name = :eq_name
AND detail < :detail
AND num > :num"
AND image = image ;

$stmt = $conn->prepare($sql_check);

$stmt->bindParam(":id",$id);
$stmt->bindParam(":eq_name",$eq_name);
$stmt->bindParam(":detail",$detail);
$stmt->bindParam(":num",$num);
$stmt->bindParam(":image",$image);

$stmt->execute();

if($stmt->rowCount() > 0){

    echo json_encode([
        "status"=>"unavailable",
        "message"=>"ของหมด"
    ]);

    exit;
}

////////////////////////////////////////////////////
// INSERT BOOKING
////////////////////////////////////////////////////

$sql = "INSERT INTO bookings
(id,eq_name,detail,num,image);
VALUES
(:id,:eq_name,:detail,:num,:image)";

$stmt = $conn->prepare($sql);

$stmt->bindParam(":id",$id);
$stmt->bindParam(":eq_name",$eq_name);
$stmt->bindParam(":detail",$detail);
$stmt->bindParam(":num",$num);
$stmt->bindParam(":image",$image);


if($stmt->execute()){

    echo json_encode([
        "status"=>"success"
    ]);

}else{

    echo json_encode([
        "status"=>"error"
    ]);

}

?>