<?php
include 'codes.php';

$co = new Codes();

$action = $_POST['action'] ?? '';

if ($action === 'customer_meters') {

  $cus_id = $_POST['cus_id'];

  $sql = "
  SELECT 
  meter_id,
  CONCAT(people.full_name,' -- ',meter_number)
  FROM meters
  JOIN customers ON customers.cus_id = meters.customer_id
  JOIN people ON people.p_id = customers.pple_id
  WHERE customers.cus_id = '$cus_id'
  ";

  $co->fillComboOptions($sql, 'Select Meter Info');
}
