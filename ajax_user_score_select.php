<?php

include "dbcon.php";


$get_ip = $_SERVER['REMOTE_ADDR'];
$stamp = time();
$get_date = date('Y-m-d H:i:s', $stamp);
$get_date2 = date('Y-m-d', $stamp);



$get_user_device = $_POST['user_device'] ?? '';
$get_today = $_POST['today'] ?? '';

// 변수 안전성 확인
$get_user_device = isset($get_user_device) ? $get_user_device : '';
$get_today = isset($get_today) ? $get_today : '';

if( $get_today === "today")
{
	$query = "SELECT *, round(user_time, 4) as user_time_2, date_format(date_time, '%Y-%m-%d') as date_time2 FROM score WHERE DATE(date_time) = '" . mysqli_real_escape_string($conn, $get_date2) . "' AND user_device = '" . mysqli_real_escape_string($conn, $get_user_device) . "' ORDER BY cast(user_time as DECIMAL(10,6)) ASC LIMIT 0 , 10"; // SQL 쿼리문
}else{//all
	$query = "SELECT *, round(user_time, 4) as user_time_2, date_format(date_time, '%Y-%m-%d') as date_time2 FROM score WHERE user_device = '" . mysqli_real_escape_string($conn, $get_user_device) . "' ORDER BY cast(user_time as DECIMAL(10,6)) ASC LIMIT 0 , 100"; // SQL 쿼리문
}

$result = @mysqli_query($conn, $query);

if( !$result ) {
	echo "Failed to list query ajax_user_score_select2.php";
	$isSuccess = FALSE;
}else{
	
}


$boardList = array();

if($result) {
	while( $row = mysqli_fetch_array($result) ) {

		$board['seq'] = $row['seq'];
		$board['user_name'] = $row['user_name'];
		$board['user_time'] = $row['user_time'];
		$board['user_time_2'] = $row['user_time_2'];
		$board['user_device'] = $row['user_device'];
		$board['user_device_model'] = $row['user_device_model'];
		$board['user_country'] = $row['user_country'];
		$board['date_time'] = $row['date_time'];
		$board['date_time2'] = $row['date_time2'];
		$board['ip'] = $row['ip'];

		array_push($boardList, $board);
	}
}



if($result) {
	echo json_encode($boardList);
} else {
	echo "\n처리하지 못했습니다.";
}





?>