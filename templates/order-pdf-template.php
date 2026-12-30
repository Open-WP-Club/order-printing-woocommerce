<?php
/**
 * Order PDF template.
 *
 * Variables available: $order (WC_Order), $data (array).
 *
 * @var WC_Order $order
 * @var array    $data
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<?php include __DIR__ . '/order-pdf-styles.php'; ?>
</head>
<body>
<?php include __DIR__ . '/order-pdf-body.php'; ?>
</body>
</html>
