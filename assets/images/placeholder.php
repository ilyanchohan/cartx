<?php
// This script generates a placeholder image
// Access at: http://localhost/cartx/assets/images/placeholder.jpg

header('Content-Type: image/jpeg');

$width = isset($_GET['w']) ? intval($_GET['w']) : 500;
$height = isset($_GET['h']) ? intval($_GET['h']) : 500;
$text = isset($_GET['t']) ? $_GET['t'] : 'CartX';

// Create image
$image = imagecreatetruecolor($width, $height);

// Colors
$bgColor = imagecolorallocate($image, 20, 20, 20); // Dark gray
$textColor = imagecolorallocate($image, 255, 214, 0); // Yellow (#FFD600)

// Fill background
imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

// Add text
$fontSize = 5;
$textBox = imagettfbbox($fontSize, 0, __DIR__ . '/../../includes/../assets/fonts/arial.ttf', $text);
$textWidth = $textBox[2] - $textBox[0];
$textHeight = $textBox[1] - $textBox[7];

$x = ($width - $textWidth) / 2;
$y = ($height - $textHeight) / 2;

// Use built-in font if TTF not available
imagestring($image, 5, $x, $y, $text, $textColor);

// Output image
imagejpeg($image, null, 90);
imagedestroy($image);
exit;
?>
