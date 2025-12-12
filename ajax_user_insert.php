<?php

include "dbcon.php";


$get_ip = $_SERVER['REMOTE_ADDR'];
$stamp = time();
$get_date = date('Y-m-d H:i:s', $stamp);



$get_user_name = $_POST['user_name'] ?? '';
$get_user_time = $_POST['user_time'] ?? '';
$get_user_device = $_POST['user_device'] ?? '';
$get_user_device_model = $_POST['user_device_model'] ?? '';
$get_user_country = '';



$url_code = "http://www.geoplugin.net/json.gp?ip=" . $get_ip;
//echo $url_code . "\n";

// Use JSON encoded string and converts 
// it into a PHP variable 
$ipdat = @json_decode(@file_get_contents($url_code)); 
   
// echo 'Country Name: ' . $ipdat->geoplugin_countryName . "\n"; 
// echo 'City Name: ' . $ipdat->geoplugin_city . "\n"; 
// echo 'Continent Name: ' . $ipdat->geoplugin_continentName . "\n"; 
// echo 'Latitude: ' . $ipdat->geoplugin_latitude . "\n"; 
// echo 'Longitude: ' . $ipdat->geoplugin_longitude . "\n"; 
// echo 'Currency Symbol: ' . $ipdat->geoplugin_currencySymbol . "\n"; 
// echo 'Currency Code: ' . $ipdat->geoplugin_currencyCode . "\n"; 
// echo 'Timezone: ' . $ipdat->geoplugin_timezone; 

//echo 'country Code:' . $ipdat->geoplugin_countryCode . "\n";
//echo 'country Name:' . code_to_country($ipdat->geoplugin_countryCode) . "\n";


if(isset($ipdat->geoplugin_countryCode) )
{
	$get_user_country = code_to_country($ipdat->geoplugin_countryCode);
}else{
	$get_user_country = "Unknown";
}


//echo $get_user_country;

// 데이터 안전성 확인
$get_user_name = isset($get_user_name) ? $get_user_name : '';
$get_user_time = isset($get_user_time) ? $get_user_time : '';
$get_user_device = isset($get_user_device) ? $get_user_device : '';
$get_user_device_model = isset($get_user_device_model) ? $get_user_device_model : '';

// SQL 인젝션 방지를 위해 이스케이프 처리
$query = "INSERT INTO score(user_name, user_time, user_device, user_device_model, user_country, date_time, ip) VALUES ('" . mysqli_real_escape_string($conn, $get_user_name) . "', '" . mysqli_real_escape_string($conn, $get_user_time) . "', '" . mysqli_real_escape_string($conn, $get_user_device) . "', '" . mysqli_real_escape_string($conn, $get_user_device_model) . "','" . mysqli_real_escape_string($conn, $get_user_country) . "', '" . mysqli_real_escape_string($conn, $get_date) . "', '" . mysqli_real_escape_string($conn, $get_ip) . "')";

$result = @mysqli_query($conn, $query);



if( !$result ) {
	echo "Failed to list query ajax_user_insert.php";
	$isSuccess = FALSE;
}else{
	
}


//$boardList = array();


// while( $row = mysqli_fetch_array($result) ) {

// 	$board['seq'] = $row['seq'];
// 	$board['card_name'] = $row['card_name'];
// 	$board['sex'] = $row['sex'];
// 	$board['age'] = $row['age'];
// 	$board['file_name'] = $row['file_name'];

// 	array_push($boardList, $board);
// }




$boardList = array();
$board = array();
$board['user_name'] = $get_user_name;
$board['user_time'] = $get_user_time;
$board['user_device'] = $get_user_device;
$board['user_device_model'] = $get_user_device_model;
array_push($boardList, $board);


if($result) {
	echo json_encode($boardList);
} else {
	echo json_encode(array());
}




//Edited by rezker (http://www.rezker.com)
function code_to_country( $code ){

	$code = strtoupper($code);

	$countryList = array(
	    'AF' => 'Afghanistan',
	    'AX' => 'Aland Islands',
	    'AL' => 'Albania',
	    'DZ' => 'Algeria',
	    'AS' => 'American Samoa',
	    'AD' => 'Andorra',
	    'AO' => 'Angola',
	    'AI' => 'Anguilla',
	    'AQ' => 'Antarctica',
	    'AG' => 'Antigua and Barbuda',
	    'AR' => 'Argentina',
	    'AM' => 'Armenia',
	    'AW' => 'Aruba',
	    'AU' => 'Australia',
	    'AT' => 'Austria',
	    'AZ' => 'Azerbaijan',
	    'BS' => 'Bahamas the',
	    'BH' => 'Bahrain',
	    'BD' => 'Bangladesh',
	    'BB' => 'Barbados',
	    'BY' => 'Belarus',
	    'BE' => 'Belgium',
	    'BZ' => 'Belize',
	    'BJ' => 'Benin',
	    'BM' => 'Bermuda',
	    'BT' => 'Bhutan',
	    'BO' => 'Bolivia',
	    'BA' => 'Bosnia and Herzegovina',
	    'BW' => 'Botswana',
	    'BV' => 'Bouvet Island (Bouvetoya)',
	    'BR' => 'Brazil',
	    'IO' => 'British Indian Ocean Territory (Chagos Archipelago)',
	    'VG' => 'British Virgin Islands',
	    'BN' => 'Brunei Darussalam',
	    'BG' => 'Bulgaria',
	    'BF' => 'Burkina Faso',
	    'BI' => 'Burundi',
	    'KH' => 'Cambodia',
	    'CM' => 'Cameroon',
	    'CA' => 'Canada',
	    'CV' => 'Cape Verde',
	    'KY' => 'Cayman Islands',
	    'CF' => 'Central African Republic',
	    'TD' => 'Chad',
	    'CL' => 'Chile',
	    'CN' => 'China',
	    'CX' => 'Christmas Island',
	    'CC' => 'Cocos (Keeling) Islands',
	    'CO' => 'Colombia',
	    'KM' => 'Comoros the',
	    'CD' => 'Congo',
	    'CG' => 'Congo the',
	    'CK' => 'Cook Islands',
	    'CR' => 'Costa Rica',
	    'CI' => 'Cote d\'Ivoire',
	    'HR' => 'Croatia',
	    'CU' => 'Cuba',
	    'CY' => 'Cyprus',
	    'CZ' => 'Czech Republic',
	    'DK' => 'Denmark',
	    'DJ' => 'Djibouti',
	    'DM' => 'Dominica',
	    'DO' => 'Dominican Republic',
	    'EC' => 'Ecuador',
	    'EG' => 'Egypt',
	    'SV' => 'El Salvador',
	    'GQ' => 'Equatorial Guinea',
	    'ER' => 'Eritrea',
	    'EE' => 'Estonia',
	    'ET' => 'Ethiopia',
	    'FO' => 'Faroe Islands',
	    'FK' => 'Falkland Islands (Malvinas)',
	    'FJ' => 'Fiji the Fiji Islands',
	    'FI' => 'Finland',
	    'FR' => 'France, French Republic',
	    'GF' => 'French Guiana',
	    'PF' => 'French Polynesia',
	    'TF' => 'French Southern Territories',
	    'GA' => 'Gabon',
	    'GM' => 'Gambia the',
	    'GE' => 'Georgia',
	    'DE' => 'Germany',
	    'GH' => 'Ghana',
	    'GI' => 'Gibraltar',
	    'GR' => 'Greece',
	    'GL' => 'Greenland',
	    'GD' => 'Grenada',
	    'GP' => 'Guadeloupe',
	    'GU' => 'Guam',
	    'GT' => 'Guatemala',
	    'GG' => 'Guernsey',
	    'GN' => 'Guinea',
	    'GW' => 'Guinea-Bissau',
	    'GY' => 'Guyana',
	    'HT' => 'Haiti',
	    'HM' => 'Heard Island and McDonald Islands',
	    'VA' => 'Holy See (Vatican City State)',
	    'HN' => 'Honduras',
	    'HK' => 'Hong Kong',
	    'HU' => 'Hungary',
	    'IS' => 'Iceland',
	    'IN' => 'India',
	    'ID' => 'Indonesia',
	    'IR' => 'Iran',
	    'IQ' => 'Iraq',
	    'IE' => 'Ireland',
	    'IM' => 'Isle of Man',
	    'IL' => 'Israel',
	    'IT' => 'Italy',
	    'JM' => 'Jamaica',
	    'JP' => 'Japan',
	    'JE' => 'Jersey',
	    'JO' => 'Jordan',
	    'KZ' => 'Kazakhstan',
	    'KE' => 'Kenya',
	    'KI' => 'Kiribati',
	    'KP' => 'Korea',
	    'KR' => 'Korea',
	    'KW' => 'Kuwait',
	    'KG' => 'Kyrgyz Republic',
	    'LA' => 'Lao',
	    'LV' => 'Latvia',
	    'LB' => 'Lebanon',
	    'LS' => 'Lesotho',
	    'LR' => 'Liberia',
	    'LY' => 'Libyan Arab Jamahiriya',
	    'LI' => 'Liechtenstein',
	    'LT' => 'Lithuania',
	    'LU' => 'Luxembourg',
	    'MO' => 'Macao',
	    'MK' => 'Macedonia',
	    'MG' => 'Madagascar',
	    'MW' => 'Malawi',
	    'MY' => 'Malaysia',
	    'MV' => 'Maldives',
	    'ML' => 'Mali',
	    'MT' => 'Malta',
	    'MH' => 'Marshall Islands',
	    'MQ' => 'Martinique',
	    'MR' => 'Mauritania',
	    'MU' => 'Mauritius',
	    'YT' => 'Mayotte',
	    'MX' => 'Mexico',
	    'FM' => 'Micronesia',
	    'MD' => 'Moldova',
	    'MC' => 'Monaco',
	    'MN' => 'Mongolia',
	    'ME' => 'Montenegro',
	    'MS' => 'Montserrat',
	    'MA' => 'Morocco',
	    'MZ' => 'Mozambique',
	    'MM' => 'Myanmar',
	    'NA' => 'Namibia',
	    'NR' => 'Nauru',
	    'NP' => 'Nepal',
	    'AN' => 'Netherlands Antilles',
	    'NL' => 'Netherlands the',
	    'NC' => 'New Caledonia',
	    'NZ' => 'New Zealand',
	    'NI' => 'Nicaragua',
	    'NE' => 'Niger',
	    'NG' => 'Nigeria',
	    'NU' => 'Niue',
	    'NF' => 'Norfolk Island',
	    'MP' => 'Northern Mariana Islands',
	    'NO' => 'Norway',
	    'OM' => 'Oman',
	    'PK' => 'Pakistan',
	    'PW' => 'Palau',
	    'PS' => 'Palestinian Territory',
	    'PA' => 'Panama',
	    'PG' => 'Papua New Guinea',
	    'PY' => 'Paraguay',
	    'PE' => 'Peru',
	    'PH' => 'Philippines',
	    'PN' => 'Pitcairn Islands',
	    'PL' => 'Poland',
	    'PT' => 'Portugal, Portuguese Republic',
	    'PR' => 'Puerto Rico',
	    'QA' => 'Qatar',
	    'RE' => 'Reunion',
	    'RO' => 'Romania',
	    'RU' => 'Russian Federation',
	    'RW' => 'Rwanda',
	    'BL' => 'Saint Barthelemy',
	    'SH' => 'Saint Helena',
	    'KN' => 'Saint Kitts and Nevis',
	    'LC' => 'Saint Lucia',
	    'MF' => 'Saint Martin',
	    'PM' => 'Saint Pierre and Miquelon',
	    'VC' => 'Saint Vincent and the Grenadines',
	    'WS' => 'Samoa',
	    'SM' => 'San Marino',
	    'ST' => 'Sao Tome and Principe',
	    'SA' => 'Saudi Arabia',
	    'SN' => 'Senegal',
	    'RS' => 'Serbia',
	    'SC' => 'Seychelles',
	    'SL' => 'Sierra Leone',
	    'SG' => 'Singapore',
	    'SK' => 'Slovakia (Slovak Republic)',
	    'SI' => 'Slovenia',
	    'SB' => 'Solomon Islands',
	    'SO' => 'Somalia, Somali Republic',
	    'ZA' => 'South Africa',
	    'GS' => 'South Georgia and the South Sandwich Islands',
	    'ES' => 'Spain',
	    'LK' => 'Sri Lanka',
	    'SD' => 'Sudan',
	    'SR' => 'Suriname',
	    'SJ' => 'Svalbard & Jan Mayen Islands',
	    'SZ' => 'Swaziland',
	    'SE' => 'Sweden',
	    'CH' => 'Switzerland, Swiss Confederation',
	    'SY' => 'Syrian Arab Republic',
	    'TW' => 'Taiwan',
	    'TJ' => 'Tajikistan',
	    'TZ' => 'Tanzania',
	    'TH' => 'Thailand',
	    'TL' => 'Timor-Leste',
	    'TG' => 'Togo',
	    'TK' => 'Tokelau',
	    'TO' => 'Tonga',
	    'TT' => 'Trinidad and Tobago',
	    'TN' => 'Tunisia',
	    'TR' => 'Turkey',
	    'TM' => 'Turkmenistan',
	    'TC' => 'Turks and Caicos Islands',
	    'TV' => 'Tuvalu',
	    'UG' => 'Uganda',
	    'UA' => 'Ukraine',
	    'AE' => 'United Arab Emirates',
	    'GB' => 'United Kingdom',
	    'US' => 'United States of America',
	    'UM' => 'United States Minor Outlying Islands',
	    'VI' => 'United States Virgin Islands',
	    'UY' => 'Uruguay, Eastern Republic of',
	    'UZ' => 'Uzbekistan',
	    'VU' => 'Vanuatu',
	    'VE' => 'Venezuela',
	    'VN' => 'Vietnam',
	    'WF' => 'Wallis and Futuna',
	    'EH' => 'Western Sahara',
	    'YE' => 'Yemen',
	    'ZM' => 'Zambia',
	    'ZW' => 'Zimbabwe'
	);

	//코드 없을시 그냥 반환
	if( !$countryList[$code] )
	{
		return $code;
	}else{
		return $countryList[$code];
	}
}



//특수문자 제거함수
function content($text){
 $text = strip_tags($text);
 $text = htmlspecialchars($text);
 $text = preg_replace ("/[ #\&\+\-%@=\/\\\:;,\.'\"\^`~\_|\!\?\*$#<>()\[\]\{\}]/i", "", $text);
 return $text;
}


?>