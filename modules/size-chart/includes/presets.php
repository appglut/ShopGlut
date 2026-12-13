<?php
/**
 * Ready charts a new size chart can start from. Common body and foot measurements, as a starting point only:
 * stores should replace them with their own supplier's figures.
 *
 * @package ShopGlut
 */

defined( 'ABSPATH' ) || exit;

$sg_rows = static function ( $text ) {
	return array_map(
		static function ( $row ) {
			return explode( '|', $row );
		},
		explode( ';', $text )
	);
};

return array(
	'men_tshirt'    => array( __( 'Men: T-shirts and shirts', 'shopglut' ), 'in', $sg_rows( 'Size|Chest|Waist|Length;S|34-36|28-30|27;M|38-40|32-34|28;L|42-44|36-38|29;XL|46-48|40-42|30;XXL|50-52|44-46|31' ) ),
	'men_trousers'  => array( __( 'Men: Trousers and jeans', 'shopglut' ), 'in', $sg_rows( 'Size|Waist|Hip|Inseam;30|30|37|32;32|32|39|32;34|34|41|32;36|36|43|32;38|38|45|32' ) ),
	'women_tops'    => array( __( 'Women: Tops and dresses', 'shopglut' ), 'in', $sg_rows( 'Size|Bust|Waist|Hip;XS|31-32|24-25|34-35;S|33-34|26-27|36-37;M|35-36|28-29|38-39;L|38-39|31-32|41-42;XL|41-43|34-36|44-46' ) ),
	'women_jeans'   => array( __( 'Women: Jeans and skirts', 'shopglut' ), 'in', $sg_rows( 'Size|Waist|Hip;26|26|36;28|28|38;30|30|40;32|32|42;34|34|44' ) ),
	'kids'          => array( __( 'Kids: Clothing by age', 'shopglut' ), 'cm', $sg_rows( 'Age|Height|Chest|Waist;2-3|92-98|53-55|51-53;4-5|104-110|57-59|54-55;6-7|116-122|61-63|56-58;8-9|128-134|66-69|59-61;10-11|140-146|72-75|62-64' ) ),
	'shoes_men'     => array( __( 'Men: Shoes', 'shopglut' ), '', $sg_rows( 'EU|UK|US|Foot length (cm);40|6.5|7|25;41|7.5|8|25.7;42|8|8.5|26.3;43|9|9.5|27;44|9.5|10|27.7;45|10.5|11|28.3' ) ),
	'shoes_women'   => array( __( 'Women: Shoes', 'shopglut' ), '', $sg_rows( 'EU|UK|US|Foot length (cm);36|3.5|5.5|22.8;37|4|6|23.5;38|5|7|24.1;39|6|8|24.8;40|6.5|8.5|25.4;41|7.5|9.5|26' ) ),
	'rings'         => array( __( 'Rings', 'shopglut' ), '', $sg_rows( 'US|Inside diameter (mm)|Circumference (mm);5|15.7|49.3;6|16.5|51.9;7|17.3|54.4;8|18.2|57.0;9|19.0|59.5;10|19.8|62.1' ) ),
	'hats'          => array( __( 'Hats and caps', 'shopglut' ), 'cm', $sg_rows( 'Size|Head circumference;S|54-55;M|56-57;L|58-59;XL|60-61' ) ),
	'gloves'        => array( __( 'Gloves', 'shopglut' ), 'cm', $sg_rows( 'Size|Hand circumference|Hand length;S|18-19|17;M|20-21|18;L|22-23|19;XL|24-25|20' ) ),
	'intl_women' => array( __( 'Women: Clothing, international sizes', 'shopglut' ), '', $sg_rows( 'UK|US|EU|IT|FR|JP|KR|CN;6|2|34|38|36|5|44|155/80A;8|4|36|40|38|7|55|160/84A;10|6|38|42|40|9|66|165/88A;12|8|40|44|42|11|77|170/92A;14|10|42|46|44|13|88|175/96A' ) ),
	'intl_men' => array( __( 'Men: Jackets and suits, international sizes', 'shopglut' ), '', $sg_rows( 'UK|US|EU|IT|FR|JP|KR|CN;36|36|46|46|46|S|95|170/92A;38|38|48|48|48|M|100|175/96A;40|40|50|50|50|L|105|180/100A;42|42|52|52|52|LL|110|185/104A' ) ),
	'intl_shoes' => array( __( 'Shoes: international sizes', 'shopglut' ), '', $sg_rows( 'UK|US|EU|JP|KR|CN;6|7|39|24.5|245|39;7|8|40.5|25.5|255|41;8|9|42|26.5|265|43;9|10|43|27.5|275|44;10|11|44.5|28.5|285|46' ) ),
	'men_polo' => array( __( 'Men: Polo shirts', 'shopglut' ), 'in', $sg_rows( 'Size|Chest|Length|Shoulder;S|38|27|17;M|40|28|18;L|42|29|19;XL|44|30|20' ) ),
	'men_formal' => array( __( 'Men: Formal shirts', 'shopglut' ), 'in', $sg_rows( 'Size|Collar|Chest|Sleeve;S|15|38|33;M|15.5|40|34;L|16.5|44|35;XL|17.5|48|36' ) ),
	'men_jacket' => array( __( 'Men: Jackets and hoodies', 'shopglut' ), 'in', $sg_rows( 'Size|Chest|Length|Sleeve;S|40|26|33;M|42|27|34;L|44|28|35;XL|46|29|36' ) ),
	'men_waistcoat' => array( __( 'Men: Waistcoats', 'shopglut' ), 'in', $sg_rows( 'Size|Chest|Waist;36|36|30;38|38|32;40|40|34;42|42|36' ) ),
	'women_skirt' => array( __( 'Women: Skirts', 'shopglut' ), 'in', $sg_rows( 'Size|Waist|Hip|Length;S|26|36|22;M|28|38|22.5;L|31|41|23;XL|34|44|23.5' ) ),
	'women_coat' => array( __( 'Women: Coats and blazers', 'shopglut' ), 'in', $sg_rows( 'Size|Bust|Waist|Sleeve;S|34|27|30;M|36|29|30.5;L|39|32|31;XL|42|35|31.5' ) ),
	'bra' => array( __( 'Women: Bras', 'shopglut' ), 'cm', $sg_rows( 'Size|Underbust|Bust;70B|68-72|84-86;75B|73-77|89-91;80B|78-82|94-96;80C|78-82|96-98' ) ),
	'swimwear' => array( __( 'Swimwear', 'shopglut' ), 'cm', $sg_rows( 'Size|Chest|Waist|Hip;S|86-91|71-76|89-94;M|96-101|81-86|99-104;L|106-111|91-96|109-114' ) ),
	'baby' => array( __( 'Baby clothing', 'shopglut' ), 'cm', $sg_rows( 'Age|Height|Weight (kg);0-3 months|56-62|4-6;3-6 months|62-68|6-8;6-12 months|68-80|8-10;12-18 months|80-86|10-12' ) ),
	'kids_shoes' => array( __( 'Kids: Shoes', 'shopglut' ), '', $sg_rows( 'EU|UK|US|Foot length (cm);25|7.5|8.5|15.5;27|9|10|16.8;29|11|12|18.1;31|12.5|13.5|19.4;33|1|2|20.7' ) ),
	'socks' => array( __( 'Socks', 'shopglut' ), '', $sg_rows( 'Size|EU|UK|US;S|35-38|3-5|4-6;M|39-42|6-8|7-9;L|43-46|9-11|10-12' ) ),
	'belt' => array( __( 'Belts', 'shopglut' ), 'cm', $sg_rows( 'Size|Waist|Belt length;S|71-81|95;M|81-91|105;L|91-101|115;XL|101-111|125' ) ),
	'men_shorts' => array( __( 'Men: Shorts', 'shopglut' ), 'in', $sg_rows( 'Size|Waist|Hip|Length;S|28-30|35-37|18;M|32-34|39-41|19;L|36-38|43-45|20;XL|40-42|47-49|21' ) ),
	'men_tanktop' => array( __( 'Men: Tank tops and vests', 'shopglut' ), 'in', $sg_rows( 'Size|Chest|Length;S|34-36|27;M|38-40|28;L|42-44|29;XL|46-48|30' ) ),
	'joggers' => array( __( 'Joggers and tracksuits', 'shopglut' ), 'in', $sg_rows( 'Size|Waist|Hip|Inseam;S|28-30|35-37|29;M|32-34|39-41|30;L|36-38|43-45|31;XL|40-42|47-49|32' ) ),
	'men_suit' => array( __( 'Men: Suits', 'shopglut' ), 'in', $sg_rows( 'Size|Chest|Waist|Sleeve;36R|36|30|32.5;38R|38|32|33;40R|40|34|33.5;42R|42|36|34;44R|44|38|34.5' ) ),
	'men_underwear' => array( __( 'Men: Underwear', 'shopglut' ), 'in', $sg_rows( 'Size|Waist;S|28-30;M|32-34;L|36-38;XL|40-42' ) ),
	'men_swim' => array( __( 'Men: Swim shorts', 'shopglut' ), 'in', $sg_rows( 'Size|Waist|Hip;S|28-30|35-37;M|32-34|39-41;L|36-38|43-45;XL|40-42|47-49' ) ),
	'leggings' => array( __( 'Women: Leggings', 'shopglut' ), 'in', $sg_rows( 'Size|Waist|Hip|Inseam;XS|23-25|33-35|26;S|26-27|36-37|27;M|28-29|38-39|27;L|30-32|40-42|28;XL|33-35|43-45|28' ) ),
	'jumpsuit' => array( __( 'Women: Jumpsuits and rompers', 'shopglut' ), 'in', $sg_rows( 'Size|Bust|Waist|Hip|Length;S|34|27|37|55;M|36|29|39|56;L|39|32|42|57;XL|42|35|45|58' ) ),
	'women_swim' => array( __( 'Women: Swimwear', 'shopglut' ), 'cm', $sg_rows( 'Size|Bust|Waist|Hip;S|83-88|65-70|90-95;M|88-93|70-75|95-100;L|93-98|75-80|100-105;XL|98-103|80-85|105-110' ) ),
	'women_underwear' => array( __( 'Women: Underwear', 'shopglut' ), 'cm', $sg_rows( 'Size|Waist|Hip;XS|60-64|86-90;S|64-68|90-94;M|68-74|94-100;L|74-80|100-106;XL|80-86|106-112' ) ),
	'boots_men' => array( __( 'Men: Boots', 'shopglut' ), '', $sg_rows( 'EU|UK|US|Foot length (cm);40|6.5|7|25;41|7.5|8|25.5;42|8|9|26.5;43|9|10|27.5;44|9.5|10.5|28;45|10.5|11.5|29' ) ),
	'boots_women' => array( __( 'Women: Boots', 'shopglut' ), '', $sg_rows( 'EU|UK|US|Foot length (cm);36|3.5|5.5|22.5;37|4|6.5|23;38|5|7.5|24;39|6|8.5|25;40|6.5|9|25.5;41|7|9.5|26' ) ),
	'heels' => array( __( 'Women: Heels and pumps', 'shopglut' ), '', $sg_rows( 'EU|UK|US|Foot length (cm);35|2.5|5|22;36|3.5|6|22.5;37|4|6.5|23.5;38|5|7.5|24;39|6|8.5|25;40|7|9.5|25.5' ) ),
	'sneakers' => array( __( 'Sneakers and sports shoes', 'shopglut' ), '', $sg_rows( 'EU|UK|US|Foot length (cm);39|6|6.5|24.5;40|6.5|7|25;41|7|8|26;42|8|8.5|26.5;43|9|9.5|27.5;44|9.5|10|28;45|10.5|11|29' ) ),
	'kids_bottom' => array( __( 'Kids: Trousers', 'shopglut' ), 'cm', $sg_rows( 'Age|Height|Waist|Hip;2-3|92-98|51-53|54-56;4-5|104-110|53-55|58-61;6-7|116-122|55-58|63-67;8-9|128-134|59-61|69-73' ) ),
	'kids_dress' => array( __( 'Kids: Dresses', 'shopglut' ), 'cm', $sg_rows( 'Age|Height|Chest|Length;2-3|92-98|52-54|50;4-5|104-110|56-58|56;6-7|116-122|60-63|63;8-9|128-134|66-69|70' ) ),
	'scarf' => array( __( 'Scarves', 'shopglut' ), 'cm', $sg_rows( 'Size|Length|Width;Small|55|55;Medium|90|90;Long|180|70' ) ),
	'intl_women_bottoms' => array( __( 'Women: Trousers and skirts, international sizes', 'shopglut' ), '', $sg_rows( 'UK|US|EU|IT|FR|JP|KR|CN;6|2|34|38|36|5|25|155/62A;8|4|36|40|38|7|26|160/66A;10|6|38|42|40|9|28|165/70A;12|8|40|44|42|11|30|170/74A;14|10|42|46|44|13|32|175/78A' ) ),
	'intl_men_trousers' => array( __( 'Men: Trousers, international sizes', 'shopglut' ), '', $sg_rows( 'UK|US|EU|IT|FR|JP|KR|CN;28|28|44|44|38|S|28|170/72A;30|30|46|46|40|M|30|170/76A;32|32|48|48|42|L|32|175/82A;34|34|50|50|44|LL|34|180/86A;36|36|52|52|46|3L|36|185/92A' ) ),
	'intl_women_shoes' => array( __( 'Women: Shoes, international sizes', 'shopglut' ), '', $sg_rows( 'UK|US|EU|IT|FR|JP|KR|CN;3|5|36|35|36|22|220|36;4|6|37|36|37|23|230|37;5|7|38|37|38|24|240|38;6|8|39|38|39|25|250|39;7|9|40|39|40|26|260|40' ) ),
	'pet' => array( __( 'Pet clothing', 'shopglut' ), 'cm', $sg_rows( 'Size|Neck|Chest|Back length;XS|20-24|28-34|20;S|24-30|34-42|25;M|30-38|42-52|33;L|38-46|52-64|42' ) ),
);
